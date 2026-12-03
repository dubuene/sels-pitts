<?php

use App\Models\Article;
use App\Models\User;
use App\Support\CleanHtml;
use Livewire\Livewire;

function admin(): User
{
    $u = User::factory()->create();
    $u->forceFill(['is_admin' => true])->save();

    return $u;
}

function article(array $over = []): Article
{
    return Article::create($over + [
        'title' => 'Test '.uniqid(), 'slug' => 'test-'.uniqid(), 'topic' => 'Coding',
        'body' => '<p>Body</p>', 'status' => 'published',
    ]);
}

test('only published, started and not timed-out articles are live', function () {
    $live = article(['title' => 'Live one']);
    article(['title' => 'Draft one', 'status' => 'draft']);
    article(['title' => 'Future one', 'publish_at' => now()->addDay()]);
    article(['title' => 'Old one', 'expires_at' => now()->subMinute()]);
    $window = article(['title' => 'In window', 'publish_at' => now()->subDay(), 'expires_at' => now()->addDay()]);

    expect(Article::live()->pluck('title')->all())->toEqualCanonicalizing(['Live one', 'In window']);
    expect($live->state())->toBe('live');
});

test('state reflects scheduling', function () {
    expect(article(['status' => 'draft'])->state())->toBe('draft');
    expect(article(['publish_at' => now()->addDay()])->state())->toBe('scheduled');
    expect(article(['expires_at' => now()->subHour()])->state())->toBe('expired');
});

test('an article times out on its own as time passes', function () {
    $a = article(['title' => 'Short lived', 'expires_at' => now()->addHour()]);
    expect(Article::live()->where('id', $a->id)->exists())->toBeTrue();

    $this->travel(2)->hours();

    expect(Article::live()->where('id', $a->id)->exists())->toBeFalse();
});

test('html is cleaned down to a safe allow-list', function () {
    $dirty = '<p onclick="x()">Hi <script>alert(1)</script><strong>there</strong></p>'
        .'<a href="javascript:alert(1)">bad</a> <a href="https://ok.test" onclick="y()">good</a><img src=x onerror=z()>';

    $clean = CleanHtml::clean($dirty);

    expect($clean)->not->toContain('script')->not->toContain('onclick')->not->toContain('javascript:')->not->toContain('<img');
    expect($clean)->toContain('<strong>there</strong>')->toContain('href="https://ok.test"')->toContain('rel="noopener noreferrer"');
});

test('saving always cleans the body', function () {
    $a = article(['body' => '<p>ok</p><script>alert(1)</script>']);

    expect($a->fresh()->body)->not->toContain('script');
});

test('admin can create an article through the form', function () {
    $this->actingAs(admin());

    Livewire::test('pages::admin.articles.form')
        ->set('title', 'Brand new piece')
        ->set('topic', 'Coding')
        ->set('body', '<p>Hello <b>world</b></p>')
        ->set('sources', [['label' => 'Docs', 'url' => 'https://example.com']])
        ->call('save', 'published')
        ->assertHasNoErrors();

    $a = Article::where('slug', 'brand-new-piece')->first();
    expect($a)->not->toBeNull()
        ->and($a->status)->toBe('published')
        ->and($a->sources[0]['url'])->toBe('https://example.com')
        ->and($a->user_id)->not->toBeNull();
});

test('form rejects an empty body, a bad source address and an expiry before the publish time', function () {
    $this->actingAs(admin());

    Livewire::test('pages::admin.articles.form')
        ->set('title', 'x')->set('topic', 'Coding')->set('body', '<p> </p>')
        ->set('sources', [['label' => 'Bad', 'url' => 'javascript:alert(1)']])
        ->call('save')
        ->assertHasErrors(['body', 'sources.0.url']);

    Livewire::test('pages::admin.articles.form')
        ->set('title', 'y')->set('topic', 'Coding')->set('body', '<p>text</p>')
        ->set('publishAt', now()->addDays(2)->format('Y-m-d\TH:i'))
        ->set('expiresAt', now()->addDay()->format('Y-m-d\TH:i'))
        ->call('save')
        ->assertHasErrors('expiresAt');
});

test('slug must be unique', function () {
    $this->actingAs(admin());
    article(['slug' => 'taken']);

    Livewire::test('pages::admin.articles.form')
        ->set('title', 'Another')->set('slug', 'taken')->set('topic', 'Coding')->set('body', '<p>t</p>')
        ->call('save')->assertHasErrors('slug');
});

test('admin can edit, unpublish, trash and restore', function () {
    $this->actingAs(admin());
    $a = article(['title' => 'Editable']);

    Livewire::test('pages::admin.articles.form', ['article' => $a])
        ->set('title', 'Edited title')->call('save')->assertHasNoErrors();
    expect($a->fresh()->title)->toBe('Edited title');

    $list = Livewire::test('pages::admin.articles.index');
    $list->call('togglePublish', $a->id);
    expect($a->fresh()->status)->toBe('draft');

    $list->call('delete', $a->id);
    expect(Article::find($a->id))->toBeNull();

    $list->call('restore', $a->id);
    expect(Article::find($a->id))->not->toBeNull();
});

test('the public page shows live articles only', function () {
    article(['title' => 'Visible headline']);
    article(['title' => 'Hidden draft headline', 'status' => 'draft']);
    article(['title' => 'Expired headline', 'expires_at' => now()->subMinute()]);

    $this->get('/')->assertOk()->assertSee('Visible headline')->assertDontSee('Hidden draft headline')->assertDontSee('Expired headline');
});

test('the public page shows at most four articles and links to the rest', function () {
    expect(Article::PUBLIC_PER_PAGE)->toBe(4);

    foreach (range(1, 7) as $i) {
        article(['title' => "Headline number $i", 'publish_at' => now()->subHours(10 - $i)]);
    }

    // Newest first: 7 is the newest, so page one holds 7 down to 4 and page two holds 3, 2 and 1.
    $first = $this->get('/')->assertOk();
    foreach (range(4, 7) as $i) {
        $first->assertSee("Headline number $i");
    }
    $first->assertDontSee('Headline number 1<', false)->assertDontSee('Headline number 2<', false)->assertDontSee('Headline number 3<', false)
        ->assertSee('Older →', false)->assertSee('articles=2', false);

    $this->get('/?articles=2')->assertOk()
        ->assertSee('Headline number 1')->assertSee('Headline number 2')->assertSee('Headline number 3')->assertDontSee('Headline number 7');
});

test('no pagination appears with four or fewer articles', function () {
    foreach (range(1, 4) as $i) {
        article(['title' => "Only $i"]);
    }

    $this->get('/')->assertOk()->assertDontSee('Article pages');
});

test('the newest article comes first', function () {
    article(['title' => 'Oldest', 'publish_at' => now()->subDays(3)]);
    article(['title' => 'Newest', 'publish_at' => now()->subMinute()]);
    article(['title' => 'Middle', 'publish_at' => now()->subDay()]);

    expect(Article::live()->pluck('title')->all())->toBe(['Newest', 'Middle', 'Oldest']);

    $this->get('/')->assertOk()->assertSeeInOrder(['Newest', 'Middle', 'Oldest']);
});

test('an article without a go-live time is ranked by when it was created', function () {
    $old = article(['title' => 'Created long ago']);
    $old->forceFill(['created_at' => now()->subDays(5)])->save();
    article(['title' => 'Created just now']);

    expect(Article::live()->pluck('title')->all())->toBe(['Created just now', 'Created long ago']);
});

test('a new article takes the top slot and the fourth article is bumped to page two', function () {
    foreach (range(1, 4) as $i) {
        article(['title' => "Existing $i", 'publish_at' => now()->subDays(10 - $i)]);
    }
    // Page one is full: Existing 4 (newest) ... Existing 1 (oldest).
    $this->get('/')->assertSeeInOrder(['Existing 4', 'Existing 3', 'Existing 2', 'Existing 1'])->assertDontSee('Article pages');

    article(['title' => 'Brand new', 'publish_at' => now()]);

    $page1 = $this->get('/')->assertOk()->assertSeeInOrder(['Brand new', 'Existing 4', 'Existing 3', 'Existing 2']);
    $page1->assertDontSee('Existing 1<', false)->assertSee('articles=2', false);

    $this->get('/?articles=2')->assertOk()->assertSee('Existing 1')->assertDontSee('Brand new');
});

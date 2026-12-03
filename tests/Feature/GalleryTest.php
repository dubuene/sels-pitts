<?php

use App\Models\ImageNote;
use App\Models\User;
use App\Support\Gallery;
use Livewire\Livewire;

function adminUser(): User
{
    $u = User::factory()->create();
    $u->forceFill(['is_admin' => true])->save();

    return $u;
}

test('the home page sprinkles seven photo cards through the magazine', function () {
    // The pictures are only shown with articles around them, so make sure there is one.
    \App\Models\Article::create(['title' => 'A story', 'slug' => 'a-story', 'topic' => 'Coding', 'body' => '<p>Text</p>', 'status' => 'published']);

    $html = $this->get('/')->assertOk()->getContent();

    expect(substr_count($html, '<figure'))->toBe(Gallery::FEATURED);
});

test('featured pictures are stable for the day and not repeated in the carousels', function () {
    $a = Gallery::featuredFiles();
    $b = Gallery::featuredFiles();

    expect($a->all())->toBe($b->all())->and($a->unique()->count())->toBe(Gallery::FEATURED);

    \App\Models\Article::create(['title' => 'A story', 'slug' => 'a-story', 'topic' => 'Coding', 'body' => '<p>Text</p>', 'status' => 'published']);
    $html = $this->get('/')->getContent();

    // The carousel list is printed as JSON with escaped slashes; featured files must not be in it.
    preg_match('/const IMAGES = (\[.*?\]);/s', $html, $m);
    foreach ($a as $file) {
        expect($m[1])->not->toContain($file);
    }
});

test('a comment appears under its picture for everyone', function () {
    \App\Models\Article::create(['title' => 'A story', 'slug' => 'a-story', 'topic' => 'Coding', 'body' => '<p>Text</p>', 'status' => 'published']);
    $file = Gallery::featuredFiles()->first();
    ImageNote::create(['file' => $file, 'comment' => 'Made at midnight with too much coffee.']);

    $this->get('/')->assertSee('Made at midnight with too much coffee.')->assertDontSee('Add your comment here');
});

test('only admins see the add-a-comment prompt', function () {
    \App\Models\Article::create(['title' => 'A story', 'slug' => 'a-story', 'topic' => 'Coding', 'body' => '<p>Text</p>', 'status' => 'published']);

    $this->get('/')->assertDontSee('Add your comment here');

    $this->actingAs(User::factory()->create())->get('/')->assertDontSee('Add your comment here');

    $this->actingAs(adminUser())->get('/')->assertSee('Add your comment here');
});

test('a picture marked as not AI loses its label', function () {
    $file = Gallery::files()->first();

    expect(Gallery::item($file)['ai'])->toBeTrue();

    ImageNote::create(['file' => $file, 'ai' => false]);

    expect(Gallery::item($file)['ai'])->toBeFalse();
});

test('only admins can open the gallery page', function () {
    $this->get(route('admin.gallery'))->assertRedirect(route('login'));
    $this->actingAs(User::factory()->create())->get(route('admin.gallery'))->assertForbidden();
    $this->actingAs(adminUser())->get(route('admin.gallery'))->assertOk()->assertSee('Gallery');
});

test('an admin can write a comment and toggle the AI label', function () {
    $this->actingAs(adminUser());
    $file = Gallery::files()->first();

    $c = Livewire::test('pages::admin.gallery');
    $c->set('rows.0.comment', 'My note about this one')->set('rows.0.ai', false)->call('save', 0)->assertHasNoErrors();

    $note = ImageNote::where('file', $file)->first();
    expect($note->comment)->toBe('My note about this one')->and($note->ai)->toBeFalse();

    $c->set('rows.0.comment', '')->call('save', 0);
    expect($note->fresh()->comment)->toBeNull();
});

test('comments are limited to 400 characters', function () {
    $this->actingAs(adminUser());

    Livewire::test('pages::admin.gallery')
        ->set('rows.0.comment', str_repeat('x', 401))->call('save', 0)->assertHasErrors('rows.0.comment');

    expect(ImageNote::count())->toBe(0);
});

test('a comment is printed as text, never as markup', function () {
    \App\Models\Article::create(['title' => 'A story', 'slug' => 'a-story', 'topic' => 'Coding', 'body' => '<p>Text</p>', 'status' => 'published']);
    ImageNote::create(['file' => Gallery::featuredFiles()->first(), 'comment' => '<script>alert(1)</script>']);

    $this->get('/')->assertDontSee('<script>alert(1)</script>', false)->assertSee('&lt;script&gt;', false);
});

test('pictures marked as not AI are never featured in the spreads', function () {
    $first = Gallery::featuredFiles()->first();
    ImageNote::create(['file' => $first, 'ai' => false]);

    expect(Gallery::featuredFiles()->contains($first))->toBeFalse()
        ->and(Gallery::featuredFiles()->count())->toBe(Gallery::FEATURED);
});

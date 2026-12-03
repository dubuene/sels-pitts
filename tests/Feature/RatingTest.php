<?php

use App\Models\Rating;
use App\Models\User;

test('guests do not see the rating slider', function () {
    $this->get('/')->assertOk()->assertDontSee('class="rate"', false)->assertSee('Log in');
});

test('signed-in members see the rating slider and a Go button', function () {
    $this->actingAs(User::factory()->create());

    $this->get('/')->assertOk()->assertSee('class="rate"', false)->assertSee('>Go<', false);
});

test('guests cannot save ratings', function () {
    $this->postJson(route('ratings.store'), ['site' => 'leonardoai', 'score' => 8])->assertUnauthorized();
    expect(Rating::count())->toBe(0);
});

test('a member can rate and re-rate a site', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->postJson(route('ratings.store'), ['site' => 'leonardoai', 'score' => 8])
        ->assertOk()->assertJson(['avg' => 8, 'votes' => 1]);
    $this->postJson(route('ratings.store'), ['site' => 'leonardoai', 'score' => 3])
        ->assertOk()->assertJson(['avg' => 3, 'votes' => 1]);

    expect(Rating::where('user_id', $user->id)->count())->toBe(1);
});

test('ratings are validated', function () {
    $this->actingAs(User::factory()->create());

    $this->postJson(route('ratings.store'), ['site' => 'no-such-site', 'score' => 5])->assertUnprocessable();
    $this->postJson(route('ratings.store'), ['site' => 'leonardoai', 'score' => 11])->assertUnprocessable();
    $this->postJson(route('ratings.store'), ['site' => 'leonardoai', 'score' => 0])->assertUnprocessable();
});

test('members reset only their own ratings', function () {
    [$a, $b] = User::factory()->count(2)->create();
    Rating::create(['user_id' => $a->id, 'site_key' => 'midjourney', 'score' => 9]);
    Rating::create(['user_id' => $b->id, 'site_key' => 'midjourney', 'score' => 4]);

    $this->actingAs($a)->deleteJson(route('ratings.reset'))->assertOk();

    expect(Rating::pluck('user_id')->all())->toBe([$b->id]);
});

test('a members own rating is shown back to them', function () {
    $user = User::factory()->create();
    Rating::create(['user_id' => $user->id, 'site_key' => 'midjourney', 'score' => 2]);

    $this->actingAs($user)->get('/')->assertSee('data-mine="2"', false);
});

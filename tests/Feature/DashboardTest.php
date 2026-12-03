<?php

use App\Models\User;

test('guests are redirected to the login page', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
});

test('regular members cannot open the dashboard', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('dashboard'))->assertForbidden();
    $this->get(route('admin.articles'))->assertForbidden();
    $this->get(route('admin.articles.create'))->assertForbidden();
});

test('admins can open the dashboard', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();
    $this->actingAs($admin);

    $this->get(route('dashboard'))->assertOk()->assertSee('Write an article');
    $this->get(route('admin.articles'))->assertOk();
    $this->get(route('admin.articles.create'))->assertOk();
});

test('registration cannot create an admin', function () {
    $this->post(route('register.store'), [
        'name' => 'Sneaky',
        'email' => 'sneaky@example.com',
        'password' => 'a-long-password-123',
        'password_confirmation' => 'a-long-password-123',
        'is_admin' => 1,
    ]);

    expect(User::where('email', 'sneaky@example.com')->first()?->is_admin)->toBeFalse();
});

test('admin:create refuses a weak password outside local', function () {
    app()['env'] = 'production';

    $this->artisan('admin:create', ['login' => 'boss', '--password' => 'admin'])->assertFailed();
    expect(User::where('email', 'boss')->exists())->toBeFalse();
});

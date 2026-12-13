<?php

use function Pest\Laravel\get;

test('can see welcome page', function () {
    get('/')->assertOk();
});

test('can see log in text on welcome page', function () {
    get('/')->assertSeeText('Log in');
});

test('redirects authenticated user from root to dashboard', function () {
    authenticate()->get('/')->assertRedirect(route('dashboard'));
});

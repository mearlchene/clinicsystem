<?php

use Tests\TestCase;

uses(TestCase::class);

test('the application redirects guests from the root path to login', function () {
    /** @var \Tests\TestCase $this */
    $response = $this->get('/');

    $response->assertRedirect('/login');
});

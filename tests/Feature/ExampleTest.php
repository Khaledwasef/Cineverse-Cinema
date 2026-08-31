<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('the home page renders the cinema landing view', function () {
    $this->seed();

    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('CINEVERSE');
});
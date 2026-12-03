<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the registration page renders for guests', function () {
    $response = $this->get(route('register'));

    $response
        ->assertOk()
        ->assertViewIs('auth.register')
        ->assertSee('Create an Applicant Account');
});

test('guests can register and reach their dashboard', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'New Applicant',
        'email' => 'applicant@example.com',
        'password' => 'Applicant123!',
        'password_confirmation' => 'Applicant123!',
        'terms' => '1',
    ]);

    $response->assertRedirect(route('applicant.dashboard'));
    $this->assertDatabaseHas('users', [
        'name' => 'New Applicant',
        'email' => 'applicant@example.com',
        'role' => 'applicant',
    ]);
    $this->assertAuthenticated();

    $this->get(route('applicant.dashboard'))
        ->assertOk()
        ->assertViewIs('applicant.dashboard')
        ->assertSee('Hello, New Applicant!');
});

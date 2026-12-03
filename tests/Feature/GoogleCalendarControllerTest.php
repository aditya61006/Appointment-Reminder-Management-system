<?php

use App\Models\Admin;
use App\Models\GoogleToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(new Admin(), 'admin');
});

it('shows the Google error when the token exchange fails', function () {
    Http::fake([
        'oauth2.googleapis.com/token' => Http::response([
            'error' => 'invalid_grant',
            'error_description' => 'Authorization code expired.',
        ], 400),
    ]);

    $response = $this->get(route('google.calendar.callback', ['code' => 'expired-code']));

    $response->assertRedirect(route('admin.dashboard'))
        ->assertSessionHas('error', 'Unable to connect Google Calendar: Authorization code expired.');
    expect(GoogleToken::count())->toBe(0);
});

it('stores tokens when Google returns a valid token response', function () {
    Http::fake([
        'oauth2.googleapis.com/token' => Http::response([
            'access_token' => 'access-token',
            'expires_in' => 3600,
        ]),
    ]);

    $response = $this->get(route('google.calendar.callback', ['code' => 'valid-code']));

    $response->assertRedirect(route('admin.dashboard'))
        ->assertSessionHas('success', 'Google Calendar connected successfully.');
    expect(GoogleToken::first())
        ->access_token->toBe('access-token')
        ->refresh_token->toBeNull();
});

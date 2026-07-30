<?php

use App\Services\GoogleSheetsService;
use Google\Client;

function callClient(GoogleSheetsService $service): Client
{
    $reflection = new ReflectionMethod($service, 'client');
    $reflection->setAccessible(true);

    return $reflection->invoke($service);
}

test('client builds from base64-encoded JSON credentials when GOOGLE_SHEETS_CREDENTIALS_JSON is set', function () {
    $credentials = [
        'type' => 'service_account',
        'project_id' => 'test-project',
        'private_key_id' => 'key-id',
        'private_key' => "-----BEGIN PRIVATE KEY-----\nfake\n-----END PRIVATE KEY-----\n",
        'client_email' => 'bot@test-project.iam.gserviceaccount.com',
        'client_id' => '12345',
        'auth_uri' => 'https://accounts.google.com/o/oauth2/auth',
        'token_uri' => 'https://oauth2.googleapis.com/token',
    ];

    config(['services.google.sheets_credentials_json' => base64_encode(json_encode($credentials))]);
    config(['services.google.sheets_credentials_path' => null]);

    $client = callClient(new GoogleSheetsService);

    expect($client)->toBeInstanceOf(Client::class);
});

test('client falls back to the file path when GOOGLE_SHEETS_CREDENTIALS_JSON is not set', function () {
    config(['services.google.sheets_credentials_json' => null]);
    config(['services.google.sheets_credentials_path' => null]);

    expect(fn () => callClient(new GoogleSheetsService))
        ->toThrow(RuntimeException::class, 'Google service account credentials file not found');
});

test('client throws when GOOGLE_SHEETS_CREDENTIALS_JSON is not valid base64-encoded JSON', function () {
    config(['services.google.sheets_credentials_json' => 'not-valid-base64-json!!!']);

    expect(fn () => callClient(new GoogleSheetsService))
        ->toThrow(RuntimeException::class, 'GOOGLE_SHEETS_CREDENTIALS_JSON is not valid base64-encoded JSON');
});

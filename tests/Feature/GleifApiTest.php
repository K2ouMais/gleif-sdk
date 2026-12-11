<?php

use K2ouMais\Gleif\Facades\Gleif;
use K2ouMais\Gleif\GleifApi;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl1Information\LeiRecordById;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

it('uses the configured base url', function () {
    expect((new GleifApi)->resolveBaseUrl())->toBe('https://api.gleif.org/api');
});

it('trims trailing slashes from the configured base url', function () {
    config()->set('gleif-sdk.gleif-api.url', 'https://example.test/api/');

    expect((new GleifApi)->resolveBaseUrl())->toBe('https://example.test/api');
});

it('allows overriding the base url explicitly', function () {
    config()->set('gleif-sdk.gleif-api.url', 'https://example.test/api');

    expect((new GleifApi('https://override.test/api/'))->resolveBaseUrl())->toBe('https://override.test/api');
});

it('sends the json api accept header and a user agent', function () {
    expect((new GleifApi)->headers()->all())->toMatchArray([
        'Accept' => 'application/vnd.api+json',
        'User-Agent' => 'k2oumais/gleif-sdk',
    ]);
});

it('uses the configured timeout and retry values', function () {
    $connector = new GleifApi;

    expect($connector->getConnectTimeout())->toBe(10.0)
        ->and($connector->getRequestTimeout())->toBe(30.0)
        ->and($connector->tries)->toBe(1);
});

it('allows overriding the timeout and retry values', function () {
    $connector = new GleifApi(connectTimeout: 3, requestTimeout: 12, tries: 5);

    expect($connector->getConnectTimeout())->toBe(3.0)
        ->and($connector->getRequestTimeout())->toBe(12.0)
        ->and($connector->tries)->toBe(5);
});

it('reads timeout and retry values from the config', function () {
    config()->set('gleif-sdk.gleif-api.connect_timeout', 4);
    config()->set('gleif-sdk.gleif-api.request_timeout', 15);
    config()->set('gleif-sdk.gleif-api.tries', 3);

    $connector = new GleifApi;

    expect($connector->getConnectTimeout())->toBe(4.0)
        ->and($connector->getRequestTimeout())->toBe(15.0)
        ->and($connector->tries)->toBe(3);
});

it('is registered as a singleton in the container', function () {
    $first = $this->app->make(GleifApi::class);
    $second = $this->app->make(GleifApi::class);

    expect($first)->toBeInstanceOf(GleifApi::class)
        ->and($second)->toBe($first);
});

it('is available through the facade', function () {
    expect(Gleif::getFacadeRoot())->toBeInstanceOf(GleifApi::class);
});

it('sends requests through the facade', function () {
    $mockClient = new MockClient([
        LeiRecordById::class => MockResponse::make(['data' => ['id' => '5299000J2N45DDNE4Y28']], 200),
    ]);

    Gleif::withMockClient($mockClient);

    $response = Gleif::send(new LeiRecordById('5299000J2N45DDNE4Y28'));

    expect($response->status())->toBe(200)
        ->and($response->json('data.id'))->toBe('5299000J2N45DDNE4Y28');
});

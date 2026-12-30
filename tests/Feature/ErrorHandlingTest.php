<?php

use K2ouMais\Gleif\GleifApi;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl1Information\LeiRecordById;
use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

it('returns a failed response for a 404 without retrying when tries is one', function () {
    $connector = new GleifApi(tries: 1, retryInterval: 0);
    $mockClient = new MockClient([
        LeiRecordById::class => MockResponse::make(['errors' => []], 404),
    ]);

    $connector->withMockClient($mockClient);
    $response = $connector->send(new LeiRecordById('5299000J2N45DDNE4Y28'));

    expect($response->status())->toBe(404)
        ->and($response->failed())->toBeTrue();

    expect(fn () => $response->throw())->toThrow(RequestException::class);
});

it('does not retry a 404 when retries are enabled', function () {
    $connector = new GleifApi(tries: 3, retryInterval: 0);
    $mockClient = new MockClient([
        LeiRecordById::class => MockResponse::make(['errors' => []], 404),
    ]);

    $connector->withMockClient($mockClient);

    expect(fn () => $connector->send(new LeiRecordById('5299000J2N45DDNE4Y28')))
        ->toThrow(RequestException::class);

    $mockClient->assertSentCount(1);
});

it('does not retry a 401 when retries are enabled', function () {
    $connector = new GleifApi(tries: 3, retryInterval: 0);
    $mockClient = new MockClient([
        LeiRecordById::class => MockResponse::make(['errors' => []], 401),
    ]);

    $connector->withMockClient($mockClient);

    expect(fn () => $connector->send(new LeiRecordById('5299000J2N45DDNE4Y28')))
        ->toThrow(RequestException::class);

    $mockClient->assertSentCount(1);
});

it('does not retry a 403 when retries are enabled', function () {
    $connector = new GleifApi(tries: 3, retryInterval: 0);
    $mockClient = new MockClient([
        LeiRecordById::class => MockResponse::make(['errors' => []], 403),
    ]);

    $connector->withMockClient($mockClient);

    expect(fn () => $connector->send(new LeiRecordById('5299000J2N45DDNE4Y28')))
        ->toThrow(RequestException::class);

    $mockClient->assertSentCount(1);
});

it('retries a failed request and returns the successful response', function () {
    $connector = new GleifApi(tries: 2, retryInterval: 0);
    $mockClient = new MockClient([
        MockResponse::make([], 500),
        MockResponse::make(['data' => []], 200),
    ]);

    $connector->withMockClient($mockClient);
    $response = $connector->send(new LeiRecordById('5299000J2N45DDNE4Y28'));

    expect($response->status())->toBe(200)
        ->and($response->successful())->toBeTrue();

    $mockClient->assertSentCount(2);
});

it('retries a request timeout response', function () {
    $connector = new GleifApi(tries: 2, retryInterval: 0);
    $mockClient = new MockClient([
        MockResponse::make([], 408),
        MockResponse::make(['data' => []], 200),
    ]);

    $connector->withMockClient($mockClient);
    $response = $connector->send(new LeiRecordById('5299000J2N45DDNE4Y28'));

    expect($response->status())->toBe(200);
    $mockClient->assertSentCount(2);
});

it('retries rate limited requests', function () {
    $connector = new GleifApi(tries: 2, retryInterval: 0);
    $mockClient = new MockClient([
        MockResponse::make([], 429, ['Retry-After' => '0']),
        MockResponse::make(['data' => []], 200),
    ]);

    $connector->withMockClient($mockClient);
    $response = $connector->send(new LeiRecordById('5299000J2N45DDNE4Y28'));

    expect($response->status())->toBe(200);
    $mockClient->assertSentCount(2);
});

it('throws after exhausting all retries', function () {
    $connector = new GleifApi(tries: 2, retryInterval: 0);
    $mockClient = new MockClient([
        MockResponse::make([], 500),
        MockResponse::make([], 500),
    ]);

    $connector->withMockClient($mockClient);

    expect(fn () => $connector->send(new LeiRecordById('5299000J2N45DDNE4Y28')))
        ->toThrow(RequestException::class);

    $mockClient->assertSentCount(2);
});

it('returns the last failed response when throw on max tries is disabled', function () {
    $connector = new GleifApi(tries: 2, retryInterval: 0, throwOnMaxTries: false);
    $mockClient = new MockClient([
        MockResponse::make([], 500),
        MockResponse::make([], 500),
    ]);

    $connector->withMockClient($mockClient);
    $response = $connector->send(new LeiRecordById('5299000J2N45DDNE4Y28'));

    expect($response->status())->toBe(500)
        ->and($response->failed())->toBeTrue();

    $mockClient->assertSentCount(2);
});

it('returns a non retried failed response when throw on max tries is disabled', function () {
    $connector = new GleifApi(tries: 3, retryInterval: 0, throwOnMaxTries: false);
    $mockClient = new MockClient([
        LeiRecordById::class => MockResponse::make(['errors' => []], 404),
    ]);

    $connector->withMockClient($mockClient);
    $response = $connector->send(new LeiRecordById('5299000J2N45DDNE4Y28'));

    expect($response->status())->toBe(404)
        ->and($response->failed())->toBeTrue();

    $mockClient->assertSentCount(1);
});

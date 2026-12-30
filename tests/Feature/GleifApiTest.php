<?php

use Illuminate\Container\Container;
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

it('rejects an empty base url', function () {
    expect(fn () => (new GleifApi(''))->resolveBaseUrl())
        ->toThrow(InvalidArgumentException::class, 'The GLEIF API base URL must not be empty.');
});

it('rejects a non string base url config value', function () {
    config()->set('gleif-sdk.gleif-api.url', ['https://example.test']);

    expect(fn () => (new GleifApi)->resolveBaseUrl())
        ->toThrow(InvalidArgumentException::class, 'The GLEIF API base URL must be a string.');
});

it('sends the json api accept header and a versioned user agent', function () {
    $headers = (new GleifApi)->headers()->all();

    expect($headers['Accept'])->toBe('application/vnd.api+json')
        ->and($headers['User-Agent'])->toStartWith('k2oumais/gleif-sdk');
});

it('uses the configured timeout and retry values', function () {
    $connector = new GleifApi;

    expect($connector->getConnectTimeout())->toBe(10.0)
        ->and($connector->getRequestTimeout())->toBe(30.0)
        ->and($connector->tries)->toBe(1)
        ->and($connector->retryInterval)->toBe(100)
        ->and($connector->useExponentialBackoff)->toBeTrue()
        ->and($connector->throwOnMaxTries)->toBeTrue();
});

it('allows overriding the timeout and retry values', function () {
    $connector = new GleifApi(
        connectTimeout: 3,
        requestTimeout: 12,
        tries: 5,
        retryInterval: 250,
        useExponentialBackoff: false,
        throwOnMaxTries: false,
    );

    expect($connector->getConnectTimeout())->toBe(3.0)
        ->and($connector->getRequestTimeout())->toBe(12.0)
        ->and($connector->tries)->toBe(5)
        ->and($connector->retryInterval)->toBe(250)
        ->and($connector->useExponentialBackoff)->toBeFalse()
        ->and($connector->throwOnMaxTries)->toBeFalse();
});

it('reads timeout and retry values from the config', function () {
    config()->set('gleif-sdk.gleif-api.connect_timeout', 4);
    config()->set('gleif-sdk.gleif-api.request_timeout', 15);
    config()->set('gleif-sdk.gleif-api.tries', 3);
    config()->set('gleif-sdk.gleif-api.retry_interval', 50);
    config()->set('gleif-sdk.gleif-api.use_exponential_backoff', false);
    config()->set('gleif-sdk.gleif-api.throw_on_max_tries', false);

    $connector = new GleifApi;

    expect($connector->getConnectTimeout())->toBe(4.0)
        ->and($connector->getRequestTimeout())->toBe(15.0)
        ->and($connector->tries)->toBe(3)
        ->and($connector->retryInterval)->toBe(50)
        ->and($connector->useExponentialBackoff)->toBeFalse()
        ->and($connector->throwOnMaxTries)->toBeFalse();
});

it('accepts numeric string and boolean string config values', function () {
    config()->set('gleif-sdk.gleif-api.connect_timeout', '5');
    config()->set('gleif-sdk.gleif-api.request_timeout', '20');
    config()->set('gleif-sdk.gleif-api.tries', '2');
    config()->set('gleif-sdk.gleif-api.retry_interval', '0');
    config()->set('gleif-sdk.gleif-api.use_exponential_backoff', 'false');
    config()->set('gleif-sdk.gleif-api.throw_on_max_tries', '0');

    $connector = new GleifApi;

    expect($connector->getConnectTimeout())->toBe(5.0)
        ->and($connector->getRequestTimeout())->toBe(20.0)
        ->and($connector->tries)->toBe(2)
        ->and($connector->retryInterval)->toBe(0)
        ->and($connector->useExponentialBackoff)->toBeFalse()
        ->and($connector->throwOnMaxTries)->toBeFalse();
});

it('rejects invalid timeout and retry values', function (array $arguments, string $message) {
    expect(fn () => new GleifApi(...$arguments))->toThrow(InvalidArgumentException::class, $message);
})->with([
    'zero connect timeout' => [['connectTimeout' => 0], 'The connect timeout value must be at least 1.'],
    'negative connect timeout' => [['connectTimeout' => -1], 'The connect timeout value must be at least 1.'],
    'zero request timeout' => [['requestTimeout' => 0], 'The request timeout value must be at least 1.'],
    'negative request timeout' => [['requestTimeout' => -1], 'The request timeout value must be at least 1.'],
    'zero tries' => [['tries' => 0], 'The tries value must be at least 1.'],
    'negative tries' => [['tries' => -1], 'The tries value must be at least 1.'],
    'negative retry interval' => [['retryInterval' => -1], 'The retry interval value must be at least 0.'],
]);

it('rejects invalid config values', function (string $key, mixed $value, string $message) {
    config()->set($key, $value);

    expect(fn () => new GleifApi)->toThrow(InvalidArgumentException::class, $message);
})->with([
    'non numeric timeout' => ['gleif-sdk.gleif-api.connect_timeout', 'abc', 'The connect timeout value must be an integer.'],
    'non integer tries' => ['gleif-sdk.gleif-api.tries', 1.5, 'The tries value must be an integer.'],
    'invalid boolean' => ['gleif-sdk.gleif-api.use_exponential_backoff', 'maybe', 'The use exponential backoff value must be a boolean.'],
    'null timeout' => ['gleif-sdk.gleif-api.request_timeout', null, 'The request timeout value must be an integer.'],
]);

it('falls back to defaults when no config repository is bound', function () {
    $container = Container::getInstance();
    Container::setInstance(null);

    try {
        $connector = new GleifApi;

        expect($connector->resolveBaseUrl())->toBe('https://api.gleif.org/api')
            ->and($connector->tries)->toBe(1)
            ->and($connector->retryInterval)->toBe(100);
    } finally {
        Container::setInstance($container);
    }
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

<?php

use K2ouMais\Gleif\GleifServiceProvider;

it('loads the default configuration', function () {
    expect(config('gleif-sdk.gleif-api'))->toEqual([
        'url' => 'https://api.gleif.org/api',
        'connect_timeout' => 10,
        'request_timeout' => 30,
        'tries' => 1,
    ]);
});

it('registers a publishable config file', function () {
    $paths = GleifServiceProvider::pathsToPublish(
        GleifServiceProvider::class,
        'gleif-sdk-config',
    );

    expect($paths)->toHaveCount(1)
        ->and(array_key_first($paths))->toEndWith('config/gleif-sdk.php');
});

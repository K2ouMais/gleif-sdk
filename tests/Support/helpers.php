<?php

declare(strict_types=1);

use K2ouMais\Gleif\GleifApi;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Http\Request;
use Saloon\Http\Response;

function sendRequestWithMock(Request $request, ?GleifApi $connector = null): PendingRequest
{
    $connector ??= new GleifApi('https://api.gleif.org/api');

    $mockClient = new MockClient([
        $request::class => MockResponse::make([], 200),
    ]);

    $connector->withMockClient($mockClient);
    $connector->send($request);

    $pendingRequest = $mockClient->getLastPendingRequest();

    if (! $pendingRequest instanceof PendingRequest) {
        throw new RuntimeException('The request was not recorded by the mock client.');
    }

    return $pendingRequest;
}

function sendRequestWithFixture(Request $request, string $fixture, ?GleifApi $connector = null): Response
{
    $connector ??= new GleifApi;

    $connector->withMockClient(new MockClient([
        $request::class => MockResponse::fixture($fixture),
    ]));

    return $connector->send($request);
}

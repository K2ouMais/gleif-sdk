<?php

use K2ouMais\Gleif\GleifApi;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl1Information\AllLeiRecords;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl1Information\LeiRecordById;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

it('returns a recorded lei record', function () {
    $connector = new GleifApi;
    $connector->withMockClient(new MockClient([
        LeiRecordById::class => MockResponse::fixture('lei-records/by-id'),
    ]));

    $response = $connector->send(new LeiRecordById('5299000J2N45DDNE4Y28'));

    expect($response->status())->toBe(200)
        ->and($response->json('data.id'))->toBe('5299000J2N45DDNE4Y28')
        ->and($response->json('data.type'))->toBe('lei-records');
});

it('returns a recorded paginated lei record list', function () {
    $connector = new GleifApi;
    $connector->withMockClient(new MockClient([
        AllLeiRecords::class => MockResponse::fixture('lei-records/all'),
    ]));

    $response = $connector->send(new AllLeiRecords(pageSize: 1, pageNumber: 1));

    expect($response->status())->toBe(200)
        ->and($response->json('meta.pagination.currentPage'))->toBe(1)
        ->and($response->json('meta.pagination.perPage'))->toBe(1)
        ->and($response->json('data'))->toHaveCount(1);
});

<?php

use K2ouMais\Gleif\GleifApi;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl1Information\AllLeiRecords;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl1Information\LeiRecordById;
use K2ouMais\Gleif\Responses\GleifResponse;
use K2ouMais\Gleif\Responses\JsonApiError;
use K2ouMais\Gleif\Responses\Pagination;
use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\Response;

it('wraps a saloon response with json api helpers', function () {
    $connector = new GleifApi;
    $connector->withMockClient(new MockClient([
        LeiRecordById::class => MockResponse::fixture('lei-records/by-id'),
    ]));

    $response = $connector->sendAsGleifResponse(new LeiRecordById('5299000J2N45DDNE4Y28'));

    expect($response)->toBeInstanceOf(GleifResponse::class)
        ->and($response->status())->toBe(200)
        ->and($response->successful())->toBeTrue()
        ->and($response->failed())->toBeFalse()
        ->and($response->data()['id'])->toBe('5299000J2N45DDNE4Y28')
        ->and($response->meta())->toHaveKey('goldenCopy')
        ->and($response->links())->toBeArray()
        ->and($response->pagination())->toBeNull()
        ->and($response->errors())->toBeEmpty()
        ->and($response->hasErrors())->toBeFalse()
        ->and($response->json('data.id'))->toBe('5299000J2N45DDNE4Y28')
        ->and($response->body())->toBeJson()
        ->and($response->raw())->toBeInstanceOf(Response::class);
});

it('exposes pagination metadata', function () {
    $connector = new GleifApi;
    $connector->withMockClient(new MockClient([
        AllLeiRecords::class => MockResponse::fixture('lei-records/all'),
    ]));

    $response = $connector->sendAsGleifResponse(new AllLeiRecords(pageSize: 1));
    $pagination = $response->pagination();

    expect($pagination)->toBeInstanceOf(Pagination::class)
        ->and($pagination->currentPage)->toBe(1)
        ->and($pagination->perPage)->toBe(1)
        ->and($pagination->from)->toBe(1)
        ->and($pagination->to)->toBe(1)
        ->and($pagination->total)->toBeGreaterThan(0)
        ->and($pagination->lastPage)->toBeGreaterThan(1)
        ->and($pagination->hasMorePages())->toBeTrue()
        ->and($pagination->nextPage())->toBe(2);
});

it('exposes json api errors', function () {
    $connector = new GleifApi(tries: 1);
    $connector->withMockClient(new MockClient([
        LeiRecordById::class => MockResponse::fixture('errors/not-found'),
    ]));

    $response = $connector->sendAsGleifResponse(new LeiRecordById('00000000000000000000'));

    expect($response->failed())->toBeTrue()
        ->and($response->hasErrors())->toBeTrue()
        ->and($response->errors())->toHaveCount(1)
        ->and($response->errors()[0])->toBeInstanceOf(JsonApiError::class)
        ->and($response->errors()[0]->status)->toBe('404')
        ->and($response->errors()[0]->title)->toBe('Not Found')
        ->and($response->errors()[0]->detail)->toContain('does not exist');

    expect(fn () => $response->throw())->toThrow(RequestException::class);
});

it('paginates through pages using pagination metadata', function () {
    $connector = new GleifApi;
    $mockClient = new MockClient([
        MockResponse::make([
            'meta' => ['pagination' => ['currentPage' => 1, 'perPage' => 1, 'from' => 1, 'to' => 1, 'total' => 2, 'lastPage' => 2]],
            'data' => [['id' => 'one']],
        ], 200),
        MockResponse::make([
            'meta' => ['pagination' => ['currentPage' => 2, 'perPage' => 1, 'from' => 2, 'to' => 2, 'total' => 2, 'lastPage' => 2]],
            'data' => [['id' => 'two']],
        ], 200),
    ]);

    $connector->withMockClient($mockClient);
    $pages = iterator_to_array($connector->paginate(new AllLeiRecords(pageSize: 1, pageNumber: 1)));

    expect(array_keys($pages))->toBe([1, 2])
        ->and($pages[1]->data()[0]['id'])->toBe('one')
        ->and($pages[2]->data()[0]['id'])->toBe('two');

    $mockClient->assertSentCount(2);
});

it('respects the maximum number of pages', function () {
    $connector = new GleifApi;
    $mockClient = new MockClient([
        MockResponse::make([
            'meta' => ['pagination' => ['currentPage' => 1, 'perPage' => 1, 'from' => 1, 'to' => 1, 'total' => 3, 'lastPage' => 3]],
            'data' => [['id' => 'one']],
        ], 200),
    ]);

    $connector->withMockClient($mockClient);
    $pages = iterator_to_array($connector->paginate(new AllLeiRecords(pageSize: 1), maxPages: 1));

    expect($pages)->toHaveCount(1);
    $mockClient->assertSentCount(1);
});

it('rejects an invalid maximum page count', function () {
    $connector = new GleifApi;

    expect(fn () => iterator_to_array($connector->paginate(new AllLeiRecords, maxPages: 0)))
        ->toThrow(InvalidArgumentException::class, 'The maximum number of pages must be at least 1.');
});

it('does not paginate beyond the gleif result limit', function () {
    $connector = new GleifApi;
    $mockClient = new MockClient([
        MockResponse::make([
            'meta' => ['pagination' => ['currentPage' => 50, 'perPage' => 200, 'from' => 9801, 'to' => 10000, 'total' => 20000, 'lastPage' => 100]],
            'data' => [],
        ], 200),
    ]);

    $connector->withMockClient($mockClient);
    $pages = iterator_to_array($connector->paginate(new AllLeiRecords(pageSize: 200, pageNumber: 50)));

    expect($pages)->toHaveCount(1);
    $mockClient->assertSentCount(1);
});

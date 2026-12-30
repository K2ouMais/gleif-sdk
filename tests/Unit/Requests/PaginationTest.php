<?php

use K2ouMais\Gleif\Requests\Countries\AllCountryCodes;
use K2ouMais\Gleif\Requests\EntityLegalForms\AllEntityLegalForms;
use K2ouMais\Gleif\Requests\Jurisdictions\AllJurisdictions;
use K2ouMais\Gleif\Requests\LeiIssuers\AllLeiIssuers;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl1Information\AllLeiRecords;
use K2ouMais\Gleif\Requests\Regions\AllRegions;
use K2ouMais\Gleif\Requests\RegistrationAuthorities\AllRegistrationAuthorities;

dataset('paginated requests', [
    'lei records' => [AllLeiRecords::class],
    'country codes' => [AllCountryCodes::class],
    'entity legal forms' => [AllEntityLegalForms::class],
    'jurisdictions' => [AllJurisdictions::class],
    'lei issuers' => [AllLeiIssuers::class],
    'regions' => [AllRegions::class],
    'registration authorities' => [AllRegistrationAuthorities::class],
]);

it('uses the default pagination parameters', function (string $requestClass) {
    $pendingRequest = sendRequestWithMock(new $requestClass);

    expect($pendingRequest->getRequest()->query()->all())->toEqual([
        'page[size]' => 100,
        'page[number]' => 1,
    ]);
})->with('paginated requests');

it('accepts custom pagination parameters', function (string $requestClass) {
    $pendingRequest = sendRequestWithMock(new $requestClass(pageSize: 1, pageNumber: 2));

    expect($pendingRequest->getRequest()->query()->all())->toEqual([
        'page[size]' => 1,
        'page[number]' => 2,
    ]);
})->with('paginated requests');

it('rejects an invalid page size', function (string $requestClass) {
    expect(fn () => new $requestClass(pageSize: 0))
        ->toThrow(InvalidArgumentException::class, 'The page size must be between 1 and 200.');

    expect(fn () => new $requestClass(pageSize: 201))
        ->toThrow(InvalidArgumentException::class, 'The page size must be between 1 and 200.');
})->with('paginated requests');

it('rejects an invalid page number', function (string $requestClass) {
    expect(fn () => new $requestClass(pageNumber: 0))
        ->toThrow(InvalidArgumentException::class, 'The page number must be at least 1.');
})->with('paginated requests');

it('rejects pagination beyond the GLEIF result limit', function (string $requestClass) {
    expect(fn () => new $requestClass(pageSize: 200, pageNumber: 50))->not->toThrow(InvalidArgumentException::class);

    expect(fn () => new $requestClass(pageSize: 200, pageNumber: 51))
        ->toThrow(InvalidArgumentException::class, 'The GLEIF API supports at most 10,000 results through pagination.');
})->with('paginated requests');

it('supports filters, sorting, includes and sparse fieldsets', function () {
    $pendingRequest = sendRequestWithMock(new AllLeiRecords(
        pageSize: 50,
        pageNumber: 2,
        filters: [
            'entity.status' => 'ACTIVE',
            'entity.legalName' => 'Apple',
            'lei' => ['A', 'B'],
            'active' => true,
        ],
        sort: '-registration.lastUpdateDate',
        include: ['entity', 'registration'],
        fields: ['lei-records' => ['lei', 'entity.legalName']],
    ));

    expect($pendingRequest->getRequest()->query()->all())->toEqual([
        'page[size]' => 50,
        'page[number]' => 2,
        'filter[entity.status]' => 'ACTIVE',
        'filter[entity.legalName]' => 'Apple',
        'filter[lei]' => 'A,B',
        'filter[active]' => 'true',
        'sort' => '-registration.lastUpdateDate',
        'include' => 'entity,registration',
        'fields[lei-records]' => 'lei,entity.legalName',
    ]);
});

it('normalizes string includes and fields', function () {
    $pendingRequest = sendRequestWithMock(new AllLeiRecords(
        include: 'entity, registration',
        fields: ['lei-records' => 'lei, entity.legalName'],
    ));

    expect($pendingRequest->getRequest()->query()->all())->toEqual([
        'page[size]' => 100,
        'page[number]' => 1,
        'include' => 'entity,registration',
        'fields[lei-records]' => 'lei,entity.legalName',
    ]);
});

it('rejects invalid filter, sort, include and field values', function (Closure $factory, string $message) {
    expect($factory)->toThrow(InvalidArgumentException::class, $message);
})->with([
    'empty filter key' => [fn () => new AllLeiRecords(filters: ['' => 'value']), 'Filter keys must be non-empty strings.'],
    'non scalar filter value' => [fn () => new AllLeiRecords(filters: ['entity' => new stdClass]), 'Filter [entity] values must be scalar or an array of scalars.'],
    'non scalar filter array item' => [fn () => new AllLeiRecords(filters: ['entity' => [new stdClass]]), 'Filter [entity] values must be scalar.'],
    'empty sort' => [fn () => new AllLeiRecords(sort: '   '), 'The sort value must not be empty.'],
    'non string include item' => [fn () => new AllLeiRecords(include: [123]), 'Include values must be strings.'],
    'non string field item' => [fn () => new AllLeiRecords(fields: ['lei-records' => [123]]), 'Fields for [lei-records] must be strings.'],
    'invalid field value' => [fn () => new AllLeiRecords(fields: ['lei-records' => 123]), 'Fields for [lei-records] must be a string or an array of strings.'],
]);

it('creates a copy with another page number', function () {
    $request = new AllLeiRecords(pageSize: 10, pageNumber: 1);
    $pageTwo = $request->withPageNumber(2);

    expect($request->pageNumber())->toBe(1)
        ->and($request->pageSize())->toBe(10)
        ->and($pageTwo->pageNumber())->toBe(2)
        ->and($pageTwo->pageSize())->toBe(10)
        ->and($pageTwo)->not->toBe($request);
});

it('validates the page number when cloning', function () {
    $request = new AllLeiRecords(pageSize: 200, pageNumber: 50);

    expect(fn () => $request->withPageNumber(0))
        ->toThrow(InvalidArgumentException::class, 'The page number must be at least 1.');

    expect(fn () => $request->withPageNumber(51))
        ->toThrow(InvalidArgumentException::class, 'The GLEIF API supports at most 10,000 results through pagination.');
});

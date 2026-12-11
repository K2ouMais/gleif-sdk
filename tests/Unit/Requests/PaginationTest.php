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

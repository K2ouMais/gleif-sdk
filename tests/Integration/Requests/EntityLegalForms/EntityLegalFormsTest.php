<?php

use K2ouMais\Gleif\GleifApi;
use K2ouMais\Gleif\Requests\EntityLegalForms\AllEntityLegalForms;
use K2ouMais\Gleif\Requests\EntityLegalForms\EntityLegalFormById;
use Symfony\Component\HttpFoundation\Response;

beforeEach(function () {
    $this->connector = new GleifApi(tries: 2);
});

it('can request all entity legal forms', function () {
    $request = $this->connector->send(new AllEntityLegalForms);

    expect($request->status())
        ->toBe(Response::HTTP_OK)
        ->and($request->body())
        ->toBeJson();
});

it('can request all entity legal forms with pageSize and pageNumber', function () {
    $request = $this->connector->send(new AllEntityLegalForms($pageSize = 1, $pageNumber = 2));

    expect($request->status())
        ->toBe(Response::HTTP_OK)
        ->and($request->json('meta.pagination.currentPage'))
        ->toBe($pageNumber)
        ->and($request->json('meta.pagination.perPage'))
        ->toBe($pageSize)
        ->and($request->body())
        ->toBeJson();
});

it('can request an entity legal form by id', function () {
    $request = $this->connector->send(new EntityLegalFormById('106J'));

    expect($request->status())
        ->toBe(Response::HTTP_OK)
        ->and($request->body())
        ->toBeJson();
});

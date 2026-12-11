<?php

use K2ouMais\Gleif\GleifApi;
use K2ouMais\Gleif\Requests\AutoCompletions\AutoCompletions;
use Symfony\Component\HttpFoundation\Response;

beforeEach(function () {
    $this->connector = new GleifApi(tries: 2);
});

it('can request auto completions', function () {
    $request = $this->connector->send(new AutoCompletions('Apple', 'fulltext'));

    expect($request->status())
        ->toBe(Response::HTTP_OK)
        ->and($request->body())
        ->toBeJson();
});

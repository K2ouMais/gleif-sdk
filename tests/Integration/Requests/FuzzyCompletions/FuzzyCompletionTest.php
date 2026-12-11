<?php

use K2ouMais\Gleif\GleifApi;
use K2ouMais\Gleif\Requests\FuzzyCompletions\FuzzyCompletions;
use Symfony\Component\HttpFoundation\Response;

beforeEach(function () {
    $this->connector = new GleifApi(tries: 2);
});

it('can request fuzzy completions', function () {
    $request = $this->connector->send(new FuzzyCompletions('Apple', 'fulltext'));

    expect($request->status())
        ->toBe(Response::HTTP_OK)
        ->and($request->body())
        ->toBeJson();
});

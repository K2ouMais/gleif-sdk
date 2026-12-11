<?php

use K2ouMais\Gleif\Requests\AutoCompletions\AutoCompletions;
use K2ouMais\Gleif\Requests\FuzzyCompletions\FuzzyCompletions;

it('sends the autocompletion query', function () {
    $pendingRequest = sendRequestWithMock(new AutoCompletions('Apple'));

    expect($pendingRequest->getRequest()->query()->all())->toEqual([
        'q' => 'Apple',
        'field' => 'fulltext',
    ]);
});

it('supports a custom autocompletion field', function () {
    $pendingRequest = sendRequestWithMock(new AutoCompletions('Apple', 'owns'));

    expect($pendingRequest->getRequest()->query()->all())->toEqual([
        'q' => 'Apple',
        'field' => 'owns',
    ]);
});

it('preserves special characters in autocompletion searches', function () {
    $pendingRequest = sendRequestWithMock(new AutoCompletions('Apple & Co. / Zürich'));

    expect($pendingRequest->getRequest()->query()->all())->toEqual([
        'q' => 'Apple & Co. / Zürich',
        'field' => 'fulltext',
    ]);
});

it('sends the fuzzy completion query', function () {
    $pendingRequest = sendRequestWithMock(new FuzzyCompletions('Apple'));

    expect($pendingRequest->getRequest()->query()->all())->toEqual([
        'q' => 'Apple',
        'field' => 'fulltext',
    ]);
});

it('supports a custom fuzzy completion field', function () {
    $pendingRequest = sendRequestWithMock(new FuzzyCompletions('Apple', 'entity.legalName'));

    expect($pendingRequest->getRequest()->query()->all())->toEqual([
        'q' => 'Apple',
        'field' => 'entity.legalName',
    ]);
});

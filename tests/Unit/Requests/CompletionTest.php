<?php

use K2ouMais\Gleif\Enums\CompletionField;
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

it('accepts a completion field enum', function () {
    $pendingRequest = sendRequestWithMock(new AutoCompletions('Apple', CompletionField::OwnedBy));

    expect($pendingRequest->getRequest()->query()->all())->toEqual([
        'q' => 'Apple',
        'field' => 'ownedBy',
    ]);
});

it('preserves special characters in autocompletion searches', function () {
    $pendingRequest = sendRequestWithMock(new AutoCompletions('Apple & Co. / Zürich'));

    expect($pendingRequest->getRequest()->query()->all())->toEqual([
        'q' => 'Apple & Co. / Zürich',
        'field' => 'fulltext',
    ]);
});

it('rejects unsupported autocompletion fields', function () {
    expect(fn () => new AutoCompletions('Apple', 'entity.legalName'))
        ->toThrow(InvalidArgumentException::class, 'The field [entity.legalName] is not supported.');
});

it('rejects empty completion searches', function () {
    expect(fn () => new AutoCompletions('   '))
        ->toThrow(InvalidArgumentException::class, 'The search query must not be empty.');

    expect(fn () => new FuzzyCompletions(''))
        ->toThrow(InvalidArgumentException::class, 'The search query must not be empty.');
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

it('accepts the entity legal name enum for fuzzy completions', function () {
    $pendingRequest = sendRequestWithMock(new FuzzyCompletions('Apple', CompletionField::EntityLegalName));

    expect($pendingRequest->getRequest()->query()->all())->toEqual([
        'q' => 'Apple',
        'field' => 'entity.legalName',
    ]);
});

it('rejects unsupported fuzzy completion fields', function () {
    expect(fn () => new FuzzyCompletions('Apple', 'invalid'))
        ->toThrow(InvalidArgumentException::class, 'The field [invalid] is not supported.');
});

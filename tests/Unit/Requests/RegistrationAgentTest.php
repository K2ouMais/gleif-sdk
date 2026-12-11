<?php

use K2ouMais\Gleif\Requests\RegistrationAgents\AllRegistrationAgents;

it('combines registration agent filters', function () {
    $pendingRequest = sendRequestWithMock(new AllRegistrationAgents(
        leiIssuer: '5299000J2N45DDNE4Y28',
        lei: '5299000OVRLMF858L016',
    ));

    expect($pendingRequest->getRequest()->query()->all())->toEqual([
        'filter[leiIssuer]' => '5299000J2N45DDNE4Y28',
        'filter[lei]' => '5299000OVRLMF858L016',
    ]);
});

it('omits empty registration agent filters', function () {
    $pendingRequest = sendRequestWithMock(new AllRegistrationAgents);

    expect($pendingRequest->getRequest()->query()->all())->toBeEmpty();
});

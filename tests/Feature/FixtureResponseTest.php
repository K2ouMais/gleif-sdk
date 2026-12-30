<?php

use K2ouMais\Gleif\GleifApi;
use K2ouMais\Gleif\Requests\AutoCompletions\AutoCompletions;
use K2ouMais\Gleif\Requests\Countries\AllCountryCodes;
use K2ouMais\Gleif\Requests\Countries\CountryCodeById;
use K2ouMais\Gleif\Requests\EntityLegalForms\AllEntityLegalForms;
use K2ouMais\Gleif\Requests\EntityLegalForms\EntityLegalFormById;
use K2ouMais\Gleif\Requests\FuzzyCompletions\FuzzyCompletions;
use K2ouMais\Gleif\Requests\Jurisdictions\AllJurisdictions;
use K2ouMais\Gleif\Requests\Jurisdictions\JurisdictionById;
use K2ouMais\Gleif\Requests\LeiIssuers\AllLeiIssuers;
use K2ouMais\Gleif\Requests\LeiIssuers\LeiIssuerById;
use K2ouMais\Gleif\Requests\LeiIssuers\LeiIssuerJurisdictionById;
use K2ouMais\Gleif\Requests\LeiRecords\Isins\Isins;
use K2ouMais\Gleif\Requests\LeiRecords\LeiIssuer\LeiIssuer;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl1Information\AllLeiRecords;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl1Information\LeiRecordById;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl2RelationshipInformation\Children\DirectChildren;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl2RelationshipInformation\Children\UltimateChildren;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl2RelationshipInformation\Parents\DirectParentLeiRecord;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl2RelationshipInformation\Parents\DirectParentRelationships;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl2RelationshipInformation\Parents\UltimateParentLeiRecord;
use K2ouMais\Gleif\Requests\LeiRecords\RelatedLeiRecords\ManagingLou;
use K2ouMais\Gleif\Requests\LeiRecords\RelatedLeiRecords\SuccessorEntity;
use K2ouMais\Gleif\Requests\Regions\AllRegions;
use K2ouMais\Gleif\Requests\Regions\RegionById;
use K2ouMais\Gleif\Requests\RegistrationAgents\AllRegistrationAgents;
use K2ouMais\Gleif\Requests\RegistrationAgents\RegistrationAgentById;
use K2ouMais\Gleif\Requests\RegistrationAuthorities\AllRegistrationAuthorities;
use K2ouMais\Gleif\Requests\RegistrationAuthorities\RegistrationAuthorityById;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

it('returns a recorded lei record', function () {
    $response = sendRequestWithFixture(
        new LeiRecordById('5299000J2N45DDNE4Y28'),
        'lei-records/by-id',
    );

    expect($response->status())->toBe(200)
        ->and($response->json('data.id'))->toBe('5299000J2N45DDNE4Y28')
        ->and($response->json('data.type'))->toBe('lei-records');
});

it('returns a recorded paginated lei record list', function () {
    $response = sendRequestWithFixture(
        new AllLeiRecords(pageSize: 1, pageNumber: 1),
        'lei-records/all',
    );

    expect($response->status())->toBe(200)
        ->and($response->json('meta.pagination.currentPage'))->toBe(1)
        ->and($response->json('meta.pagination.perPage'))->toBe(1)
        ->and($response->json('data'))->toHaveCount(1);
});

it('returns recorded filtered lei records', function () {
    $response = sendRequestWithFixture(
        new AllLeiRecords(pageSize: 1, filters: ['entity.status' => 'ACTIVE']),
        'lei-records/filtered',
    );

    expect($response->status())->toBe(200)
        ->and($response->json('data'))->toHaveCount(1)
        ->and($response->json('data.0.type'))->toBe('lei-records')
        ->and($response->json('data.0.attributes.entity.status'))->toBe('ACTIVE');
});

dataset('recorded fixtures', [
    'countries list' => [AllCountryCodes::class, [], 'countries/all', 'countries', true],
    'country by id' => [CountryCodeById::class, ['DE'], 'countries/by-id', 'countries', false],
    'regions list' => [AllRegions::class, [], 'regions/all', 'regions', true],
    'region by id' => [RegionById::class, ['DE-HE'], 'regions/by-id', 'regions', false],
    'jurisdictions list' => [AllJurisdictions::class, [], 'jurisdictions/all', 'jurisdictions', true],
    'jurisdiction by id' => [JurisdictionById::class, ['DE'], 'jurisdictions/by-id', 'jurisdictions', false],
    'entity legal forms list' => [AllEntityLegalForms::class, [], 'entity-legal-forms/all', 'entity-legal-forms', true],
    'entity legal form by id' => [EntityLegalFormById::class, ['106J'], 'entity-legal-forms/by-id', 'entity-legal-forms', false],
    'lei issuers list' => [AllLeiIssuers::class, [], 'lei-issuers/all', 'lei-issuers', true],
    'lei issuer by id' => [LeiIssuerById::class, ['259400L3KBYEVNHEJF55'], 'lei-issuers/by-id', 'lei-issuers', false],
    'lei issuer jurisdictions' => [LeiIssuerJurisdictionById::class, ['259400L3KBYEVNHEJF55'], 'lei-issuers/jurisdictions', 'lei-issuer-accredited-jurisdictions', true],
    'registration agents list' => [AllRegistrationAgents::class, ['5299000J2N45DDNE4Y28'], 'registration-agents/all', 'registration-agents', true],
    'registration agent by id' => [RegistrationAgentById::class, ['5d10d4de691522.63705283'], 'registration-agents/by-id', 'registration-agents', false],
    'registration authorities list' => [AllRegistrationAuthorities::class, [], 'registration-authorities/all', 'registration-authorities', true],
    'registration authority by id' => [RegistrationAuthorityById::class, ['RA000001'], 'registration-authorities/by-id', 'registration-authorities', false],
    'autocompletions' => [AutoCompletions::class, ['Apple', 'fulltext'], 'autocompletions/autocompletions', 'autocompletions', true],
    'fuzzy completions' => [FuzzyCompletions::class, ['Apple', 'fulltext'], 'fuzzycompletions/fuzzycompletions', 'fuzzycompletions', true],
    'direct parent' => [DirectParentLeiRecord::class, ['549300COKYB5EGSU1838'], 'lei-records/direct-parent', 'lei-records', false],
    'direct parent relationship' => [DirectParentRelationships::class, ['549300COKYB5EGSU1838'], 'lei-records/direct-parent-relationship', 'relationship-records', false],
    'ultimate parent' => [UltimateParentLeiRecord::class, ['01TRDHWDCL69YP41S025'], 'lei-records/ultimate-parent', 'lei-records', false],
    'successor entity' => [SuccessorEntity::class, ['029200098C3K8BI2D551'], 'lei-records/successor-entity', 'lei-records', false],
    'managing lou' => [ManagingLou::class, ['5493001KJTIIGC8Y1R12'], 'lei-records/managing-lou', 'lei-records', false],
    'isins' => [Isins::class, ['529900W18LQJJN6SJ336'], 'lei-records/isins', 'isins', true],
    'lei issuer' => [LeiIssuer::class, ['5299000J2N45DDNE4Y28'], 'lei-records/lei-issuer', 'lei-issuers', false],
]);

it('returns recorded fixture responses for :dataset', function (
    string $requestClass,
    array $arguments,
    string $fixture,
    string $type,
    bool $collection,
) {
    $response = sendRequestWithFixture(new $requestClass(...$arguments), $fixture);

    expect($response->status())->toBe(200)
        ->and($response->json('data'))->toBeArray();

    if ($collection) {
        expect($response->json('data.0.type'))->toBe($type);
    } else {
        expect($response->json('data.type'))->toBe($type);
    }
})->with('recorded fixtures');

it('returns recorded empty relationship collections', function (string $requestClass, string $fixture) {
    $response = sendRequestWithFixture(new $requestClass('001GPB6A9XPE8XJICC14'), $fixture);

    expect($response->status())->toBe(200)
        ->and($response->json('data'))->toBe([])
        ->and($response->json('meta.pagination.total'))->toBe(0);
})->with([
    'direct children' => [DirectChildren::class, 'lei-records/direct-children'],
    'ultimate children' => [UltimateChildren::class, 'lei-records/ultimate-children'],
]);

it('returns recorded json api error responses', function (string $fixture, int $status) {
    $connector = new GleifApi(tries: 1);
    $connector->withMockClient(new MockClient([
        LeiRecordById::class => MockResponse::fixture($fixture),
    ]));

    $response = $connector->send(new LeiRecordById('00000000000000000000'));

    expect($response->status())->toBe($status)
        ->and($response->failed())->toBeTrue()
        ->and($response->json('errors.0.title'))->toBeString()
        ->and($response->json('errors.0.detail'))->toBeString();
})->with([
    'not found' => ['errors/not-found', 404],
    'unauthorized' => ['errors/unauthorized', 401],
    'too many requests' => ['errors/too-many-requests', 429],
    'server error' => ['errors/server-error', 500],
]);

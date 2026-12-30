<?php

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
use K2ouMais\Gleif\Requests\LeiRecords\Lvl2RelationshipInformation\Children\DirectChildRelationships;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl2RelationshipInformation\Children\DirectChildren;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl2RelationshipInformation\Children\UltimateChildRelationships;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl2RelationshipInformation\Children\UltimateChildren;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl2RelationshipInformation\Parents\DirectParentLeiRecord;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl2RelationshipInformation\Parents\DirectParentRelationships;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl2RelationshipInformation\Parents\DirectParentReportingExceptions;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl2RelationshipInformation\Parents\UltimateParentLeiRecord;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl2RelationshipInformation\Parents\UltimateParentRelationships;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl2RelationshipInformation\Parents\UltimateParentReportingExceptions;
use K2ouMais\Gleif\Requests\LeiRecords\RelatedLeiRecords\AssociatedEntity;
use K2ouMais\Gleif\Requests\LeiRecords\RelatedLeiRecords\ManagingLou;
use K2ouMais\Gleif\Requests\LeiRecords\RelatedLeiRecords\SuccessorEntity;
use K2ouMais\Gleif\Requests\Regions\AllRegions;
use K2ouMais\Gleif\Requests\Regions\RegionById;
use K2ouMais\Gleif\Requests\RegistrationAgents\AllRegistrationAgents;
use K2ouMais\Gleif\Requests\RegistrationAgents\RegistrationAgentById;
use K2ouMais\Gleif\Requests\RegistrationAuthorities\AllRegistrationAuthorities;
use K2ouMais\Gleif\Requests\RegistrationAuthorities\RegistrationAuthorityById;
use Saloon\Enums\Method;

dataset('gleif requests', [
    'all lei records' => [AllLeiRecords::class, [], '/v1/lei-records'],
    'lei record by id' => [LeiRecordById::class, ['5299000J2N45DDNE4Y28'], '/v1/lei-records/5299000J2N45DDNE4Y28'],
    'direct parent lei record' => [DirectParentLeiRecord::class, ['5299000J2N45DDNE4Y28'], '/v1/lei-records/5299000J2N45DDNE4Y28/direct-parent'],
    'ultimate parent lei record' => [UltimateParentLeiRecord::class, ['5299000J2N45DDNE4Y28'], '/v1/lei-records/5299000J2N45DDNE4Y28/ultimate-parent'],
    'direct parent relationships' => [DirectParentRelationships::class, ['5299000J2N45DDNE4Y28'], '/v1/lei-records/5299000J2N45DDNE4Y28/direct-parent-relationship'],
    'ultimate parent relationships' => [UltimateParentRelationships::class, ['5299000J2N45DDNE4Y28'], '/v1/lei-records/5299000J2N45DDNE4Y28/ultimate-parent-relationship'],
    'direct parent reporting exceptions' => [DirectParentReportingExceptions::class, ['5299000J2N45DDNE4Y28'], '/v1/lei-records/5299000J2N45DDNE4Y28/direct-parent-reporting-exception'],
    'ultimate parent reporting exceptions' => [UltimateParentReportingExceptions::class, ['5299000J2N45DDNE4Y28'], '/v1/lei-records/5299000J2N45DDNE4Y28/ultimate-parent-reporting-exception'],
    'direct children' => [DirectChildren::class, ['5299000J2N45DDNE4Y28'], '/v1/lei-records/5299000J2N45DDNE4Y28/direct-children'],
    'ultimate children' => [UltimateChildren::class, ['5299000J2N45DDNE4Y28'], '/v1/lei-records/5299000J2N45DDNE4Y28/ultimate-children'],
    'direct child relationships' => [DirectChildRelationships::class, ['5299000J2N45DDNE4Y28'], '/v1/lei-records/5299000J2N45DDNE4Y28/direct-child-relationships'],
    'ultimate child relationships' => [UltimateChildRelationships::class, ['5299000J2N45DDNE4Y28'], '/v1/lei-records/5299000J2N45DDNE4Y28/ultimate-child-relationships'],
    'associated entity' => [AssociatedEntity::class, ['5299000J2N45DDNE4Y28'], '/v1/lei-records/5299000J2N45DDNE4Y28/associated-entity'],
    'successor entity' => [SuccessorEntity::class, ['5299000J2N45DDNE4Y28'], '/v1/lei-records/5299000J2N45DDNE4Y28/successor-entity'],
    'managing lou' => [ManagingLou::class, ['5299000J2N45DDNE4Y28'], '/v1/lei-records/5299000J2N45DDNE4Y28/managing-lou'],
    'isins' => [Isins::class, ['5299000J2N45DDNE4Y28'], '/v1/lei-records/5299000J2N45DDNE4Y28/isins'],
    'lei issuer' => [LeiIssuer::class, ['5299000J2N45DDNE4Y28'], '/v1/lei-records/5299000J2N45DDNE4Y28/lei-issuer'],
    'auto completions' => [AutoCompletions::class, ['Apple', 'fulltext'], '/v1/autocompletions'],
    'fuzzy completions' => [FuzzyCompletions::class, ['Apple', 'fulltext'], '/v1/fuzzycompletions'],
    'all country codes' => [AllCountryCodes::class, [], '/v1/countries'],
    'country code by id' => [CountryCodeById::class, ['DE'], '/v1/countries/DE'],
    'all regions' => [AllRegions::class, [], '/v1/regions'],
    'region by id' => [RegionById::class, ['DE-HE'], '/v1/regions/DE-HE'],
    'all jurisdictions' => [AllJurisdictions::class, [], '/v1/jurisdictions'],
    'jurisdiction by id' => [JurisdictionById::class, ['DE'], '/v1/jurisdictions/DE'],
    'all entity legal forms' => [AllEntityLegalForms::class, [], '/v1/entity-legal-forms'],
    'entity legal form by id' => [EntityLegalFormById::class, ['8888'], '/v1/entity-legal-forms/8888'],
    'all lei issuers' => [AllLeiIssuers::class, [], '/v1/lei-issuers'],
    'lei issuer by id' => [LeiIssuerById::class, ['259400L3KBYEVNHEJF55'], '/v1/lei-issuers/259400L3KBYEVNHEJF55'],
    'lei issuer jurisdiction by id' => [LeiIssuerJurisdictionById::class, ['259400L3KBYEVNHEJF55'], '/v1/lei-issuers/259400L3KBYEVNHEJF55/jurisdictions'],
    'all registration agents' => [AllRegistrationAgents::class, [], '/v1/registration-agents'],
    'registration agent by id' => [RegistrationAgentById::class, ['5d10d4de691522.63705283'], '/v1/registration-agents/5d10d4de691522.63705283'],
    'all registration authorities' => [AllRegistrationAuthorities::class, [], '/v1/registration-authorities'],
    'registration authority by id' => [RegistrationAuthorityById::class, ['RA000001'], '/v1/registration-authorities/RA000001'],
]);

it('resolves the correct endpoint and HTTP method', function (string $requestClass, array $arguments, string $endpoint) {
    $request = new $requestClass(...$arguments);

    expect($request->resolveEndpoint())
        ->toBe($endpoint)
        ->and($request->getMethod())
        ->toBe(Method::GET);
})->with('gleif requests');

it('url encodes resource ids', function () {
    expect((new LeiRecordById('foo/bar?x=1'))->resolveEndpoint())
        ->toBe('/v1/lei-records/foo%2Fbar%3Fx%3D1')
        ->and((new RegistrationAgentById('agent id'))->resolveEndpoint())
        ->toBe('/v1/registration-agents/agent%20id')
        ->and((new RegionById('DE-HE'))->resolveEndpoint())
        ->toBe('/v1/regions/DE-HE');
});

it('exposes the resource id', function () {
    expect((new LeiRecordById('5299000J2N45DDNE4Y28'))->id())
        ->toBe('5299000J2N45DDNE4Y28');
});

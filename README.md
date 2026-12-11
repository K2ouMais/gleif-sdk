# GLEIF-SDK for PHP

A Laravel SDK for the [GLEIF API](https://api.gleif.org/docs), built with [Saloon](https://docs.saloon.dev) v4.

## Requirements

| Requirement | Version |
|---|---|
| PHP | 8.4 – 8.6 |
| Laravel | 13.x |
| Saloon | 4.x |

PHP 8.6 is covered by the test matrix. Laravel officially lists PHP 8.3 – 8.5 for Laravel 13; the package is tested against 8.6 as well.

## Installation

You can install the package via Composer:

```bash
composer require k2oumais/gleif-sdk
```

You can publish the config file with:

```bash
php artisan vendor:publish --tag="gleif-sdk-config"
```

This is the contents of the published config file:

```php
return [
    'gleif-api' => [
        'url' => env('GLEIF_API_URL', 'https://api.gleif.org/api'),
        'connect_timeout' => env('GLEIF_API_CONNECT_TIMEOUT', 10),
        'request_timeout' => env('GLEIF_API_REQUEST_TIMEOUT', 30),
        'tries' => env('GLEIF_API_TRIES', 1),
    ],
];
```

Retries are disabled by default (`tries` = 1) because Saloon retries every failed response, including 4xx responses. Increase `GLEIF_API_TRIES` only when automatic retries are desired.

## Usage

The connector can be resolved from the container, instantiated directly, or accessed through the `Gleif` facade:

```php
use K2ouMais\Gleif\Facades\Gleif;
use K2ouMais\Gleif\GleifApi;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl1Information\AllLeiRecords;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl1Information\LeiRecordById;

$gleif = app(GleifApi::class);
// or: $gleif = new GleifApi();
// or: Gleif::send(...)

$gleif->send(new AllLeiRecords())->json();
Gleif::send(new LeiRecordById('5299000J2N45DDNE4Y28'))->json();
```

### LEI Records

```php
use K2ouMais\Gleif\Requests\LeiRecords\Isins\Isins;
use K2ouMais\Gleif\Requests\LeiRecords\LeiIssuer\LeiIssuer;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl1Information\AllLeiRecords;
use K2ouMais\Gleif\Requests\LeiRecords\Lvl1Information\LeiRecordById;

// Level 1 information
$gleif->send(new AllLeiRecords())->json();
$gleif->send(new LeiRecordById('5299000J2N45DDNE4Y28'))->json();

// ISINs and LEI issuer
$gleif->send(new Isins('529900W18LQJJN6SJ336'))->json();
$gleif->send(new LeiIssuer('5299000J2N45DDNE4Y28'))->json();
```

### Level 2 relationship information

```php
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

// Parents
$gleif->send(new DirectParentLeiRecord('549300COKYB5EGSU1838'))->json();
$gleif->send(new UltimateParentLeiRecord('01TRDHWDCL69YP41S025'))->json();

$gleif->send(new DirectParentRelationships('549300COKYB5EGSU1838'))->json();
$gleif->send(new UltimateParentRelationships('0292003540H0S4VA7A50'))->json();

$gleif->send(new DirectParentReportingExceptions('001GPB6A9XPE8XJICC14'))->json();
$gleif->send(new UltimateParentReportingExceptions('001GPB6A9XPE8XJICC14'))->json();

// Children
$gleif->send(new DirectChildren('001GPB6A9XPE8XJICC14'))->json();
$gleif->send(new UltimateChildren('001GPB6A9XPE8XJICC14'))->json();

$gleif->send(new DirectChildRelationships('549300COKYB5EGSU1838'))->json();
$gleif->send(new UltimateChildRelationships('01TRDHWDCL69YP41S025'))->json();
```

### Related LEI records

```php
use K2ouMais\Gleif\Requests\LeiRecords\RelatedLeiRecords\AssociatedEntity;
use K2ouMais\Gleif\Requests\LeiRecords\RelatedLeiRecords\ManagingLou;
use K2ouMais\Gleif\Requests\LeiRecords\RelatedLeiRecords\SuccessorEntity;

$gleif->send(new AssociatedEntity('335800OGLWMREXSGH297'))->json();
$gleif->send(new SuccessorEntity('029200098C3K8BI2D551'))->json();
$gleif->send(new ManagingLou('5493001KJTIIGC8Y1R12'))->json();
```

### Search, countries, regions and reference data

```php
use K2ouMais\Gleif\Requests\AutoCompletions\AutoCompletions;
use K2ouMais\Gleif\Requests\FuzzyCompletions\FuzzyCompletions;
use K2ouMais\Gleif\Requests\Countries\AllCountryCodes;
use K2ouMais\Gleif\Requests\Countries\CountryCodeById;
use K2ouMais\Gleif\Requests\EntityLegalForms\AllEntityLegalForms;
use K2ouMais\Gleif\Requests\EntityLegalForms\EntityLegalFormById;
use K2ouMais\Gleif\Requests\Jurisdictions\AllJurisdictions;
use K2ouMais\Gleif\Requests\Jurisdictions\JurisdictionById;
use K2ouMais\Gleif\Requests\LeiIssuers\AllLeiIssuers;
use K2ouMais\Gleif\Requests\LeiIssuers\LeiIssuerById;
use K2ouMais\Gleif\Requests\LeiIssuers\LeiIssuerJurisdictionById;
use K2ouMais\Gleif\Requests\Regions\AllRegions;
use K2ouMais\Gleif\Requests\Regions\RegionById;
use K2ouMais\Gleif\Requests\RegistrationAgents\AllRegistrationAgents;
use K2ouMais\Gleif\Requests\RegistrationAgents\RegistrationAgentById;
use K2ouMais\Gleif\Requests\RegistrationAuthorities\AllRegistrationAuthorities;
use K2ouMais\Gleif\Requests\RegistrationAuthorities\RegistrationAuthorityById;

// Autocompletions and fuzzy matching
$gleif->send(new AutoCompletions('Apple', 'fulltext'))->json();
$gleif->send(new FuzzyCompletions('Apple', 'fulltext'))->json();

// Countries
$gleif->send(new AllCountryCodes())->json();
$gleif->send(new CountryCodeById('DE'))->json();

// Regions
$gleif->send(new AllRegions())->json();
$gleif->send(new RegionById('DE-HE'))->json();

// Jurisdictions
$gleif->send(new AllJurisdictions())->json();
$gleif->send(new JurisdictionById('DE'))->json();

// Entity legal forms
$gleif->send(new AllEntityLegalForms())->json();
$gleif->send(new EntityLegalFormById('8888'))->json();

// LEI issuers
$gleif->send(new AllLeiIssuers())->json();
$gleif->send(new LeiIssuerById('259400L3KBYEVNHEJF55'))->json();
$gleif->send(new LeiIssuerJurisdictionById('259400L3KBYEVNHEJF55'))->json();

// Registration agents
$gleif->send(new AllRegistrationAgents())->json();
$gleif->send(new AllRegistrationAgents(leiIssuer: '5299000J2N45DDNE4Y28'))->json();
$gleif->send(new RegistrationAgentById('5d10d4de691522.63705283'))->json();

// Registration authorities
$gleif->send(new AllRegistrationAuthorities())->json();
$gleif->send(new RegistrationAuthorityById('RA000001'))->json();
```

### Pagination

The paginated list endpoints support `page[size]` and `page[number]`. GLEIF allows a page size between 1 and 200 and a maximum of 10,000 reachable results:

```php
$gleif->send(new AllLeiRecords(pageSize: 50, pageNumber: 2))->json();
```

Invalid pagination values throw an `InvalidArgumentException` before the request is sent.

The registration agents endpoint is not paginated by the GLEIF API. `AllRegistrationAgents` supports the `leiIssuer` and `lei` filters instead.

## Testing

```bash
composer test
```

The default test suite uses recorded Saloon fixtures and makes no external API calls. The live GLEIF API integration tests can be run separately:

```bash
composer test-integration
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Upgrading

See [UPGRADING](UPGRADING.md) when upgrading from 0.x to 1.0.

## Credits

- [João Alves](https://github.com/K2ouMais)
- [Saloon](https://docs.saloon.dev/)
- [GLEIF](https://www.gleif.org/)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.

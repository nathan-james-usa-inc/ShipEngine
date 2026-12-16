# ShipEngine

[![Latest fork release](https://img.shields.io/github/v/tag/nathan-james-usa-inc/ShipEngine?sort=semver)](https://github.com/nathan-james-usa-inc/ShipEngine/tags)
[![Tests and code quality](https://github.com/nathan-james-usa-inc/ShipEngine/actions/workflows/run-tests.yml/badge.svg)](https://github.com/nathan-james-usa-inc/ShipEngine/actions/workflows/run-tests.yml)

Wrapper around ShipEngine API

## Installation

Add both fork repositories to the consuming application's `composer.json`. ShipEngine 4.x requires request logger 4.0.1 or later in the 4.x series.

```json
{
    "repositories": [
        {"type": "git", "url": "https://github.com/nathan-james-usa-inc/ShipEngine.git"},
        {"type": "git", "url": "https://github.com/nathan-james-usa-inc/laravel-request-logger.git"}
    ]
}
```

```bash
composer require 'always-open/shipengine:^4.0' --with-dependencies
```

You can publish the config file with:

```bash
php artisan vendor:publish --tag="shipengine-config"
```

This is the contents of the published config file:

```php
return [
    /*
    |--------------------------------------------------------------------------
    | ShipEngine configurations
    |--------------------------------------------------------------------------
    |
    | API Key used to authenticate with ShipEngine APIs.
    | https://www.shipengine.com/docs/auth/
    |
    */
    'credentials' => [
        'key' => env('SHIP_ENGINE_API_KEY'),
    ],

    /*
    |--------------------------------------------------------------------------
    | ShipEngine configurations
    |--------------------------------------------------------------------------
    |
    | Values used to set configuration of ShipEngine API integration.
    |
    */
    'endpoint' => [
        'version'  => env('SHIP_ENGINE_API_VERSION', 'v1'),
        'base'     => env('SHIP_ENGINE_ENDPOINT', 'https://api.shipengine.com/'),
    ],
    'retries'  => env('SHIP_ENGINE_RETRIES', 1),
    'response' => [
        'as_object' => env('SHIP_ENGINE_RESPONSE_AS_OBJECT', false),
        'page_size' => env('SHIP_ENGINE_RESPONSE_PAGE_SIZE', 50),
    ],
    'timeout' => 'PT10S',
];
```

## Usage

### Config
To use the ShipEngine wrapper you must first instantiate a new instance.

By default, the config information is read out of the config file but can be overridden on the fly. This can be done 
when instantiating a new instance, which will impact all subsequent calls, or when making the call.
```php
// Use default config settings from `config/shipengine.php`
$shipengine = new AlwaysOpen\ShipEngine\ShipEngine();
// Override config which will impact all calls made with this instance
$config = new \AlwaysOpen\ShipEngine\ShipEngineConfig(['asObject' => true]);
$custom_shipengine = new AlwaysOpen\ShipEngine\ShipEngine($config);
// Override config on a single specific call
$shipengine->listShipments(config: ['asObject' => true]);
```

### Making calls
To make calls to the ShipEngine API you must have credentials setup within ShipEngine itself. Those API credentials will 
then be used by this library to handle the calls and responses.

**_NOTE:_** This library is still in the 0.x.x stages and not all endpoints are fully mapped. We are working towards 100% 
coverage of existing API endpoints.

Method names should match documentation names of API endpoints from official [ShipEngine API Docs](https://shipengine.github.io/shipengine-openapi/).

#### Example calls
Here is a sample of how to get a listing of shipments as well as the difference between `asObject => false` and `asObject => true`.
```php
$shipengine = new AlwaysOpen\ShipEngine\ShipEngine();
$shipengine->listShipments();
//[
//    "shipments" => [
//        [
//            "shipment_id" => "se-123456789",
//            "carrier_id" => "se-123456",
//            ...
//        ],
//        [...],
//    ],
//    "total" => 12,
//    "page" => 1,
//    "pages" => 1,
//    "links" => [
//        "first" => [
//             "href" => "https://api.shipengine.com/v1/shipments?page=1&page_size=25",
//        ],
//        "last" => [
//             "href" => "https://api.shipengine.com/v1/shipments?page=1&page_size=25",
//        ],
//        "prev" => [],
//        "next" => [],
//     ],
//];
$shipengine->listShipments(config: ['asObject' => true]);
// [
//     "shipments" => [
//       AlwaysOpen\ShipEngine\DTO\Shipment {#4070
//           +shipment_id: "se-123456789",
//           +carrier_id: "se-123456",
//            ...
//        ],
//        [...],
//    ],
//    "total" => 12,
//    "page" => 1,
//    "pages" => 1,
//    "links" => [
//        "first" => [
//             "href" => "https://api.shipengine.com/v1/shipments?page=1&page_size=25",
//        ],
//        "last" => [
//             "href" => "https://api.shipengine.com/v1/shipments?page=1&page_size=25",
//        ],
//        "prev" => [],
//        "next" => [],
//     ],
//];
```

## Testing

The request-log integration test runs the package migration in a dedicated MySQL test database. It recreates the schema, so use a database dedicated to these tests. The defaults are `shipengine_test` on `127.0.0.1:3306` with user `root` and no password. Override them with `SHIPENGINE_TEST_DB_DATABASE`, `SHIPENGINE_TEST_DB_HOST`, `SHIPENGINE_TEST_DB_PORT`, `SHIPENGINE_TEST_DB_USERNAME`, and `SHIPENGINE_TEST_DB_PASSWORD`.

```bash
composer test
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](.github/CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) on how to report security vulnerabilities.

## Credits

- [AlwaysOpen](https://github.com/AlwaysOpen)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.

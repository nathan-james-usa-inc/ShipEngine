# Changelog

All notable changes to `ShipEngine` will be documented in this file.

## v4.0.0 (unreleased)

- Raise the minimum PHP version to 8.1 and add support through PHP 8.6 and Laravel 13, with the existing DTOs and method contracts.
- Require request logger `^4.0.1` from the `nathan-james-usa-inc` fork and preserve JSON object storage for request and response logs.
- Require PSR Log 2 or 3 to match the existing `ShipEngineLogger` signature.
- Fix request-log migration rollback when the configured table name is used.

## 0.0.1 - 2021-12-28

- initial release

# Changelog

## 3.10.0 - 2026-12-29

### Changed

* `DeviceService::getDetails()` returns a new `DeviceData` object for each call. It no longer changes the object from the constructor.
* PHPStan level 8.
* PHPUnit fails on deprecations, notices, warnings and risky tests.

### Added

* `DeviceData::__clone()` copies the nested `OsData` and `ClientData` objects.
* `exchangeArray()` accepts the `shortName` and `engineVersion` keys. The `short_name` and `engine_version` keys still work.

### Deprecated

* Nothing

### Removed

* Nothing

### Fixed

* A second call to `getDetails()` changed the result of the first call.
* `exchangeArray()` lost data from `getArrayCopy()`: `shortName`, `engineVersion`, `os` and `client`.

## 3.9.0 - 2026-12-08

### Changed

* `phpunit/phpunit` to `^12.5.22`.
* Versions of the workflow actions.

### Added

* Support for PHP 8.6.

### Deprecated

* Nothing

### Removed

* Support for PHP 8.2.

### Fixed

* Nothing

## 3.8.0 - 2025-10-31

### Changed

* Nothing

### Added

* Support for PHP 8.5.

### Deprecated

* Nothing

### Removed

* Support for PHP 8.1.

### Fixed

* Nothing

## 3.7.0 - 2025-02-21

### Changed

* Replaced Psalm with PHPStan.

### Added

* Support for `psr/container` 2.

### Deprecated

* Nothing

### Removed

* Nothing

### Fixed

* Nothing

## 3.6.0 - 2025-01-28

### Changed

* `laminas/laminas-coding-standard` to `^3.0`.
* `vimeo/psalm` to `^6.0`.

### Added

* Support for PHP 8.4.

### Deprecated

* Nothing

### Removed

* Nothing

### Fixed

* Nothing

## 3.5.1 - 2024-06-28

### Changed

* `README.md` and the documentation overview.

### Added

* Nothing

### Deprecated

* Nothing

### Removed

* Nothing

### Fixed

* Nothing

## 3.5.0 - 2024-05-03

### Changed

* `matomo/device-detector` to `^6.3.0`.
* `laminas/laminas-stdlib` to `^3.18.0`.

### Added

* Documentation for version 3.
* `SECURITY.md`

### Deprecated

* Nothing

### Removed

* Nothing

### Fixed

* Nothing

## 3.4.0 - 2024-04-11

### Changed

* `LICENSE` file to GNU General Public License version 3.

### Added

* Nothing

### Deprecated

* Nothing

### Removed

* Nothing

### Fixed

* Tests

## 3.3.3 - 2023-11-30

### Changed

* Nothing

### Added

* Support for PHP 8.3.

### Deprecated

* Nothing

### Removed

* Nothing

### Fixed

* Nothing

## 3.3.2 - 2023-08-29

### Changed

* Nothing

### Added

* Codecov workflow and badge.

### Deprecated

* Nothing

### Removed

* Nothing

### Fixed

* Nothing

## 3.3.1 - 2023-08-08

### Changed

* Nothing

### Added

* Nothing

### Deprecated

* Nothing

### Removed

* Nothing

### Fixed

* Restored the `DeviceData::getIsMobile()` method.

## 3.3.0 - 2023-07-20

### Changed

* Nothing

### Added

* Unit tests, Psalm and PHP_CodeSniffer.
* Support for PHP 8.2.

### Deprecated

* Nothing

### Removed

* Support for PHP 7.4 and 8.0.

### Fixed

* Nothing

## 3.2.0 - 2023-03-29

### Changed

* Nothing

### Added

* Nothing

### Deprecated

* Nothing

### Removed

* `laminas/laminas-dependency-plugin`

### Fixed

* Nothing

## 3.1.1 - 2022-07-06

### Changed

* Update composer.json to require version 1 of psr/container.

### Added

* Nothing

### Deprecated

* Nothing

### Removed

* Nothing

### Fixed

* Nothing

## 3.1.0 - 2022-06-20

### Changed

* `matomo/device-detector` to `^6.0.1`.
* `psr/container` to `^2.0.2`.
* `laminas/laminas-stdlib` to `^3.10.1`.

### Added

* Support for PHP 8.0 and 8.1.

### Deprecated

* Nothing

### Removed

* Nothing

### Fixed

* Nothing

## 3.0.2 - 2021-10-12

### Changed

* PHP requirement to `^7.4`.
* `matomo/device-detector` to `^4.3`.

### Added

* Nothing

### Deprecated

* Nothing

### Removed

* Nothing

### Fixed

* A crash on uncommon user agents (issue #6).

## 3.0.1 - 2021-02-13

### Changed

* CHANGELOG.md
* src/ConfigProvider.php
* src/Data/ClientData.php
* src/Data/DeviceData.php
* src/Data/OsData.php
* src/Factory/DeviceServiceFactory.php
* src/Service/DeviceService.php
* src/Service/DeviceServiceInterface.php

### Added

* Nothing

### Deprecated

* Nothing

### Removed

* Nothing

### Fixed

* Nothing

## 3.0.0 - 2021-02-13

### Changed

* CHANGELOG.md

### Added

* Nothing

### Deprecated

* Nothing

### Removed

* Nothing

### Fixed

* Nothing

## 0.2.0 - 2021-02-13

### Changed

* README.md
* composer.json
* Dot\UserAgentSniffer\Data
* Dot\UserAgentSniffer\DeviceData
* Dot\UserAgentSniffer\OsData

### Added

* CHANGELOG.md
* matomo/device-detector package

### Deprecated

* piwik/device-detector

### Removed

* piwik/device-detector

### Fixed

* Nothing

# dot-user-agent-sniffer

Dotkernel component based on `matomo/device-detector`, providing details about a device by parsing a user agent.

> `dotkernel/dot-user-agent-sniffer` is a wrapper on top of [matomo/device-detector](https://github.com/matomo-org/device-detector)

## Documentation

Documentation is available at: https://docs.dotkernel.org/dot-user-agent-sniffer/.

## Badges

![OSS Lifecycle](https://img.shields.io/osslifecycle/dotkernel/dot-user-agent-sniffer)
![PHP from Packagist (specify version)](https://img.shields.io/packagist/php-v/dotkernel/dot-user-agent-sniffer/3.10.0)

[![GitHub issues](https://img.shields.io/github/issues/dotkernel/dot-user-agent-sniffer)](https://github.com/dotkernel/dot-user-agent-sniffer/issues)
[![GitHub forks](https://img.shields.io/github/forks/dotkernel/dot-user-agent-sniffer)](https://github.com/dotkernel/dot-user-agent-sniffer/network)
[![GitHub stars](https://img.shields.io/github/stars/dotkernel/dot-user-agent-sniffer)](https://github.com/dotkernel/dot-user-agent-sniffer/stargazers)
[![GitHub license](https://img.shields.io/github/license/dotkernel/dot-user-agent-sniffer)](https://github.com/dotkernel/dot-user-agent-sniffer/blob/3.x/LICENSE)

[![Build Static](https://github.com/dotkernel/dot-user-agent-sniffer/actions/workflows/continuous-integration.yml/badge.svg?branch=3.x)](https://github.com/dotkernel/dot-user-agent-sniffer/actions/workflows/continuous-integration.yml)
[![codecov](https://codecov.io/gh/dotkernel/dot-user-agent-sniffer/graph/badge.svg?token=HZKFRQWDSV)](https://codecov.io/gh/dotkernel/dot-user-agent-sniffer)
[![PHPStan](https://github.com/dotkernel/dot-user-agent-sniffer/actions/workflows/static-analysis.yml/badge.svg?branch=3.x)](https://github.com/dotkernel/dot-user-agent-sniffer/actions/workflows/static-analysis.yml)

## Install

You can install this library by running the following command:

```shell
composer require dotkernel/dot-user-agent-sniffer
```

After you install the package, add `Dot\UserAgentSniffer\ConfigProvider::class,` to the `config/config.php` file of your application.

## Usage example

```php
<?php

declare(strict_types=1);

namespace Api\Example\Service;

use Dot\UserAgentSniffer\Data\DeviceData;
use Dot\UserAgentSniffer\Service\DeviceServiceInterface;

class MyService
{
    public function __construct(
        private DeviceServiceInterface $deviceService,
    ) {
    }

    public function myMethod(string $userAgent): DeviceData
    {
        return $this->deviceService->getDetails($userAgent);
    }
}
```

Each call returns a new `Dot\UserAgentSniffer\Data\DeviceData` object. Use its getters to read the details:

```php
$deviceData = $myService->myMethod($userAgent);

$deviceData->getType();
$deviceData->isMobile();
$deviceData->getOs()->getName();
$deviceData->getClient()->getName();
```

To get the details as an array, call `getArrayCopy()`:

```php
$details = $myService->myMethod($userAgent)->getArrayCopy();
```

For example, use this user agent:

```text
Mozilla/5.0 (iPhone; CPU iPhone OS 13_2 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/78.0.3904.84 Mobile/15E148 Safari/604.1
```

The array has this content:

```php
[
    'type'     => 'smartphone',
    'brand'    => 'Apple',
    'model'    => 'iPhone',
    'isMobile' => true,
    'isBot'    => false,
    'os'       => [
        'name'      => 'iOS',
        'shortName' => 'IOS',
        'version'   => '13.2',
        'platform'  => '',
        'family'    => 'iOS',
    ],
    'client'   => [
        'type'          => 'browser',
        'name'          => 'Chrome Mobile iOS',
        'shortName'     => 'CI',
        'version'       => '78.0',
        'engine'        => 'WebKit',
        'engineVersion' => '605.1.15',
        'family'        => 'Chrome',
    ],
]
```

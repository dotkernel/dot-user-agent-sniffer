# Usage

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

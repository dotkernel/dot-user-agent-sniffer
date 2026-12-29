<?php

declare(strict_types=1);

namespace Dot\UserAgentSniffer\Service;

use DeviceDetector\DeviceDetector;
use Dot\UserAgentSniffer\Data\DeviceData;

use function is_array;

class DeviceService implements DeviceServiceInterface
{
    protected DeviceDetector $deviceDetector;
    protected DeviceData $deviceData;

    public function __construct(DeviceDetector $deviceDetector, DeviceData $deviceData)
    {
        $this->deviceDetector = $deviceDetector;
        $this->deviceData     = $deviceData;
    }

    public function getDetails(string $userAgent): DeviceData
    {
        $this->deviceDetector->setUserAgent($userAgent);
        $this->deviceDetector->parse();

        $type  = $this->deviceDetector->getDeviceName();
        $brand = $this->deviceDetector->getBrandName();
        $model = $this->deviceDetector->getModel();

        $client = $this->deviceDetector->getClient();
        $os     = $this->deviceDetector->getOs();

        $deviceData = clone $this->deviceData;
        $deviceData
            ->setType(empty($type) ? null : $type)
            ->setBrand(empty($brand) ? null : $brand)
            ->setModel(empty($model) ? null : $model)
            ->setIsBot($this->deviceDetector->isBot())
            ->setIsMobile($this->deviceDetector->isMobile());
        $deviceData->getClient()->exchangeArray(is_array($client) ? $client : null);
        $deviceData->getOs()->exchangeArray(is_array($os) ? $os : null);

        return $deviceData;
    }
}

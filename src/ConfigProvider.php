<?php

declare(strict_types=1);

namespace Dot\UserAgentSniffer;

use Dot\UserAgentSniffer\Factory\DeviceServiceFactory;
use Dot\UserAgentSniffer\Service\DeviceService;
use Dot\UserAgentSniffer\Service\DeviceServiceInterface;

class ConfigProvider
{
    /**
     * @return array{
     *     dependencies: array{
     *         factories: array<class-string, class-string>,
     *         aliases: array<class-string, class-string>,
     *     },
     * }
     */
    public function __invoke(): array
    {
        return [
            'dependencies' => $this->getDependencies(),
        ];
    }

    /**
     * @return array{
     *     factories: array<class-string, class-string>,
     *     aliases: array<class-string, class-string>,
     * }
     */
    public function getDependencies(): array
    {
        return [
            'factories' => [
                DeviceService::class => DeviceServiceFactory::class,
            ],
            'aliases'   => [
                DeviceServiceInterface::class => DeviceService::class,
            ],
        ];
    }
}

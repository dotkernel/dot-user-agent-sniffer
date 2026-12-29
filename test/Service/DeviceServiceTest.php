<?php

declare(strict_types=1);

namespace DotTest\UserAgentSniffer\Service;

use DeviceDetector\DeviceDetector;
use Dot\UserAgentSniffer\Data\DeviceData;
use Dot\UserAgentSniffer\Service\DeviceService;
use PHPUnit\Framework\TestCase;

class DeviceServiceTest extends TestCase
{
    private const TYPE_SMARTPHONE = 'smartphone';
    private const TYPE_BROWSER    = 'browser';

    private DeviceService $subject;

    public function testGetDetailsReturnsNewObjectForEachCall(): void
    {
        $this->subject = new DeviceService(new DeviceDetector(), new DeviceData());

        $iphone  = $this->subject->getDetails(
            'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2 like Mac OS X) AppleWebKit/605.1.15'
            . ' (KHTML, like Gecko) CriOS/78.0.3904.84 Mobile/15E148 Safari/604.1'
        );
        $windows = $this->subject->getDetails(
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:134.0) Gecko/20100101 Firefox/134.0'
        );

        $this->assertNotSame($iphone, $windows);
        $this->assertSame(self::TYPE_SMARTPHONE, $iphone->getType());
        $this->assertSame('Apple', $iphone->getBrand());
        $this->assertSame('iPhone', $iphone->getModel());
        $this->assertTrue($iphone->isMobile());
        $this->assertSame('iOS', $iphone->getOs()->getName());
        $this->assertSame('Chrome Mobile iOS', $iphone->getClient()->getName());
        $this->assertSame('desktop', $windows->getType());
        $this->assertSame('Windows', $windows->getOs()->getName());
    }

    public function testInvalidUserAgent(): void
    {
        $userAgent     = 'invalid user agent';
        $this->subject = new DeviceService(new DeviceDetector(), new DeviceData());

        $data = $this->subject->getDetails($userAgent);

        $this->assertNull($data->getType());
        $this->assertNull($data->getBrand());
        $this->assertNull($data->getModel());
        $this->assertNull($data->getOs()->getName());
        $this->assertNull($data->getOs()->getShortName());
        $this->assertNull($data->getOs()->getVersion());
        $this->assertNull($data->getOs()->getPlatform());
        $this->assertNull($data->getOs()->getFamily());
        $this->assertTrue($data->isBot());
        $this->assertFalse($data->isMobile());
    }

    public function testValidUserAgent(): void
    {
        $userAgent     = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:134.0) Gecko/20100101 Firefox/134.0';
        $this->subject = new DeviceService(new DeviceDetector(), new DeviceData());

        $data = $this->subject->getDetails($userAgent);

        $this->assertEquals(self::TYPE_BROWSER, $data->getClient()->getType());
        $this->assertEquals('Firefox', $data->getClient()->getName());
        $this->assertEquals('Firefox', $data->getClient()->getFamily());
        $this->assertFalse($data->isBot());
        $this->assertFalse($data->isMobile());
    }

    public function testBotUserAgent(): void
    {
        $userAgent     = 'Mozilla/5.0 (compatible; Googlebot/2.1; +https://www.google.com/bot.html)';
        $this->subject = new DeviceService(new DeviceDetector(), new DeviceData());

        $data = $this->subject->getDetails($userAgent);

        $this->assertTrue($data->isBot());
    }
}

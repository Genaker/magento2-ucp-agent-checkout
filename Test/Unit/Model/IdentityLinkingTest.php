<?php
declare(strict_types=1);

namespace Genaker\Ucp\Test\Unit\Model;

use Genaker\Ucp\Model\IdentityLinking;
use Magento\Framework\UrlInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Log\LoggerInterface;

/**
 * Unit test for IdentityLinking
 */
class IdentityLinkingTest extends TestCase
{
    public function testIdentityLinkingClassExists(): void
    {
        $this->assertTrue(class_exists('Genaker\Ucp\Model\IdentityLinking'));
        $this->assertTrue(interface_exists('Genaker\Ucp\Api\IdentityLinkingInterface'));
    }

    public function testGetAuthorizationUrl(): void
    {
        $urlBuilder = $this->createMock(UrlInterface::class);
        $urlBuilder->method('getUrl')->willReturn('https://example.com/ucp/identity/authorize?client_id=test');

        $scopeConfig = $this->createMock(ScopeConfigInterface::class);
        $scopeConfig->method('getValue')->willReturn('test_client_id');

        $logger = $this->createMock(LoggerInterface::class);

        $identityLinking = new IdentityLinking($urlBuilder, $scopeConfig, $logger);
        $authUrl = $identityLinking->getAuthorizationUrl('https://example.com/callback');

        $this->assertNotEmpty($authUrl);
        $this->assertStringContainsString('ucp/identity/authorize', $authUrl);
    }

    public function testExchangeCodeForToken(): void
    {
        $urlBuilder = $this->createMock(UrlInterface::class);
        $scopeConfig = $this->createMock(ScopeConfigInterface::class);
        $scopeConfig->method('getValue')->willReturn('test_client_id');
        $logger = $this->createMock(LoggerInterface::class);

        $identityLinking = new IdentityLinking($urlBuilder, $scopeConfig, $logger);
        $tokenData = $identityLinking->exchangeCodeForToken('auth_code_123', 'https://example.com/callback');

        $this->assertIsArray($tokenData);
        $this->assertArrayHasKey('access_token', $tokenData);
        $this->assertArrayHasKey('token_type', $tokenData);
        $this->assertEquals('Bearer', $tokenData['token_type']);
    }
}

<?php
declare(strict_types=1);

namespace Genaker\Ucp\Test\Integration;

use Genaker\Ucp\Api\IdentityLinkingInterface;
use Magento\Framework\App\Bootstrap;
use Magento\Framework\App\State;
use PHPUnit\Framework\TestCase;

/**
 * Integration test for IdentityLinking
 */
class IdentityLinkingIntegrationTest extends TestCase
{
    private static $objectManager;
    private IdentityLinkingInterface $identityLinking;

    public static function setUpBeforeClass(): void
    {
        require __DIR__ . '/../../../../../../app/bootstrap.php';
        $bootstrap = Bootstrap::create(BP, $_SERVER);
        self::$objectManager = $bootstrap->getObjectManager();
        
        try {
            $appState = self::$objectManager->get(State::class);
            $appState->setAreaCode(\Magento\Framework\App\Area::AREA_GLOBAL);
        } catch (\Exception $e) {
            // Area code already set
        }
    }

    protected function setUp(): void
    {
        $this->identityLinking = self::$objectManager->get(IdentityLinkingInterface::class);
    }

    public function testGetAuthorizationUrl(): void
    {
        // This will throw exception if client_id not configured, which is expected
        try {
            $authUrl = $this->identityLinking->getAuthorizationUrl('https://example.com/callback');
            $this->assertNotEmpty($authUrl);
            $this->assertStringContainsString('ucp/identity/authorize', $authUrl);
        } catch (\RuntimeException $e) {
            // Expected if not configured
            $this->assertStringContainsString('not configured', $e->getMessage());
        }
    }

    public function testExchangeCodeForToken(): void
    {
        // This will throw exception if credentials not configured, which is expected
        try {
            $tokenData = $this->identityLinking->exchangeCodeForToken('test_code', 'https://example.com/callback');
            $this->assertIsArray($tokenData);
            $this->assertArrayHasKey('access_token', $tokenData);
            $this->assertEquals('Bearer', $tokenData['token_type']);
        } catch (\RuntimeException $e) {
            // Expected if not configured
            $this->assertStringContainsString('not configured', $e->getMessage());
        }
    }
}

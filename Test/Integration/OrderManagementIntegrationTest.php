<?php
declare(strict_types=1);

namespace Genaker\Ucp\Test\Integration;

use Genaker\Ucp\Api\OrderManagementInterface;
use Magento\Framework\App\Bootstrap;
use Magento\Framework\App\State;
use PHPUnit\Framework\TestCase;

/**
 * Integration test for OrderManagement
 */
class OrderManagementIntegrationTest extends TestCase
{
    private static $objectManager;
    private OrderManagementInterface $orderManagement;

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
        $this->orderManagement = self::$objectManager->get(OrderManagementInterface::class);
    }

    public function testRegisterWebhook(): void
    {
        $webhookId = $this->orderManagement->registerWebhook('https://example.com/webhook');

        $this->assertNotEmpty($webhookId);
        $this->assertStringStartsWith('webhook_', $webhookId);
    }

    public function testSendOrderEvent(): void
    {
        // This will log a warning if webhook URL is not configured, which is expected
        $this->orderManagement->sendOrderEvent('123', 'shipped', ['tracking_number' => 'TRACK123']);
        
        // Just verify method doesn't throw exception
        $this->assertTrue(true);
    }
}

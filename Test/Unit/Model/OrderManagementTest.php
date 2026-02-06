<?php
declare(strict_types=1);

namespace Genaker\Ucp\Test\Unit\Model;

use Genaker\Ucp\Model\OrderManagement;
use Magento\Framework\App\Config\ScopeConfigInterface;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Log\LoggerInterface;

/**
 * Unit test for OrderManagement
 */
class OrderManagementTest extends TestCase
{
    public function testOrderManagementClassExists(): void
    {
        $this->assertTrue(class_exists('Genaker\Ucp\Model\OrderManagement'));
        $this->assertTrue(interface_exists('Genaker\Ucp\Api\OrderManagementInterface'));
    }

    public function testRegisterWebhook(): void
    {
        $scopeConfig = $this->createMock(ScopeConfigInterface::class);
        $logger = $this->createMock(LoggerInterface::class);

        $orderManagement = new OrderManagement($scopeConfig, $logger);
        $webhookId = $orderManagement->registerWebhook('https://example.com/webhook');

        $this->assertStringStartsWith('webhook_', $webhookId);
    }
}

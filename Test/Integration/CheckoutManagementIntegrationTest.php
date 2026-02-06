<?php
declare(strict_types=1);

namespace Genaker\Ucp\Test\Integration;

use Genaker\Ucp\Api\CheckoutManagementInterface;
use Genaker\Ucp\Api\Data\CheckoutInterface;
use Magento\Framework\App\Bootstrap;
use Magento\Framework\App\State;
use PHPUnit\Framework\TestCase;

/**
 * Integration test for CheckoutManagement
 */
class CheckoutManagementIntegrationTest extends TestCase
{
    private static $objectManager;
    private CheckoutManagementInterface $checkoutManagement;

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
        $this->checkoutManagement = self::$objectManager->get(CheckoutManagementInterface::class);
    }

    public function testCreateCheckout(): void
    {
        $checkoutData = [
            'line_items' => [],
            'currency' => 'USD',
            'buyer' => [
                'email' => 'test@example.com',
            ],
        ];

        $checkout = $this->checkoutManagement->createCheckout($checkoutData);

        $this->assertInstanceOf(CheckoutInterface::class, $checkout);
        $this->assertNotEmpty($checkout->getCheckoutId());
        $this->assertEquals('USD', $checkout->getCurrency());
        $this->assertIsArray($checkout->getLineItems());
        $this->assertIsArray($checkout->getTotals());
    }

    public function testGetCheckout(): void
    {
        $checkoutData = [
            'line_items' => [],
            'currency' => 'USD',
        ];

        $createdCheckout = $this->checkoutManagement->createCheckout($checkoutData);
        $checkoutId = $createdCheckout->getCheckoutId();

        $retrievedCheckout = $this->checkoutManagement->getCheckout($checkoutId);

        $this->assertInstanceOf(CheckoutInterface::class, $retrievedCheckout);
        $this->assertEquals($checkoutId, $retrievedCheckout->getCheckoutId());
    }

    public function testUpdateCheckout(): void
    {
        $checkoutData = [
            'line_items' => [],
            'currency' => 'USD',
        ];

        $createdCheckout = $this->checkoutManagement->createCheckout($checkoutData);
        $checkoutId = $createdCheckout->getCheckoutId();

        $updates = [
            'buyer' => [
                'email' => 'updated@example.com',
            ],
        ];

        $updatedCheckout = $this->checkoutManagement->updateCheckout($checkoutId, $updates);

        $this->assertInstanceOf(CheckoutInterface::class, $updatedCheckout);
        $this->assertEquals($checkoutId, $updatedCheckout->getCheckoutId());
    }

    public function testCancelCheckout(): void
    {
        $checkoutData = [
            'line_items' => [],
            'currency' => 'USD',
        ];

        $createdCheckout = $this->checkoutManagement->createCheckout($checkoutData);
        $checkoutId = $createdCheckout->getCheckoutId();

        $canceledCheckout = $this->checkoutManagement->cancelCheckout($checkoutId);

        $this->assertInstanceOf(CheckoutInterface::class, $canceledCheckout);
        $this->assertEquals('canceled', $canceledCheckout->getStatus());
    }
}

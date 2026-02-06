<?php
declare(strict_types=1);

namespace Genaker\Ucp\Test\Integration;

use Genaker\Ucp\Block\Product\View\JsonLd;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Framework\App\Bootstrap;
use Magento\Framework\App\State;
use Magento\Framework\Registry;
use PHPUnit\Framework\TestCase;

/**
 * Test JSON-LD structured data on product pages
 */
class ProductJsonLdTest extends TestCase
{
    private static $objectManager;
    private ProductRepositoryInterface $productRepository;
    private Registry $registry;

    public static function setUpBeforeClass(): void
    {
        require __DIR__ . '/../../../../../../app/bootstrap.php';
        $bootstrap = Bootstrap::create(BP, $_SERVER);
        self::$objectManager = $bootstrap->getObjectManager();
        
        try {
            $appState = self::$objectManager->get(State::class);
            $appState->setAreaCode(\Magento\Framework\App\Area::AREA_FRONTEND);
        } catch (\Exception $e) {
            // Area code already set
        }
    }

    protected function setUp(): void
    {
        $this->productRepository = self::$objectManager->get(ProductRepositoryInterface::class);
        $this->registry = self::$objectManager->get(Registry::class);
    }

    /**
     * Test JSON-LD generation for product with native_commerce enabled
     */
    public function testJsonLdGeneration(): void
    {
        // Find a product
        $searchCriteriaBuilder = self::$objectManager->get(\Magento\Framework\Api\SearchCriteriaBuilder::class);
        $searchCriteria = $searchCriteriaBuilder
            ->setPageSize(1)
            ->create();
        
        $products = $this->productRepository->getList($searchCriteria)->getItems();
        
        if (empty($products)) {
            $this->markTestSkipped('No products found to test');
            return;
        }

        $product = reset($products);
        
        // Register product in registry (simulating product view page)
        $this->registry->register('current_product', $product);

        // Create block using block factory
        $blockFactory = self::$objectManager->get(\Magento\Framework\View\Element\BlockFactory::class);
        $block = $blockFactory->createBlock(
            JsonLd::class,
            ['data' => []]
        );

        // Test shouldDisplay logic
        $shouldDisplay = $block->shouldDisplay();
        
        // If native_commerce is enabled and product is valid, JSON-LD should be generated
        $nativeCommerce = (bool) $product->getData('native_commerce');
        $isInStock = $product->isAvailable();
        $price = (float) $product->getFinalPrice();

        if ($nativeCommerce && $isInStock && $price > 0) {
            $this->assertTrue($shouldDisplay, 'JSON-LD should be displayed for valid products');
            
            $jsonLd = $block->getJsonLd();
            $this->assertNotEmpty($jsonLd, 'JSON-LD should not be empty');
            
            $data = json_decode($jsonLd, true);
            $this->assertIsArray($data, 'JSON-LD should be valid JSON');
            $this->assertEquals('Product', $data['@type'], 'Type should be Product');
            $this->assertArrayHasKey('offers', $data, 'Offers should be present');
            
            $offers = $data['offers'];
            $this->assertArrayHasKey('checkoutCapability', $offers, 'checkoutCapability should be present');
            $this->assertArrayHasKey('native_commerce', $offers, 'native_commerce should be present');
            $this->assertTrue($offers['native_commerce'], 'native_commerce should be true');
            $this->assertStringContainsString('/.well-known/ucp', $offers['checkoutCapability'],
                'checkoutCapability should point to UCP endpoint');
        } else {
            // Product doesn't meet criteria - JSON-LD should not be displayed
            $this->assertFalse($shouldDisplay, 'JSON-LD should not be displayed for invalid products');
        }

        // Cleanup
        $this->registry->unregister('current_product');
    }

    /**
     * Test that JSON-LD includes required schema.org fields
     */
    public function testJsonLdSchemaCompliance(): void
    {
        // Cleanup any existing registry entry
        try {
            $this->registry->unregister('current_product');
        } catch (\Exception $e) {
            // Ignore if not registered
        }

        $searchCriteriaBuilder = self::$objectManager->get(\Magento\Framework\Api\SearchCriteriaBuilder::class);
        $searchCriteria = $searchCriteriaBuilder
            ->setPageSize(1)
            ->create();
        
        $products = $this->productRepository->getList($searchCriteria)->getItems();
        
        if (empty($products)) {
            $this->markTestSkipped('No products found');
            return;
        }

        $product = reset($products);
        $this->registry->register('current_product', $product);

        $blockFactory = self::$objectManager->get(\Magento\Framework\View\Element\BlockFactory::class);
        $block = $blockFactory->createBlock(
            JsonLd::class,
            ['data' => []]
        );

        if (!$block->shouldDisplay()) {
            $this->markTestSkipped('Product does not meet criteria for JSON-LD display');
            $this->registry->unregister('current_product');
            return;
        }

        $jsonLd = $block->getJsonLd();
        $this->assertNotEmpty($jsonLd, 'JSON-LD should be generated');
        
        $data = json_decode($jsonLd, true);
        $this->assertIsArray($data, 'JSON-LD should be valid JSON');

        // Verify schema.org compliance
        $this->assertEquals('https://schema.org/', $data['@context'],
            'Context must be schema.org');
        $this->assertArrayHasKey('name', $data, 'Product name must be present');
        $this->assertArrayHasKey('sku', $data, 'Product SKU must be present');
        $this->assertArrayHasKey('offers', $data, 'Offers must be present');
        
        $offers = $data['offers'];
        $this->assertEquals('Offer', $offers['@type'], 'Offers type must be Offer');
        $this->assertArrayHasKey('price', $offers, 'Price must be present');
        $this->assertArrayHasKey('priceCurrency', $offers, 'Price currency must be present');
        $this->assertArrayHasKey('availability', $offers, 'Availability must be present');

        $this->registry->unregister('current_product');
    }
}

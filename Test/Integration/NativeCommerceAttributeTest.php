<?php
declare(strict_types=1);

namespace Genaker\Ucp\Test\Integration;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\Product;
use Magento\Eav\Model\Config;
use Magento\Framework\App\Bootstrap;
use Magento\Framework\App\State;
use PHPUnit\Framework\TestCase;

/**
 * Test native_commerce attribute
 */
class NativeCommerceAttributeTest extends TestCase
{
    private static $objectManager;
    private Config $eavConfig;
    private ProductRepositoryInterface $productRepository;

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
        $this->eavConfig = self::$objectManager->get(Config::class);
        $this->productRepository = self::$objectManager->get(ProductRepositoryInterface::class);
    }

    /**
     * Test that native_commerce attribute exists
     */
    public function testNativeCommerceAttributeExists(): void
    {
        $attribute = $this->eavConfig->getAttribute(Product::ENTITY, 'native_commerce');
        
        $this->assertNotNull($attribute, 'native_commerce attribute must exist');
        $this->assertEquals('native_commerce', $attribute->getAttributeCode(),
            'Attribute code must be native_commerce');
        $this->assertEquals('boolean', $attribute->getFrontendInput(),
            'Attribute input type must be boolean');
    }

    /**
     * Test that native_commerce defaults to enabled for products
     */
    public function testNativeCommerceDefaultValue(): void
    {
        // Try to find an existing product
        $searchCriteriaBuilder = self::$objectManager->get(\Magento\Framework\Api\SearchCriteriaBuilder::class);
        $searchCriteria = $searchCriteriaBuilder
            ->setPageSize(1)
            ->create();
        
        $products = $this->productRepository->getList($searchCriteria)->getItems();
        
        if (!empty($products)) {
            $product = reset($products);
            $nativeCommerce = $product->getData('native_commerce');
            
            // Value should be 1 (enabled) or null (will default to 1)
            $this->assertTrue(
                $nativeCommerce === null || $nativeCommerce == 1,
                'native_commerce should default to enabled (1) or be null (will default to 1)'
            );
        } else {
            $this->markTestSkipped('No products found to test');
        }
    }

    /**
     * Test that native_commerce attribute is available in product feeds
     */
    public function testNativeCommerceInProductFeed(): void
    {
        $attribute = $this->eavConfig->getAttribute(Product::ENTITY, 'native_commerce');
        
        // Verify attribute is configured for product listing/feeds
        $this->assertTrue(
            $attribute->getUsedInProductListing() || $attribute->getIsVisible(),
            'native_commerce should be available in product feeds'
        );
    }
}

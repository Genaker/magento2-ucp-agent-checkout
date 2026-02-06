<?php
/**
 * @category    Genaker
 * @copyright   Copyright (c) 2026 Genaker
 */

namespace Genaker\Ucp\Observer\Product;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Catalog\Model\Product;

/**
 * Observer to ensure native_commerce is enabled for products
 */
class SaveAfter implements ObserverInterface
{
    /**
     * Execute observer
     *
     * @param Observer $observer
     * @return void
     */
    public function execute(Observer $observer): void
    {
        /** @var Product $product */
        $product = $observer->getEvent()->getProduct();
        
        // Ensure native_commerce is enabled if not explicitly set
        if ($product->getData('native_commerce') === null || $product->getData('native_commerce') === '') {
            $product->setData('native_commerce', 1);
            // Save again if needed (but avoid infinite loop)
            if (!$product->hasDataChanges()) {
                $product->getResource()->saveAttribute($product, 'native_commerce');
            }
        }
    }
}

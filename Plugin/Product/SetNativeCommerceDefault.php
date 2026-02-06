<?php
/**
 * @category    Genaker
 * @copyright   Copyright (c) 2026 Genaker
 */

namespace Genaker\Ucp\Plugin\Product;

use Magento\Catalog\Model\Product;

/**
 * Plugin to ensure native_commerce is enabled by default for new products
 */
class SetNativeCommerceDefault
{
    /**
     * Set native_commerce to enabled by default for new products
     *
     * @param Product $subject
     * @return array
     */
    public function beforeSave(Product $subject): array
    {
        // If native_commerce is not set, default to enabled (1)
        if ($subject->hasData('native_commerce') === false || $subject->getData('native_commerce') === null) {
            $subject->setData('native_commerce', 1);
        }
        
        return [];
    }

    /**
     * Ensure native_commerce defaults to enabled when loading product
     *
     * @param Product $subject
     * @param Product $result
     * @return Product
     */
    public function afterLoad(Product $subject, Product $result): Product
    {
        // If native_commerce is null or not set, default to enabled
        if ($result->getData('native_commerce') === null) {
            $result->setData('native_commerce', 1);
        }
        
        return $result;
    }
}

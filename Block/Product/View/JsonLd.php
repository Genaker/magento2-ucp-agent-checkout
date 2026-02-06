<?php
/**
 * @category    Genaker
 * @copyright   Copyright (c) 2026 Genaker
 */

namespace Genaker\Ucp\Block\Product\View;

use Magento\Catalog\Model\Product;
use Magento\Framework\Registry;
use Magento\Framework\View\Element\Template;
use Magento\Store\Model\StoreManagerInterface;

/**
 * JSON-LD structured data block for product pages
 * Adds checkoutCapability and native_commerce to schema.org/Product markup
 */
class JsonLd extends Template
{
    public function __construct(
        Template\Context $context,
        private readonly Registry $registry,
        private readonly StoreManagerInterface $storeManager,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Get product
     *
     * @return Product|null
     */
    public function getProduct(): ?Product
    {
        return $this->registry->registry('current_product');
    }

    /**
     * Generate JSON-LD structured data
     *
     * @return string JSON-LD string
     */
    public function getJsonLd(): string
    {
        $product = $this->getProduct();
        if (!$product) {
            return '';
        }

        // Only include native_commerce if product is enabled for UCP
        $nativeCommerce = (bool) $product->getData('native_commerce');
        
        // Only show checkout capability if:
        // 1. native_commerce is enabled
        // 2. Product is in stock
        // 3. Price is greater than 0
        $isInStock = $product->isAvailable();
        $price = (float) $product->getFinalPrice();
        $hasValidPrice = $price > 0;

        if (!$nativeCommerce || !$isInStock || !$hasValidPrice) {
            return ''; // Don't include checkout capability
        }

        $baseUrl = rtrim($this->storeManager->getStore()->getBaseUrl(), '/');
        $checkoutCapabilityUrl = $baseUrl . '/.well-known/ucp';

        // Build offers object with UCP checkout capability
        $offers = [
            '@type' => 'Offer',
            'price' => number_format($price, 2, '.', ''),
            'priceCurrency' => $this->storeManager->getStore()->getCurrentCurrencyCode(),
            'availability' => $isInStock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
        ];

        // Add UCP-specific fields
        $offers['checkoutCapability'] = $checkoutCapabilityUrl;
        $offers['native_commerce'] = true;

        // Build product JSON-LD
        $jsonLd = [
            '@context' => 'https://schema.org/',
            '@type' => 'Product',
            'name' => $product->getName(),
            'sku' => $product->getSku(),
            'offers' => $offers,
        ];

        // Add additional product data if available
        if ($product->getDescription()) {
            $jsonLd['description'] = strip_tags($product->getDescription());
        }

        if ($product->getImage()) {
            $imageUrl = $this->storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA)
                . 'catalog/product' . $product->getImage();
            $jsonLd['image'] = $imageUrl;
        }

        return json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }

    /**
     * Check if JSON-LD should be displayed
     *
     * @return bool
     */
    public function shouldDisplay(): bool
    {
        $product = $this->getProduct();
        if (!$product) {
            return false;
        }

        $nativeCommerce = (bool) $product->getData('native_commerce');
        $isInStock = $product->isAvailable();
        $price = (float) $product->getFinalPrice();

        return $nativeCommerce && $isInStock && $price > 0;
    }
}

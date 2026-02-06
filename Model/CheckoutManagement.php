<?php
/**
 * @category    Genaker
 * @copyright   Copyright (c) 2026 Genaker
 */

namespace Genaker\Ucp\Model;

use Genaker\Ucp\Api\CheckoutManagementInterface;
use Genaker\Ucp\Api\Data\CheckoutInterface;
use Genaker\Ucp\Model\Data\Checkout;
use Magento\Quote\Api\CartManagementInterface;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Model\QuoteFactory;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\UrlInterface;
use Psr\Log\LoggerInterface;

/**
 * UCP Checkout Management Implementation
 */
class CheckoutManagement implements CheckoutManagementInterface
{
    private const STATUS_INCOMPLETE = 'incomplete';
    private const STATUS_READY_FOR_COMPLETE = 'ready_for_complete';
    private const STATUS_COMPLETE_IN_PROGRESS = 'complete_in_progress';
    private const STATUS_COMPLETED = 'completed';
    private const STATUS_CANCELED = 'canceled';

    public function __construct(
        private readonly QuoteFactory $quoteFactory,
        private readonly CartRepositoryInterface $cartRepository,
        private readonly CartManagementInterface $cartManagement,
        private readonly StoreManagerInterface $storeManager,
        private readonly UrlInterface $urlBuilder,
        private readonly LoggerInterface $logger
    ) {
    }

    /**
     * Create checkout session
     *
     * @param array $checkoutData
     * @return CheckoutInterface
     */
    public function createCheckout(array $checkoutData): CheckoutInterface
    {
        try {
            $storeId = $this->storeManager->getStore()->getId();
            $quote = $this->quoteFactory->create();
            $quote->setStoreId($storeId);

            // Add line items to quote
            if (isset($checkoutData['line_items']) && is_array($checkoutData['line_items'])) {
                foreach ($checkoutData['line_items'] as $item) {
                    $product = $this->getProduct($item['product_id'] ?? $item['sku'] ?? '');
                    $quote->addProduct($product, $item['quantity'] ?? 1);
                }
            }

            // Set buyer information
            if (isset($checkoutData['buyer'])) {
                $buyer = $checkoutData['buyer'];
                if (isset($buyer['email'])) {
                    $quote->setCustomerEmail($buyer['email']);
                }
            }

            $quote->collectTotals();
            $this->cartRepository->save($quote);

            $checkoutId = 'ucp_' . $quote->getId();
            $currency = $checkoutData['currency'] ?? $this->storeManager->getStore()->getCurrentCurrencyCode();

            return $this->buildCheckoutResponse($checkoutId, $quote, $currency);
        } catch (\Exception $e) {
            $this->logger->error('UCP Checkout creation failed: ' . $e->getMessage());
            throw new \RuntimeException('Failed to create checkout: ' . $e->getMessage());
        }
    }

    /**
     * Get checkout session
     *
     * @param string $checkoutId
     * @return CheckoutInterface
     */
    public function getCheckout(string $checkoutId): CheckoutInterface
    {
        $quoteId = $this->extractQuoteId($checkoutId);
        $quote = $this->cartRepository->get($quoteId);
        $currency = $this->storeManager->getStore()->getCurrentCurrencyCode();

        $checkout = $this->buildCheckoutResponse($checkoutId, $quote, $currency);
        
        // If quote is inactive and has no items, it was likely canceled
        if (!$quote->getIsActive() && !$quote->hasItems()) {
            $checkout->setData(CheckoutInterface::STATUS, self::STATUS_CANCELED);
        }
        
        return $checkout;
    }

    /**
     * Update checkout session
     *
     * @param string $checkoutId
     * @param array $updates
     * @return CheckoutInterface
     */
    public function updateCheckout(string $checkoutId, array $updates): CheckoutInterface
    {
        $quoteId = $this->extractQuoteId($checkoutId);
        $quote = $this->cartRepository->get($quoteId);

        // Update line items
        if (isset($updates['line_items'])) {
            $quote->removeAllItems();
            foreach ($updates['line_items'] as $item) {
                $product = $this->getProduct($item['product_id'] ?? $item['sku'] ?? '');
                $quote->addProduct($product, $item['quantity'] ?? 1);
            }
        }

        // Update buyer information
        if (isset($updates['buyer'])) {
            $buyer = $updates['buyer'];
            if (isset($buyer['email'])) {
                $quote->setCustomerEmail($buyer['email']);
            }
        }

        $quote->collectTotals();
        $this->cartRepository->save($quote);

        $currency = $updates['currency'] ?? $this->storeManager->getStore()->getCurrentCurrencyCode();
        return $this->buildCheckoutResponse($checkoutId, $quote, $currency);
    }

    /**
     * Complete checkout session
     *
     * @param string $checkoutId
     * @return CheckoutInterface
     */
    public function completeCheckout(string $checkoutId): CheckoutInterface
    {
        $quoteId = $this->extractQuoteId($checkoutId);
        $quote = $this->cartRepository->get($quoteId);

        if (!$quote->hasItems()) {
            throw new \RuntimeException('Cannot complete checkout: cart is empty');
        }

        try {
            $orderId = $this->cartManagement->placeOrder($quoteId);
            $currency = $this->storeManager->getStore()->getCurrentCurrencyCode();

            $checkout = $this->buildCheckoutResponse($checkoutId, $quote, $currency);
            $checkout->setData(CheckoutInterface::STATUS, self::STATUS_COMPLETED);
            $checkout->setData(CheckoutInterface::ORDER_CONFIRMATION, [
                'order_id' => (string) $orderId,
                'order_number' => (string) $orderId,
            ]);

            return $checkout;
        } catch (\Exception $e) {
            $this->logger->error('UCP Checkout completion failed: ' . $e->getMessage());
            throw new \RuntimeException('Failed to complete checkout: ' . $e->getMessage());
        }
    }

    /**
     * Cancel checkout session
     *
     * @param string $checkoutId
     * @return CheckoutInterface
     */
    public function cancelCheckout(string $checkoutId): CheckoutInterface
    {
        $quoteId = $this->extractQuoteId($checkoutId);
        $quote = $this->cartRepository->get($quoteId);

        try {
            // Remove all items and deactivate quote
            $quote->removeAllItems();
            $quote->setIsActive(false);
            $quote->collectTotals();
            $this->cartRepository->save($quote);

            $currency = $this->storeManager->getStore()->getCurrentCurrencyCode();
            $checkout = $this->buildCheckoutResponse($checkoutId, $quote, $currency);
            $checkout->setData(CheckoutInterface::STATUS, self::STATUS_CANCELED);

            return $checkout;
        } catch (\Exception $e) {
            $this->logger->error('UCP Checkout cancellation failed: ' . $e->getMessage());
            throw new \RuntimeException('Failed to cancel checkout: ' . $e->getMessage());
        }
    }

    /**
     * Build checkout response
     *
     * @param string $checkoutId
     * @param \Magento\Quote\Api\Data\CartInterface $quote
     * @param string $currency
     * @return CheckoutInterface
     */
    private function buildCheckoutResponse(string $checkoutId, $quote, string $currency): CheckoutInterface
    {
        $lineItems = [];
        foreach ($quote->getAllItems() as $item) {
            $lineItems[] = [
                'product_id' => $item->getSku(),
                'quantity' => (int) $item->getQty(),
                'unit_price' => [
                    'amount' => (string) $item->getPrice(),
                    'currency' => $currency,
                ],
            ];
        }

        $shippingAddress = $quote->getShippingAddress();
        $totals = [
            'subtotal' => [
                'amount' => (string) $quote->getSubtotal(),
                'currency' => $currency,
            ],
            'tax' => [
                'amount' => (string) ($shippingAddress ? $shippingAddress->getTaxAmount() : 0),
                'currency' => $currency,
            ],
            'total' => [
                'amount' => (string) $quote->getGrandTotal(),
                'currency' => $currency,
            ],
        ];

        // Determine status - for redirect flow, prefer ready_for_complete even for empty carts
        if (!$quote->hasItems()) {
            // Empty cart - set to incomplete to allow adding items via continue_url
            $status = self::STATUS_INCOMPLETE;
        } else {
            $status = $quote->getIsActive() ? self::STATUS_READY_FOR_COMPLETE : self::STATUS_COMPLETED;
        }

        // Build continue_url for UCP handshake (redirect to Magento cart)
        // Always provide continue_url for incomplete/ready_for_complete status
        $continueUrl = null;
        if ($status === self::STATUS_READY_FOR_COMPLETE || $status === self::STATUS_INCOMPLETE) {
            // Generate cart URL with UCP session ID for tracking
            $continueUrl = $this->urlBuilder->getUrl('checkout/cart', [
                'ucp_session' => $checkoutId,
            ]);
        }

        $links = [];
        if ($continueUrl) {
            $links[] = [
                'rel' => 'continue',
                'href' => $continueUrl,
                'method' => 'GET',
            ];
        }

        $checkout = new Checkout();
        $checkout->setData([
            CheckoutInterface::CHECKOUT_ID => $checkoutId,
            CheckoutInterface::STATUS => $status,
            CheckoutInterface::LINE_ITEMS => $lineItems,
            CheckoutInterface::BUYER => [
                'email' => $quote->getCustomerEmail(),
            ],
            CheckoutInterface::CURRENCY => $currency,
            CheckoutInterface::TOTALS => $totals,
            CheckoutInterface::MESSAGES => [],
            CheckoutInterface::LINKS => $links,
        ]);

        // Set continue_url directly in data for UCP compliance
        if ($continueUrl) {
            $checkout->setData('continue_url', $continueUrl);
        }

        return $checkout;
    }

    /**
     * Extract quote ID from checkout ID
     *
     * @param string $checkoutId
     * @return int
     */
    private function extractQuoteId(string $checkoutId): int
    {
        if (strpos($checkoutId, 'ucp_') === 0) {
            return (int) substr($checkoutId, 4);
        }
        return (int) $checkoutId;
    }

    /**
     * Get product by SKU or ID
     *
     * @param string $identifier
     * @return \Magento\Catalog\Api\Data\ProductInterface
     */
    private function getProduct(string $identifier)
    {
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $productRepository = $objectManager->get(\Magento\Catalog\Api\ProductRepositoryInterface::class);
        return $productRepository->get($identifier);
    }
}

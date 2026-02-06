<?php
/**
 * @category    Genaker
 * @copyright   Copyright (c) 2026 Genaker
 */

namespace Genaker\Ucp\Model\Data;

use Genaker\Ucp\Api\Data\CheckoutInterface;
use Magento\Framework\DataObject;

/**
 * UCP Checkout Data Model
 */
class Checkout extends DataObject implements CheckoutInterface
{
    /**
     * Get checkout ID
     *
     * @return string
     */
    public function getCheckoutId(): string
    {
        return (string) $this->getData(self::CHECKOUT_ID);
    }

    /**
     * Get status
     *
     * @return string
     */
    public function getStatus(): string
    {
        return (string) $this->getData(self::STATUS);
    }

    /**
     * Get line items
     *
     * @return array
     */
    public function getLineItems(): array
    {
        return (array) $this->getData(self::LINE_ITEMS);
    }

    /**
     * Get buyer information
     *
     * @return array
     */
    public function getBuyer(): array
    {
        return (array) $this->getData(self::BUYER);
    }

    /**
     * Get currency code
     *
     * @return string
     */
    public function getCurrency(): string
    {
        return (string) $this->getData(self::CURRENCY);
    }

    /**
     * Get totals
     *
     * @return array
     */
    public function getTotals(): array
    {
        return (array) $this->getData(self::TOTALS);
    }

    /**
     * Get messages
     *
     * @return array
     */
    public function getMessages(): array
    {
        return (array) $this->getData(self::MESSAGES);
    }

    /**
     * Get links
     *
     * @return array
     */
    public function getLinks(): array
    {
        return (array) $this->getData(self::LINKS);
    }

    /**
     * Get expiration timestamp
     *
     * @return string|null
     */
    public function getExpiresAt(): ?string
    {
        return $this->getData(self::EXPIRES_AT);
    }

    /**
     * Get order confirmation
     *
     * @return array|null
     */
    public function getOrderConfirmation(): ?array
    {
        return $this->getData(self::ORDER_CONFIRMATION);
    }
}

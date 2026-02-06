<?php
/**
 * @category    Genaker
 * @copyright   Copyright (c) 2026 Genaker
 */

namespace Genaker\Ucp\Api\Data;

/**
 * UCP Checkout Interface
 */
interface CheckoutInterface
{
    public const CHECKOUT_ID = 'checkout_id';
    public const STATUS = 'status';
    public const LINE_ITEMS = 'line_items';
    public const BUYER = 'buyer';
    public const CURRENCY = 'currency';
    public const TOTALS = 'totals';
    public const MESSAGES = 'messages';
    public const LINKS = 'links';
    public const EXPIRES_AT = 'expires_at';
    public const ORDER_CONFIRMATION = 'order_confirmation';

    /**
     * Get checkout ID
     *
     * @return string
     */
    public function getCheckoutId(): string;

    /**
     * Get status
     *
     * @return string
     */
    public function getStatus(): string;

    /**
     * Get line items
     *
     * @return array
     */
    public function getLineItems(): array;

    /**
     * Get buyer information
     *
     * @return array
     */
    public function getBuyer(): array;

    /**
     * Get currency code
     *
     * @return string
     */
    public function getCurrency(): string;

    /**
     * Get totals
     *
     * @return array
     */
    public function getTotals(): array;

    /**
     * Get messages
     *
     * @return array
     */
    public function getMessages(): array;

    /**
     * Get links
     *
     * @return array
     */
    public function getLinks(): array;

    /**
     * Get expiration timestamp
     *
     * @return string|null
     */
    public function getExpiresAt(): ?string;

    /**
     * Get order confirmation
     *
     * @return array|null
     */
    public function getOrderConfirmation(): ?array;
}

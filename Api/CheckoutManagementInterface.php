<?php
/**
 * @category    Genaker
 * @copyright   Copyright (c) 2026 Genaker
 */

namespace Genaker\Ucp\Api;

use Genaker\Ucp\Api\Data\CheckoutInterface;

/**
 * UCP Checkout Management Interface
 */
interface CheckoutManagementInterface
{
    /**
     * Create checkout session
     *
     * @param array $checkoutData
     * @return CheckoutInterface
     */
    public function createCheckout(array $checkoutData): CheckoutInterface;

    /**
     * Get checkout session
     *
     * @param string $checkoutId
     * @return CheckoutInterface
     */
    public function getCheckout(string $checkoutId): CheckoutInterface;

    /**
     * Update checkout session
     *
     * @param string $checkoutId
     * @param array $updates
     * @return CheckoutInterface
     */
    public function updateCheckout(string $checkoutId, array $updates): CheckoutInterface;

    /**
     * Complete checkout session
     *
     * @param string $checkoutId
     * @return CheckoutInterface
     */
    public function completeCheckout(string $checkoutId): CheckoutInterface;

    /**
     * Cancel checkout session
     *
     * @param string $checkoutId
     * @return CheckoutInterface
     */
    public function cancelCheckout(string $checkoutId): CheckoutInterface;
}

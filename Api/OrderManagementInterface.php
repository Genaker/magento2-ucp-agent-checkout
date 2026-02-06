<?php
/**
 * @category    Genaker
 * @copyright   Copyright (c) 2026 Genaker
 */

namespace Genaker\Ucp\Api;

/**
 * UCP Order Management Interface
 */
interface OrderManagementInterface
{
    /**
     * Register order webhook
     *
     * @param string $webhookUrl
     * @return string Webhook ID
     */
    public function registerWebhook(string $webhookUrl): string;

    /**
     * Send order event webhook
     *
     * @param string $orderId
     * @param string $eventType
     * @param array $eventData
     * @return void
     */
    public function sendOrderEvent(string $orderId, string $eventType, array $eventData): void;
}

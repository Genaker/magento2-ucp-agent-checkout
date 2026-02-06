<?php
/**
 * @category    Genaker
 * @copyright   Copyright (c) 2026 Genaker
 */

namespace Genaker\Ucp\Model;

use Genaker\Ucp\Api\OrderManagementInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Psr\Log\LoggerInterface;

/**
 * UCP Order Management Implementation
 */
class OrderManagement implements OrderManagementInterface
{
    private const XML_PATH_WEBHOOK_URL = 'ucp/order/webhook_url';

    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly LoggerInterface $logger
    ) {
    }

    /**
     * Register order webhook
     *
     * @param string $webhookUrl
     * @return string Webhook ID
     */
    public function registerWebhook(string $webhookUrl): string
    {
        $webhookId = 'webhook_' . uniqid();
        $this->logger->info('UCP Webhook registered', [
            'webhook_id' => $webhookId,
            'url' => $webhookUrl,
        ]);
        return $webhookId;
    }

    /**
     * Send order event webhook
     *
     * @param string $orderId
     * @param string $eventType
     * @param array $eventData
     * @return void
     */
    public function sendOrderEvent(string $orderId, string $eventType, array $eventData): void
    {
        $webhookUrl = $this->scopeConfig->getValue(self::XML_PATH_WEBHOOK_URL);
        if (!$webhookUrl) {
            $this->logger->warning('UCP Webhook URL not configured');
            return;
        }

        $payload = [
            'order_id' => $orderId,
            'event_type' => $eventType,
            'event_data' => $eventData,
            'timestamp' => date('c'),
        ];

        try {
            $client = new \GuzzleHttp\Client();
            $client->post($webhookUrl, [
                'json' => $payload,
                'headers' => [
                    'Content-Type' => 'application/json',
                ],
            ]);
            $this->logger->info('UCP Order event sent', [
                'order_id' => $orderId,
                'event_type' => $eventType,
            ]);
        } catch (\Exception $e) {
            $this->logger->error('UCP Webhook failed: ' . $e->getMessage());
        }
    }
}

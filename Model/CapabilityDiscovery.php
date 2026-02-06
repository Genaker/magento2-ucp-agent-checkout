<?php
/**
 * @category    Genaker
 * @copyright   Copyright (c) 2026 Genaker
 */

namespace Genaker\Ucp\Model;

use Genaker\Ucp\Api\CapabilityDiscoveryInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * UCP Capability Discovery Implementation
 */
class CapabilityDiscovery implements CapabilityDiscoveryInterface
{
    private const CAPABILITY_CHECKOUT = 'dev.ucp.shopping.checkout';
    private const CAPABILITY_ORDER = 'dev.ucp.shopping.order';
    private const CAPABILITY_IDENTITY = 'dev.ucp.identity.linking';

    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly StoreManagerInterface $storeManager
    ) {
    }

    /**
     * Get UCP capabilities manifest
     *
     * @return array Capability manifest
     */
    public function getCapabilities(): array
    {
        $baseUrl = rtrim($this->storeManager->getStore()->getBaseUrl(), '/');

        return [
            'ucp' => [
                'version' => '2026-01-11',
            ],
            'capabilities' => [
                self::CAPABILITY_CHECKOUT => [
                    'version' => '2026-01-11',
                    'transport' => [
                        'rest' => [
                            'base_url' => $baseUrl . '/rest/V1/ucp',
                            'endpoints' => [
                                'create_checkout' => [
                                    'method' => 'POST',
                                    'path' => '/checkout',
                                ],
                                'get_checkout' => [
                                    'method' => 'GET',
                                    'path' => '/checkout/{checkout_id}',
                                ],
                                'complete_checkout' => [
                                    'method' => 'POST',
                                    'path' => '/checkout/{checkout_id}/complete',
                                ],
                            ],
                        ],
                    ],
                    'payment_handlers' => [
                        'stripe' => [
                            'enabled' => true,
                        ],
                        'google_pay' => [
                            'enabled' => true,
                        ],
                    ],
                ],
                self::CAPABILITY_ORDER => [
                    'version' => '2026-01-11',
                    'transport' => [
                        'rest' => [
                            'base_url' => $baseUrl . '/rest/V1/ucp',
                            'endpoints' => [
                                'register_webhook' => [
                                    'method' => 'POST',
                                    'path' => '/webhooks/order',
                                ],
                            ],
                        ],
                    ],
                ],
                self::CAPABILITY_IDENTITY => [
                    'version' => '2026-01-11',
                    'transport' => [
                        'rest' => [
                            'base_url' => $baseUrl . '/rest/V1/ucp',
                            'endpoints' => [
                                'authorize' => [
                                    'method' => 'GET',
                                    'path' => '/identity/authorize',
                                ],
                                'token' => [
                                    'method' => 'POST',
                                    'path' => '/identity/token',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }
}

<?php
/**
 * @category    Genaker
 * @copyright   Copyright (c) 2026 Genaker
 */

namespace Genaker\Ucp\Api;

/**
 * UCP Capability Discovery Interface
 * Returns store capabilities and supported payment handlers
 */
interface CapabilityDiscoveryInterface
{
    /**
     * Get UCP capabilities manifest
     * Returns supported capabilities and payment handlers
     *
     * @return array Capability manifest
     */
    public function getCapabilities(): array;
}

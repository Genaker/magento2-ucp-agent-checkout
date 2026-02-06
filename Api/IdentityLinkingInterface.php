<?php
/**
 * @category    Genaker
 * @copyright   Copyright (c) 2026 Genaker
 */

namespace Genaker\Ucp\Api;

/**
 * UCP Identity Linking Interface
 */
interface IdentityLinkingInterface
{
    /**
     * Initiate OAuth authorization
     *
     * @param string $redirectUri
     * @param string|null $state
     * @return string Authorization URL
     */
    public function getAuthorizationUrl(string $redirectUri, ?string $state = null): string;

    /**
     * Exchange authorization code for access token
     *
     * @param string $code
     * @param string $redirectUri
     * @return array Token data
     */
    public function exchangeCodeForToken(string $code, string $redirectUri): array;
}

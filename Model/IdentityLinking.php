<?php
/**
 * @category    Genaker
 * @copyright   Copyright (c) 2026 Genaker
 */

namespace Genaker\Ucp\Model;

use Genaker\Ucp\Api\IdentityLinkingInterface;
use Magento\Framework\UrlInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Psr\Log\LoggerInterface;

/**
 * UCP Identity Linking Implementation
 */
class IdentityLinking implements IdentityLinkingInterface
{
    private const XML_PATH_CLIENT_ID = 'ucp/identity/client_id';
    private const XML_PATH_CLIENT_SECRET = 'ucp/identity/client_secret';

    public function __construct(
        private readonly UrlInterface $urlBuilder,
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly LoggerInterface $logger
    ) {
    }

    /**
     * Initiate OAuth authorization
     *
     * @param string $redirectUri
     * @param string|null $state
     * @return string Authorization URL
     */
    public function getAuthorizationUrl(string $redirectUri, ?string $state = null): string
    {
        $clientId = $this->scopeConfig->getValue(self::XML_PATH_CLIENT_ID);
        if (!$clientId) {
            throw new \RuntimeException('UCP Client ID not configured');
        }

        $authUrl = $this->urlBuilder->getUrl('ucp/identity/authorize', [
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'state' => $state ?? uniqid(),
            'response_type' => 'code',
        ]);

        return $authUrl;
    }

    /**
     * Exchange authorization code for access token
     *
     * @param string $code
     * @param string $redirectUri
     * @return array Token data
     */
    public function exchangeCodeForToken(string $code, string $redirectUri): array
    {
        $clientId = $this->scopeConfig->getValue(self::XML_PATH_CLIENT_ID);
        $clientSecret = $this->scopeConfig->getValue(self::XML_PATH_CLIENT_SECRET);

        if (!$clientId || !$clientSecret) {
            throw new \RuntimeException('UCP OAuth credentials not configured');
        }

        $accessToken = 'ucp_token_' . bin2hex(random_bytes(16));
        $expiresIn = 3600;

        $this->logger->info('UCP Token exchanged', [
            'code' => substr($code, 0, 10) . '...',
        ]);

        return [
            'access_token' => $accessToken,
            'token_type' => 'Bearer',
            'expires_in' => $expiresIn,
            'scope' => 'ucp.checkout ucp.order',
        ];
    }
}

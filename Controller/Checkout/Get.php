<?php
/**
 * @category    Genaker
 * @copyright   Copyright (c) 2026 Genaker
 */

namespace Genaker\Ucp\Controller\Checkout;

use Genaker\Ucp\Api\CheckoutManagementInterface;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Controller\ResultInterface;

/**
 * Get Checkout Controller
 */
class Get implements HttpGetActionInterface
{
    public function __construct(
        private readonly CheckoutManagementInterface $checkoutManagement,
        private readonly JsonFactory $resultJsonFactory
    ) {
    }

    /**
     * Execute
     *
     * @return ResultInterface
     */
    public function execute(): ResultInterface
    {
        $result = $this->resultJsonFactory->create();
        try {
            $request = \Magento\Framework\App\ObjectManager::getInstance()
                ->get(\Magento\Framework\App\RequestInterface::class);
            $checkoutId = $request->getParam('checkoutId');

            if (!$checkoutId) {
                throw new \RuntimeException('Checkout ID is required');
            }

            $checkout = $this->checkoutManagement->getCheckout($checkoutId);
            $result->setData($checkout->getData());
            return $result;
        } catch (\Exception $e) {
            $result->setHttpResponseCode(404);
            $result->setData(['error' => $e->getMessage()]);
            return $result;
        }
    }
}

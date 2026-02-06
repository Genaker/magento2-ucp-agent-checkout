<?php
/**
 * @category    Genaker
 * @copyright   Copyright (c) 2026 Genaker
 */

namespace Genaker\Ucp\Controller\Checkout;

use Genaker\Ucp\Api\CheckoutManagementInterface;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Controller\ResultInterface;

/**
 * Update Checkout Controller
 */
class Update implements HttpPostActionInterface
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
            $updates = json_decode($request->getContent(), true) ?? [];

            if (!$checkoutId) {
                throw new \RuntimeException('Checkout ID is required');
            }

            $checkout = $this->checkoutManagement->updateCheckout($checkoutId, $updates);
            $result->setData($checkout->getData());
            return $result;
        } catch (\Exception $e) {
            $result->setHttpResponseCode(400);
            $result->setData(['error' => $e->getMessage()]);
            return $result;
        }
    }
}

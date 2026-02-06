<?php
/**
 * @category    Genaker
 * @copyright   Copyright (c) 2026 Genaker
 */

namespace Genaker\Ucp\Test\Unit\Model;

use Genaker\Ucp\Model\CheckoutManagement;
use Genaker\Ucp\Api\Data\CheckoutInterface;
use Magento\Quote\Api\CartManagementInterface;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Model\QuoteFactory;
use Magento\Quote\Api\Data\CartInterface;
use Magento\Quote\Model\Quote;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Store\Model\Store;
use Psr\Log\LoggerInterface;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;

/**
 * Unit test for CheckoutManagement
 */
class CheckoutManagementTest extends \PHPUnit\Framework\TestCase
{
    public function testCheckoutManagementClassExists(): void
    {
        // Simple test to verify class exists
        $this->assertTrue(class_exists('Genaker\Ucp\Model\CheckoutManagement'));
        $this->assertTrue(interface_exists('Genaker\Ucp\Api\CheckoutManagementInterface'));
    }

}

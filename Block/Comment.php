<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Lenys\CartItemComment\Block;

use Lenys\CartItemComment\Helper\Data as Helper;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;

class Comment extends Template
{
    /**
     * @var Helper
     */
    private $helper;

    /**
     * @param Context $context
     * @param Helper $helper
     * @param array $data
     */
    public function __construct(
        Context $context,
        Helper $helper,
        array $data = []
    ) {
        $this->helper = $helper;
        parent::__construct($context, $data);
    }

    /**
     * @param int|string|null $storeId Current store when null
     * @return bool
     */
    public function isEnabled($storeId = null): bool
    {
        return $this->helper->isModuleEnabled($storeId);
    }
}

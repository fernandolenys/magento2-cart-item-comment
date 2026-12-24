<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Lenys\CartItemComment\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;

class Data extends AbstractHelper
{
    private const XML_PATH_ENABLED = 'lenys_cartitemcomment/general/enabled';

    /**
     * Module master switch (Stores > Configuration > Lenys > Cart Item Comment > Enable)
     *
     * @param int|string|null $storeId Current store when null
     * @return bool
     */
    public function isModuleEnabled($storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_PATH_ENABLED, ScopeInterface::SCOPE_STORE, $storeId);
    }
}

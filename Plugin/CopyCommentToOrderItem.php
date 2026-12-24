<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Lenys\CartItemComment\Plugin;

use Magento\Quote\Model\Quote\Item\ToOrderItem;
use Magento\Sales\Api\Data\OrderItemInterface;

class CopyCommentToOrderItem
{
    /**
     * Copy the customer comment from the quote item to the order item
     *
     * @param ToOrderItem $subject
     * @param OrderItemInterface $result
     * @param \Magento\Quote\Model\Quote\Item|\Magento\Quote\Model\Quote\Address\Item $item
     * @return OrderItemInterface
     */
    public function afterConvert(ToOrderItem $subject, OrderItemInterface $result, $item)
    {
        $comment = $item->getData('comment');
        if ($comment !== null && $comment !== '') {
            $result->setData('comment', $comment);
        }

        return $result;
    }
}

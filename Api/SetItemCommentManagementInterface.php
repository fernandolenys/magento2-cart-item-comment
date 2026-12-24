<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Lenys\CartItemComment\Api;

interface SetItemCommentManagementInterface
{

    /**
     * POST for setItemComment api
     * @param string $item_id
     * @param string $comment
     * @return string
     */
    public function postSetItemComment($item_id,$comment);
}


<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Lenys\CartItemComment\Model;

class SetItemCommentManagement implements \Lenys\CartItemComment\Api\SetItemCommentManagementInterface
{

    protected $checkoutSession;
    protected $helper;
    public function __construct(
        \Magento\Checkout\Model\Session $session,
        \Lenys\CartItemComment\Helper\Data $helper){
        $this->checkoutSession = $session;
        $this->helper = $helper;
    }

    /**
     * {@inheritdoc}
     */
    public function postSetItemComment($item_id,$comment)
    {
        if(!$this->helper->isModuleEnabled()){
            throw new \Magento\Framework\Exception\LocalizedException(__("Cart item comments are disabled."));
        }

        try{
            $quote = $this->checkoutSession->getQuote();

            foreach($quote->getAllItems() as $item){
                if($item->getId() == $item_id){
                    $item->setData("comment",$comment);
                    $item->save();
                    return ["success"=>true,"comment"=>$comment];
                }
            }
            return ["success"=>false,"message"=>(string)__("The item was not found in the cart.")];
        }catch(\Exception $e){
            return ["success"=>false,"message"=>(string)__("An error occurred, unable to save the comment")];
        }

    }
}


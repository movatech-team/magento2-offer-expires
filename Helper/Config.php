<?php
/**
 * @author Movatech Team
 * @copyright Copyright (c) 2019 Movatech
 * @package Movatech_OfferExpires
 */

namespace Movatech\OfferExpires\Helper;

use Magento\Store\Model\ScopeInterface;

class Config
{
    private $scopeConfig;

    public function __construct(
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
    ) {
        $this->scopeConfig = $scopeConfig;
    }

    public function isEnabled()
    {
        return $this->scopeConfig->getValue('mm_offer_expires/general/enabled',
            ScopeInterface::SCOPE_WEBSITE);
    }

    public function getStyle()
    {
        return $this->scopeConfig->getValue('mm_offer_expires/general/style',
            ScopeInterface::SCOPE_WEBSITE);
    }

    public function getTemplate()
    {
        return $this->scopeConfig->getValue('mm_offer_expires/general/template',
            ScopeInterface::SCOPE_WEBSITE);
    }
}

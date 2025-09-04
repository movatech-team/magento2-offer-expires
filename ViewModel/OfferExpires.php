<?php
/**
 * @author Movatech Team
 * @copyright Copyright (c) 2019 Movatech
 * @package Movatech_OfferExpires
 */

namespace Movatech\OfferExpires\ViewModel;

class OfferExpires implements \Magento\Framework\View\Element\Block\ArgumentInterface
{
    private $config;
    private $registry;

    public function __construct(
        \Movatech\OfferExpires\Helper\Config $config,
        \Magento\Framework\Registry $registry
    ) {
        $this->config = $config;
        $this->registry = $registry;
    }

    public function isView()
    {
        return $this->getDate() && $this->config->isEnabled() ? true : false;
    }

    public function getTemplate()
    {
        return $this->config->getTemplate();
    }

    public function getStyle()
    {
        return $this->config->getStyle();
    }

    public function getDate()
    {
        $expired = $this->getProduct()->getData('special_to_date');
        $microtime = strtotime($expired) + (60 * 60 * 24) - time();
        if ($microtime <= 0) {
            $timeExpired = false;
        } else {
            $daysexpired = round($microtime / (60 * 60 * 24)) . " days";
            $timeExpired = $daysexpired;
            if ($daysexpired < 1) {
                $timeExpired = round($microtime / (60 * 60)) . " hours";
            }
        }
        return $timeExpired;
    }

    private function getProduct()
    {
        return $this->registry->registry('product');
    }

    public function getBlockHtml()
    {
        $blockTemplate = $this->getTemplate();
        $html = str_replace('{days}', $this->getDate(), $blockTemplate);
        return $html;
    }
}

<?php

/**
 * This plugin shows how to quickly add the sales channel setup interface
 * and custom orders filtering options to the store's backend.
 *
 * To actually obtain orders from a custom source,
 * implement the required functionality at your discretion;
 * e.g., by calling an external API, or by processing custom forms
 * embedded in website pages, etc.
 */

class shopMysaleschannelPlugin extends waPlugin
{
    public function salesChannelTypes($params)
    {
        return [
            'mysaleschannel' => [
                'class' => 'shopMysaleschannelPluginSalesChannelType',
                'name' => _wp('My sales channel'),
                'menu_icon' => '<i class="fas fa-user"></i>',
                'available' => true,
            ]
        ];
    }
}

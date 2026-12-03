<?php
defined('ABSPATH') || exit;
/** Declare HPOS compatibility after order access has been reviewed for Woo CRUD APIs. */
final class SANRO_AI_WooCommerce {
    static function declare_hpos_compatibility(): void {
        $features='Automattic\\WooCommerce\\Utilities\\FeaturesUtil';
        if (class_exists($features)&&is_callable([$features,'declare_compatibility'])) {
            call_user_func([$features,'declare_compatibility'],'custom_order_tables',SANRO_AI_FILE,true);
        }
    }
}

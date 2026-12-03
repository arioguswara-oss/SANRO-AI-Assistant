<?php
namespace Automattic\WooCommerce\Utilities {
    final class FeaturesUtil {
        static array $declarations=[];
        static function declare_compatibility($feature,$plugin,$compatible){self::$declarations[]=[$feature,$plugin,$compatible];}
    }
}
namespace {
    define('ABSPATH',__DIR__);define('SANRO_AI_FILE','/synthetic/sanro-ai-assistant.php');
    require __DIR__.'/../sanro-ai-assistant/includes/woocommerce.php';
    SANRO_AI_WooCommerce::declare_hpos_compatibility();
    if (\Automattic\WooCommerce\Utilities\FeaturesUtil::$declarations!==[['custom_order_tables','/synthetic/sanro-ai-assistant.php',true]]) throw new \RuntimeException('HPOS declaration mismatch');
    echo "PASS HPOS compatibility declaration uses the official feature API and plugin path\n";
}

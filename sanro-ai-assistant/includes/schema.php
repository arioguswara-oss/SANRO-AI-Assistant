<?php
defined('ABSPATH') || exit;
final class SANRO_AI_Schema {
    const OPTION='sanro_ai_schema_version';
    const VERSION=1;
    static function ready(): bool { return (int)get_option(self::OPTION,0)===self::VERSION; }
    static function tables(): array {
        return [SANRO_AI_Actions::table()=>['digest','expires','attempts'],SANRO_AI_Customer::table()=>['challenge','proof','billing','order_id','expires','attempts'],SANRO_AI_Conversation::table()=>['id','created','expires','question','answer']];
    }
    static function verify(): bool {
        global $wpdb;
        foreach (self::tables() as $table=>$required) {
            if (!preg_match('/\A[a-zA-Z0-9_]+\z/D',$table)||$wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s',$wpdb->esc_like($table)))!==$table) return false;
            $columns=$wpdb->get_col("SHOW COLUMNS FROM `$table`",0);
            if (!is_array($columns)||array_diff($required,$columns)) return false;
            $keys=$wpdb->get_results("SHOW INDEX FROM `$table` WHERE Key_name='PRIMARY'",ARRAY_A);
            if (count((array)$keys)!==1||($keys[0]['Column_name']??null)!==$required[0]) return false;
        }
        return true;
    }
    static function migrate(): bool {
        if (!current_user_can('manage_options')) return false;
        if (self::ready()) return true;
        SANRO_AI_Actions::install(); SANRO_AI_Customer::install(); SANRO_AI_Conversation::install();
        if (!self::verify()) return false;
        update_option(self::OPTION,self::VERSION,false);
        return self::ready();
    }
    static function setup(): void {
        if (self::migrate()) SANRO_AI_Conversation::setup();
    }
    static function notice(): void {
        if (current_user_can('manage_options')&&!self::ready()) echo '<div class="notice notice-error"><p>SANRO AI: skema database belum siap. Endpoint pelanggan dan tes AI diblokir. Periksa database sebelum melanjutkan.</p></div>';
    }
}

<?php
defined('ABSPATH') || exit;
interface SANRO_AI_License_Adapter {
    public function verify(string $site): array;
}
final class SANRO_AI_License {
    static function site(): string {
        $p=wp_parse_url(home_url('/'));
        if (!is_array($p)||empty($p['host'])) return '';
        return strtolower($p['host']).(isset($p['port'])?':'.(int)$p['port']:'').rtrim($p['path']??'/','/');
    }
    static function page(): void {
        if (!current_user_can('manage_options')) wp_die('Forbidden');
        echo '<div class="wrap"><h1>License — development foundation</h1><p>Identitas website: '.esc_html(self::site()).'</p><p>Status: belum dikonfigurasi. Satu lisensi per website merupakan scope V1. License server, penerbitan, migrasi domain dan outage policy belum disetujui. Tidak ada aktivasi, validasi remote, biaya atau pembatasan baru. BYOK tetap terpisah.</p></div>';
    }
}

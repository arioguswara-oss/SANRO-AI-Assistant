<?php
defined('ABSPATH') || exit;
interface SANRO_AI_License_Adapter {
    public function verify(string $site): array;
}
final class SANRO_AI_License {
    static function site(): string {
        $p=wp_parse_url(home_url('/'));
        if (!is_array($p)||empty($p['host'])||isset($p['user'])||isset($p['pass'])||isset($p['query'])||isset($p['fragment'])) return '';
        $scheme=strtolower((string)($p['scheme']??''));$host=strtolower(rtrim((string)$p['host'],'.'));$port=isset($p['port'])?(int)$p['port']:0;
        if (($scheme==='https'&&$port===443)||($scheme==='http'&&$port===80)) $port=0;
        $path=rtrim((string)($p['path']??'/'),'/');
        return $host.($port>0?':'.$port:'').$path;
    }
    static function page(): void {
        if (!current_user_can('manage_options')) wp_die('Forbidden');
        echo '<div class="wrap"><h1>License — development foundation</h1><p>Identitas website: '.esc_html(self::site()).'</p><p>Status: belum dikonfigurasi. Satu lisensi per website merupakan scope V1. License server, penerbitan, migrasi domain dan outage policy belum disetujui. Tidak ada aktivasi, validasi remote, biaya atau pembatasan baru. BYOK tetap terpisah.</p></div>';
    }
}

<?php
defined('ABSPATH') || exit;
interface SANRO_AI_License_Adapter {
    public function verify(string $site): array;
}
final class SANRO_AI_License {
    static function site(): string {
        $p=wp_parse_url(home_url('/'));
        if (!is_array($p)||!in_array(strtolower($p['scheme']??''),['http','https'],true)||empty($p['host'])||isset($p['user'])||isset($p['pass'])||isset($p['query'])||isset($p['fragment'])) return '';
        $scheme=strtolower((string)($p['scheme']??''));$host=strtolower(rtrim((string)$p['host'],'.'));$port=isset($p['port'])?(int)$p['port']:0;
        if (($scheme==='https'&&$port===443)||($scheme==='http'&&$port===80)) $port=0;
        $path=rtrim((string)($p['path']??'/'),'/');
        return $host.($port>0?':'.$port:'').$path;
    }
    /** Internal protocol QA only: no activation, persistence, enforcement or default server exists. */
    static function inspect(SANRO_AI_License_Adapter $adapter): array {
        $pending=['status'=>'pending_owner'];
        if (!defined('SANRO_AI_LICENSE_QA')||SANRO_AI_LICENSE_QA!==true||!current_user_can('manage_options')) return $pending;
        $site=self::site(); if ($site==='') return ['status'=>'site_unavailable'];
        try { $result=$adapter->verify($site); } catch (Throwable $error) { return ['status'=>'unavailable']; }
        if (array_diff(array_keys($result),['status','site','expires_at'])||!is_string($result['status']??null)
            ||!in_array($result['status'],['valid','invalid','unavailable'],true)) return ['status'=>'unavailable'];
        if ($result['status']!=='valid') return ['status'=>$result['status']];
        if (!is_string($result['site']??null)||!hash_equals($site,$result['site'])) return ['status'=>'site_mismatch'];
        if (!is_int($result['expires_at']??null)||$result['expires_at']<=time()) return ['status'=>'expired'];
        return ['status'=>'valid','site'=>$site,'expires_at'=>$result['expires_at']];
    }
    static function page(): void {
        if (!current_user_can('manage_options')) wp_die('Forbidden');
        echo '<div class="wrap"><h1>License — development foundation</h1><p>Identitas website: '.esc_html(self::site()).'</p><p>Status: belum dikonfigurasi. Satu lisensi per website merupakan scope V1. License server, penerbitan, migrasi domain dan outage policy belum disetujui. Tidak ada aktivasi, validasi remote, biaya atau pembatasan baru. BYOK tetap terpisah.</p></div>';
    }
}

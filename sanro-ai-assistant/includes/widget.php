<?php
defined('ABSPATH') || exit;
final class SANRO_AI_Widget {
    static function visible(): bool {
        if (!SANRO_AI_Settings::get()['enabled']||is_admin()) return false;
        if ((function_exists('is_cart')&&is_cart())||(function_exists('is_checkout')&&is_checkout())||(function_exists('is_account_page')&&is_account_page())) return false;
        // Conservative editor exclusion during development; no Studio runtime dependency.
        return !isset($_GET['sanro_studio_editor']);
    }
    static function assets(): void {
        if (!self::visible()) return;
        wp_enqueue_style('sanro-ai-widget',plugins_url('assets/widget.css',SANRO_AI_FILE),[],SANRO_AI_VERSION);
        wp_enqueue_script('sanro-ai-widget',plugins_url('assets/widget.js',SANRO_AI_FILE),[],SANRO_AI_VERSION,true);
        wp_localize_script('sanro-ai-widget','SANRO_AI_PUBLIC',['site'=>home_url('/'),'catalog'=>rest_url(SANRO_AI_Actions::NS.'/catalog'),'estimate'=>rest_url(SANRO_AI_Actions::NS.'/studio/estimate'),'knowledge'=>rest_url(SANRO_AI_Actions::NS.'/knowledge'),'orderStart'=>SANRO_AI_Customer::enabled()?rest_url(SANRO_AI_Actions::NS.'/order/start'):'','orderVerify'=>SANRO_AI_Customer::enabled()?rest_url(SANRO_AI_Actions::NS.'/order/verify'):'','faqs'=>SANRO_AI_Settings::faqs()]);
    }
    static function render(): void {
        if (!self::visible()) return;
        $s=SANRO_AI_Settings::get(); $wa=SANRO_AI_Settings::whatsapp();
        $avatar=$s['avatar']?wp_get_attachment_image_url($s['avatar'],'thumbnail'):'';
        $style=sprintf('--sa-color:%s;--sa-size:%dpx;--sa-radius:%dpx;--sa-offset:%dpx;--sa-mobile:%dpx',sanitize_hex_color($s['color'])?:'#1a1a1a',(int)$s['size'],(int)$s['radius'],(int)$s['offset'],(int)$s['mobile_offset']);
        echo '<aside id="sanro-ai-widget" class="sa-'.esc_attr($s['side']).'" style="'.esc_attr($style).'" aria-label="Bantuan toko">';
        if ($wa) echo '<a class="sa-fallback" href="'.esc_url($wa).'" target="_blank" rel="noopener noreferrer">WhatsApp CS</a>';
        echo '<button class="sa-launch" type="button" hidden aria-expanded="false" aria-controls="sanro-ai-panel" aria-label="Buka bantuan">';
        if ($avatar) echo '<img src="'.esc_url($avatar).'" alt="">'; else echo '💬';
        echo '</button><section id="sanro-ai-panel" hidden aria-label="Percakapan"><header><strong>'.esc_html($s['name']).'</strong>';
        if ($wa) echo '<a href="'.esc_url($wa).'" target="_blank" rel="noopener noreferrer">WhatsApp</a>';
        echo '<button type="button" class="sa-close" aria-label="Tutup bantuan">×</button></header><div class="sa-messages" role="log" aria-live="polite"><p>'.esc_html($s['greeting']).'</p></div><div class="sa-quick">';
        foreach (SANRO_AI_Settings::faqs() as $i=>$faq) echo '<button type="button" data-faq="'.esc_attr((string)$i).'">'.esc_html($faq['q']).'</button>';
        if (SANRO_AI_Customer::enabled()) echo '<button type="button" class="sa-order">Cek pesanan</button>';
        echo '<button type="button" class="sa-search">Cari produk</button><button type="button" class="sa-forget">Hapus riwayat</button></div><form class="sa-form"><input type="text" maxlength="160" aria-label="Pertanyaan atau nama produk" placeholder="Tulis pertanyaan…" required><button type="submit">Kirim</button></form><small>Powered by Sanrotech.com</small></section></aside>';
    }
}

<?php
defined('ABSPATH') || exit;
final class SANRO_AI_Catalog {
    static function public_product(int $id) {
        if ($id<1 || !function_exists('wc_get_product')) return null;
        $p=wc_get_product($id);
        if (!$p || $p->get_status()!=='publish' || !in_array($p->get_catalog_visibility(),['visible','catalog','search'],true) || get_post_field('post_password',$id)!=='') return null;
        return $p;
    }
    static function studio_config(int $id): ?array {
        if (!function_exists('sanro_studio_public_editor_config')) return null;
        $c=sanro_studio_public_editor_config($id);
        return is_array($c)&&!empty($c['valid'])?$c:null;
    }
    static function price($p): array {
        $c=self::studio_config((int)$p->get_id());
        if ($c!==null) {
            $min=function_exists('sanro_studio_minimum_configured_price')?sanro_studio_minimum_configured_price($c):null;
            return ['price'=>is_int($min)&&$min>0?'Mulai dari Rp '.number_format($min,0,',','.'):'Harga custom belum tersedia','price_type'=>'studio_estimate'];
        }
        if (function_exists('sanro_studio_catalog_status') && sanro_studio_catalog_status($p->get_id())==='active') return ['price'=>'Harga custom belum tersedia','price_type'=>'studio_unavailable'];
        return ['price'=>html_entity_decode(wp_strip_all_tags($p->get_price_html()),ENT_QUOTES,'UTF-8'),'price_type'=>'woocommerce'];
    }
    static function estimate(int $id,string $size,?string $front,?string $back,int $quantity): ?array {
        if ($quantity<1||$quantity>999||strlen($size)>40||($front===null&&$back===null)) return null;
        foreach ([$front,$back] as $category) if ($category!==null&&!in_array($category,['A6','A5','A4','A3','A3+'],true)) return null;
        $p=self::public_product($id);
        if (!$p||!$p->is_purchasable()||!function_exists('get_woocommerce_currency')||get_woocommerce_currency()!=='IDR'||!function_exists('sanro_studio_profile_unit_price')) return null;
        $c=self::studio_config($id);
        if (!$c||!is_array($c['pricing']??null)) return null;
        $profile=$c['pricing']; $profile['valid']=true;
        $q=sanro_studio_profile_unit_price($profile,$size,$front,$back);
        if (empty($q['valid'])||($q['currency']??null)!=='IDR'||!is_int($q['unit_price']??null)||$q['unit_price']<1||$q['unit_price']>intdiv(PHP_INT_MAX,$quantity)) return null;
        return ['price_type'=>'studio_estimate','currency'=>'IDR','unit_price'=>$q['unit_price'],'quantity'=>$quantity,'total'=>$q['unit_price']*$quantity,'notice'=>'Estimasi tarif cetak, bukan harga checkout. Desain, warna, stok, diskon dan ongkir belum divalidasi.'];
    }
    static function routes(): void {
        register_rest_route(SANRO_AI_Actions::NS,'/studio/estimate',['methods'=>'POST','permission_callback'=>[SANRO_AI_Actions::class,'catalog_gate'],'callback'=>[self::class,'request_estimate']]);
    }
    static function request_estimate($req) {
        $b=$req->get_json_params();
        if (!is_array($b)||!is_int($b['product_id']??null)||!is_string($b['size']??null)||!is_int($b['quantity']??null)) return new WP_Error('sanro_invalid','Estimasi tidak tersedia.',['status'=>400]);
        foreach (['front','back'] as $side) if (isset($b[$side])&&!is_string($b[$side])) return new WP_Error('sanro_invalid','Estimasi tidak tersedia.',['status'=>400]);
        $r=self::estimate($b['product_id'],$b['size'],$b['front']??null,$b['back']??null,$b['quantity']);
        SANRO_AI_Metrics::record($r?'estimate_ok':'estimate_unavailable');
        return $r??new WP_Error('sanro_unavailable','Estimasi tidak tersedia. Gunakan editor desain atau WhatsApp.',['status'=>422]);
    }
    static function variations($p): array {
        if (!$p->is_type('variable')) return [];
        $out=[];
        $ids=get_posts(['post_type'=>'product_variation','post_status'=>'publish','post_parent'=>(int)$p->get_id(),'posts_per_page'=>20,'fields'=>'ids','orderby'=>'menu_order ID','order'=>'ASC','no_found_rows'=>true,'suppress_filters'=>true,'update_post_meta_cache'=>false,'update_post_term_cache'=>false]);
        foreach (array_slice((array)$ids,0,20) as $id) {
            $v=wc_get_product($id);
            if (!$v||$v->get_status()!=='publish'||(int)$v->get_parent_id()!==(int)$p->get_id()||!$v->variation_is_visible()) continue;
            $out[]=['attributes'=>$v->get_variation_attributes(),'price'=>html_entity_decode(wp_strip_all_tags($v->get_price_html()),ENT_QUOTES,'UTF-8'),'stock'=>$v->get_stock_status()];
        }
        return $out;
    }
}

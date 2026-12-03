<?php
defined('ABSPATH') || exit;
final class SANRO_AI_Knowledge {
    static function ids($value): array {
        if (!is_string($value)) return [];
        return array_slice(array_values(array_unique(array_filter(array_map('absint',preg_split('/[\s,]+/',trim($value)))))),0,30);
    }
    static function normalize(string $value): string {
        return strtolower(trim(preg_replace('/\s+/',' ',$value)));
    }
    static function matches(string $query,string $title): bool {
        $q=self::normalize($query); $t=self::normalize($title);
        return strlen($q)>=4 && ($q===$t || (strlen($q)>=8 && strpos($t,$q)!==false));
    }
    static function routes(): void {
        register_rest_route(SANRO_AI_Actions::NS,'/knowledge',['methods'=>'POST','permission_callback'=>[SANRO_AI_Actions::class,'catalog_gate'],'callback'=>[self::class,'lookup']]);
    }
    static function lookup($req) {
        $body=$req->get_json_params(); $q=is_array($body)?($body['query']??null):null;
        if (!is_string($q)||strlen($q)>160) return new WP_Error('sanro_invalid','Permintaan tidak valid.',['status'=>400]);
        $q=sanitize_text_field($q);
        $result=self::answer($q);
        if (($body['review_consent']??false)===true) $result['review_saved']=SANRO_AI_Conversation::record($q,$result,true);
        return $result;
    }
    static function answer(string $q): array {
        foreach (SANRO_AI_Settings::faqs() as $f) {
            if (self::normalize($f['q'])===self::normalize($q)) { SANRO_AI_Metrics::record('faq_hit'); return ['answer'=>$f['a'],'source'=>null]; }
        }
        $sources=[];
        foreach (array_slice(array_unique(array_merge(self::ids(SANRO_AI_Settings::get()['kb_pages']),SANRO_AI_Knowledge_URL::approved())),0,60) as $id) {
            $p=get_post($id);
            if (!$p||$p->post_type!=='page'||$p->post_status!=='publish'||$p->post_password!=='') continue;
            $plain=trim(wp_strip_all_tags(strip_shortcodes($p->post_content),true));
            if ($plain==='') continue;
            $source=['answer'=>wp_trim_words($plain,100,'…'),'source'=>get_permalink($id),'title'=>$p->post_title];
            if (self::normalize($q)===self::normalize($p->post_title)) { SANRO_AI_Metrics::record('page_hit'); return $source; }
            $sources[]=$source;
        }
        $answer=SANRO_AI_Response::resolve($q,$sources);
        if ($answer!==null) { SANRO_AI_Metrics::record('page_hit'); return $answer; }
        $ranker=SANRO_AI_Feature_QA::ranker(SANRO_AI_Settings::get());
        if ($ranker!==null) {
            $related=SANRO_AI_Response::resolve($q,$sources,$ranker);
            if ($related!==null) { $related['answer']='Sumber terkait (pilihan AI, silakan periksa): '.$related['answer']; return $related; }
        }
        SANRO_AI_Metrics::record('no_match');
        return ['answer'=>null,'source'=>null];
    }
}

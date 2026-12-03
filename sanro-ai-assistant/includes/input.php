<?php
defined('ABSPATH') || exit;
/** Normalize bounded public text without treating UTF-8 bytes as user characters. */
final class SANRO_AI_Input {
    static function text($value,int $max_characters=160): ?string {
        if (!is_string($value)||$max_characters<1||strlen($value)>$max_characters*4||preg_match('//u',$value)!==1) return null;
        $clean=sanitize_text_field($value);
        if (!is_string($clean)||preg_match('//u',$clean)!==1) return null;
        if (function_exists('mb_strlen')) $length=mb_strlen($clean,'UTF-8');
        else { $length=preg_match_all('/./us',$clean,$matches); if (!is_int($length)) return null; }
        return $length<=$max_characters?$clean:null;
    }
}

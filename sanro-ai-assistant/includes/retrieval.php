<?php
defined('ABSPATH') || exit;
final class SANRO_AI_Retrieval {
    const STOP=['apa','apakah','yang','dan','di','ke','dari','untuk','saya','kami','kamu','anda','tolong','mohon','bisa','bagaimana','cara','gimana','dong','ya','ini','itu','tentang','mengenai','info','informasi','mau','ingin','ada','kah'];
    static function tokens(string $s): array {
        $words=preg_split('/[^a-z0-9]+/i',strtolower($s),-1,PREG_SPLIT_NO_EMPTY);
        return array_values(array_unique(array_filter($words,static fn($w)=>strlen($w)>=2&&!in_array($w,self::STOP,true))));
    }
    static function match(string $q,string $title): bool {
        $query=self::tokens($q); $source=self::tokens($title);
        if (count($query)<2||count($query)>12) return false;
        return count(array_diff($query,$source))===0;
    }
    static function candidates(string $q,array $sources): array {
        $out=[];
        foreach ($sources as $s) {
            if (!is_array($s)||!is_string($s['title']??null)||!is_string($s['answer']??null)||trim($s['answer'])===''||!self::match($q,$s['title'])) continue;
            $out[]=$s;
            if (count($out)>=3) break;
        }
        return $out;
    }
}

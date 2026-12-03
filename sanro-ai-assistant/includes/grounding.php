<?php
defined('ABSPATH') || exit;
final class SANRO_AI_Grounding {
    // The provider may select a source, never invent or rewrite business data.
    static function select(string $output,array $sources): ?array {
        $value=trim($output);
        if (!preg_match('/\A[1-3]\z/D',$value)) return null;
        $source=$sources[(int)$value-1]??null;
        if (!is_array($source)||!is_string($source['answer']??null)||trim($source['answer'])==='') return null;
        return $source;
    }
    static function fixture(): array {
        return ['question'=>'Which fictional shop offers pickup?','sources'=>[
            ['answer'=>'Synthetic shop A offers delivery only.'],
            ['answer'=>'Synthetic shop B offers pickup.'],
            ['answer'=>'Synthetic shop C is closed.']
        ]];
    }
}

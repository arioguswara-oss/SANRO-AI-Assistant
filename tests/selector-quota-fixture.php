<?php
/** Selector-only unit fixture. Real multi-counter SQL is exercised by Cycle118 runtime/concurrency acceptance. */
if(!class_exists('SANRO_AI_Quota')){class SANRO_AI_Quota {
 static function policy($s){return ['day'=>min(3,$s['ai_daily']??3),'month'=>min(30,$s['ai_monthly']??30)];}
 static function post($s,$url,$args,$send){return call_user_func($send,$url,$args);}
}}

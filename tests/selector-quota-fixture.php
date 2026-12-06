<?php
/** Selector-only unit fixture. Real multi-counter SQL is exercised by Cycle118 runtime/concurrency acceptance. */
if(!class_exists('SANRO_AI_Quota')){class SANRO_AI_Quota {
 const ENVELOPE=5500;
 static function body_envelope($body){if(!is_string($body)||$body==='')return null;$payload=json_decode($body,true);if(!is_array($payload)||!is_int($payload['max_completion_tokens']??null)||$payload['max_completion_tokens']<1)return null;return strlen($body)+$payload['max_completion_tokens']+512;}
 static function payload_envelope(array $payload){$body=wp_json_encode($payload);return is_string($body)?self::body_envelope($body):null;}
 static function policy($s){return ['day'=>min(3,$s['ai_daily']??3),'month'=>min(30,$s['ai_monthly']??30)];}
 static function post($s,$url,$args,$send){return call_user_func($send,$url,$args);}
}}

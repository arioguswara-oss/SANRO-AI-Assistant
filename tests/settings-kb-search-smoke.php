<?php
define('ABSPATH',__DIR__);$GLOBALS['can_admin']=true;$GLOBALS['query_args']=null;$GLOBALS['nonce_checks']=0;
function current_user_can($cap){return $cap==='manage_options'&&$GLOBALS['can_admin'];}
function check_ajax_referer($action){$GLOBALS['nonce_checks']++;if($action!=='sanro_ai_kb_search')throw new RuntimeException('wrong nonce action');}
function wp_send_json_error($data,$status=400){throw new JsonResult(false,$data,$status);}
function wp_send_json_success($data){throw new JsonResult(true,$data,200);}
function wp_unslash($value){return $value;}
function get_posts($args){$GLOBALS['query_args']=$args;return range(1,25);}
function absint($value){return abs((int)$value);}
function get_the_title($id){return $id===1?'<b>Privacy &amp; Shipping</b>':'Page '.$id;}
function wp_strip_all_tags($value){return strip_tags($value);}function sanitize_text_field($value){return trim(html_entity_decode($value,ENT_QUOTES,'UTF-8'));}
class JsonResult extends RuntimeException {function __construct(public bool $success,public array $data,public int $status){}}
require __DIR__.'/../sanro-ai-assistant/includes/input.php';require __DIR__.'/../sanro-ai-assistant/includes/settings.php';
function check($ok,$label){if(!$ok)throw new RuntimeException($label);echo "PASS $label\n";}
function request_result(){try{SANRO_AI_Settings::search_kb_pages();}catch(JsonResult $r){return $r;}throw new RuntimeException('JSON response not sent');}
$_POST=['query'=>'shipping'];$result=request_result();check($result->success&&count($result->data['pages'])===20,'search returns at most 20 public page summaries');check($result->data['pages'][0]===['id'=>1,'title'=>'Privacy & Shipping'],'page titles are returned as sanitized text with IDs');check($GLOBALS['query_args']['post_status']==='publish'&&$GLOBALS['query_args']['has_password']===false&&$GLOBALS['query_args']['fields']==='ids'&&$GLOBALS['query_args']['no_found_rows']===true,'search query is public-only, password-free, ID-only and bounded');
$GLOBALS['can_admin']=false;$denied=request_result();check(!$denied->success&&$denied->status===403,'non-admin search is denied');

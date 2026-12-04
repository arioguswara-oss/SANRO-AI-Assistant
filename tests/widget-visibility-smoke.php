<?php
define('ABSPATH',__DIR__.'/');
$options=['enabled'=>true];$purchase=false;$admin=false;
function get_option($key,$default=null){global $options;return $options;}
function is_admin(){global $admin;return $admin;}
function is_cart(){global $purchase;return $purchase;}
function is_checkout(){return false;}
function is_account_page(){return false;}
function is_singular(){return false;}
require __DIR__.'/../sanro-ai-assistant/includes/settings.php';
require __DIR__.'/../sanro-ai-assistant/includes/experience.php';
require __DIR__.'/../sanro-ai-assistant/includes/widget.php';
function check($ok,$label){if(!$ok)throw new RuntimeException($label);echo "PASS $label\n";}
check(SANRO_AI_Widget::visible(),'ordinary enabled storefront remains visible');
$_GET['sanro_studio_editor']='1';check(SANRO_AI_Widget::visible(),'documented editor marker permits native clearance layout');
foreach(['0','unexpected',['1']] as $marker){$_GET['sanro_studio_editor']=$marker;check(!SANRO_AI_Widget::visible(),'unexpected or array editor marker remains excluded');}
$_GET['sanro_studio_editor']='1';$purchase=true;check(!SANRO_AI_Widget::visible(),'editor marker cannot override purchase-page exclusion');$purchase=false;
$admin=true;check(!SANRO_AI_Widget::visible(),'editor marker cannot override admin exclusion');$admin=false;
$options=['enabled'=>false];check(!SANRO_AI_Widget::visible(),'editor marker cannot enable disabled widget');
$options=['enabled'=>true,'visibility'=>'selected','visible_pages'=>'123'];check(!SANRO_AI_Widget::visible(),'editor marker cannot override selected-page restrictions');
check(str_contains(SANRO_AI_Icons::svg('chat'),'aria-hidden="true"')&&SANRO_AI_Icons::svg('<script>')==='','decorative local icons whitelist known paths');

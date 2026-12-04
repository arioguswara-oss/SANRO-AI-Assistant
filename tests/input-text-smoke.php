<?php
define('ABSPATH',__DIR__);
function sanitize_text_field($value){return trim(strip_tags($value));}
require __DIR__.'/../sanro-ai-assistant/includes/input.php';
function check($ok,$label){if(!$ok)throw new Exception($label);echo "PASS $label\n";}
check(SANRO_AI_Input::text(str_repeat('字',160))===str_repeat('字',160),'160 three-byte characters fit the widget text limit');
check(SANRO_AI_Input::text(str_repeat('字',161))===null,'161 Unicode characters exceed the common text limit');
check(SANRO_AI_Input::text(str_repeat('😀',160))===str_repeat('😀',160),'160 four-byte characters are accepted at the byte ceiling');
check(SANRO_AI_Input::text(str_repeat('😀',161))===null,'four-byte input above the character and byte limit is rejected');
check(SANRO_AI_Input::text("bad\xC3\x28")===null,'invalid UTF-8 is rejected');
check(SANRO_AI_Input::text('<b>product</b>')==='product','text is sanitized before use');
function wp_unslash($value){return stripslashes($value);}
foreach(['synthetic-key','x',str_repeat('k',512)] as $key)check(SANRO_AI_Input::credential($key),'bounded printable opaque credential accepted');
foreach(array_merge(['',str_repeat('k',513),'synthetic key','é',[],null,1],array_map(static fn($v)=>'key'.chr($v),array_merge(range(0,32),[127,128]))) as $key)check(!SANRO_AI_Input::credential($key),'non-string oversized or nonprintable credential refused');
foreach(['127.0.0.1'=>'127.0.0.1','2001:0db8:0:0:0:0:0:1'=>'2001:db8::1','2001:db8::1'=>'2001:db8::1'] as $raw=>$expected){$_SERVER['REMOTE_ADDR']=$raw;check(SANRO_AI_Input::peer()===$expected,'canonical server peer identity');}
foreach([null,[],123,'127.0.0.1:80','attacker',str_repeat('a',46),'127\\.0.0.1'] as $raw){$_SERVER['REMOTE_ADDR']=$raw;$_SERVER['HTTP_X_FORWARDED_FOR']='203.0.113.1';check(SANRO_AI_Input::peer()==='unknown','malformed peer shares conservative unknown bucket; forwarded header ignored');}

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

<?php
// Targeted PHP contract test: no WordPress database, credentials or provider calls.
define('ABSPATH', __DIR__);
require __DIR__.'/../sanro-ai-assistant/includes/admin-ui.php';
$GLOBALS['menus']=[];
function add_menu_page(...$args){$GLOBALS['menus'][]=['main',$args];}
function add_submenu_page(...$args){$GLOBALS['menus'][]=['sub',$args];}
function rc14_check($ok,$message){if(!$ok){fwrite(STDERR,"FAIL $message\n");exit(1);}echo "PASS $message\n";}
$nav=SANRO_AI_Admin_UI::navigation();
$expected=['sanro-ai'=>'Dashboard','sanro-ai-settings'=>'Asisten Saya','sanro-ai-knowledge'=>'Pengetahuan Toko','sanro-ai-review'=>'Percakapan','sanro-ai-advanced'=>'Pengaturan'];
rc14_check($nav===$expected,'five primary navigation groups');
$secondary=['sanro-ai-behavior'=>'sanro-ai-settings','sanro-ai-whatsapp'=>'sanro-ai-settings','sanro-ai-actions'=>'sanro-ai-knowledge','sanro-ai-providers'=>'sanro-ai-advanced','sanro-ai-integrations'=>'sanro-ai-advanced','sanro-ai-orders'=>'sanro-ai-advanced'];
$pages=SANRO_AI_Admin_UI::pages();
SANRO_AI_Admin_UI::menu();
$registered=[];
foreach($GLOBALS['menus'] as [$kind,$args]){
    if($kind==='main'){rc14_check($args[2]==='manage_options','main menu capability');continue;}
    [$parent,$title,$label,$cap,$slug,$callback]=$args;
    rc14_check($cap==='manage_options','capability: '.$slug);
    rc14_check(!isset($registered[$slug]),'unique submenu: '.$slug);
    $registered[$slug]=[$parent,$callback];
}
foreach($nav as $slug=>$label){rc14_check(($registered[$slug][0]??null)==='sanro-ai','visible group: '.$slug);rc14_check(SANRO_AI_Admin_UI::active_group($slug)===$slug,'active primary: '.$slug);}
foreach($secondary as $slug=>$group){
    rc14_check(isset($pages[$slug],$registered[$slug])&&$registered[$slug][0]===null&&$registered[$slug][1]===[SANRO_AI_Admin_UI::class,'page'],'registered hidden route: '.$slug);
    rc14_check(SANRO_AI_Admin_UI::active_group($slug)===$group,'active group: '.$slug);
}
$admin=file_get_contents(__DIR__.'/../sanro-ai-assistant/includes/admin-ui.php');
$css=file_get_contents(__DIR__.'/../sanro-ai-assistant/assets/admin-ui.css');
rc14_check(str_contains($admin,"self::link('sanro-ai-behavior'")&&str_contains($admin,"self::link('sanro-ai-orders'")&&str_contains($admin,"self::link('sanro-ai-actions'"),'secondary pages reachable from visible groups');
rc14_check(str_contains($admin,'<details class="sa-card"><summary>Panduan setup asisten'),'setup guide progressive disclosure');
rc14_check(str_contains($css,'@media(max-width:600px)')&&str_contains($css,'grid-template-columns:repeat(2,minmax(0,1fr))')&&str_contains($css,'min-height:44px'),'mobile layout safeguards');
echo "NOTE: PHP registration fixture and static CSS checks; not a browser or WordPress runtime test.\n";

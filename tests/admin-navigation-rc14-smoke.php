<?php
$admin=file_get_contents(__DIR__.'/../sanro-ai-assistant/includes/admin-ui.php');
$css=file_get_contents(__DIR__.'/../sanro-ai-assistant/assets/admin-ui.css');
$labels=['Dashboard','Tampilan','Hubungkan AI','Pengetahuan & Pelatihan','Integrasi Toko','Pengaturan Lanjutan'];
function rc14_check($ok,$message){if(!$ok){fwrite(STDERR,"FAIL $message\n");exit(1);}echo "PASS $message\n";}
rc14_check(is_string($admin)&&is_string($css),'admin source and responsive stylesheet readable');
$start=strpos($admin,'public static function navigation(): array');$end=strpos($admin,'public static function pages(): array',$start);$nav=substr($admin,$start,$end-$start);
rc14_check(substr_count($nav,"=>'")===6,'six primary navigation groups');
foreach($labels as $label){rc14_check(str_contains($nav,$label),'primary group: '.$label);}
foreach(['sanro-ai-behavior','sanro-ai-actions','sanro-ai-orders','sanro-ai-whatsapp','sanro-ai-review'] as $legacy){rc14_check(str_contains($admin,"'{$legacy}'"),'legacy URL remains addressable: '.$legacy);}
rc14_check(str_contains($admin,"self::link('sanro-ai-behavior'")&&str_contains($admin,"self::link('sanro-ai-orders'"),'advanced pages reachable from group landing pages');
rc14_check(str_contains($css,'@media(max-width:600px)')&&str_contains($css,'.sa-nav')&&str_contains($css,'flex-wrap'),'admin navigation has a small-screen wrapping rule');
rc14_check(str_contains($css,'min-height:44px')&&str_contains($css,'overflow-wrap:anywhere'),'touch targets and long text have responsive safeguards');
echo "NOTE: Static responsive checks only; QA WordPress database is unavailable, so no browser screenshots were captured.\n";

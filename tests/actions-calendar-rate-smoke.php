<?php
// Calendar-month rate guard fixture; no WordPress runtime or network.
define('ABSPATH',__DIR__);function wp_salt($scheme){return 'synthetic-salt';}
class DB {
    public string $prefix='wp_';public array $rows=[];public array $last=[];public array $insert=[];
    function prepare($sql,...$args){return [$sql,$args];}
    function query($prepared){[$sql,$args]=$prepared;$this->last=[$sql,$args];if(str_starts_with($sql,'INSERT INTO')){$this->insert=$args;$this->rows[$args[0]]=($this->rows[$args[0]]??0)+1;return 1;}return 0;}
    function get_var($prepared){return $this->rows[$prepared[1][0]]??null;}
}
$wpdb=new DB();require __DIR__.'/../sanro-ai-assistant/includes/actions.php';
function check($ok,$label){if(!$ok)throw new Exception($label);echo "PASS $label\n";}
$date=new DateTimeImmutable('now',new DateTimeZone('UTC'));$month=$date->format('Y-m');$expectedExpiry=$date->modify('first day of next month')->setTime(0,0)->getTimestamp()+86400;
check(SANRO_AI_Actions::rate_month('tracking-monthly','all',2),'first calendar-month reservation allowed');
[$sql,$args]=$wpdb->last;$insert=$wpdb->insert;$expectedKey=hash_hmac('sha256','tracking-monthly:all:'.$month,'synthetic-salt');
check(str_contains($sql,'DELETE FROM')&&$insert[0]===$expectedKey&&abs($insert[1]-$expectedExpiry)<=1,'calendar-month key is UTC and expires after next month boundary');
check(SANRO_AI_Actions::rate_month('tracking-monthly','all',2),'last monthly reservation allowed');
check(!SANRO_AI_Actions::rate_month('tracking-monthly','all',2),'monthly cap denies additional reservations atomically');
$before=count($wpdb->rows);check(!SANRO_AI_Actions::rate_month('tracking-monthly','all',0)&&count($wpdb->rows)===$before,'invalid monthly cap denied without a database write');

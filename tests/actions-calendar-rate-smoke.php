<?php
// Calendar-month rate guard fixture; no WordPress runtime or network.
define('ABSPATH',__DIR__);function wp_salt($scheme){return 'synthetic-salt';}
class DB {
    public string $prefix='wp_';public array $rows=[];public array $last=[];public array $insert=[];
    function prepare($sql,...$args){return [$sql,$args];}
    public bool $fail_insert=false; public bool $fail_update=false;
    function query($prepared){[$sql,$args]=$prepared;$this->last=[$sql,$args];if(str_starts_with($sql,'INSERT IGNORE')){if($this->fail_insert)return false;$this->insert=$args;if(isset($this->rows[$args[0]]))return 0;$this->rows[$args[0]]=0;return 1;}if(str_starts_with($sql,'UPDATE')){if($this->fail_update)return false;if(($this->rows[$args[0]]??PHP_INT_MAX)>=$args[1])return 0;$this->rows[$args[0]]++;return 1;}return 0;}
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
check(SANRO_AI_Actions::rate('window','synthetic',2)&&SANRO_AI_Actions::rate('window','synthetic',2)&&!SANRO_AI_Actions::rate('window','synthetic',2),'fixed window admits only its capped slots');
check(!SANRO_AI_Actions::rate('invalid','synthetic',1,0)&&!SANRO_AI_Actions::rate('invalid','synthetic',0,60),'invalid window and cap fail closed');
$wpdb->fail_insert=true;check(!SANRO_AI_Actions::rate('insert-error','synthetic',2),'insert failure cannot grant a slot');$wpdb->fail_insert=false;
$wpdb->fail_update=true;check(!SANRO_AI_Actions::rate('update-error','synthetic',2),'conditional increment failure cannot grant a slot');

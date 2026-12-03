<?php
// Tracking cache guard fixture. No WP runtime, courier mapping, or external request.
define('ABSPATH',__DIR__);define('SANRO_AI_TRACKING_QA',true);define('SANRO_AI_SHIPMENT_QA',true);define('SANRO_AI_TRACKING_DAILY_BUDGET',2);define('SANRO_AI_TRACKING_MONTHLY_BUDGET',5);
$GLOBALS['options']=[];$GLOBALS['transients']=[];$GLOBALS['budgets']=[];$GLOBALS['schema_ready']=true;$GLOBALS['settings']=[];$GLOBALS['metadata']=[];
function current_user_can($cap){return $cap==='manage_options';}function wp_salt($scheme){return 'synthetic-salt';}
function wp_parse_url($url){return parse_url($url);}
function get_option($key,$default=false){return $GLOBALS['options'][$key]??$default;}
function add_option($key,$value,$deprecated='',$autoload='yes'){if(array_key_exists($key,$GLOBALS['options']))return false;$GLOBALS['options'][$key]=$value;return true;}
function wp_cache_delete($key,$group=''){return true;}
function get_transient($key){return $GLOBALS['transients'][$key]??false;}
function set_transient($key,$value,$ttl){$GLOBALS['transients'][$key]=$value;$GLOBALS['last_ttl']=$ttl;$GLOBALS['ttls'][$key]=$ttl;return true;}
class SANRO_AI_Schema {static function ready(){return $GLOBALS['schema_ready'];}}
class SANRO_AI_Settings {static function get(){return $GLOBALS['settings'];}}
class SANRO_AI_Actions {static function rate($bucket,$subject,$limit,$window){$key=$bucket.':'.$window;$GLOBALS['budgets'][$key]=($GLOBALS['budgets'][$key]??0)+1;return $GLOBALS['budgets'][$key]<=$limit;}static function rate_month($bucket,$subject,$limit){$key=$bucket.':calendar-month';$GLOBALS['budgets'][$key]=($GLOBALS['budgets'][$key]??0)+1;return $GLOBALS['budgets'][$key]<=$limit;}}
class DB {public $options='wp_options';function get_var($prepared){[$q,$args]=$prepared;if(str_contains($q,'GET_LOCK'))return empty($GLOBALS['deny_db_lock'])?1:0;if(str_contains($q,'RELEASE_LOCK'))return 1;if(str_contains($q,'SELECT option_value'))return $GLOBALS['options'][$args[0]]??null;return null;}function prepare($sql,...$args){return [$sql,$args];}function query($prepared){[$sql,$args]=$prepared;if(str_starts_with($sql,'DELETE FROM wp_options')){[$name,$value]=$args;if(($GLOBALS['options'][$name]??null)===$value){unset($GLOBALS['options'][$name]);return 1;}return 0;}return false;}}
$wpdb=new DB();require __DIR__.'/../sanro-ai-assistant/includes/feature-qa.php';require __DIR__.'/../sanro-ai-assistant/includes/tracking-link.php';require __DIR__.'/../sanro-ai-assistant/includes/tracking-cache.php';
class OrderFixture {function __construct(private $id){}function get_id(){return $this->id;}function get_meta($key,$single){return $GLOBALS['metadata'][$key]??null;}}
function check($ok,$label){if(!$ok)throw new Exception($label);echo "PASS $label\n";}
$shipment=['awb'=>'ABC123456','carrier'=>'Synthetic Carrier'];$key=SANRO_AI_Tracking_Cache::key(11,$shipment);
check($key!==''&&SANRO_AI_Tracking_Cache::key(0,$shipment)==='','tracking cache identity validates order and metadata shape');
$lease=SANRO_AI_Tracking_Cache::acquire(11,$shipment);check(is_array($lease)&&isset($lease['lease']),'QA gate creates tracking reservation');
check(SANRO_AI_Tracking_Cache::acquire(11,$shipment)===null,'atomic lock deduplicates concurrent refresh');
check(!SANRO_AI_Tracking_Cache::release($key,'00000000000000000000000000000000:'.(time()+30)),'foreign lease cannot release reservation');
$baseTime=time()-100;$events=[];for($i=0;$i<12;$i++)$events[]=['status'=>'in_transit','occurred_at'=>$baseTime-$i];$payload=['status'=>'in_transit','events'=>array_reverse($events)];
check(SANRO_AI_Tracking_Cache::store($lease,$payload),'valid normalized snapshot stored under owned lease');
$cachedEvents=SANRO_AI_Tracking_Cache::cached($key)['events'];check(count($cachedEvents)===10&&$cachedEvents[0]['occurred_at']===$baseTime-9&&$cachedEvents[9]['occurred_at']===$baseTime&&$GLOBALS['last_ttl']===300,'cache keeps the ten newest events in chronological order and five-minute freshness');
$eventTime=time()-100;$normalized=SANRO_AI_Tracking_Cache::normalize(['status'=>'in_transit','events'=>[['status'=>'pre_transit','occurred_at'=>$eventTime-2],['status'=>'pre_transit','occurred_at'=>$eventTime-2],['status'=>'in_transit','occurred_at'=>$eventTime-1]]]);
check($normalized['events']===[['status'=>'pre_transit','occurred_at'=>$eventTime-2],['status'=>'in_transit','occurred_at'=>$eventTime-1]],'tracking history normalizes chronology and removes duplicate events');
check(SANRO_AI_Tracking_Cache::release($key,$lease['lease']),'lease released by owner');
check(SANRO_AI_Tracking_Cache::acquire(11,$shipment)===null,'fresh cache prevents duplicate refresh');
$deliveredShipment=['awb'=>'XYZ987654','carrier'=>'Synthetic Carrier'];$deliveredKey=SANRO_AI_Tracking_Cache::key(12,$deliveredShipment);$deliveredLease=SANRO_AI_Tracking_Cache::acquire(12,$deliveredShipment);
check(SANRO_AI_Tracking_Cache::store($deliveredLease,['status'=>'delivered','events'=>[['status'=>'in_transit','occurred_at'=>time()-60]]]),'delivered normalized state stored');check($GLOBALS['ttls'][SANRO_AI_Tracking_Cache::delivered_name($deliveredKey)]===7776000,'delivered history has a bounded 90-day retention');
SANRO_AI_Tracking_Cache::release($deliveredKey,$deliveredLease['lease']);unset($GLOBALS['transients'][SANRO_AI_Tracking_Cache::cache_name($deliveredKey)]);
check(SANRO_AI_Tracking_Cache::delivered(['status'=>'in_transit','events'=>[['status'=>'delivered']]])&&SANRO_AI_Tracking_Cache::acquire(12,$deliveredShipment)===null,'delivered marker survives cache expiry and blocks refresh');
$normalizedDelivery=SANRO_AI_Tracking_Cache::normalize(['status'=>'in_transit','events'=>[['status'=>'delivered','occurred_at'=>time()-30]]]);check($normalizedDelivery['status']==='delivered','delivered history promotes an older aggregate status to terminal delivered');
$GLOBALS['settings']=['shipment_verified'=>true,'shipment_awb'=>'_tracking_awb','shipment_carrier'=>'_shipping_carrier'];$GLOBALS['metadata']=['_tracking_awb'=>$deliveredShipment['awb'],'_shipping_carrier'=>$deliveredShipment['carrier']];
$snapshot=SANRO_AI_Feature_QA::shipment(new OrderFixture(12));check($snapshot['status']==='delivered'&&count($snapshot['history'])===1,'order snapshot serves the cached normalized delivery history');
$GLOBALS['budgets']=[];$staleKey=SANRO_AI_Tracking_Cache::key(13,['awb'=>'DEF123456','carrier'=>'Synthetic Carrier']);$staleName=SANRO_AI_Tracking_Cache::lock_name($staleKey);$GLOBALS['options'][$staleName]='aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa:'.(time()-1);
$reclaimed=SANRO_AI_Tracking_Cache::acquire(13,['awb'=>'DEF123456','carrier'=>'Synthetic Carrier']);check(is_array($reclaimed),'expired lock is atomically reclaimed');
$reclaimed['lease']=substr($reclaimed['lease'],0,33).':'.(time()-1);$GLOBALS['options'][SANRO_AI_Tracking_Cache::lock_name($reclaimed['key'])]=$reclaimed['lease'];
check(!SANRO_AI_Tracking_Cache::store($reclaimed,['status'=>'delivered','events'=>[]])&&!isset($GLOBALS['transients'][SANRO_AI_Tracking_Cache::cache_name($reclaimed['key'])]),'expired lease owner cannot store stale cache or delivered state');
check(SANRO_AI_Tracking_Cache::normalize(['status'=>'Delivered?','events'=>[]])===null,'unmapped carrier status is rejected');
$GLOBALS['budgets']=[];
check(is_array(SANRO_AI_Tracking_Cache::acquire(21,['awb'=>'AAA123456','carrier'=>'Synthetic Carrier'])),'first daily budget reservation allowed');
check(is_array(SANRO_AI_Tracking_Cache::acquire(22,['awb'=>'BBB123456','carrier'=>'Synthetic Carrier'])),'last daily budget reservation allowed');
check(SANRO_AI_Tracking_Cache::acquire(23,['awb'=>'CCC123456','carrier'=>'Synthetic Carrier'])===null,'daily tracking budget denies reservation before any API call');

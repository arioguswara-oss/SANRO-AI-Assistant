<?php
// Reuse existing local option/transient/DB fixtures. No carrier HTTP transport exists.
require __DIR__.'/tracking-cache-smoke.php';
require __DIR__.'/../sanro-ai-assistant/includes/tracking-engine.php';
class WC_Order extends OrderFixture {function get_type(){return 'shop_order';}}
final class SyntheticCarrier implements SANRO_AI_Carrier_Adapter {
    public int $calls=0;public $next;public $during=null;
    function snapshot(string $awb,string $carrier): ?array {
        $this->calls++;if($this->during)($this->during)();
        if($this->next instanceof Throwable)throw $this->next;
        return $this->next;
    }
}
$GLOBALS['budgets']=[];$GLOBALS['schema_ready']=true;
$GLOBALS['settings']=['shipment_verified'=>true,'shipment_awb'=>'_tracking_awb','shipment_carrier'=>'_shipping_carrier'];
$GLOBALS['metadata']=['_tracking_awb'=>'SYN123456','_shipping_carrier'=>'Synthetic Carrier'];
$adapter=new SyntheticCarrier();$order=new WC_Order(100);$now=time()-100;
$adapter->next=['status'=>'in_transit','events'=>[['status'=>'in_transit','occurred_at'=>$now],['status'=>'in_transit','occurred_at'=>$now]]];
$adapter->during=function()use($order,$adapter){$nested=SANRO_AI_Tracking_Engine::refresh_order($order,$adapter);check($nested['state']==='limited_or_busy','nested refresh is deduplicated before carrier call');};
$r=SANRO_AI_Tracking_Engine::refresh_order($order,$adapter);
check($r['state']==='refreshed'&&count($r['snapshot']['events'])===1&&$adapter->calls===1,'carrier refresh validates deduplicates caches and releases lease end to end');
$key=SANRO_AI_Tracking_Cache::key(100,$GLOBALS['metadata']?['awb'=>'SYN123456','carrier'=>'Synthetic Carrier']:[]);
check(!isset($GLOBALS['options'][SANRO_AI_Tracking_Cache::lock_name($key)]),'successful engine refresh releases its own lock');
check(SANRO_AI_Feature_QA::shipment($order)['status']==='in_transit','order snapshot consumes engine cache without another carrier request');
check(SANRO_AI_Tracking_Engine::refresh_order($order,$adapter)['state']==='cached'&&$adapter->calls===1,'cached engine result avoids second carrier call');
$adapter->during=null;$GLOBALS['budgets']=[];$order=new WC_Order(101);$adapter->next=new RuntimeException('synthetic carrier secret');
check(SANRO_AI_Tracking_Engine::refresh_order($order,$adapter)===['state'=>'adapter_failed'],'carrier exception returns no secrets');
$key=SANRO_AI_Tracking_Cache::key(101,['awb'=>'SYN123456','carrier'=>'Synthetic Carrier']);check(!isset($GLOBALS['options'][SANRO_AI_Tracking_Cache::lock_name($key)]),'failed carrier refresh releases lease');
$GLOBALS['budgets']=[];$adapter->next=['status'=>'arbitrary carrier state','events'=>[]];check(SANRO_AI_Tracking_Engine::refresh_order($order,$adapter)['state']==='invalid','unmapped carrier status never becomes native tracking state');
$GLOBALS['budgets']=[];$order=new WC_Order(102);$events=[['status'=>'delivered','occurred_at'=>$now-20]];for($i=0;$i<12;$i++)$events[]=['status'=>'in_transit','occurred_at'=>$now-$i];$adapter->next=['status'=>'in_transit','events'=>$events];
check(SANRO_AI_Tracking_Engine::refresh_order($order,$adapter)['state']==='delivered','delivery remains terminal when delivery event falls outside ten displayed events');
$key=SANRO_AI_Tracking_Cache::key(102,['awb'=>'SYN123456','carrier'=>'Synthetic Carrier']);unset($GLOBALS['transients'][SANRO_AI_Tracking_Cache::cache_name($key)]);$before=$adapter->calls;
check(SANRO_AI_Tracking_Engine::refresh_order($order,$adapter)['state']==='delivered'&&$adapter->calls===$before,'terminal marker prevents carrier request after cache expiry');
$GLOBALS['budgets']=['tracking-daily:86400'=>2];check(SANRO_AI_Tracking_Engine::refresh_order(new WC_Order(103),$adapter)['state']==='limited_or_busy'&&$adapter->calls===$before,'engine budget denial precedes adapter');
$GLOBALS['settings']['shipment_verified']=false;check(SANRO_AI_Tracking_Engine::refresh_order(new WC_Order(104),$adapter)['state']==='denied'&&$adapter->calls===$before,'unverified shipment mapping blocks engine');
$GLOBALS['settings']['shipment_verified']=true;$GLOBALS['schema_ready']=false;check(SANRO_AI_Tracking_Engine::refresh_order(new WC_Order(104),$adapter)['state']==='denied','missing schema blocks carrier engine');

$GLOBALS['schema_ready']=true;$GLOBALS['budgets']=[];$GLOBALS['deny_db_lock']=true;$before=$adapter->calls;
check(SANRO_AI_Tracking_Engine::refresh_order(new WC_Order(105),$adapter)['state']==='limited_or_busy'&&$adapter->calls===$before,'DB lock denial fails closed before carrier transport');

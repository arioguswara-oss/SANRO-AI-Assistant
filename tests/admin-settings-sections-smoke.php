<?php
// Rendered admin markup fixture; WordPress runtime and provider transports are not used.
define('ABSPATH',__DIR__);define('SANRO_AI_FILE',__FILE__);define('SANRO_AI_VERSION','test');
$GLOBALS['options']=[];$GLOBALS['tracking_limits']=null;
class SANRO_AI_Knowledge {
    static function ids($value){
        if (!is_string($value)) return [];
        $parts=preg_split('/[\s,]+/',trim($value))?:[];
        return array_slice(array_values(array_unique(array_filter(array_map('absint',$parts)))),0,30);
    }
}
class SANRO_AI_Experience {static function defaults(){return ['language'=>'id','show_faq_buttons'=>true,'retention_days'=>30,'refusal'=>''];}static function clean($v){return [];}static function fields($s,$o){echo '<input name="'.htmlspecialchars($o.'[strict_context]',ENT_QUOTES).'">';}static function label($s,$id,$en){return $id;}}
class SANRO_AI_Feature_QA {static function public_ai_ready($s){return false;}}
class SANRO_AI_Provider_Plan {static function openai_ready($s){return false;}static function preview($s,$key){return [];}}
class SANRO_AI_Gemini {static function admin_ready($s){return false;}}
class SANRO_AI_Usage {static function count($p){return 0;}}
class SANRO_AI_Tracking_Cache {static function limits(){return $GLOBALS['tracking_limits'];}}
class SANRO_AI_Credential_Vault {const DISABLED='disabled:v1';static function stored($p){return '';}static function configured($p){return false;}static function get($p){return '';}}
function current_user_can($cap){return $cap==='manage_options';}
function absint($value){return abs((int)$value);}
function get_posts($args){return [10,11];}
function get_the_title($id){return [10=>'Shipping policy',11=>'Size guide'][$id]??'';}
function wp_strip_all_tags($value){return strip_tags($value);}
function sanitize_text_field($value){return trim($value);}
function get_option($name,$default=false){return $GLOBALS['options'][$name]??$default;}
function settings_fields($name){echo '<input type="hidden" name="_settings_group" value="'.htmlspecialchars($name,ENT_QUOTES).'">';}
function esc_attr($value){return htmlspecialchars((string)$value,ENT_QUOTES);}
function esc_html($value){return htmlspecialchars((string)$value,ENT_QUOTES);}
function esc_textarea($value){return htmlspecialchars((string)$value,ENT_QUOTES);}
function esc_url($value){return htmlspecialchars((string)$value,ENT_QUOTES);}
function checked($a,$b,$echo=true){return $a===$b?'checked="checked"':'';}
function selected($a,$b,$echo=true){return $a===$b?'selected="selected"':'';}
function wp_get_attachment_image_url($id,$size){return '';}
function submit_button($label='Save Changes',$type='primary'){echo '<button>'.$label.'</button>';}
function admin_url($path=''){return '/wp-admin/'.$path;}
function wp_nonce_field($action){echo '<input type="hidden" name="_nonce" value="'.esc_attr($action).'">';}
require __DIR__.'/../sanro-ai-assistant/includes/settings.php';
function check($ok,$label){if(!$ok)throw new Exception($label);echo "PASS $label\n";}
ob_start();SANRO_AI_Settings::page();$html=ob_get_clean();
$groups=['Widget dan tampilan','WhatsApp, FAQ, dan Knowledge Base','AI Router — pelanggan tetap terkunci','Privasi dan pelaporan','Tracking — native AgenWebsite','Business context dan quick actions','Live preview widget'];
$positions=[];foreach($groups as $group){$positions[]=strpos($html,'<h2'.(str_contains($group,'Live preview')?' id="sa-preview-title"':'').'>'.$group.'</h2>');}
check(!in_array(false,$positions,true)&&$positions===array_values(array_sort_for_test($positions)),'settings form renders all feature groups in intended order');
foreach(['enabled','model','ai_daily','metrics_enabled','conversation_qa','review_days','shipment_awb','shipment_url_host','strict_context'] as $field)check(str_contains($html,'name="sanro_ai_settings_v1['.$field.']"'),'field remains rendered: '.$field);
check(strpos($html,'<h2>Privasi dan pelaporan</h2>')<strpos($html,'name="sanro_ai_settings_v1[review_days]"')&&strpos($html,'name="sanro_ai_settings_v1[review_days]"')<strpos($html,'<h2>Tracking — native AgenWebsite</h2>'),'retention setting is placed in the privacy group');
check(str_contains($html,'name="sanro_ai_settings_v1[kb_pages][]"')&&str_contains($html,'Shipping policy')&&str_contains($html,'Size guide')&&str_contains($html,'maks. 30 dipilih'),'Knowledge Base settings offer a bounded titled page picker');
check(str_contains($html,'id="sa-kb-page-search"')&&str_contains($html,'id="sa-kb-page-search-status"')&&str_contains($html,'aria-label="Pilih halaman Knowledge Base"'),'Knowledge Base page picker exposes a labeled search field and live status');
check(str_contains($html,'name="sanro_ai_settings_v1[mobile_side_offset]"')&&str_contains($html,'--sa-preview-mobile-side:15px'),'mobile side spacing is configurable and reflected in preview');
check(substr_count($html,'name="sanro_ai_settings_v1[review_days]"')===1,'retention field is not duplicated');
check(str_contains($html,'id="sa-setting-qa-provider-order"')&&str_contains($html,'OFF / verifikasi belum lengkap'),'provider selector and default-deny readiness remain visible');
check(str_contains($html,'Pratinjau urutan provider QA')&&str_contains($html,'tidak mengirim request atau mengambil reservasi budget'),'provider route preview is clearly read-only');
check(str_contains($html,'Budget cache tracking: <strong>OFF')&&str_contains($html,'tidak membaca pesanan atau memanggil kurir'),'tracking budget state is visible without order reads or external refresh');
$GLOBALS['tracking_limits']=[2,30];ob_start();SANRO_AI_Settings::page();$readyHtml=ob_get_clean();check(str_contains($readyHtml,'Maksimum 2 reservasi per hari UTC dan 30 per bulan kalender UTC'),'valid tracking limits are displayed as read-only effective caps');
function array_sort_for_test($values){sort($values);return $values;}

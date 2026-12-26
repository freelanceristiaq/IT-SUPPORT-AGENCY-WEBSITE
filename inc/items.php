<?php
if (!defined('ABSPATH')) exit;
use Elementor\Controls_Manager as C;
/* key => [label, control type] for each content type. Title, image and button are common. */
function i360_item_fields($type){
  $f=['title'=>['Title','text']];
  foreach(i360_types()[$type][3] as $k=>[$l,$t]) $f[$k]=[$l,$t];
  return $f+['image'=>['Image','media'],'btn'=>['Button text','text'],'link'=>['Button link','url']];
}
function i360_add_field($target,$k,$label,$t,$default=''){
  $a=['label'=>$label,'type'=>C::TEXT,'default'=>$default,'label_block'=>true];
  if($t==='textarea') $a['type']=C::TEXTAREA;
  if($t==='media'){$a['type']=C::MEDIA; if(is_array($default)&&$default) $a['default']=$default; else unset($a['default']);}
  if($t==='url'){$a['type']=C::URL;$a['default']=['url'=>(string)$default];}
  if($t==='check'){$a['type']=C::SWITCHER;$a['return_value']='1';}
  if($t==='stars'){$a['type']=C::SELECT;$a['options']=[''=>'No rating','5'=>'5','4'=>'4','3'=>'3','2'=>'2','1'=>'1'];}
  $target->add_control($k,$a);
}
function i360_row($p){
  $r=['title'=>$p->post_title,'image'=>has_post_thumbnail($p)?['id'=>get_post_thumbnail_id($p),'url'=>get_the_post_thumbnail_url($p,'large')]:[]];
  foreach(array_keys(i360_item_fields(substr($p->post_type,5))) as $k) if(!isset($r[$k])) $r[$k]=i360_meta($p,$k);
  return $r;
}
function i360_entry_elements($p){
  $s=i360_row($p); $s['link']=['url'=>$s['link']];
  return [['id'=>substr(md5('c'.$p->ID),0,7),'elType'=>'container','settings'=>(object)[],'elements'=>[['id'=>substr(md5('w'.$p->ID),0,7),'elType'=>'widget','widgetType'=>'i360_entry_'.substr($p->post_type,5),'settings'=>$s,'elements'=>[]]]]];
}
function i360_prepare_entry($id){
  $p=get_post($id);
  update_post_meta($id,'_elementor_data',wp_slash(wp_json_encode(i360_entry_elements($p))));
  update_post_meta($id,'_elementor_edit_mode','builder');
}
/* Elementor shows these post types even if its own setting does not list them */
add_filter('option_elementor_cpt_support',function($v){return array_values(array_unique(array_merge((array)$v,['post','page','i360_part','i360_services','i360_projects','i360_reviews','i360_faqs'])));});
/* What is typed in the Elementor entry widget is saved back to the entry, so the cards update */
function i360_find_widget($els,$name){ foreach((array)$els as $e){ if(($e['widgetType']??'')===$name) return $e['settings']??[]; $f=i360_find_widget($e['elements']??[],$name); if($f!==null) return $f; } return null; }
add_action('elementor/document/after_save',function($doc,$data=[]){
  static $busy=false; if($busy) return;
  $p=get_post($doc->get_main_id()); if(!$p||!isset(i360_types()[substr($p->post_type,5)])) return;
  $type=substr($p->post_type,5); // read what was saved; get_elements_data() would save the document again
  $els=$data['elements']??json_decode((string)get_post_meta($p->ID,'_elementor_data',true),true);
  $s=i360_find_widget($els,"i360_entry_$type"); if($s===null) return; $busy=true;
  foreach(i360_item_fields($type) as $k=>[$l,$t]){
    if(!array_key_exists($k,$s)) continue;
    if($k==='title'){ if($s[$k]!=='' && $s[$k]!==$p->post_title) wp_update_post(['ID'=>$p->ID,'post_title'=>sanitize_text_field($s[$k])]); }
    elseif($k==='image'){ if(!empty($s[$k]['id'])) set_post_thumbnail($p->ID,(int)$s[$k]['id']); else delete_post_thumbnail($p->ID); }
    elseif($k==='link') update_post_meta($p->ID,'_i360_link',esc_url_raw($s[$k]['url']??''));
    else update_post_meta($p->ID,"_i360_$k",sanitize_textarea_field($s[$k]));
  }
  $busy=false;
},10,2);
/* Edits made in the dashboard fields are copied back into the Elementor widget */
add_action('save_post',function($id){
  if(isset($_POST['i360_nonce']) && get_post_meta($id,'_elementor_edit_mode',true) && current_user_can('edit_post',$id) && wp_verify_nonce($_POST['i360_nonce'],'i360_meta')) i360_prepare_entry($id);
},50);

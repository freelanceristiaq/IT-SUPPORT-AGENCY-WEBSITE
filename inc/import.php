<?php
if (!defined('ABSPATH')) exit;
function i360_image($file){
  $found=get_posts(['post_type'=>'attachment','post_status'=>'inherit','meta_key'=>'_i360_asset','meta_value'=>$file,'numberposts'=>1]);
  if($found) return ['id'=>$found[0]->ID,'url'=>wp_get_attachment_url($found[0]->ID)];
  $src=get_theme_file_path("assets/$file"); if(!is_file($src)) return null;
  $u=wp_upload_bits($file,null,file_get_contents($src)); if(!empty($u['error'])) return null;
  $type=substr($file,-4)==='.svg'?'image/svg+xml':wp_check_filetype($u['file'])['type'];
  $id=wp_insert_attachment(['post_title'=>ucfirst(strtok($file,'.')),'post_mime_type'=>$type,'post_status'=>'inherit'],$u['file']);
  require_once ABSPATH.'wp-admin/includes/image.php';
  if($type!=='image/svg+xml') wp_update_attachment_metadata($id,wp_generate_attachment_metadata($id,$u['file']));
  update_post_meta($id,'_i360_asset',$file);
  return ['id'=>$id,'url'=>$u['url']];
}
function i360_elements($slug,$keys){
  $d=i360_data(); $els=[];
  foreach($keys as $i=>$k){
    $set=[]; foreach($d['widgets'][$k]['images']??[] as $name=>$src){ $img=i360_image(basename($src)); if($img) $set[$name]=$img; }
    $els[]=['id'=>substr(md5($slug.$k.$i),0,7),'elType'=>'container','settings'=>['content_width'=>'full'],'elements'=>[['id'=>substr(md5($k.$slug),0,7),'elType'=>'widget','widgetType'=>"i360_s_$k",'settings'=>$set?:(object)[],'elements'=>[]]]];
  }
  return $els;
}
function i360_save_layout($id,$slug,$keys){
  $old=get_post_meta($id,'_elementor_data',true);
  if($old) update_post_meta($id,'_i360_backup',wp_slash($old));
  update_post_meta($id,'_elementor_data',wp_slash(wp_json_encode(i360_elements($slug,$keys))));
  update_post_meta($id,'_elementor_edit_mode','builder');
}
/* $replace = false only adds what is missing */
function i360_import($replace=false){
  $d=i360_data();
  foreach($d['seed'] as $type=>$rows) foreach($rows as $n=>$r){
    $key="$type-$n";
    $have=get_posts(['post_type'=>"i360_$type",'post_status'=>'any','meta_key'=>'_i360_seed','meta_value'=>$key,'numberposts'=>1]);
    if($have && !$replace) continue;
    $args=['post_type'=>"i360_$type",'post_status'=>'publish','post_title'=>$r['title'],'menu_order'=>$n];
    if($have) $args['ID']=$have[0]->ID;
    $id=$have?wp_update_post($args):wp_insert_post($args);
    update_post_meta($id,'_i360_seed',$key);
    foreach($r['meta'] as $k=>$v) update_post_meta($id,"_i360_$k",$v);
    i360_prepare_entry($id);
  }
  foreach(array_keys(i360_types()) as $t) foreach(get_posts(['post_type'=>"i360_$t",'numberposts'=>-1]) as $p) if(!get_post_meta($p->ID,'_elementor_edit_mode',true)) i360_prepare_entry($p->ID);
  foreach(array_merge(array_keys($d['pages']),['blog']) as $slug){
    $slug=(string)$slug; if($slug==='404') continue;
    $page=get_page_by_path($slug); $new=!$page;
    $id=$new?wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$slug==='work'?'Case Studies':ucfirst($slug)]):$page->ID;
    if($slug==='blog'){update_option('page_for_posts',$id); continue;}
    if($new||$replace) i360_save_layout($id,$slug,$d['pages'][$slug]);
    if($slug==='home'){update_option('show_on_front','page'); update_option('page_on_front',$id);}
  }
  foreach(['site-header'=>['Site Header','header'],'site-footer'=>['Site Footer','footer']] as $slug=>[$title,$k]){
    $p=get_page_by_path($slug,OBJECT,'i360_part'); $new=!$p;
    $id=$new?wp_insert_post(['post_type'=>'i360_part','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]):$p->ID;
    if($new||$replace) i360_save_layout($id,$slug,[$k]);
  }
  i360_image('logo.svg'); i360_image('portrait.webp');
  global $wp_rewrite; $wp_rewrite->set_permalink_structure('/%postname%/'); flush_rewrite_rules();
  if(did_action('elementor/loaded')) \Elementor\Plugin::instance()->files_manager->clear_cache();
  update_option('i360_done',1);
}
add_action('after_switch_theme',function(){ if(!get_option('i360_done')) i360_import(false); });
add_action('admin_menu',function(){
  add_theme_page('Import Demo','Import Demo','manage_options','i360-import',function(){
    echo '<div class="wrap"><h1>Import ISTIAQ-360 demo</h1>';
    if(isset($_POST['i360_go']) && check_admin_referer('i360_import') && current_user_can('manage_options')){ i360_import(!empty($_POST['replace'])); echo '<div class="notice notice-success"><p>Demo content imported.</p></div>'; }
    echo '<p>Adds the pages, header, footer, images, services, portfolio, reviews and FAQs from the website.</p><form method="post">'; wp_nonce_field('i360_import');
    echo '<p><label><input type="checkbox" name="replace" value="1"> Reset pages and demo entries to the original content. This overwrites your edits to them.</label></p>';
    submit_button('Import Demo','primary','i360_go'); echo '</form></div>';
  });
});

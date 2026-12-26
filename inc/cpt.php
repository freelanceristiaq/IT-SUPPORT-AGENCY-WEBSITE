<?php
if (!defined('ABSPATH')) exit;
/* slug => [plural, singular, icon, fields: key => [label, type]] */
function i360_types(){return [
 'services'=>['Services','Service','dashicons-admin-tools',['items'=>['Service points (one per line)','textarea']]],
 'projects'=>['Portfolio','Project','dashicons-portfolio',['cat'=>['Category label','text'],'challenge'=>['Challenge','textarea'],'approach'=>['Approach','textarea'],'flow'=>['Workflow label','text'],'steps'=>['Steps (one per line)','textarea'],'featured'=>['Show on homepage','check']]],
 'reviews'=>['Reviews','Review','dashicons-star-filled',['salutation'=>['Salutation title','text'],'feedback'=>['Feedback','textarea'],'rating'=>['Star rating','stars'],'client'=>['Client name','text'],'role'=>['Role, country','text'],'demo'=>['Demo entry (shows "not a real review")','check']]],
 'faqs'=>['FAQs','FAQ','dashicons-editor-help',['answer'=>['Answer','textarea']]],
];}
function i360_extra(){return ['btn'=>['Button text','text'],'link'=>['Button link','text']];}
add_action('init',function(){
  foreach(i360_types() as $k=>[$many,$one,$icon]){
    register_post_type("i360_$k",['labels'=>['name'=>$many,'singular_name'=>$one,'add_new_item'=>"Add New $one",'edit_item'=>"Edit $one",'all_items'=>"All $many",'search_items'=>"Search $many",'not_found'=>"No $many found",'featured_image'=>"$one image",'set_featured_image'=>"Set $one image"],
      'public'=>true,'exclude_from_search'=>true,'show_in_nav_menus'=>false,'show_in_rest'=>true,'has_archive'=>false,'rewrite'=>['slug'=>"item-$k"],'menu_icon'=>$icon,'supports'=>['title','editor','thumbnail','page-attributes','revisions','elementor']]);
    add_post_type_support("i360_$k",'elementor');
    add_filter("manage_i360_{$k}_posts_columns",function($c) use ($k){ foreach(array_slice(i360_types()[$k][3],0,3,true) as $f=>$d) $c["i360_$f"]=$d[0]; return $c;});
    add_action("manage_i360_{$k}_posts_custom_column",function($col,$id){ if(strpos($col,'i360_')===0) echo esc_html(wp_trim_words(get_post_meta($id,'_'.$col,true),10));},10,2);
  }
});
add_action('add_meta_boxes',function(){
  foreach(i360_types() as $type=>[$many,$one,$icon,$fields]) add_meta_box('i360',"$one details",function($post) use ($fields){
    wp_nonce_field('i360_meta','i360_nonce'); echo '<table class="form-table">';
    foreach($fields+i360_extra() as $k=>[$label,$t]){
      $v=get_post_meta($post->ID,"_i360_$k",true); $n='name="i360['.esc_attr($k).']"';
      echo '<tr><th><label>'.esc_html($label).'</label></th><td>';
      if($t==='textarea') echo "<textarea $n rows=\"5\" class=\"large-text\">".esc_textarea($v).'</textarea>';
      elseif($t==='check') echo "<input type=\"hidden\" $n value=\"\"><input type=\"checkbox\" $n value=\"1\" ".checked($v,'1',false).'>';
      elseif($t==='stars'){ echo "<select $n><option value=\"\">No rating</option>"; for($i=5;$i>0;$i--) echo "<option value=\"$i\" ".selected($v,(string)$i,false).">$i stars</option>"; echo '</select>'; }
      else echo "<input type=\"text\" $n class=\"large-text\" value=\"".esc_attr($v).'">';
      echo '</td></tr>';
    }
    echo '</table><p>These fields appear on the website cards. Use "Edit with Elementor" to design the detail page.</p>';
  },"i360_$type",'normal','high');
});
add_action('save_post',function($id){
  if(!isset($_POST['i360_nonce'])||!wp_verify_nonce($_POST['i360_nonce'],'i360_meta')||!current_user_can('edit_post',$id)) return;
  foreach((array)($_POST['i360']??[]) as $k=>$v) update_post_meta($id,'_i360_'.sanitize_key($k),sanitize_textarea_field(wp_unslash($v)));
});
/* Detail page for each entry: its fields plus anything built in Elementor */
add_filter('template_include',function($t){ return (is_singular() && strpos((string)get_post_type(),'i360_')===0 && get_post_type()!=='i360_part') ? get_theme_file_path('single-entry.php') : $t; });

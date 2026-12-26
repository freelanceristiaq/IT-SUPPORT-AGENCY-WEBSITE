<?php
if (!defined('ABSPATH')) exit;
function i360_data(){static $d; return $d ?: $d=json_decode(file_get_contents(get_theme_file_path('inc/data.json')),true);}
function i360_url($k){
  $map=['home'=>'','suites'=>'services','faq'=>'work','industries'=>'about'];
  if($k==='booking') return home_url('/#booking');
  if($k==='suites') return home_url('/services/#suites');
  if($k==='faq') return home_url('/work/#faq');
  $s=$map[$k]??$k; return home_url($s?"/$s/":'/');
}
function i360_urls($h){
  $h=str_replace('{{a}}',esc_url(get_theme_file_uri('assets')),$h);
  return preg_replace_callback('/\{\{u:(\w+)\}\}/',function($m){return esc_url(i360_url($m[1]));},$h);
}
function i360_menu(){
  $loc=get_nav_menu_locations(); $out='';
  $items=!empty($loc['i360_primary'])?wp_get_nav_menu_items($loc['i360_primary']):[];
  if($items){foreach($items as $i) $out.='<a href="'.esc_url($i->url).'">'.esc_html($i->title).'</a>'; return $out;}
  foreach(['home'=>'Home','services'=>'Services','migration'=>'Migration','suites'=>'Solutions','work'=>'Case Studies','about'=>'About','blog'=>'Blog','contact'=>'Contact'] as $k=>$t) $out.='<a href="'.esc_url(i360_url($k)).'">'.esc_html($t).'</a>';
  return $out;
}
function i360_posts($type,$count=-1){return get_posts(['post_type'=>"i360_$type",'numberposts'=>$count,'orderby'=>'menu_order date','order'=>'ASC']);}
function i360_meta($p,$k){return (string)get_post_meta($p->ID,"_i360_$k",true);}
function i360_lines($t){return array_filter(array_map('trim',explode("\n",$t)));}
function i360_cards($type,$rows,$home=false){
  $o=''; $n=0; $real=0;
  foreach($rows as $r){
    $g=function($k) use ($r){return is_string($r[$k]??'')?($r[$k]??''):'';};
    if($home && $g('featured')!=='1') continue; $n++;
    $t=esc_html($g('title'));
    $url=is_array($r['link']??'')?($r['link']['url']??''):$g('link');
    $img=!empty($r['image']['url'])?'<img src="'.esc_url($r['image']['url']).'" alt="'.esc_attr($g('title')).'" style="width:100%;height:auto;display:block;border-radius:12px">':'';
    $btn=$g('btn')!==''?'<a class="btn ibtn" href="'.esc_url($url?:i360_url('contact')).'">'.esc_html($g('btn')).'</a>':'';
    if($type==='services'){ $o.='<div class="s">'.$img.'<h3>'.$t.'</h3><ul>'; foreach(i360_lines($g('items')) as $l) $o.='<li>'.esc_html($l).'</li>'; $o.='</ul>'.($btn?:'<a href="'.esc_url($url?:i360_url('contact')).'">Ask about this →</a>').'</div>'; }
    if($type==='faqs') $o.='<details><summary>'.$t.'</summary>'.$img.'<p>'.esc_html($g('answer')).'</p>'.$btn.'</details>';
    if($type==='reviews'){
      $demo=$g('demo')==='1'; $stars=(int)$g('rating'); if(!$demo) $real++;
      $o.='<figure class="quote"'.($demo?' style="border-style:dashed"':'').'>'.($demo?'<p class="ey">DEMO · NOT A REAL REVIEW</p>':'').$img.'<h3>'.esc_html($g('salutation')).'</h3><blockquote>'.esc_html($g('feedback')).'</blockquote>';
      if($stars||$demo) $o.='<p class="stars">'.str_repeat('★',$stars).str_repeat('☆',max(0,5-$stars)).'</p>';
      $o.='<figcaption><b>'.esc_html($g('client')).'</b><br>'.esc_html($g('role')).'</figcaption>'.$btn.'</figure>';
    }
    if($type==='projects'){
      $link=$g('btn')!==''?$g('btn'):($home?'View projects →':'Discuss a similar project →');
      $o.='<article class="case"><div><span class="no">'.sprintf('%02d',$n).'</span><p class="ey">'.esc_html($g('cat')).'</p><h3>'.$t.'</h3><p><b>Challenge:</b> '.esc_html($g('challenge')).'</p><p><b>Approach:</b> '.esc_html($g('approach')).'</p><a href="'.esc_url($url?:i360_url($home?'work':'contact')).'">'.esc_html($link).'</a></div><div class="win"><div class="bar"><i></i><i></i><i></i><span>'.esc_html($g('flow')).'</span></div>';
      if($img) $o.=$img;
      else { $o.='<ul>'; foreach(array_values(i360_lines($g('steps'))) as $i=>$l) $o.='<li style="--d:'.$i.'">'.esc_html($l).'</li>'; $o.='</ul><div class="pg"><b></b></div><small>Illustration of a demo project</small>'; }
      $o.='</div></article>';
    }
  }
  if($type==='reviews' && !$real) $o.='<div class="quote"><h3>Worked with me before?</h3><p>Your honest feedback helps other businesses decide. It is published only with your permission.</p><a class="btn" target="_blank" rel="noopener" href="https://wa.me/8801759297648">Share your feedback</a></div>';
  return $o;
}
function i360_cpt($type,$count=-1,$home=false){return i360_cards($type,array_map('i360_row',i360_posts($type,$count)),$home);}
function i360_footer_items($s,$raw,$key,$legacy_start,$legacy_end,$url_start,$defaults){
  if(array_key_exists($key,$raw) && is_array($raw[$key])) return $raw[$key];
  if(!empty($raw)) {
    $items=[]; $offset=0;
    for($n=$legacy_start;$n<=$legacy_end;$n++) {
      $label=$s['t'.$n]??''; if($label==='') continue;
      $url_index=$url_start+$offset;
      $items[]=['label'=>$label,'url'=>['url'=>is_array($s['url'.$url_index]??null)?($s['url'.$url_index]['url']??''):'']];
      $offset++;
    }
    if($items) return $items;
  }
  return $defaults;
}
function i360_footer_link_html($items,$class=''){
  $html='';
  foreach((array)$items as $item){
    $label=trim((string)($item['label']??'')); if($label==='') continue;
    $raw_url=$item['url']??''; $url=is_array($raw_url)?($raw_url['url']??''):$raw_url;
    $url=i360_urls((string)$url); $attrs='';
    if(is_array($raw_url) && !empty($raw_url['is_external'])) $attrs.=' target="_blank" rel="noopener"';
    if(is_array($raw_url) && !empty($raw_url['nofollow'])) $attrs.=' rel="nofollow noopener"';
    $html.='<a href="'.esc_url($url?:'#').'"'.$attrs.'>'.esc_html($label).'</a>';
  }
  return $html;
}
function i360_footer_section($s,$raw,$w){
  $t=$w['texts']; $u=$w['urls'];
  $legacy_social=[['label'=>$s['t4']??$t['t4'],'url'=>['url'=>$s['url1']['url']??$u['url1']]],['label'=>'X','url'=>['url'=>$s['url2']['url']??$u['url2']]]];
  $legacy_services=[]; for($n=6;$n<=13;$n++) $legacy_services[]=['label'=>$s['t'.$n]??$t['t'.$n],'url'=>['url'=>$s['url'.($n-3)]['url']??$u['url'.($n-3)]]];
  $legacy_company=[]; for($n=15;$n<=19;$n++) $legacy_company[]=['label'=>$s['t'.$n]??$t['t'.$n],'url'=>['url'=>$s['url'.($n-4)]['url']??$u['url'.($n-4)]]];
  $legacy_contact=[]; for($n=21;$n<=23;$n++) $legacy_contact[]=['label'=>$s['t'.$n]??$t['t'.$n],'url'=>['url'=>$s['url'.($n-5)]['url']??$u['url'.($n-5)]]];
  $legacy_legal=[]; for($n=27;$n<=29;$n++) $legacy_legal[]=['label'=>$s['t'.$n]??$t['t'.$n],'url'=>['url'=>$s['url'.($n-8)]['url']??$u['url'.($n-8)]]];
  $social=(array_key_exists('social_items',$raw) && is_array($raw['social_items']))?$raw['social_items']:$legacy_social;
  $services=i360_footer_items($s,$raw,'service_items',6,13,3,$legacy_services);
  $company=i360_footer_items($s,$raw,'company_items',15,19,11,$legacy_company);
  $contact=i360_footer_items($s,$raw,'contact_items',21,23,16,$legacy_contact);
  $legal=i360_footer_items($s,$raw,'legal_items',27,29,19,$legacy_legal);
  $logo=!empty($s['img0']['url'])?$s['img0']['url']:str_replace('{{a}}',get_theme_file_uri('assets'),$w['images']['img0']);
  $cta_url=is_array($s['url0']??null)?($s['url0']['url']??''):$u['url0'];
  $html='<div class="line"></div><footer class="dark ft"><div class="w"><div class="fcta"><div><h3>'.wp_kses_post($s['t0']??$t['t0']).'</h3><p>'.wp_kses_post($s['t1']??$t['t1']).'</p></div><a class="btn" href="'.esc_url(i360_urls($cta_url)).'">'.esc_html($s['t2']??$t['t2']).'</a></div>';
  $html.='<div class="fcols"><div><p class="logo"><img alt="ISTIAQ 360" class="lg" data-l="" src="'.esc_url($logo).'"/></p><p>'.wp_kses_post($s['t3']??$t['t3']).'</p><p class="soc">'.i360_footer_link_html($social).'</p></div>';
  $html.='<div id="fs"><h4>'.esc_html($s['services_heading']??$t['t5']).'</h4>'.i360_footer_link_html($services).'</div>';
  $html.='<div><h4>'.esc_html($s['company_heading']??$t['t14']).'</h4>'.i360_footer_link_html($company).'</div>';
  $html.='<div><h4>'.esc_html($s['contact_heading']??$t['t20']).'</h4>'.i360_footer_link_html($contact).'<p>'.wp_kses_post($s['t24']??$t['t24']).'</p></div></div>';
  $year=trim((string)($s['t25']??'{year}')); if($year==='' || $year==='{year}') $year=wp_date('Y');
  $copy='© <span id="yr">'.esc_html($year).'</span> '.esc_html($s['t26']??$t['t26']);
  $html.='<div class="fbot"><span>'.$copy.'</span><span>'.i360_footer_link_html($legal).'</span></div></div></footer>';
  $html.='<div hidden><button class="btn o stop" data-lat="39" data-lon="-98" type="button">'.esc_html($t['t30']).'</button> <button class="btn o stop" data-lat="56" data-lon="-106" type="button">'.esc_html($t['t31']).'</button> <button class="btn o stop" data-lat="54" data-lon="-2" type="button">'.esc_html($t['t32']).'</button> <button class="btn o stop" data-lat="50" data-lon="10" type="button">'.esc_html($t['t33']).'</button> <button class="btn o stop" data-lat="-25" data-lon="134" type="button">'.esc_html($t['t34']).'</button></div>';
  return $html;
}
function i360_section($key,$s=[],$raw=[]){
  $w=i360_data()['widgets'][$key];
  if($key==='footer') return i360_footer_section($s,$raw,$w); $r=['{{cpt}}'=>isset($w['cpt'])?i360_cpt($w['cpt'],(int)($s['count']??-1)?:-1,$key==='folio'):'','{{menu}}'=>i360_menu()];
  foreach($w['texts'] as $k=>$v) $r['{{'.$k.'}}']=wp_kses_post($s[$k]??$v);
  foreach($w['images'] as $k=>$v) $r['{{'.$k.'}}']=esc_url(!empty($s[$k]['url'])?$s[$k]['url']:str_replace('{{a}}',get_theme_file_uri('assets'),$v));
  foreach($w['urls'] as $k=>$v) $r['{{'.$k.'}}']=!empty($s[$k]['url'])?esc_url($s[$k]['url']):$v;
  $h=i360_urls(strtr(file_get_contents(get_theme_file_path("parts/$key.html")),$r));
  foreach(['budget'=>'Project budget','deadline'=>'Project deadline'] as $k=>$name){
    if(empty($s[$k])) continue;
    $opts='<option value="">Please choose an option</option>'; foreach(i360_lines($s[$k]) as $l) $opts.='<option>'.esc_html($l).'</option>';
    $h=preg_replace_callback('/(<select name="'.$name.'"[^>]*>).*?(<\/select>)/s',function($m) use ($opts){return $m[1].$opts.$m[2];},$h);
  }
  if(!empty($s['whatsapp'])) $h=str_replace('id="wz"','id="wz" data-wa="'.esc_attr(preg_replace('/\D/','',$s['whatsapp'])).'"',$h);
  return $h;
}

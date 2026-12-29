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
function i360_menu($menu_id=0){
  $loc=get_nav_menu_locations(); $out='';
  $items=$menu_id?wp_get_nav_menu_items((int)$menu_id):(!empty($loc['i360_primary'])?wp_get_nav_menu_items($loc['i360_primary']):[]);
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
    // Never publish placeholder/demo reviews on the live site.
    if($type==='reviews' && $g('demo')==='1') continue;
    if($home && $g('featured')!=='1') continue; $n++;
    $t=esc_html($g('title'));
    $url=is_array($r['link']??'')?($r['link']['url']??''):$g('link');
    $img=!empty($r['image']['url'])?'<img src="'.esc_url($r['image']['url']).'" alt="'.esc_attr($g('title')).'" style="width:100%;height:auto;display:block;border-radius:12px">':'';
    $btn=$g('btn')!==''?'<a class="btn ibtn" href="'.esc_url($url?:i360_url('contact')).'">'.esc_html($g('btn')).'</a>':'';
    if($type==='services'){ $o.='<div class="s">'.$img.'<h3>'.$t.'</h3><ul>'; foreach(i360_lines($g('items')) as $l) $o.='<li>'.esc_html($l).'</li>'; $o.='</ul>'.($btn?:'<a href="'.esc_url($url?:i360_url('contact')).'">Ask about this →</a>').'</div>'; }
    if($type==='faqs') $o.='<details><summary>'.$t.'</summary>'.$img.'<p>'.esc_html($g('answer')).'</p>'.$btn.'</details>';
    if($type==='reviews'){
      $stars=(int)$g('rating'); $real++;
      $o.='<figure class="quote">'.$img.'<h3>'.esc_html($g('salutation')).'</h3><blockquote>'.esc_html($g('feedback')).'</blockquote>';
      if($stars) $o.='<p class="stars">'.str_repeat('★',$stars).str_repeat('☆',max(0,5-$stars)).'</p>';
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
function i360_social_icon_svg($network){
  $paths=[
    'facebook'=>'<path d="M13.2 21v-8h2.7l.4-3.1h-3.1v-2c0-.9.3-1.5 1.6-1.5h1.7V3.6c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.5-4 4.2v2.2H7.4V13h2.7v8z"/>',
    'instagram'=>'<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.7" r=".8" fill="currentColor" stroke="none"/>',
    'linkedin'=>'<path d="M5 8.5H2V21h3zM3.5 6.8a1.8 1.8 0 1 0 0-3.6 1.8 1.8 0 0 0 0 3.6ZM21 13.8c0-3.8-2-5.6-4.7-5.6a4.1 4.1 0 0 0-3.7 2v-1.7H9.7V21h3v-6.2c0-1.6.3-3.2 2.3-3.2s2 1.9 2 3.3V21h3z"/>',
    'x'=>'<path d="M18.9 3H22l-6.8 7.8L23.2 21h-6.3L12 14.8 6.5 21H3.3l7.3-8.4L2.8 3h6.5l4.5 5.9zm-1.1 16h1.7L8.3 4.9H6.5z"/>',
    'youtube'=>'<path d="M23 7.2a3 3 0 0 0-2.1-2.1C19 4.6 12 4.6 12 4.6s-7 0-8.9.5A3 3 0 0 0 1 7.2 31 31 0 0 0 .5 12a31 31 0 0 0 .5 4.8 3 3 0 0 0 2.1 2.1c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.1 31 31 0 0 0 .5-4.8 31 31 0 0 0-.5-4.8ZM9.7 15.5v-7l6 3.5z"/>',
    'whatsapp'=>'<path d="M20.5 3.5A11.8 11.8 0 0 0 2 17.7L.5 23.5l6-1.6A11.8 11.8 0 0 0 20.5 3.5ZM12 21a9 9 0 0 1-4.6-1.3l-.3-.2-3.5.9.9-3.4-.2-.4A9 9 0 1 1 12 21Zm5-6.7c-.3-.2-1.7-.9-2-.9s-.5-.2-.7.2-.8.9-1 1.1-.3.2-.6.1a7.4 7.4 0 0 1-2.2-1.4 8.3 8.3 0 0 1-1.5-1.9c-.2-.3 0-.5.1-.6l.5-.6.2-.5-.1-.5c-.1-.2-.7-1.6-.9-2.1-.2-.5-.5-.4-.7-.4h-.6c-.2 0-.5.1-.8.4s-1 1-1 2.3 1 2.7 1.1 2.9a10.4 10.4 0 0 0 4 4.4c.5.2 1 .4 1.3.5.6.2 1.1.2 1.5.1.5-.1 1.7-.7 1.9-1.4.2-.7.2-1.2.1-1.4s-.3-.2-.6-.4Z"/>',
    'tiktok'=>'<path d="M19.6 6.2a5.5 5.5 0 0 1-3.4-3.4V2h-3.6v13.7a2.8 2.8 0 1 1-2.8-2.8 3 3 0 0 1 1 .2V9.4a6.6 6.6 0 1 0 5.4 6.5V9a9 9 0 0 0 5 1.5V7a5.5 5.5 0 0 1-1.6-.8Z"/>',
    'github'=>'<path d="M12 .8a11.2 11.2 0 0 0-3.5 21.8c.6.1.8-.3.8-.6v-2.1c-3.2.7-3.9-1.4-3.9-1.4-.5-1.3-1.3-1.6-1.3-1.6-1.1-.8.1-.8.1-.8 1.2.1 1.8 1.2 1.8 1.2 1.1 1.8 2.7 1.3 3.4 1 .1-.8.4-1.3.7-1.6-2.6-.3-5.3-1.3-5.3-5.8 0-1.3.5-2.3 1.2-3.1-.1-.3-.5-1.5.1-3.1 0 0 1-.3 3.2 1.2a11 11 0 0 1 5.8 0c2.2-1.5 3.2-1.2 3.2-1.2.6 1.6.2 2.8.1 3.1.8.8 1.2 1.8 1.2 3.1 0 4.5-2.7 5.5-5.3 5.8.4.3.8 1 .8 2v3.1c0 .3.2.7.8.6A11.2 11.2 0 0 0 12 .8Z"/>',
    'behance'=>'<path d="M3 4h8a4 4 0 0 1 2.5 7.1A4.5 4.5 0 0 1 11 19H3zm3 3v3h4a1.5 1.5 0 0 0 0-3zm0 6v3h5a1.5 1.5 0 0 0 0-3zM16 5h6v2h-6zm3 4a4 4 0 0 1 4 4v1h-6a2 2 0 0 0 3.6 1H23a4 4 0 0 1-7.9-1 4 4 0 0 1 3.9-5Zm-2 3h4a2 2 0 0 0-4 0Z"/>',
    'dribbble'=>'<circle cx="12" cy="12" r="9"/><path d="M5.6 6.2c4.8 3.2 8 7.8 9.4 13.2M3.2 10.5c5.6.2 11.2-1.6 15-5M7.1 19.5c2.7-4.3 7.5-6.8 13.6-6.5"/>'
  ];
  $path=$paths[$network]??'<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/>';
  return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">'.$path.'</svg>';
}
function i360_social_links_html($items){
  $html=''; $legacy=['facebook'=>'facebook','x'=>'x','twitter'=>'x','instagram'=>'instagram','linkedin'=>'linkedin','youtube'=>'youtube','whatsapp'=>'whatsapp'];
  foreach((array)$items as $item){
    $old=trim((string)($item['label']??''));
    $network=strtolower((string)($item['network']??'')); if($network==='') $network=$legacy[strtolower($old)]??'website';
    $allowed=['facebook','instagram','linkedin','x','youtube','whatsapp','tiktok','github','behance','dribbble','website'];
    if(!in_array($network,$allowed,true)) $network='website';
    $label=$network==='x'?'X':ucfirst($network); if($network==='website') $label=$old?:'Website';
    $raw=$item['url']??''; $url=is_array($raw)?($raw['url']??''):$raw; if(!$url) continue;
    $attrs=''; if(is_array($raw)&&!empty($raw['is_external'])) $attrs.=' target="_blank" rel="noopener"'; elseif(preg_match('~^https?://~i',$url)) $attrs.=' target="_blank" rel="noopener"';
    $html.='<a class="i360-social-icon i360-social-'.esc_attr($network).'" href="'.esc_url($url).'" aria-label="'.esc_attr($label).'" title="'.esc_attr($label).'"'.$attrs.'>'.i360_social_icon_svg($network).'<span class="screen-reader-text">'.esc_html($label).'</span></a>';
  }
  return $html;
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
  $html.='<div class="fcols"><div><p class="logo"><img alt="ISTIAQ 360" class="lg" data-l="" src="'.esc_url($logo).'"/></p><p>'.wp_kses_post($s['t3']??$t['t3']).'</p><div class="soc i360-social-links">'.i360_social_links_html($social).'</div></div>';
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
  if($key==='footer') return i360_footer_section($s,$raw,$w); $r=['{{cpt}}'=>isset($w['cpt'])?i360_cpt($w['cpt'],(int)($s['count']??-1)?:-1,$key==='folio'):'','{{menu}}'=>i360_menu((int)($s['menu']??0))];
  if(in_array($key,['privacy_policy','terms_of_use','refund_and_cancellation'],true)) {
    $items=(isset($s['policy_items']) && is_array($s['policy_items']))?$s['policy_items']:[];
    $policy_html='';
    foreach($items as $item) {
      $heading=trim((string)($item['heading']??'')); $content=(string)($item['content']??'');
      if($heading==='') continue;
      $policy_html.='<h3>'.esc_html($heading).'</h3>';
      if(trim($content)!=='') $policy_html.='<div class="policy-copy">'.wp_kses_post($content).'</div>';
      $link_text=trim((string)($item['link_text']??''));
      $link_raw=$item['link_url']??''; $link_url=is_array($link_raw)?($link_raw['url']??''):(string)$link_raw;
      if($link_text!=='' && $link_url!=='') $policy_html.='<p><a href="'.esc_url($link_url).'">'.esc_html($link_text).'</a></p>';
    }
    $r['{{policy_items}}']=$policy_html;
  }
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

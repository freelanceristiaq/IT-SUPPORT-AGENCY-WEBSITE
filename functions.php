<?php
if (!defined('ABSPATH')) exit;
foreach(['render','cpt','items','kit','import'] as $f) require_once get_theme_file_path("inc/$f.php");
require_once get_theme_file_path('inc/feature-widgets.php');
require_once get_theme_file_path('inc/consultation-widget.php');
require_once get_theme_file_path('inc/pricing-widget.php');
require_once get_theme_file_path('inc/upwork.php');
function i360_slug(){ if(is_front_page()) return 'home'; if(is_404()) return '404'; return is_page()?get_post_field('post_name',get_queried_object_id()):'blog'; }
add_action('after_setup_theme',function(){add_theme_support('title-tag'); add_theme_support('post-thumbnails');});
add_action('wp_enqueue_scripts',function(){
  wp_enqueue_style('i360-fonts','https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&family=Inter:wght@400;500&display=swap',[],null);
  wp_enqueue_style('i360',get_stylesheet_uri(),[],'3.0');
  if(isset($_GET['elementor-preview'])){ wp_add_inline_style('i360','#orbit{height:auto!important}.ostick,.stage2{position:static!important;height:auto!important}.sl{position:static!important;visibility:visible!important}.chap{opacity:1!important;transform:none!important}.wr>span{transform:none!important}'); return; }
  wp_enqueue_script('gsap','https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js',[],null,true);
  wp_enqueue_script('gsap-st','https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js',['gsap'],null,true);
  wp_enqueue_script('three128','https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js',[],null,true);
  wp_enqueue_script('i360',get_theme_file_uri('assets/app.js'),['gsap-st','three128'],'3.0',true);
});
add_action('elementor/elements/categories_registered',function($m){
  $all=['istiaq360'=>['title'=>'ISTIAQ-360','icon'=>'eicon-star']]+$m->get_categories();
  $set=function($c){$this->categories=$c;}; $set->call($m,$all);
},999);

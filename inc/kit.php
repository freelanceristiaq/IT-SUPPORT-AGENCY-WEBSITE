<?php
if (!defined('ABSPATH')) exit;
/* Required and recommended plugins */
require_once __DIR__.'/class-tgm-plugin-activation.php';
add_action('tgmpa_register', function () {
  tgmpa([
    ['name'=>'Elementor','slug'=>'elementor','required'=>true],
    ['name'=>'WP Mail SMTP','slug'=>'wp-mail-smtp','required'=>false],
  ], ['id'=>'istiaq360','has_notices'=>true,'dismissable'=>true,'is_automatic'=>false]);
});
/* Editable header and footer: a small post type that Elementor Free can edit */
add_action('init', function () {
  register_post_type('i360_part', ['label'=>'Header & Footer','public'=>true,'exclude_from_search'=>true,'show_in_nav_menus'=>false,'menu_icon'=>'dashicons-layout','supports'=>['title','editor','elementor']]);
  add_post_type_support('i360_part', 'elementor');
  register_nav_menus(['i360_primary'=>'ISTIAQ-360 primary menu']);
});
function i360_part($slug) {
  $p = get_page_by_path($slug, OBJECT, 'i360_part');
  if (!$p || $p->post_status !== 'publish' || !did_action('elementor/loaded')) return false;
  echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display($p->ID);
  return true;
}
add_action('elementor/widgets/register', function ($m) {
  require_once __DIR__.'/widgets.php';
  require_once __DIR__.'/sections.php';
  foreach (['I360_Cards','I360_Header','I360_Footer'] as $c) $m->register(new $c());
  i360_register_sections($m);
  require_once __DIR__.'/item-widgets.php';
  i360_register_items($m);
}, 20);
add_action('wp_enqueue_scripts', function () {
  wp_enqueue_style('i360-kit', get_theme_file_uri('assets/kit.css'), ['i360'], '2.0');
  wp_enqueue_script('i360-kit', get_theme_file_uri('assets/kit.js'), [], '2.0', true);
}, 20);

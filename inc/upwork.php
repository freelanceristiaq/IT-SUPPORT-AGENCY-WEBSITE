<?php
if (!defined('ABSPATH')) exit;
/* Upwork record: shared by the About section and the Consultation widget */
function i360_upwork_controls($w) {
  $w->start_controls_section('upw_section', ['label'=>'Upwork record', 'tab'=>\Elementor\Controls_Manager::TAB_CONTENT]);
  $w->add_control('upw_show', ['label'=>'Show record', 'type'=>'switcher', 'return_value'=>'yes', 'default'=>'yes']);
  $w->add_control('upw_title', ['label'=>'Title', 'type'=>'text', 'default'=>'My record on Upwork', 'label_block'=>true]);
  $r = new \Elementor\Repeater();
  $r->add_control('big', ['label'=>'Big text', 'type'=>'text']);
  $r->add_control('small', ['label'=>'Small text', 'type'=>'text']);
  $w->add_control('upw_items', ['label'=>'Figures', 'type'=>'repeater', 'fields'=>$r->get_controls(), 'title_field'=>'{{{ big }}} {{{ small }}}', 'default'=>[
    ['big'=>'★', 'small'=>'Top Rated'], ['big'=>'100%', 'small'=>'Job Success'], ['big'=>'130+', 'small'=>'projects completed']]]);
  $w->add_control('upw_url', ['label'=>'Upwork profile link (optional)', 'type'=>'url']);
  $w->end_controls_section();
  $w->start_controls_section('upw_style', ['label'=>'Upwork record', 'tab'=>\Elementor\Controls_Manager::TAB_STYLE]);
  foreach ([
    'upw_bar'=>['Title bar background', '.upw .src', 'background'], 'upw_bar_c'=>['Title bar text', '.upw .src', 'color'],
    'upw_bg'=>['Card background', '.upw li:not(.src)', 'background'], 'upw_bd'=>['Card border', '.upw li:not(.src)', 'border-color'],
    'upw_big'=>['Figure colour', '.upw li b', 'color'], 'upw_small'=>['Small text colour', '.upw li', 'color']] as $id=>$c)
    $w->add_control($id, ['label'=>$c[0], 'type'=>'color', 'selectors'=>['{{WRAPPER}} '.$c[1]=>$c[2].': {{VALUE}};']]);
  $w->end_controls_section();
}
function i360_upwork_html($s) {
  if (($s['upw_show'] ?? 'yes') !== 'yes' || empty($s['upw_items'])) return '';
  $title = esc_html($s['upw_title'] ?? '');
  $url = $s['upw_url']['url'] ?? '';
  if ($url) $title = '<a href="'.esc_url($url).'" target="_blank" rel="noopener">'.$title.' ↗</a>';
  $o = '<ul class="upw">'.($title ? '<li class="src">'.$title.'</li>' : '');
  foreach ($s['upw_items'] as $x) $o .= '<li><b>'.esc_html($x['big'] ?? '').'</b>'.esc_html($x['small'] ?? '').'</li>';
  return $o.'</ul>';
}
/* About section widget (Home and About pages): add the controls and the record, keeping all saved text */
add_action('elementor/element/i360_s_about/c/after_section_end', 'i360_upwork_controls', 10, 1);
add_filter('elementor/widget/render_content', function ($html, $widget) {
  if ($widget->get_name() !== 'i360_s_about') return $html;
  $card = i360_upwork_html($widget->get_settings_for_display());
  return preg_replace_callback('#<article class="chap[^>]*>.*?</h2>\s*<p>.*?</p>#s', function ($m) use ($card) { return $m[0].$card; }, $html, 1);
}, 10, 2);
add_action('wp_enqueue_scripts', function () {
  wp_add_inline_style('i360', '.upw{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;width:100%;max-width:520px;margin:10px 0 22px;padding:0;list-style:none}.upw li{padding:14px 8px;border:1px solid #ffffff24;border-radius:16px;background:#111839e6;text-align:center;font-size:13px;color:#a9b4d6;line-height:1.35}.upw li b{display:block;font:700 26px "Space Grotesk",sans-serif;color:#fff}.upw li.src{grid-column:1/-1;padding:7px;border:0;border-radius:40px;background:linear-gradient(100deg,#7357ff,#0789a6);color:#fff;font-weight:600}.upw .src a{color:inherit}');
}, 40);

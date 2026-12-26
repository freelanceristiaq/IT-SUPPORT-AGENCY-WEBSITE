<?php
if (!defined('ABSPATH')) exit;
use Elementor\Controls_Manager as C;

/* Shared controls. Margin, padding, responsive visibility and entrance animation
   come from Elementor's own Advanced tab. */
abstract class I360_Base extends \Elementor\Widget_Base {
  public function get_categories() { return ['istiaq360']; }
  protected function section($id, $label, $tab = C::TAB_CONTENT) { $this->start_controls_section($id, ['label'=>$label,'tab'=>$tab]); }
  protected function text_style($id, $label, $sel) {
    $this->section("s_$id", $label, C::TAB_STYLE);
    $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), ['name'=>"{$id}_type",'selector'=>"{{WRAPPER}} $sel"]);
    $this->add_control("{$id}_color", ['label'=>'Colour','type'=>C::COLOR,'selectors'=>["{{WRAPPER}} $sel"=>'color:{{VALUE}}']]);
    $this->add_control("{$id}_hover", ['label'=>'Hover colour','type'=>C::COLOR,'selectors'=>["{{WRAPPER}} $sel:hover"=>'color:{{VALUE}}']]);
    $this->add_responsive_control("{$id}_margin", ['label'=>'Margin','type'=>C::DIMENSIONS,'size_units'=>['px','em'],'selectors'=>["{{WRAPPER}} $sel"=>'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
    $this->end_controls_section();
  }
  protected function box_style($id, $label, $sel) {
    $this->section("b_$id", $label, C::TAB_STYLE);
    $this->start_controls_tabs("{$id}_tabs");
    foreach (['normal'=>'', 'hover'=>':hover'] as $state=>$p) {
      $this->start_controls_tab("{$id}_$state", ['label'=>ucfirst($state)]);
      $s = "{{WRAPPER}} $sel$p";
      $this->add_group_control(\Elementor\Group_Control_Background::get_type(), ['name'=>"{$id}_bg_$state",'types'=>['classic','gradient'],'selector'=>$s]);
      $this->add_group_control(\Elementor\Group_Control_Border::get_type(), ['name'=>"{$id}_border_$state",'selector'=>$s]);
      $this->add_group_control(\Elementor\Group_Control_Box_Shadow::get_type(), ['name'=>"{$id}_shadow_$state",'selector'=>$s]);
      $this->end_controls_tab();
    }
    $this->end_controls_tabs();
    foreach (['radius'=>['Border radius','border-radius'],'pad'=>['Padding','padding']] as $k=>$v)
      $this->add_responsive_control("{$id}_$k", ['label'=>$v[0],'type'=>C::DIMENSIONS,'size_units'=>['px','%','em'],'selectors'=>["{{WRAPPER}} $sel"=>$v[1].':{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
    $this->end_controls_section();
  }
  protected function css_control() {
    $this->section('css', 'Custom CSS', C::TAB_ADVANCED);
    $this->add_control('custom_css', ['label'=>'CSS','type'=>C::CODE,'language'=>'css','description'=>'Use "selector" to target this widget.']);
    $this->end_controls_section();
  }
  protected function css_output($s) {
    if (!empty($s['custom_css'])) echo '<style>'.str_replace('selector', '.elementor-element-'.esc_attr($this->get_id()), wp_strip_all_tags($s['custom_css'])).'</style>';
  }
  protected function link($key, $url, $class) {
    $this->add_link_attributes($key, $url ?: ['url'=>'#']);
    $this->add_render_attribute($key, 'class', $class);
    return $this->get_render_attribute_string($key);
  }
}

class I360_Cards extends I360_Base {
  public function get_name() { return 'i360_cards'; }
  public function get_title() { return 'ISTIAQ Cards'; }
  public function get_icon() { return 'eicon-gallery-grid'; }
  protected function register_controls() {
    $this->section('c', 'Content');
    $this->add_control('heading', ['label'=>'Heading','type'=>C::TEXT,'default'=>'What I solve']);
    $this->add_control('intro', ['label'=>'Intro','type'=>C::TEXTAREA,'default'=>'Practical help for business technology.']);
    $r = new \Elementor\Repeater();
    $r->add_control('icon', ['label'=>'Icon','type'=>C::ICONS]);
    $r->add_control('title', ['label'=>'Title','type'=>C::TEXT,'default'=>'Card title']);
    $r->add_control('text', ['label'=>'Text','type'=>C::TEXTAREA]);
    $r->add_control('button', ['label'=>'Button text','type'=>C::TEXT]);
    $r->add_control('url', ['label'=>'Link','type'=>C::URL]);
    $this->add_control('items', ['label'=>'Cards','type'=>C::REPEATER,'fields'=>$r->get_controls(),'title_field'=>'{{{ title }}}','default'=>[
      ['title'=>'IT Support','text'=>'Software, account and device problems.'],['title'=>'Migration','text'=>'Email and data, backed up and checked.'],['title'=>'Domain & DNS','text'=>'SSL and email authentication.']]]);
    $this->end_controls_section();
    $this->section('l', 'Layout');
    $this->add_responsive_control('cols', ['label'=>'Columns','type'=>C::SELECT,'default'=>'3','tablet_default'=>'2','mobile_default'=>'1','options'=>['1'=>'1','2'=>'2','3'=>'3','4'=>'4'],'selectors'=>['{{WRAPPER}} .ik-grid'=>'grid-template-columns:repeat({{VALUE}},minmax(0,1fr))']]);
    $this->add_responsive_control('gap', ['label'=>'Gap','type'=>C::SLIDER,'range'=>['px'=>['max'=>80]],'selectors'=>['{{WRAPPER}} .ik-grid'=>'gap:{{SIZE}}{{UNIT}}']]);
    $this->add_responsive_control('align', ['label'=>'Alignment','type'=>C::CHOOSE,'options'=>['left'=>['title'=>'Left','icon'=>'eicon-text-align-left'],'center'=>['title'=>'Centre','icon'=>'eicon-text-align-center'],'right'=>['title'=>'Right','icon'=>'eicon-text-align-right']],'selectors'=>['{{WRAPPER}} .ik'=>'text-align:{{VALUE}}']]);
    $this->add_control('hover_anim', ['label'=>'Card hover animation','type'=>C::HOVER_ANIMATION]);
    $this->add_control('icon_size', ['label'=>'Icon size','type'=>C::SLIDER,'selectors'=>['{{WRAPPER}} .ik-icon'=>'font-size:{{SIZE}}{{UNIT}}','{{WRAPPER}} .ik-icon svg'=>'width:{{SIZE}}{{UNIT}}']]);
    $this->add_control('icon_color', ['label'=>'Icon colour','type'=>C::COLOR,'selectors'=>['{{WRAPPER}} .ik-icon'=>'color:{{VALUE}};fill:{{VALUE}}']]);
    $this->end_controls_section();
    $this->text_style('h', 'Heading', '.ik-h');
    $this->text_style('i', 'Intro', '.ik-intro');
    $this->text_style('t', 'Card title', '.ik-t');
    $this->text_style('p', 'Card text', '.ik-p');
    $this->text_style('bt', 'Button text', '.ik-btn');
    $this->box_style('card', 'Card box', '.ik-card');
    $this->box_style('btn', 'Button box', '.ik-btn');
    $this->css_control();
  }
  protected function render() {
    $s = $this->get_settings_for_display(); $this->css_output($s);
    echo '<div class="ik"><h2 class="ik-h">'.esc_html($s['heading']).'</h2><p class="ik-intro">'.esc_html($s['intro']).'</p><div class="ik-grid">';
    foreach ($s['items'] as $n=>$it) {
      echo '<div class="ik-card'.($s['hover_anim'] ? ' elementor-animation-'.esc_attr($s['hover_anim']) : '').'">';
      if (!empty($it['icon']['value'])) { echo '<span class="ik-icon">'; \Elementor\Icons_Manager::render_icon($it['icon'], ['aria-hidden'=>'true']); echo '</span>'; }
      echo '<h3 class="ik-t">'.esc_html($it['title']).'</h3><p class="ik-p">'.esc_html($it['text']).'</p>';
      if (!empty($it['button'])) echo '<a '.$this->link("u$n", $it['url'], 'ik-btn').'>'.esc_html($it['button']).'</a>';
      echo '</div>';
    }
    echo '</div></div>';
  }
}

class I360_Header extends I360_Base {
  public function get_name() { return 'i360_header'; }
  public function get_title() { return 'ISTIAQ Header'; }
  public function get_icon() { return 'eicon-header'; }
  protected function register_controls() {
    $menus = [''=>'Theme menu location'];
    foreach (wp_get_nav_menus() as $m) $menus[$m->term_id] = $m->name;
    $this->section('c', 'Content');
    $this->add_control('logo', ['label'=>'Logo','type'=>C::MEDIA,'description'=>'Upload the approved ISTIAQ-360 logo.']);
    $this->add_control('logo_alt', ['label'=>'Logo alternative text','type'=>C::TEXT,'default'=>'ISTIAQ-360']);
    $this->add_control('logo_url', ['label'=>'Logo destination','type'=>C::URL,'placeholder'=>'Leave empty to link to the homepage']);
    $this->add_control('menu', ['label'=>'WordPress navigation menu','type'=>C::SELECT,'options'=>$menus,'default'=>'','description'=>'Manage menu items under Appearance → Menus.']);
    $this->add_control('nav_label', ['label'=>'Navigation accessibility label','type'=>C::TEXT,'default'=>'Main navigation']);
    $this->add_control('show_button', ['label'=>'Show consultation button','type'=>C::SWITCHER,'default'=>'yes']);
    $this->add_control('button', ['label'=>'Button text','type'=>C::TEXT,'default'=>'Book a Consultation','condition'=>['show_button'=>'yes']]);
    $this->add_control('url', ['label'=>'Button link','type'=>C::URL,'condition'=>['show_button'=>'yes']]);
    $this->add_control('sticky', ['label'=>'Sticky header','type'=>C::SWITCHER,'default'=>'yes']);
    $this->add_control('mobile_label', ['label'=>'Mobile menu button label','type'=>C::TEXT,'default'=>'Open menu']);
    $this->add_responsive_control('logo_h', ['label'=>'Logo height','type'=>C::SLIDER,'range'=>['px'=>['min'=>20,'max'=>120]],'default'=>['unit'=>'px','size'=>44],'selectors'=>['{{WRAPPER}} .ik-logo img'=>'height:{{SIZE}}{{UNIT}}']]);
    $this->end_controls_section();
    $this->text_style('m', 'Menu links', '.ik-nav a');
    $this->text_style('bt', 'Button text', '.ik-btn');
    $this->box_style('bar', 'Header bar', '.ik-head');
    $this->box_style('btn', 'Button box', '.ik-btn');
    $this->css_control();
  }
  protected function render() {
    $s = $this->get_settings_for_display(); $this->css_output($s);
    $logo_url = !empty($s['logo_url']['url']) ? $s['logo_url']['url'] : home_url('/');
    $logo_alt = !empty($s['logo_alt']) ? $s['logo_alt'] : get_bloginfo('name');
    echo '<div class="ik-head'.(($s['sticky'] ?? 'yes') === 'yes' ? ' ik-sticky' : '').'"><a class="ik-logo" href="'.esc_url($logo_url).'">';
    echo !empty($s['logo']['url']) ? '<img src="'.esc_url($s['logo']['url']).'" alt="'.esc_attr($logo_alt).'">' : esc_html(get_bloginfo('name'));
    echo '</a><button type="button" class="ik-toggle" aria-expanded="false" aria-label="'.esc_attr($s['mobile_label'] ?: 'Open menu').'" aria-controls="'.esc_attr($this->get_id()).'-nav">&#9776;</button>';
    $a = ['container'=>'nav','container_class'=>'ik-nav','container_id'=>$this->get_id().'-nav','container_aria_label'=>$s['nav_label'] ?: 'Main navigation','fallback_cb'=>false];
    if (!empty($s['menu'])) $a['menu'] = (int) $s['menu']; else $a['theme_location'] = 'i360_primary';
    wp_nav_menu($a);
    if (($s['show_button'] ?? 'yes') === 'yes' && !empty($s['button'])) echo '<a '.$this->link('u', $s['url'] ?? [], 'ik-btn').'>'.esc_html($s['button']).'</a>';
    echo '</div>';
  }
}

class I360_Footer extends I360_Base {
  public function get_name() { return 'i360_footer'; }
  public function get_title() { return 'ISTIAQ Footer'; }
  public function get_icon() { return 'eicon-footer'; }
  protected function register_controls() {
    $this->section('c', 'Content');
    $this->add_control('about', ['label'=>'Brand column','type'=>C::WYSIWYG,'default'=>'<h3>ISTIAQ-360</h3><p>Reliable IT. Seamless Migration. Smarter Business.</p>']);
    $r = new \Elementor\Repeater();
    $r->add_control('title', ['label'=>'Title','type'=>C::TEXT]);
    $r->add_control('body', ['label'=>'Links or text','type'=>C::WYSIWYG]);
    $this->add_control('cols', ['label'=>'Columns','type'=>C::REPEATER,'fields'=>$r->get_controls(),'title_field'=>'{{{ title }}}','default'=>[
      ['title'=>'Company','body'=>'<p><a href="/about/">About</a><br><a href="/services/">Services</a></p>'],['title'=>'Contact','body'=>'<p><a href="/contact/">Start a project</a></p>']]]);
    $this->add_control('copy', ['label'=>'Copyright ({year})','type'=>C::TEXT,'default'=>'© {year} ISTIAQ-360. All rights reserved.']);
    $this->end_controls_section();
    $this->text_style('t', 'Column titles', '.ik-col h4');
    $this->text_style('p', 'Text', '.ik-col');
    $this->text_style('a', 'Links', '.ik-col a');
    $this->box_style('f', 'Footer box', '.ik-foot');
    $this->css_control();
  }
  protected function render() {
    $s = $this->get_settings_for_display(); $this->css_output($s);
    echo '<div class="ik-foot"><div class="ik-cols"><div class="ik-col">'.wp_kses_post($s['about']).'</div>';
    foreach ($s['cols'] as $c) echo '<div class="ik-col"><h4>'.esc_html($c['title']).'</h4>'.wp_kses_post($c['body']).'</div>';
    echo '</div><p class="ik-copy">'.esc_html(str_replace('{year}', wp_date('Y'), $s['copy'])).'</p></div>';
  }
}

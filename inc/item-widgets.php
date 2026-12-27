<?php
if (!defined('ABSPATH')) exit;
use Elementor\Controls_Manager as C;
/* Portfolio, Reviews, Services and FAQ widgets */
class I360_List extends I360_Base {
  const TYPE='';
  public function get_name(){return 'i360_list_'.static::TYPE;}
  public function get_title(){return 'ISTIAQ '.i360_types()[static::TYPE][0];}
  public function get_icon(){return ['projects'=>'eicon-gallery-grid','reviews'=>'eicon-testimonial','services'=>'eicon-tools','faqs'=>'eicon-help-o'][static::TYPE];}
  protected function register_controls(){
    $this->section('c','Content');
    $this->add_control('source',['label'=>'Show','type'=>C::SELECT,'default'=>'posts','options'=>['posts'=>'Entries from the dashboard','custom'=>'Items I add here']]);
    $this->add_control('count',['label'=>'How many (0 = all)','type'=>C::NUMBER,'default'=>0,'condition'=>['source'=>'posts']]);
    $r=new \Elementor\Repeater();
    foreach(i360_item_fields(static::TYPE) as $k=>[$l,$t]) if($k!=='featured') i360_add_field($r,$k,$l,$t);
    $this->add_control('items',['label'=>'Items','type'=>C::REPEATER,'fields'=>$r->get_controls(),'title_field'=>'{{{ title }}}','condition'=>['source'=>'custom'],'default'=>[['title'=>'New item']]]);
    $this->end_controls_section();
    $this->text_style('h','Title','h3, {{WRAPPER}} summary');
    $this->text_style('p','Details','p, {{WRAPPER}} blockquote, {{WRAPPER}} li');
    $this->box_style('card','Card','.s, {{WRAPPER}} .case, {{WRAPPER}} .quote, {{WRAPPER}} details');
    $this->box_style('btn','Button','.ibtn, {{WRAPPER}} .case a, {{WRAPPER}} .s a');
    if (static::TYPE === 'reviews') {
      $this->section('review_title_style','Review title',C::TAB_STYLE);
      $this->add_control('review_salutation_color',['label'=>'Salutation title color','type'=>C::COLOR,'selectors'=>['{{WRAPPER}} .quote h3'=>'color: {{VALUE}};']]);
      $this->end_controls_section();
    }
    $this->css_control();
  }
  protected function render(){
    $s=$this->get_settings_for_display(); $this->css_output($s);
    $rows=$s['source']==='custom'?$s['items']:array_map('i360_row',i360_posts(static::TYPE,(int)$s['count']?:-1));
    $wrap=['services'=>'bento','projects'=>'cases','reviews'=>'hg','faqs'=>'faqlist'][static::TYPE];
    echo '<div class="'.$wrap.'">'.i360_cards(static::TYPE,$rows).'</div>';
  }
}
/* One widget to edit a single entry inside Elementor */
class I360_Entry extends I360_Base {
  const TYPE='';
  public function get_name(){return 'i360_entry_'.static::TYPE;}
  public function get_title(){return 'ISTIAQ '.i360_types()[static::TYPE][1].' details';}
  public function get_icon(){return 'eicon-single-post';}
  protected function register_controls(){
    $this->section('c','Content');
    foreach(i360_item_fields(static::TYPE) as $k=>[$l,$t]) i360_add_field($this,$k,$l,$t);
    $this->end_controls_section();
    $this->text_style('h','Title','h1, {{WRAPPER}} h3');
    $this->text_style('p','Details','p, {{WRAPPER}} blockquote, {{WRAPPER}} li');
    $this->box_style('card','Card','.case, {{WRAPPER}} .quote, {{WRAPPER}} .s, {{WRAPPER}} details');
    if (static::TYPE === 'reviews') {
      $this->section('review_title_style','Review title',C::TAB_STYLE);
      $this->add_control('review_salutation_color',['label'=>'Salutation title color','type'=>C::COLOR,'selectors'=>['{{WRAPPER}} .quote h3'=>'color: {{VALUE}};']]);
      $this->end_controls_section();
    }
    $this->css_control();
  }
  protected function render(){
    $s=$this->get_settings_for_display(); $this->css_output($s);
    echo '<div class="w entry">'.i360_cards(static::TYPE,[$s]).'</div>';
  }
}
function i360_register_items($m){
  foreach(array_keys(i360_types()) as $t){
    foreach(['List','Entry'] as $k){ $c="I360_{$k}_$t"; if(!class_exists($c)) eval("class $c extends I360_$k{const TYPE='$t';}"); $m->register(new $c()); }
  }
}

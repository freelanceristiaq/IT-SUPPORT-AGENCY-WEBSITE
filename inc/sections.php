<?php
if (!defined('ABSPATH')) exit;
use Elementor\Controls_Manager as C;
/* One widget per section of the design. Markup and animations stay identical. */
class I360_Section extends I360_Base {
  const KEY='';
  private function info(){return i360_data()['widgets'][static::KEY];}
  public function get_name(){return 'i360_s_'.static::KEY;}
  public function get_title(){return strpos(static::KEY,'contact')===0?'ISTIAQ Project Budget Form':'ISTIAQ: '.$this->info()['title'];}
  public function get_icon(){return 'eicon-section';}
  protected function register_controls(){
    $i=$this->info();
    $this->section('c','Content');
    foreach($i['texts'] as $k=>$v) $this->add_control($k,['label'=>wp_html_excerpt($v,28,'…'),'type'=>C::TEXTAREA,'rows'=>2,'default'=>$v]);
    foreach($i['images'] as $k=>$v) $this->add_control($k,['label'=>'Image','type'=>C::MEDIA]);
    foreach($i['urls'] as $k=>$v) $this->add_control($k,['label'=>'Link '.substr($k,3),'type'=>C::URL]);
    if(isset($i['cpt'])) $this->add_control('count',['label'=>'Items to show (0 = all)','type'=>C::NUMBER,'default'=>0]);
    $this->end_controls_section();
    if(strpos(static::KEY,'contact')===0){
      $this->section('form','Budget form');
      $this->add_control('budget',['label'=>'Budget options (one per line)','type'=>C::TEXTAREA,'rows'=>7,'default'=>"£500 - £1,000\n£1,000 - £3,000\n£3,000 - £5,000\n£5,000 - £10,000\nNot sure yet"]);
      $this->add_control('deadline',['label'=>'Deadline options (one per line)','type'=>C::TEXTAREA,'rows'=>6,'default'=>"Less than one month\n1 - 2 months\n2 - 4 months\n4 - 6 months\nNo deadline"]);
      $this->add_control('whatsapp',['label'=>'WhatsApp number','type'=>C::TEXT,'default'=>'8801759297648']);
      $this->end_controls_section();
    }
    $this->text_style('h','Headings' ,'h1, {{WRAPPER}} h2');
    $this->text_style('h3','Sub headings','h3');
    $this->text_style('p','Body text','p');
    $this->text_style('a','Links','a:not(.btn)');
    $this->box_style('sec','Section box','.elementor-widget-container > *');
    $this->box_style('card','Cards','.hc, {{WRAPPER}} .s, {{WRAPPER}} .case, {{WRAPPER}} details');
    $this->box_style('btn','Buttons','.btn');
    $this->section('x','Alignment and animation',C::TAB_STYLE);
    $this->add_responsive_control('align',['label'=>'Text alignment','type'=>C::SELECT,'options'=>[''=>'Default','left'=>'Left','center'=>'Centre','right'=>'Right'],'selectors'=>['{{WRAPPER}}'=>'text-align:{{VALUE}}']]);
    $this->add_control('hover_anim',['label'=>'Button hover animation','type'=>C::HOVER_ANIMATION]);
    $this->end_controls_section();
    $this->css_control();
  }
  protected function render(){
    $s=$this->get_settings_for_display(); $this->css_output($s); $h=i360_section(static::KEY,$s);
    if(!empty($s['hover_anim'])) $h=str_replace('class="btn','class="elementor-animation-'.esc_attr($s['hover_anim']).' btn',$h);
    echo $h;
  }
}
function i360_register_sections($m){
  foreach(array_keys(i360_data()['widgets']) as $k){$c="I360_S_$k"; if(!class_exists($c)) eval("class $c extends I360_Section{const KEY='$k';}"); $m->register(new $c());}
}

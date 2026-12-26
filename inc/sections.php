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
    if (static::KEY === 'footer') {
      $this->register_footer_controls($i);
    } else {
      $this->section('c','Content');
      foreach($i['texts'] as $k=>$v) $this->add_control($k,['label'=>wp_html_excerpt($v,28,'…'),'type'=>C::TEXTAREA,'rows'=>2,'default'=>$v]);
      foreach($i['images'] as $k=>$v) $this->add_control($k,['label'=>'Image','type'=>C::MEDIA]);
      foreach($i['urls'] as $k=>$v) $this->add_control($k,['label'=>'Link '.substr($k,3),'type'=>C::URL]);
      if(isset($i['cpt'])) $this->add_control('count',['label'=>'Items to show (0 = all)','type'=>C::NUMBER,'default'=>0]);
      $this->end_controls_section();
    }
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

  private function register_footer_controls($i) {
    $t = $i['texts'];
    $u = $i['urls'];
    $this->section('footer_cta','01 · Top call to action');
    $this->add_control('t0',['label'=>'Heading','type'=>C::TEXT,'default'=>$t['t0']]);
    $this->add_control('t1',['label'=>'Description','type'=>C::TEXTAREA,'rows'=>2,'default'=>$t['t1']]);
    $this->add_control('t2',['label'=>'Button text','type'=>C::TEXT,'default'=>$t['t2']]);
    $this->add_control('url0',['label'=>'Button URL','type'=>C::URL,'default'=>['url'=>$u['url0']]]);
    $this->end_controls_section();

    $this->section('footer_brand','02 · Brand column');
    $this->add_control('img0',['label'=>'Logo','type'=>C::MEDIA,'default'=>['url'=>str_replace('{{a}}',get_theme_file_uri('assets'),$i['images']['img0'])]]);
    $this->add_control('t3',['label'=>'Brand description','type'=>C::TEXTAREA,'rows'=>3,'default'=>$t['t3']]);
    $social = new \Elementor\Repeater();
    $social->add_control('label',['label'=>'Social network / label','type'=>C::TEXT,'default'=>'Facebook']);
    $social->add_control('url',['label'=>'Profile URL','type'=>C::URL]);
    $this->add_control('social_items',['label'=>'Social links','type'=>C::REPEATER,'fields'=>$social->get_controls(),'title_field'=>'{{{ label }}}','default'=>[
      ['label'=>$t['t4'],'url'=>['url'=>$u['url1']]],
      ['label'=>'X','url'=>['url'=>$u['url2']]],
    ],'description'=>'Add, remove or reorder social profile links.']);
    $this->end_controls_section();

    $this->section('footer_services','03 · Services column');
    $this->add_control('services_heading',['label'=>'Column heading','type'=>C::TEXT,'default'=>$t['t5']]);
    $services = new \Elementor\Repeater();
    $services->add_control('label',['label'=>'Service name','type'=>C::TEXT,'default'=>'Service']);
    $services->add_control('url',['label'=>'Service URL','type'=>C::URL]);
    $service_defaults=[];
    for($n=6;$n<=13;$n++) $service_defaults[]=['label'=>$t['t'.$n],'url'=>['url'=>$u['url'.($n-3)]]];
    $this->add_control('service_items',['label'=>'Services','type'=>C::REPEATER,'fields'=>$services->get_controls(),'title_field'=>'{{{ label }}}','default'=>$service_defaults,'description'=>'Add as many services as needed. Each service has its own destination URL.']);
    $this->end_controls_section();

    $this->section('footer_company','04 · Company column');
    $this->add_control('company_heading',['label'=>'Column heading','type'=>C::TEXT,'default'=>$t['t14']]);
    $company = new \Elementor\Repeater();
    $company->add_control('label',['label'=>'Link text','type'=>C::TEXT,'default'=>'Page']);
    $company->add_control('url',['label'=>'Page URL','type'=>C::URL]);
    $company_defaults=[];
    for($n=15;$n<=19;$n++) $company_defaults[]=['label'=>$t['t'.$n],'url'=>['url'=>$u['url'.($n-4)]]];
    $this->add_control('company_items',['label'=>'Company links','type'=>C::REPEATER,'fields'=>$company->get_controls(),'title_field'=>'{{{ label }}}','default'=>$company_defaults,'description'=>'Add, remove or reorder company and information links.']);
    $this->end_controls_section();

    $this->section('footer_contact','05 · Get in touch column');
    $this->add_control('contact_heading',['label'=>'Column heading','type'=>C::TEXT,'default'=>$t['t20']]);
    $contact = new \Elementor\Repeater();
    $contact->add_control('label',['label'=>'Contact text','type'=>C::TEXT,'default'=>'Contact']);
    $contact->add_control('url',['label'=>'Email, phone or page URL','type'=>C::URL]);
    $contact_defaults=[];
    for($n=21;$n<=23;$n++) $contact_defaults[]=['label'=>$t['t'.$n],'url'=>['url'=>$u['url'.($n-5)]]];
    $this->add_control('contact_items',['label'=>'Contact links','type'=>C::REPEATER,'fields'=>$contact->get_controls(),'title_field'=>'{{{ label }}}','default'=>$contact_defaults,'description'=>'Use mailto:, https://wa.me/ or a normal page URL.']);
    $this->add_control('t24',['label'=>'Location / availability note','type'=>C::TEXTAREA,'rows'=>2,'default'=>$t['t24']]);
    $this->end_controls_section();

    $this->section('footer_bottom','06 · Bottom footer');
    $this->add_control('t25',['label'=>'Copyright year','type'=>C::TEXT,'default'=>'{year}']);
    $this->add_control('t26',['label'=>'Copyright text','type'=>C::TEXT,'default'=>$t['t26']]);
    $legal = new \Elementor\Repeater();
    $legal->add_control('label',['label'=>'Policy / legal link text','type'=>C::TEXT,'default'=>'Policy']);
    $legal->add_control('url',['label'=>'Policy URL','type'=>C::URL]);
    $legal_defaults=[];
    for($n=27;$n<=29;$n++) $legal_defaults[]=['label'=>$t['t'.$n],'url'=>['url'=>$u['url'.($n-8)]]];
    $this->add_control('legal_items',['label'=>'Legal links','type'=>C::REPEATER,'fields'=>$legal->get_controls(),'title_field'=>'{{{ label }}}','default'=>$legal_defaults,'description'=>'Add, remove or reorder privacy, terms and cancellation links.']);
    $this->end_controls_section();
  }
  protected function render(){
    $s=$this->get_settings_for_display(); $this->css_output($s); $raw=$this->get_data('settings'); $h=i360_section(static::KEY,$s,is_array($raw)?$raw:[]);
    if(!empty($s['hover_anim'])) $h=str_replace('class="btn','class="elementor-animation-'.esc_attr($s['hover_anim']).' btn',$h);
    echo $h;
  }
}
function i360_register_sections($m){
  foreach(array_keys(i360_data()['widgets']) as $k){$c="I360_S_$k"; if(!class_exists($c)) eval("class $c extends I360_Section{const KEY='$k';}"); $m->register(new $c());}
}

<?php
if (!defined('ABSPATH')) exit;

/**
 * ISTIAQ-360 Pricing widget.
 * Standalone widget: does not modify the existing Consultation widget.
 */
add_action('wp_enqueue_scripts', function () {
  wp_add_inline_style('i360', <<<'CSS'
.elementor-widget-i360_pricing{width:100%}
.ipricing{width:100%;padding:76px max(22px,calc(50% - 580px));color:#eef1ff}
.ipricing .ip-eyebrow{margin:0 0 12px;color:#06c6e8;font:600 12px/1.5 "Space Grotesk",sans-serif;letter-spacing:.16em;text-transform:uppercase}
.ipricing .ip-heading{margin:0 0 12px;color:#eef1ff;font:700 clamp(32px,4vw,52px)/1.12 "Space Grotesk",sans-serif;letter-spacing:-.035em}
.ipricing .ip-intro{max-width:720px;margin:0 0 34px;color:#a9b4d6;line-height:1.75}
.ipricing .ip-group{margin-top:38px}
.ipricing .ip-group-head{display:flex;align-items:end;justify-content:space-between;gap:20px;margin:0 0 18px}
.ipricing .ip-group-title{margin:0;color:#eef1ff;font:700 clamp(21px,2.5vw,28px)/1.25 "Space Grotesk",sans-serif}
.ipricing .ip-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px}
.ipricing .ip-card{position:relative;display:flex;flex-direction:column;min-width:0;padding:26px;border:1px solid #ffffff20;border-radius:18px;background:#111839;transition:border-color .25s,transform .25s,box-shadow .25s}
.ipricing .ip-card:hover{border-color:#06c6e8;transform:translateY(-4px)}
.ipricing .ip-card.is-featured{border-color:#7357ff;box-shadow:0 0 0 1px #7357ff33,0 18px 50px #7357ff18;background:linear-gradient(145deg,#171f3a,#171747)}
.ipricing .ip-badge{display:inline-flex;align-self:flex-start;margin:0 0 14px;padding:5px 10px;border-radius:30px;background:#7357ff24;color:#b8aaff;font:600 11px "Inter",sans-serif;letter-spacing:.04em}
.ipricing .ip-card-title{margin:0 0 9px;color:#eef1ff;font:700 20px/1.3 "Space Grotesk",sans-serif}
.ipricing .ip-card-desc{margin:0 0 22px;color:#a9b4d6;font:400 14px/1.7 "Inter",sans-serif}
.ipricing .ip-card-bottom{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:auto;padding-top:4px}
.ipricing .ip-price{color:#eef1ff;font:700 clamp(25px,3vw,34px)/1 "Space Grotesk",sans-serif;letter-spacing:-.035em;white-space:nowrap}
.ipricing .ip-period{display:block;margin-top:7px;color:#a9b4d6;font:400 11px/1.4 "Inter",sans-serif;letter-spacing:0}
.ipricing .ip-button{display:inline-flex;align-items:center;justify-content:center;min-height:44px;padding:10px 19px;border:0;border-radius:40px;background:linear-gradient(100deg,#7357ff,#4f6bff);color:#fff!important;text-decoration:none!important;font:600 13px "Inter",sans-serif;white-space:nowrap;transition:filter .2s,transform .2s}
.ipricing .ip-button:hover{filter:brightness(1.12);transform:translateY(-1px)}
.ipricing .ip-note{margin:18px 0 0;color:#a9b4d6;font:400 12px/1.65 "Inter",sans-serif}
@media(max-width:900px){.ipricing .ip-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:600px){.ipricing{padding-top:54px;padding-bottom:54px}.ipricing .ip-grid{grid-template-columns:1fr}.ipricing .ip-card{padding:23px}.ipricing .ip-group-head{display:block}}
CSS
  );
}, 31);

add_action('elementor/widgets/register', function ($manager) {
  if (!class_exists('\Elementor\Widget_Base')) return;

  class I360_Pricing_Widget extends \Elementor\Widget_Base {
    public function get_name() { return 'i360_pricing'; }
    public function get_title() { return 'ISTIAQ: Pricing'; }
    public function get_icon() { return 'eicon-price-table'; }
    public function get_categories() { return ['istiaq360']; }
    public function get_keywords() { return ['pricing','services','consultation','istiaq360']; }

    protected function register_controls() {
      $this->start_controls_section('ip_content', ['label'=>'Pricing content']);
      $this->add_control('eyebrow', ['label'=>'Small label','type'=>\Elementor\Controls_Manager::TEXT,'default'=>'PRICING']);
      $this->add_control('heading', ['label'=>'Main heading','type'=>\Elementor\Controls_Manager::TEXT,'default'=>'Clear Pricing. Practical IT Solutions.']);
      $this->add_control('intro', ['label'=>'Introduction','type'=>\Elementor\Controls_Manager::TEXTAREA,'default'=>'Choose the consultation or technical service that fits your needs. For larger projects, request a tailored quotation.']);
      $this->end_controls_section();

      $this->start_controls_section('ip_consultation', ['label'=>'Consultation & assessment']);
      $this->add_control('consult_heading', ['label'=>'Section heading','type'=>\Elementor\Controls_Manager::TEXT,'default'=>'Consultation & Assessment']);
      $consult = new \Elementor\Repeater();
      $this->add_price_fields($consult);
      $this->add_control('consult_items', ['label'=>'Consultation pricing cards','type'=>\Elementor\Controls_Manager::REPEATER,'fields'=>$consult->get_controls(),'title_field'=>'{{{ title }}}','default'=>[
        ['title'=>'30-Minute Consultation','description'=>'Quick advice, troubleshooting or an initial project review.','price'=>'US$49','period'=>'Per session','button'=>'Request','featured'=>''],
        ['title'=>'60-Minute Consultation','description'=>'Detailed discussion, problem analysis and solution planning.','price'=>'US$99','period'=>'Per session','button'=>'Request','featured'=>''],
        ['title'=>'Migration Assessment','description'=>'Review of your email, cloud or business systems with recommendations.','price'=>'US$149','period'=>'Per assessment','button'=>'Request','featured'=>'']
      ]]);
      $this->add_control('consult_note', ['label'=>'Note below consultation cards','type'=>\Elementor\Controls_Manager::TEXTAREA,'default'=>'Introductory prices. Time and payment are agreed with you before anything is charged.']);
      $this->end_controls_section();

      $this->start_controls_section('ip_services', ['label'=>'IT service pricing']);
      $this->add_control('services_heading', ['label'=>'Section heading','type'=>\Elementor\Controls_Manager::TEXT,'default'=>'IT Services']);
      $services = new \Elementor\Repeater();
      $this->add_price_fields($services);
      $this->add_control('service_items', ['label'=>'Service pricing cards','type'=>\Elementor\Controls_Manager::REPEATER,'fields'=>$services->get_controls(),'title_field'=>'{{{ title }}}','default'=>[
        ['title'=>'Remote IT Support','description'=>'Remote troubleshooting and practical technical assistance.','price'=>'US$30','period'=>'Per hour','button'=>'Request'],
        ['title'=>'WordPress Website Development','description'=>'Professional WordPress website design and development.','price'=>'From US$90','period'=>'Per project','button'=>'Request'],
        ['title'=>'Email Migration','description'=>'Business email migration with configuration and verification.','price'=>'From US$99','period'=>'Per project','button'=>'Request'],
        ['title'=>'Google Workspace Setup','description'=>'Business email, users, shared drives and security configuration.','price'=>'From US$75','period'=>'Per setup','button'=>'Request'],
        ['title'=>'Microsoft 365 Setup','description'=>'Account, email and collaboration workspace configuration.','price'=>'From US$99','period'=>'Per setup','button'=>'Request'],
        ['title'=>'Domain, DNS & Cloudflare','description'=>'DNS configuration, Cloudflare setup and SSL assistance.','price'=>'From US$49','period'=>'Per task','button'=>'Request'],
        ['title'=>'Website Maintenance','description'=>'Ongoing WordPress updates, checks and technical maintenance.','price'=>'From US$50','period'=>'Per month','button'=>'Request'],
        ['title'=>'CRM & Workflow Automation','description'=>'CRM setup and workflow automation tailored to your business.','price'=>'Custom quote','period'=>'Based on requirements','button'=>'Request']
      ]]);
      $this->add_control('services_note', ['label'=>'Note below service cards','type'=>\Elementor\Controls_Manager::TEXTAREA,'default'=>'Service prices are starting rates. Final scope, timeline and pricing are confirmed before work begins.']);
      $this->end_controls_section();

      $this->start_controls_section('ip_style', ['label'=>'Pricing appearance','tab'=>\Elementor\Controls_Manager::TAB_STYLE]);
      $this->add_control('accent', ['label'=>'Accent colour','type'=>\Elementor\Controls_Manager::COLOR,'default'=>'#7357FF','selectors'=>['{{WRAPPER}} .ip-button'=>'background:linear-gradient(100deg,{{VALUE}},#4f6bff)','{{WRAPPER}} .ip-card.is-featured'=>'border-color:{{VALUE}}']]);
      $this->add_control('cyan', ['label'=>'Cyan accent','type'=>\Elementor\Controls_Manager::COLOR,'default'=>'#06C6E8','selectors'=>['{{WRAPPER}} .ip-eyebrow'=>'color:{{VALUE}}','{{WRAPPER}} .ip-card:hover'=>'border-color:{{VALUE}}']]);
      $this->add_control('card_bg', ['label'=>'Card background','type'=>\Elementor\Controls_Manager::COLOR,'default'=>'#111839','selectors'=>['{{WRAPPER}} .ip-card'=>'background-color:{{VALUE}}']]);
      $this->add_control('card_radius', ['label'=>'Card radius','type'=>\Elementor\Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>40]],'default'=>['size'=>18,'unit'=>'px'],'selectors'=>['{{WRAPPER}} .ip-card'=>'border-radius:{{SIZE}}{{UNIT}}']]);
      $this->end_controls_section();
    }

    private function add_price_fields($repeater) {
      $repeater->add_control('title', ['label'=>'Service / package title','type'=>\Elementor\Controls_Manager::TEXT,'default'=>'Service title','label_block'=>true]);
      $repeater->add_control('description', ['label'=>'Description','type'=>\Elementor\Controls_Manager::TEXTAREA,'default'=>'Describe what is included.']);
      $repeater->add_control('price', ['label'=>'Price','type'=>\Elementor\Controls_Manager::TEXT,'default'=>'Custom quote']);
      $repeater->add_control('period', ['label'=>'Price note / billing period','type'=>\Elementor\Controls_Manager::TEXT,'default'=>'Per project']);
      $repeater->add_control('button', ['label'=>'Button text','type'=>\Elementor\Controls_Manager::TEXT,'default'=>'Request']);
      $repeater->add_control('link', ['label'=>'Button link','type'=>\Elementor\Controls_Manager::URL,'default'=>['url'=>home_url('/contact/')]]);
      $repeater->add_control('featured', ['label'=>'Featured card','type'=>\Elementor\Controls_Manager::SWITCHER,'label_on'=>'Yes','label_off'=>'No','return_value'=>'yes','default'=>'']);
    }

    protected function render() {
      $s = $this->get_settings_for_display();
      $render_group = function($items, $heading, $note) {
        $html = '<section class="ip-group"><div class="ip-group-head"><h3 class="ip-group-title">'.esc_html($heading).'</h3></div><div class="ip-grid">';
        foreach ((array)$items as $item) {
          $title = (string)($item['title'] ?? '');
          if ($title === '') continue;
          $url_data = $item['link'] ?? [];
          $url = is_array($url_data) ? ($url_data['url'] ?? '') : '';
          if ($url === '') $url = home_url('/contact/');
          $target = !empty($url_data['is_external']) ? ' target="_blank" rel="noopener noreferrer"' : '';
          $featured = (($item['featured'] ?? '') === 'yes');
          $html .= '<article class="ip-card'.($featured?' is-featured':'').'">';
          if ($featured) $html .= '<span class="ip-badge">Recommended</span>';
          $html .= '<h4 class="ip-card-title">'.esc_html($title).'</h4>';
          $html .= '<p class="ip-card-desc">'.esc_html($item['description'] ?? '').'</p>';
          $html .= '<div class="ip-card-bottom"><span class="ip-price">'.esc_html($item['price'] ?? '').'<small class="ip-period">'.esc_html($item['period'] ?? '').'</small></span>';
          if (!empty($item['button'])) $html .= '<a class="ip-button" href="'.esc_url($url).'"'.$target.'>'.esc_html($item['button']).'</a>';
          $html .= '</div></article>';
        }
        $html .= '</div>';
        if (trim((string)$note) !== '') $html .= '<p class="ip-note">'.esc_html($note).'</p>';
        return $html.'</section>';
      };

      echo '<div class="ipricing"><p class="ip-eyebrow">'.esc_html($s['eyebrow'] ?? 'PRICING').'</p><h2 class="ip-heading">'.esc_html($s['heading'] ?? '').'</h2><p class="ip-intro">'.esc_html($s['intro'] ?? '').'</p>';
      echo $render_group($s['consult_items'] ?? [], $s['consult_heading'] ?? 'Consultation & Assessment', $s['consult_note'] ?? '');
      echo $render_group($s['service_items'] ?? [], $s['services_heading'] ?? 'IT Services', $s['services_note'] ?? '');
      echo '</div>';
    }
  }

  $manager->register(new I360_Pricing_Widget());
}, 31);

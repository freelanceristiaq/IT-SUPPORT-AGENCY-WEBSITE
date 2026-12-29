<?php
if (!defined('ABSPATH')) exit;
/* Two self-contained widgets: ISTIAQ Expertise and ISTIAQ Consultation */
add_action('wp_enqueue_scripts', function () {
  wp_enqueue_style('i360-feature', get_theme_file_uri('assets/feature.css'), ['i360'], '1.0');
  wp_enqueue_script('i360-feature', get_theme_file_uri('assets/feature.js'), [], '1.0', true);
}, 30);

add_action('elementor/widgets/register', function ($manager) {
  abstract class I360_Feature extends \Elementor\Widget_Base {
    public function get_categories() { return ['istiaq360']; }
    protected function open($id, $label, $style = false) {
      $this->start_controls_section($id, ['label'=>$label, 'tab'=>$style ? \Elementor\Controls_Manager::TAB_STYLE : \Elementor\Controls_Manager::TAB_CONTENT]);
    }
    protected function field($id, $label, $type = 'text', $default = '') {
      $this->add_control($id, ['label'=>$label, 'type'=>$type, 'default'=>$default, 'label_block'=>true]);
    }
    protected function color($id, $label, $selector, $prop = 'color') {
      $this->add_control($id, ['label'=>$label, 'type'=>'color', 'selectors'=>["{{WRAPPER}} $selector"=>"$prop: {{VALUE}};"]]);
    }
    protected function typo($id, $label, $selector) {
      $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), ['name'=>$id, 'label'=>$label, 'selector'=>"{{WRAPPER}} $selector"]);
    }
    protected function size($id, $label, $selector, $prop, $max = 120) {
      $this->add_responsive_control($id, ['label'=>$label, 'type'=>'slider', 'range'=>['px'=>['min'=>0, 'max'=>$max]], 'selectors'=>["{{WRAPPER}} $selector"=>"$prop: {{SIZE}}{{UNIT}};"]]);
    }
    protected function box($id, $label, $selector, $prop = 'padding') {
      $this->add_responsive_control($id, ['label'=>$label, 'type'=>'dimensions', 'size_units'=>['px','em','%'], 'selectors'=>["{{WRAPPER}} $selector"=>"$prop: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};"]]);
    }
    protected function link($url) {
      $u = $url['url'] ?? '';
      return 'href="'.esc_url($u ?: home_url('/contact/')).'"'.(!empty($url['is_external']) ? ' target="_blank" rel="noopener"' : '');
    }
  }

  class I360_Expertise extends I360_Feature {
    public function get_name() { return 'i360_expertise'; }
    public function get_title() { return 'ISTIAQ Expertise'; }
    public function get_icon() { return 'eicon-bullet-list'; }
    protected function register_controls() {
      $this->open('c', 'Heading');
      $this->field('label', 'Small label', 'text', 'Our expertise');
      $this->field('heading', 'Heading', 'textarea', 'Complete Technology Support for Modern Businesses.');
      $this->end_controls_section();

      $this->open('l', 'Services');
      $r = new \Elementor\Repeater();
      $r->add_control('title', ['label'=>'Title', 'type'=>'text', 'default'=>'Service name', 'label_block'=>true]);
      $r->add_control('text', ['label'=>'Description', 'type'=>'textarea']);
      $r->add_control('image', ['label'=>'Image (optional)', 'type'=>'media']);
      $r->add_control('code', ['label'=>'Code tag', 'type'=>'text']);
      $r->add_control('link', ['label'=>'Arrow link', 'type'=>'url']);
      $rows = [
        ['Remote IT Support','Technical troubleshooting, software configuration and system maintenance.','fix --ticket'],
        ['Cloud & Email Migration','Google Workspace, Microsoft 365 and Zoho Mail, including mailboxes, calendars and contacts.','migrate --verify'],
        ['Microsoft 365','Exchange Online, Outlook, Teams, SharePoint, OneDrive, users and licences.','users.add()'],
        ['Google Workspace','Gmail business setup, users, groups, Drive and account security.','drive.share()'],
        ['Domain, DNS & Cloudflare','DNS, SSL, SPF, DKIM, DMARC and troubleshooting.','SPF · DKIM · DMARC'],
        ['Website & Hosting Migration','WordPress and cPanel, backup, restore and DNS transition.','restore --backup'],
        ['CRM & Automation','GoHighLevel, HubSpot, Zoho CRM, lead management and workflows.','lead → CRM'],
        ['Website Development','WordPress, Elementor, Wix Studio, Shopify, redesign and maintenance.','deploy --site']];
      $this->add_control('items', ['label'=>'Service list', 'type'=>'repeater', 'fields'=>$r->get_controls(), 'title_field'=>'{{{ title }}}',
        'default'=>array_map(function ($x) { return ['title'=>$x[0], 'text'=>$x[1], 'code'=>$x[2]]; }, $rows)]);
      $this->end_controls_section();

      $this->open('sb', 'Background', true);
      $this->color('bg', 'Base colour', '.ie', 'background-color');
      $this->color('c1', 'RGB colour 1', '.ie', '--c1');
      $this->color('c2', 'RGB colour 2', '.ie', '--c2');
      $this->color('c3', 'RGB colour 3', '.ie', '--c3');
      $this->add_control('opacity', ['label'=>'RGB strength', 'type'=>'slider', 'range'=>['px'=>['min'=>0, 'max'=>1, 'step'=>0.05]], 'selectors'=>['{{WRAPPER}} .ie'=>'--o: {{SIZE}};']]);
      $this->box('pad', 'Padding', '.ie');
      $this->end_controls_section();

      $this->open('sh', 'Label and heading', true);
      $this->color('label_c', 'Label colour', '.ie-label');
      $this->typo('label_t', 'Label typography', '.ie-label');
      $this->color('head_c', 'Heading colour', '.ie h2.ie-head');
      $this->typo('head_t', 'Heading typography', '.ie h2.ie-head');
      $this->end_controls_section();

      $this->open('st', 'Service titles', true);
      $this->typo('title_t', 'Typography', '.ie h3.ie-title');
      $this->color('title_c', 'Colour', '.ie h3.ie-title');
      $this->color('title_a', 'Active colour', '.ie .ie-row.on h3.ie-title');
      $this->color('num_c', 'Number colour', '.ie-num');
      $this->size('row_gap', 'Row spacing', '.ie-row', 'padding-block', 40);
      $this->end_controls_section();

      $this->open('sd', 'Description, image and arrow', true);
      $this->color('text_c', 'Description colour', '.ie-view p');
      $this->typo('text_t', 'Description typography', '.ie-view p');
      $this->size('pic_r', 'Image radius', '.ie-pic', 'border-radius', 60);
      $this->color('go_bg', 'Arrow background', '.ie-go', 'background');
      $this->color('go_c', 'Arrow colour', '.ie-go');
      $this->size('go_r', 'Arrow radius', '.ie-go', 'border-radius', 40);
      $this->end_controls_section();
    }
    protected function render() {
      $s = $this->get_settings_for_display();
      echo '<div class="ie"><p class="ie-label">'.esc_html($s['label']).'</p><h2 class="ie-head">'.esc_html($s['heading']).'</h2><div class="ie-list">';
      foreach ((array) $s['items'] as $i => $x) {
        echo '<div class="ie-row'.($i ? '' : ' on').'" tabindex="0"><span class="ie-num">'.sprintf('%02d.', $i + 1).'</span><h3 class="ie-title">'.esc_html($x['title'] ?? '').'</h3>';
        echo '<a class="ie-go" aria-label="'.esc_attr('Ask about '.($x['title'] ?? '')).'" '.$this->link($x['link'] ?? []).'><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8"/></svg></a><div class="ie-view"><p>'.esc_html($x['text'] ?? '').'</p><div class="ie-pic">';
        if (!empty($x['image']['url'])) echo '<img src="'.esc_url($x['image']['url']).'" alt="'.esc_attr($x['title'] ?? '').'">';
        else echo '<i></i><b>'.sprintf('%02d', $i + 1).'</b>';
        if (!empty($x['code'])) echo '<code>'.esc_html($x['code']).'</code>';
        echo '</div></div></div>';
      }
      echo '</div></div>';
    }
  }

  class I360_Consultation extends I360_Feature {
    public function get_name() { return 'i360_consultation'; }
    public function get_title() { return 'ISTIAQ Consultation'; }
    public function get_icon() { return 'eicon-person'; }
    protected function register_controls() {
      $this->open('c', 'Heading and founder');
      $this->field('label', 'Small label', 'text', 'Consultation');
      $this->field('heading', 'Heading', 'text', 'Book a Consultation');
      $this->field('name', 'Name', 'text', 'Istiaq Naeem');
      $this->field('role', 'Role', 'text', 'Independent IT Support & Business Technology Consultant');
      $this->field('about', 'About', 'textarea', 'I help businesses solve IT problems, migrate business systems and keep their online infrastructure reliable. You work with me directly, from first conversation to delivery.');
      $this->field('extra', 'Extra line', 'textarea', 'Based in Bangladesh · Remote worldwide. Over six years across web, cloud productivity, business email and DNS.');
      $this->field('more', 'Link text', 'text', 'More about me →');
      $this->add_control('more_url', ['label'=>'Link', 'type'=>'url', 'default'=>['url'=>home_url('/about/')]]);
      $this->add_control('photo', ['label'=>'Photo', 'type'=>'media', 'default'=>['url'=>get_theme_file_uri('assets/portrait.webp')]]);
      $this->field('seal', 'Rotating badge text', 'text', 'ISTIAQ 360 • BOOK A CONSULTATION •');
      $this->end_controls_section();

      $this->open('f', 'Facts');
      $f = new \Elementor\Repeater();
      $f->add_control('big', ['label'=>'Big text', 'type'=>'text']);
      $f->add_control('small', ['label'=>'Small text', 'type'=>'text']);
      $this->add_control('facts', ['label'=>'Facts', 'type'=>'repeater', 'fields'=>$f->get_controls(), 'title_field'=>'{{{ big }}}', 'default'=>[
        ['big'=>'6+ years','small'=>'web and business technology'], ['big'=>'Remote','small'=>'from Bangladesh, worldwide'], ['big'=>'Direct','small'=>'you work with me']]]);
      $this->end_controls_section();

      $this->open('p', 'Packages');
      $p = new \Elementor\Repeater();
      $p->add_control('title', ['label'=>'Title', 'type'=>'text', 'label_block'=>true]);
      $p->add_control('text', ['label'=>'Description', 'type'=>'textarea']);
      $p->add_control('price', ['label'=>'Price', 'type'=>'text']);
      $p->add_control('button', ['label'=>'Button text', 'type'=>'text', 'default'=>'Request']);
      $p->add_control('link', ['label'=>'Button link', 'type'=>'url']);
      $this->add_control('packages', ['label'=>'Packages', 'type'=>'repeater', 'fields'=>$p->get_controls(), 'title_field'=>'{{{ title }}}', 'default'=>[
        ['title'=>'30-Minute Consultation','text'=>'Quick advice, troubleshooting or an initial project review.','price'=>'US$49','button'=>'Request'],
        ['title'=>'60-Minute Consultation','text'=>'Detailed discussion, problem analysis and solution planning.','price'=>'US$99','button'=>'Request'],
        ['title'=>'Migration Assessment','text'=>'Review of your email, cloud or business systems with recommendations.','price'=>'US$149','button'=>'Request']]]);
      $this->field('note', 'Note under packages', 'textarea', 'Introductory prices. Time and payment are agreed with you before anything is charged.');
      $this->end_controls_section();

      $this->open('sh', 'Section heading', true);
      $this->color('label_c', 'Label colour', '.ic-label');
      $this->color('head_c', 'Heading colour', '.ic h2.ic-head');
      $this->typo('head_t', 'Heading typography', '.ic h2.ic-head');
      $this->box('pad', 'Section padding', '.ic');
      $this->end_controls_section();

      $this->open('sp', 'Founder panel', true);
      $this->color('band_bg', 'Background', '.ic-band', 'background');
      $this->size('band_r', 'Radius', '.ic-band', 'border-radius', 80);
      $this->box('band_pad', 'Padding', '.ic-band');
      $this->color('name_c', 'Name colour', '.ic h3.ic-name');
      $this->typo('name_t', 'Name typography', '.ic h3.ic-name');
      $this->color('role_c', 'Role colour', '.ic-role');
      $this->color('about_c', 'Text colour', '.ic-text');
      $this->typo('about_t', 'Text typography', '.ic-text');
      $this->color('fact_c', 'Fact colour', '.ic-facts b');
      $this->end_controls_section();

      $this->open('si', 'Photo and badge', true);
      $this->color('arch1', 'Arch top colour', '.ic-arch', '--a1');
      $this->color('arch2', 'Arch middle colour', '.ic-arch', '--a2');
      $this->size('arch_w', 'Photo width', '.ic-arch', 'max-width', 520);
      $this->color('seal_bg', 'Badge background', '.ic-seal', 'background');
      $this->color('seal_c', 'Badge text colour', '.ic-seal text', 'fill');
      $this->end_controls_section();

      $this->open('sc', 'Package cards', true);
      $this->color('card_bg', 'Background', '.ic-card', 'background');
      $this->color('card_bd', 'Border colour', '.ic-card', 'border-color');
      $this->color('card_bdh', 'Hover border colour', '.ic-card:hover', 'border-color');
      $this->size('card_r', 'Radius', '.ic-card', 'border-radius', 60);
      $this->box('card_pad', 'Padding', '.ic-card');
      $this->color('t_c', 'Title colour', '.ic .ic-card h3');
      $this->typo('t_t', 'Title typography', '.ic .ic-card h3');
      $this->color('d_c', 'Description colour', '.ic-card p');
      $this->color('price_c', 'Price colour', '.ic-price');
      $this->typo('price_t', 'Price typography', '.ic-price');
      $this->color('btn_bg', 'Button background', '.ic-btn', 'background');
      $this->color('btn_c', 'Button text colour', '.ic-btn');
      $this->color('btn_bgh', 'Button hover background', '.ic-btn:hover', 'background');
      $this->size('btn_r', 'Button radius', '.ic-btn', 'border-radius', 60);
      $this->end_controls_section();
    }
    protected function render() {
      $s = $this->get_settings_for_display(); $id = 'seal-'.esc_attr($this->get_id());
      echo '<div class="ic" id="booking"><p class="ic-label">'.esc_html($s['label']).'</p><h2 class="ic-head">'.esc_html($s['heading']).'</h2><div class="ic-band"><div>';
      echo '<h3 class="ic-name">'.esc_html($s['name']).'</h3><p class="ic-role">'.esc_html($s['role']).'</p><p class="ic-text">'.esc_html($s['about']).'</p><p class="ic-text">'.esc_html($s['extra']).'</p>';
      if ($s['more']) echo '<a class="ic-more" '.$this->link($s['more_url']).'>'.esc_html($s['more']).'</a>';
      echo '<ul class="ic-facts">'; foreach ((array) $s['facts'] as $x) echo '<li><b>'.esc_html($x['big'] ?? '').'</b>'.esc_html($x['small'] ?? '').'</li>';
      echo '</ul></div><div class="ic-photo"><div class="ic-arch">';
      if (!empty($s['photo']['url'])) echo '<img src="'.esc_url($s['photo']['url']).'" alt="'.esc_attr($s['name']).'">';
      echo '</div>';
      if ($s['seal']) echo '<div class="ic-seal" aria-hidden="true"><svg viewBox="0 0 132 132"><path id="'.$id.'" fill="none" d="M66 14a52 52 0 110 104a52 52 0 110-104"/><text><textPath href="#'.$id.'" textLength="320">'.esc_html($s['seal']).'</textPath></text></svg><b><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8"/></svg></b></div>';
      echo '</div></div><div class="ic-packs">';
      foreach ((array) $s['packages'] as $x) {
        echo '<div class="ic-card"><h3>'.esc_html($x['title'] ?? '').'</h3><p>'.esc_html($x['text'] ?? '').'</p><div><span class="ic-price">'.esc_html($x['price'] ?? '').'</span>';
        if (!empty($x['button'])) echo '<a class="ic-btn" '.$this->link($x['link'] ?? []).'>'.esc_html($x['button']).'</a>';
        echo '</div></div>';
      }
      echo '</div><p class="ic-note">'.esc_html($s['note']).'</p></div>';
    }
  }
  $manager->register(new I360_Expertise());
  $manager->register(new I360_Consultation());
}, 30);

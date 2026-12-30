<?php
if (!defined('ABSPATH')) exit;
/* ISTIAQ Consultation widget, self-contained in this one file */
add_action('wp_enqueue_scripts', function () {
  wp_add_inline_style('i360', <<<'CSS'
.elementor-widget-i360_consultation{width:100%}
.ic{max-width:none;padding:80px max(22px,calc(50% - 580px));color:#eef1ff}
.ic-label{font:500 13px ui-monospace,monospace;letter-spacing:.14em;text-transform:uppercase;color:#aab6e0;margin:0 0 24px}
.ic-seal b svg{width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:2}
@keyframes ic-spin{to{rotate:360deg}}
@keyframes ic-spin{to{rotate:360deg}}
.ic h2.ic-head{font-size:clamp(32px,4.2vw,52px);margin:0 0 28px;color:#eef1ff}
.ic-band{display:grid;grid-template-columns:1.25fr .75fr;gap:64px;align-items:center;background:linear-gradient(120deg,#111839,#1b1650 70%,#0d3550);border-radius:32px;padding:clamp(24px,5vw,64px);margin-bottom:22px}
.ic h3.ic-name{font:700 clamp(40px,5.4vw,80px)/1 "Space Grotesk",sans-serif;letter-spacing:-.045em;margin:0 0 14px;color:#fff}.ic-role{color:#9b86ff}.ic-text{color:#d5dcf5;max-width:56ch}.ic-more{color:#06c6e8}
.ic-facts{display:flex;flex-wrap:wrap;gap:30px;margin:24px 0 0;padding:18px 0 0;border-top:1px solid #ffffff22;list-style:none;font-size:13px;color:#a9b4d6}.ic-facts b{display:block;font:700 26px "Space Grotesk",sans-serif;color:#fff}
.ic-photo{position:relative;display:flex;justify-content:center}
.ic-arch{--a1:#06c6e8;--a2:#7357ff;position:relative;width:100%;max-width:380px;aspect-ratio:4/5;overflow:hidden;border-radius:999px 999px 28px 28px;background:linear-gradient(180deg,var(--a1),var(--a2) 55%,#111839);box-shadow:0 0 0 10px #ffffff0d,0 40px 80px #0009}
.ic-arch img{position:absolute;bottom:0;left:0;width:100%;height:100%;object-fit:cover;object-position:top}
.ic-seal{position:absolute;left:0;bottom:-18px;width:132px;height:132px;border-radius:50%;background:#05081a;border:1px solid #ffffff1f}.ic-seal>svg{width:100%;height:100%;animation:ic-spin 18s linear infinite}.ic-seal text{fill:#fff;font:700 10.5px "Space Grotesk",sans-serif;letter-spacing:.18em}.ic-seal b{position:absolute;inset:0;display:grid;place-items:center;font-size:26px;color:#06c6e8}
.ic-packs{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:22px}
.ic-card{display:flex;flex-direction:column;padding:28px;border:1px solid #ffffff1f;border-radius:18px;background:#111839;transition:.3s}.ic-card:hover{border-color:#06c6e8;translate:0 -6px}.ic .ic-card h3{margin:0 0 8px;font-size:21px}.ic-card p{color:#a9b4d6;margin:0 0 20px}
.ic-card div{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-top:auto}.ic-price{font:700 34px "Space Grotesk",sans-serif}
.ic-btn{padding:11px 22px;border-radius:40px;background:linear-gradient(100deg,#7357ff,#4f6bff);color:#fff}
.ic-note{color:#a9b4d6;margin:18px 0 0}
@media(max-width:900px){.ic-band{grid-template-columns:1fr}.ic-photo{order:-1}}
@media(prefers-reduced-motion:reduce){.ic-seal>svg{animation:none}}
.legal .ic{width:100vw;margin-left:calc(50% - 50vw)}
CSS
  );
}, 30);

add_action('elementor/widgets/register', function ($manager) {
  abstract class I360_Booking_Base extends \Elementor\Widget_Base {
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

  class I360_Booking_Widget extends I360_Booking_Base {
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
  $manager->register(new I360_Booking_Widget());
}, 30);

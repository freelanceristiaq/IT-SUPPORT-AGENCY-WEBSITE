<?php get_header(); while(have_posts()){ the_post(); $slug=i360_slug(); $map=i360_data()['pages'];
  if(isset($map[$slug]) && !did_action('elementor/loaded')) foreach($map[$slug] as $k) echo i360_section($k);
  elseif(isset($map[$slug])) the_content();
  elseif(get_post_meta(get_the_ID(),'_elementor_edit_mode',true)==='builder') the_content(); // Elementor pages: full width
  else { echo '<article class="w legal" style="padding:80px 22px"><h2>'.esc_html(get_the_title()).'</h2>'; the_content(); echo '</article>'; }
} get_footer();

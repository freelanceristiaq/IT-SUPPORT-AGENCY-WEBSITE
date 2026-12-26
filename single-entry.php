<?php get_header(); while(have_posts()): the_post(); $type=substr(get_post_type(),5); ?>
<article class="w legal" style="padding:80px 22px"><h1><?php the_title(); ?></h1>
<?php the_post_thumbnail('large',['style'=>'width:100%;height:auto;border-radius:18px']);
if(!did_action('elementor/loaded') || !get_post_meta(get_the_ID(),'_elementor_edit_mode',true)) foreach(i360_types()[$type][3] as $k=>[$label,$t]){ $v=get_post_meta(get_the_ID(),"_i360_$k",true); if($v==='' || $t==='check') continue; echo '<p><b>'.esc_html($label).':</b><br>'.nl2br(esc_html($v)).'</p>'; }
the_content(); ?></article>
<?php endwhile; get_footer();

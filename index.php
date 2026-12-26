<?php get_header(); ?>
<section class="w" style="padding:80px 22px"><p class="ey tag">Insights</p><h2><?php echo esc_html(is_home()?'Blog':wp_strip_all_tags(get_the_archive_title())); ?></h2>
<div class="hg"><?php if(have_posts()): while(have_posts()): the_post(); ?>
<article class="hc"><?php the_post_thumbnail('medium_large',['style'=>'width:100%;height:auto;border-radius:12px']); ?><p class="ey"><?php echo esc_html(get_the_date()); ?></p><h3><?php the_title(); ?></h3><p><?php echo esc_html(wp_trim_words(get_the_excerpt(),22)); ?></p><a href="<?php the_permalink(); ?>">Read article →</a></article>
<?php endwhile; else: ?><p>No articles yet.</p><?php endif; ?></div><?php the_posts_pagination(); ?></section>
<?php get_footer();

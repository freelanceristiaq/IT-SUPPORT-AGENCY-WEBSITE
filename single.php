<?php get_header(); while(have_posts()): the_post(); ?>
<article class="w legal" style="padding:80px 22px"><p class="ey"><?php echo esc_html(get_the_date()); ?></p><h1><?php the_title(); ?></h1><?php the_post_thumbnail('large',['style'=>'width:100%;height:auto;border-radius:18px']); the_content(); ?><p><a class="btn" href="<?php echo esc_url(home_url('/blog/')); ?>">All articles</a></p></article>
<?php endwhile; get_footer();

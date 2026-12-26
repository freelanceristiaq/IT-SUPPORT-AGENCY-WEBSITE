<!doctype html><html <?php language_attributes(); ?>><head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><?php wp_head(); ?></head>
<body <?php body_class(); ?> data-page="<?php echo esc_attr(i360_slug()); ?>"><?php wp_body_open(); ob_start(); $ok=i360_part('site-header'); $p=ob_get_clean(); echo $ok ? '<div class="i360-hp">'.$p.'</div>' : i360_section('header'); ?>
<div id="xfer" aria-hidden="true"></div><canvas id="globe" aria-hidden="true"></canvas><main>

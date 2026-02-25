<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"/>
<?php wp_head(); ?>
<!-- CSS Include -->
<link rel="stylesheet" href="<?= bloginfo('template_url');?>/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= bloginfo('template_url');?>/css/line-icons.css">
<link rel="stylesheet" href="<?= bloginfo('template_url');?>/css/animate.css">
<link rel="stylesheet" href="<?= bloginfo('template_url');?>/css/menu_sideslide.css">
<?php if(!is_page(83)) { ?>
<link rel="stylesheet" href="<?= bloginfo('template_url');?>/css/owl.carousel.css">
<link rel="stylesheet" href="<?= bloginfo('template_url');?>/css/owl.theme.css">
<link rel="stylesheet" href="<?= bloginfo('template_url');?>/css/nivo-lightbox.css">
<link rel="stylesheet" href="<?= bloginfo('template_url');?>/css/magnific-popup.css">
<?php } ?>
<link rel="stylesheet" href="<?= bloginfo('template_url');?>/css/main.css">    
<link rel="stylesheet" href="<?= bloginfo('template_url');?>/css/responsive.css">
<script src="<?= bloginfo('template_url');?>/js/jquery-min.js"></script>
</head>

<body <?= body_class()?> >
    <header id="slider-area">  
        <nav class="navbar navbar-expand-md fixed-top scrolling-navbar">
            <div class="container">
                <?php if ( function_exists( 'the_custom_logo' ) ) { the_custom_logo(); } ?>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="lni-menu"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                <?php
                    wp_nav_menu( array(
                        'container'      => false,
                        'menu_id'        => 'navbarCollapse',
                        'menu_class'     => 'collapse navbar-collapse',
                        'items_wrap'     => '<ul class="navbar-nav mr-auto w-100 justify-content-end">%3$s</ul>',
                        'theme_location' => 'primary',
                        'depth'          => 5,
                        'fallback_cb'    => false,
                        'walker'         => new custom_menu_walker()
                    ) );
                ?>
                </div>
            </div>
        </nav> 
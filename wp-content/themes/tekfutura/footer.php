<div class="slogan-bar text-center call-action">
	<?= bloginfo('description') ?>
    <div class="grid gap-3">
        <a class="btn btn-primary" href="tel:+261380704843">Nous appeler</a>
        <a class="btn btn-primary" href="<?php the_permalink('83') ?>">Nous contacter</a>
    </div>
</div>

<footer>      
        <!-- Copyright Start  -->
        <div id="copyright">
            <div class="container">
            <div class="row">
                <div class="col-md-12">
                <div class="site-info float-left">
                    <p>© Copyright <?= date('Y') ?> <a href="<?= bloginfo('siteurl') ?>"><?= bloginfo('sitename') ?></a></p>
                </div>              
                <div class="float-right">
                    <?php
                        wp_nav_menu( array(
                            'container'      => false,
                            'menu_id'        => 'footer-menu',
                            'menu_class'     => 'footer-nav',
                            'items_wrap'     => '<ul class="nav nav-inline">%3$s</ul>',
                            'theme_location' => 'second',
                            'depth'          => 5,
                            'fallback_cb'    => false,
                            'walker'         => new custom_menu_walker()
                        ) );
                    ?>
                </div>
                </div>
            </div>
            </div>
        </div>
        <!-- Copyright End -->

        </footer>
        <!-- Footer Section End --> 

        <!-- Go To Top Link -->
        <a href="#" class="back-to-top">
        <i class="lni-arrow-up"></i>
        </a>
        <?php if(!is_page(83)) { ?>
        <div id="loader">
        <div class="spinner">
            <div class="double-bounce1"></div>
            <div class="double-bounce2"></div>
        </div>
        </div>
        <?php } ?>
    </body>
    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="<?= bloginfo('template_url');?>/js/popper.min.js"></script>
    <script src="<?= bloginfo('template_url');?>/js/bootstrap.min.js"></script>    
    <script src="<?= bloginfo('template_url');?>/js/wow.js"></script>
    <script src="<?= bloginfo('template_url');?>/js/form-validator.min.js"></script>
    <script src="<?= bloginfo('template_url');?>/js/contact-form-script.js"></script>
    <script src="<?= bloginfo('template_url');?>/js/classie.js"></script>
    <script src="<?= bloginfo('template_url');?>/js/jquery.mixitup.js"></script>
    <script src="<?= bloginfo('template_url');?>/js/nivo-lightbox.js"></script>
    <script src="<?= bloginfo('template_url');?>/js/owl.carousel.js"></script>    
    <script src="<?= bloginfo('template_url');?>/js/jquery.stellar.min.js"></script>  
    <script src="<?= bloginfo('template_url');?>/js/jquery.easing.min.js"></script>
    <script src="<?= bloginfo('template_url');?>/js/jquery.vide.js"></script>     
    <script src="<?= bloginfo('template_url');?>/js/scrolling-nav.js"></script>    
    <script src="<?= bloginfo('template_url');?>/js/jquery.nav.js"></script>  
    <script src="<?= bloginfo('template_url');?>/js/jquery.counterup.min.js"></script>    
    <script src="<?= bloginfo('template_url');?>/js/jquery.magnific-popup.min.js"></script>    
    <script src="<?= bloginfo('template_url');?>/js/waypoints.min.js"></script>
    <script src="<?= bloginfo('template_url');?>/js/main.js"></script>
</html>
<?php wp_footer();?>

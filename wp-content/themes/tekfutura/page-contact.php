<?php 
    /* Template Name: Contact */
    get_header(); $page_object = get_queried_object(); $page_id = get_queried_object_id();
      if(have_posts()) : while(have_posts()) : the_post(); ?>
      <div class="entry-header">
        <?php if(has_post_thumbnail()) { the_post_thumbnail('banner-hero'); } else { ?>
          <img src="<?= bloginfo('template_url');?>/img/hero-area.jpg" alt="">
        <?php } ?>
        <div class="container">
          <div class="entry-header-text wow fadeInUp" data-wow-delay="0.9s">
            <?php the_title('<h1>','</h1>') ?> 
            <?php if(has_excerpt()) { ?><p><?php the_excerpt() ?></p><?php }; ?>
          </div>
        </div>
      </div>
    </header>

    <?php if(get_the_content()) { ?>
    <section class="section call-action">
        <div class="container texte">
            <?php the_content() ?>
        </div>
    </section>
    <?php }; endwhile; endif;?>

    <!-- Contact Section Start -->
    <section id="contact" class="section">      
      <div class="contact-form">
        <div class="container">
          <div class="row">          
            <div class="col-lg-9 col-md-9 col-xs-12">
              <div class="contact-block">
                <div id="contactForm">
                  <?= do_shortcode('[formidable id=2]') ?>
                </div>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-xs-12">
              <div class="contact-deatils">
                <!-- Content Info -->
                <div class="contact-info_area">
                  <!-- Content Info -->
                  <div class="contact-info">
                    <i class="lni-star"></i>
                    <h5>E-mail</h5>
                    <a href="mailto:contact@tekfutura.com">contact@tekfutura.com</a>
                  </div>
                  <!-- Content Info -->
                  <div class="contact-info">
                    <i class="lni-phone"></i>
                    <h5>Téléphone</h5>
                    <a href="tel:261380704843">+261 38 07 048 43</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>            
    </section>
    <!-- Contact Section End -->

<?php get_footer(); ?>
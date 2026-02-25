<?php get_header();
/* Template Name: Compétences */
$page_object = get_queried_object(); $page_id = get_queried_object_id();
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

    <section class="section pdfs-list">
      <div class="container">
        <div class="section-title">
            <h3>Toutes les modules disponibles</h3>
        </div>
        <?php if(have_rows('modules_pdfs')) : ?>
        <div class="row">
          <?php while(have_rows('modules_pdfs')) : the_row();
            $pdfObj = get_sub_field('fichier_pdf');
            $pdfFilename = $pdfObj['filename'];
            $fileLabel = get_sub_field('libelle_du_fichier');
          ?>
          <div class="col-lg-4 col-md-6 col-xs-12">
            <a href="<?= $pdfObj['url'] ?>" class="item-boxes services-item wow fadeInDown" data-wow-delay="0.2s">
              <div class="icon color-1"><i class="lni-download"></i></div><h4><?= ($fileLabel) ? $fileLabel : $pdfFilename ?></h4>
            </a>
          </div> 
          <?php endwhile ?>         
        </div>
        <?php endif; wp_reset_query() ?>
      </div>
    </section>
    
    <!-- Related section start -->
    <section class="section call-action bg-defult" id="related-posts">
      <div class="container">
        <h3 class="text-white">Voir les autres compétences</h3>
        <?php
          wp_reset_query();
          $competences = new WP_Query( array(
              'post_type'  => 'page',
              'meta_key'   => '_wp_page_template',
              'meta_value' => 'page-competences.php',
              'post__not_in' => [$page_id]
          ) );

          if ( $competences->have_posts() ) { ?>
              <div class="controls pt-4 text-left">
              <?php while ( $competences->have_posts() ) : $competences->the_post(); ?>
                <a class="btn btn-border" href="<?php the_permalink()?>">
                  <?php the_title() ?>
                </a>
              <?php endwhile; ?>
              </div>
          <?php } else {
              echo '<p style="font-size: 18px; color: rgba(255,255,255,.7)">Autres compétences introuvables.</p>';
          }
          wp_reset_query();
        ?>
        </div>
      </div>
    </section>
    <!-- Related section End -->

<?php get_footer(); ?>
<script>
  $(document).ready(function(){
      $('.pdfs-list .services-item').magnificPopup({
        type: 'iframe'
    });
  });
</script>
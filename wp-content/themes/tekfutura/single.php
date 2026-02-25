<?php get_header(); $page_object = get_queried_object(); $post_id = get_the_ID();  $pdfFile = get_field('pj_posts') ;
      if(have_posts()) : while(have_posts()) : the_post(); ?>
      <div id="single-entry-header">
        <div class="entry-header">
            <?php if(has_post_thumbnail()) { the_post_thumbnail('banner-hero'); } else { ?>
            <img src="<?= bloginfo('template_url');?>/img/hero-area.jpg" alt="">
            <?php } ?>
            <div class="container">
            <div class="entry-header-text wow fadeInUp" data-wow-delay="0.9s">
                <?php the_title('<h1>','</h1>') ?> 
                <div class="date-of-post">
                  <span class="icon">
                    <svg version="1.1" id="time-management" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px"
                      y="0px" width="30px" height="30px" viewBox="0 0 30 30" style="enable-background:new 0 0 30 30;" xml:space="preserve">
                    <style type="text/css">
                      .calendar-st0{fill-rule:evenodd;clip-rule:evenodd;fill:#FFFFFF;}
                      .calendar-st1{fill:#FFFFFF;}
                    </style>
                    <path class="calendar-st0" d="M24.2,28.3c2.3,0,4.2-1.9,4.2-4.2S26.5,20,24.2,20S20,21.9,20,24.2S21.9,28.3,24.2,28.3z M24.2,30
                      c3.2,0,5.8-2.6,5.8-5.8s-2.6-5.8-5.8-5.8s-5.8,2.6-5.8,5.8S20.9,30,24.2,30z"/>
                    <path class="calendar-st0" d="M24.2,21.3c0.5,0,0.8,0.4,0.8,0.8v1.7l0.6,0.6c0.3,0.3,0.3,0.9,0,1.2c-0.3,0.3-0.9,0.3-1.2,0l-1.1-1.1v-2.4
                      C23.3,21.6,23.7,21.3,24.2,21.3z M6.7,14.2H5v1.7h1.7V14.2z M5,12.5c-0.9,0-1.7,0.7-1.7,1.7v1.7c0,0.9,0.7,1.7,1.7,1.7h1.7
                      c0.9,0,1.7-0.7,1.7-1.7v-1.7c0-0.9-0.7-1.7-1.7-1.7H5z M13.3,14.2h-1.7v1.7h1.7V14.2z M11.7,12.5c-0.9,0-1.7,0.7-1.7,1.7v1.7
                      c0,0.9,0.7,1.7,1.7,1.7h1.7c0.9,0,1.7-0.7,1.7-1.7v-1.7c0-0.9-0.7-1.7-1.7-1.7H11.7z M20,14.2h-1.7v1.7H20V14.2z M18.3,12.5
                      c-0.9,0-1.7,0.7-1.7,1.7v1.7c0,0.9,0.7,1.7,1.7,1.7H20c0.9,0,1.7-0.7,1.7-1.7v-1.7c0-0.9-0.7-1.7-1.7-1.7H18.3z M6.7,20.8H5v1.7h1.7
                      V20.8z M5,19.2c-0.9,0-1.7,0.7-1.7,1.7v1.7c0,0.9,0.7,1.7,1.7,1.7h1.7c0.9,0,1.7-0.7,1.7-1.7v-1.7c0-0.9-0.7-1.7-1.7-1.7H5z
                      M13.3,20.8h-1.7v1.7h1.7V20.8z M11.7,19.2c-0.9,0-1.7,0.7-1.7,1.7v1.7c0,0.9,0.7,1.7,1.7,1.7h1.7c0.9,0,1.7-0.7,1.7-1.7v-1.7
                      c0-0.9-0.7-1.7-1.7-1.7H11.7z"/>
                    <path class="calendar-st0" d="M1.7,5c0-0.5,0.4-0.8,0.8-0.8h4.2V2.5H2.5C1.1,2.5,0,3.6,0,5v20c0,1.4,1.1,2.5,2.5,2.5h16.9
                      c-0.4-0.5-0.6-1.1-0.8-1.7H2.5c-0.5,0-0.8-0.4-0.8-0.8V5z M23.3,18.4c0.3,0,0.6-0.1,0.8-0.1s0.6,0,0.8,0.1V5c0-1.4-1.1-2.5-2.5-2.5
                      H20v1.7h2.5c0.5,0,0.8,0.4,0.8,0.8V18.4z M8.3,4.2h8.8V2.5H8.3V4.2z"/>
                    <path class="calendar-st0" d="M25,10H1.7V8.3H25V10z"/>
                    <path class="calendar-st1" d="M5,0.8C5,0.4,5.4,0,5.8,0s0.8,0.4,0.8,0.8V5c0,0.5-0.4,0.8-0.8,0.8S5,5.5,5,5V0.8z M16.7,0.8
                      C16.7,0.4,17,0,17.5,0s0.8,0.4,0.8,0.8V5c0,0.5-0.4,0.8-0.8,0.8S16.7,5.5,16.7,5V0.8z"/>
                    </svg>
                  </span>
                  <span>Publié le <strong><?php the_date('d M Y'); ?></strong></span>
                </div>
            </div>
				<div class="excerpt">
					<?php the_excerpt(); ?>
				</div>
            </div>
        </div>
      </div>
    </header>

    <?php if(get_the_content()) { ?>
    <section class="section">
      <div class="<?= ($post_id == 322) ? 'container-fluid' : 'container'; ?>">
        <div class="<?= ($pdfFile) ? 'single-grid-layout' : '';?>">
          <div class="content-area">
            <div class="texte">
                <?php the_content() ?>
            </div>
          </div>
			
          <?php
			if($pdfFile) :
		  ?>
          <aside class="sidebar-area">
            <div class="aside-inner">
              <div class="sidebar-title">Ressources utiles</div>
              <a href="<?= $pdfFile['url'] ?>" class="file services-item item-boxes" target="_blank">
                <svg version="1.1" id="pdf-file" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                  width="30px" height="37.2px" viewBox="0 0 30 37.2" style="enable-background:new 0 0 30 37.2;" xml:space="preserve">
                <style type="text/css">
                  .st0{fill:#FD4233;}
                  .st1{fill:#FF402F;}
                </style>
                <path class="st0" d="M27,37.2H3c-1.7,0-3-1.3-3-3V3c0-1.7,1.3-3,3-3h12.2c0.8,0,1.6,0.3,2.1,0.9l11.8,11.8c0.6,0.6,0.9,1.3,0.9,2.1
                  v19.4C30,35.9,28.7,37.2,27,37.2z M3,1.2C2,1.2,1.2,2,1.2,3v31.2C1.2,35.2,2,36,3,36h24c1,0,1.8-0.8,1.8-1.8V14.8
                  c0-0.5-0.2-0.9-0.5-1.3L16.5,1.7c-0.3-0.3-0.8-0.5-1.3-0.5H3z"/>
                <path class="st1" d="M24.4,23.5c0-0.2-0.1-0.3-0.3-0.5c-0.4-0.4-1.2-0.6-2.5-0.6c-0.9,0-1.9,0.1-3,0.2c-0.5-0.3-1-0.6-1.4-1
                  c-1.1-1-1.9-2.4-2.5-3.9c0-0.1,0.1-0.3,0.1-0.4c0,0,0.6-3.4,0.4-4.5c0-0.2,0-0.2-0.1-0.3l-0.1-0.1c-0.2-0.4-0.5-0.8-1-0.8l-0.3,0h0
                  c-0.6,0-1,0.3-1.1,0.7c-0.4,1.3,0,3.3,0.7,5.9l-0.2,0.4c-0.5,1.2-1.1,2.4-1.6,3.4l-0.1,0.1c-0.6,1.1-1.1,2-1.5,2.8l-0.5,0.3
                  c0,0-0.9,0.5-1,0.6c-1.6,1-2.7,2.1-2.9,3c-0.1,0.3,0,0.6,0.3,0.8l0.5,0.2C6.6,30,6.8,30.1,7,30.1c1.2,0,2.5-1.4,4.4-4.7
                  c2.1-0.7,4.6-1.3,6.7-1.6c1.6,0.9,3.6,1.6,4.9,1.6c0.2,0,0.4,0,0.6-0.1c0.2-0.1,0.4-0.2,0.6-0.4C24.4,24.5,24.4,24,24.4,23.5z
                  M6.7,29.2c0.2-0.6,1-1.7,2.3-2.7c0.1-0.1,0.3-0.2,0.4-0.4C8.2,28.1,7.3,28.9,6.7,29.2z M14.1,12.3c0.4,0,0.6,0.9,0.6,1.8
                  c0,0.9-0.2,1.5-0.4,2c-0.2-0.7-0.3-1.7-0.3-2.4C13.9,13.6,13.9,12.3,14.1,12.3z M11.9,24.3c0.3-0.5,0.5-1,0.8-1.5
                  c0.7-1.3,1.1-2.3,1.4-3.1c0.6,1.1,1.4,2.1,2.3,2.9c0.1,0.1,0.2,0.2,0.4,0.3C14.9,23.3,13.3,23.8,11.9,24.3z M23.7,24.2
                  c-0.1,0.1-0.4,0.1-0.7,0.1c-0.7,0-1.5-0.3-2.7-0.8c0.5,0,0.9-0.1,1.2-0.1c0.7,0,0.9,0,1.6,0.2C23.8,23.8,23.8,24.2,23.7,24.2z"/>
                </svg>

                <span><?= $pdfFile['title'] ?></span>
              </a>
            </div>
          </aside>
		<?php endif ;?>	
        </div>
      </div>
    </section>
    <?php }; endwhile; endif;?>
	<!-- Related section start -->
    <section class="section call-action" id="related-posts">
      <div class="container">
        <h3>Articles similaires</h3>
        <?php
          wp_reset_query();
          $relatedPosts = new WP_Query( array(
              'post_type'  => 'post',
              'posts_per_page' => 3,
              'post__not_in' => [$post_id]
          ) );

          if ( $relatedPosts->have_posts() ) { ?>
              <div class="posts-list">
              <?php while ( $relatedPosts->have_posts() ) : $relatedPosts->the_post(); ?>
                <div class="post-card">
                  <div class="thumbnail">
                    <?php if(has_post_thumbnail()) : the_post_thumbnail('post-card-size'); else : ?>
                    <img src="<?= get_template_directory_uri() ?>/img/blog/img1.jpg">
                    <?php endif; ?>
                  </div>
                  <div class="post-card--content">
                    <h4>
                      <a href="<?php the_permalink()?>">
                        <?php the_title() ?>
                      </a>
                    </h4>
                    <?php the_excerpt() ?>
                  </div>
                </div>
              <?php endwhile; ?>
              </div>
          <?php } else {
              echo '<p style="font-size: 18px;">Pas d\'autres actualités à afficher pour l\'instant.</p>';
          }
          wp_reset_query();
        ?>
        </div>
      </div>
    </section>
    <!-- Related section End -->

<?php get_footer(); ?>
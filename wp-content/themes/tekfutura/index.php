<?php
/* Template Name: Accueil */
get_header();

?>
<!-- Main Carousel Section -->
<div id="carousel-area">
    <div id="carousel-slider" class="carousel slide carousel-fade">
        <?php
            $comp = new WP_Query( array(
                'post_type'  => 'page',
                'meta_key'   => '_wp_page_template',
                'meta_value' => 'page-competences.php'
            ) );

            if ( $comp->have_posts() ) : echo '<ol class="carousel-indicators">'; $i == 0; while ( $comp->have_posts() ) : $i++; $comp->the_post();
        ?>
            <li data-target="#carousel-slider" data-slide-to="<?= $i ?>"></li>

        <?php endwhile; echo '</ol>'; endif; wp_reset_query(); $competences = new WP_Query( array(
                'post_type'  => 'page',
                'meta_key'   => '_wp_page_template',
                'meta_value' => 'page-competences.php'
            ) );

            if ( $competences->have_posts() ) : $count == 0; ?>
            <div class="carousel-inner" role="listbox">
                <?php while ( $competences->have_posts() ) : $count++; $competences->the_post();
                    $cID = get_the_ID();
                    $videoObj = get_field('poster_video', $cID);
                    $videoPosterimg = get_field('poster_pour_la_video')
                ?>
                <div class="carousel-item <?= ($count==1) ? 'active' : '' ?>" id="metier-<?= $cID ?>">
                    <?php if($videoObj) { ?>
                    <video autoplay muted loop playsinline poster="<?= $videoPosterimg['sizes']['banner-hero'] ?>">
                        <source src="<?= $videoObj['url'] ?>" type="video/webm">
                    </video>
                    <?php } else { the_post_thumbnail('banner-hero'); } ?>
                    <div class="carousel-caption">
                        <?php if($cID != 54) { ?><h3 class="wow fadeInRight" data-wow-delay="0.2s">Compétences liées aux</h1><?php } ?> 
                        <h2 class="wow fadeInRight" data-wow-delay="0.4s"><?php the_title()?></h2>
                        <p class="wow fadeInRight" data-wow-delay="0.6s"><?= get_field('metier_description') ?></p>
                        <a href="<?php the_permalink() ?>" class="btn btn-lg btn-warning btn-effect wow fadeInRight" data-wow-delay="0.9s">Voir les modules</a>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php endif; wp_reset_query(); ?>

            <a class="carousel-control-prev" href="#carousel-slider" role="button" data-slide="prev">
                <span class="carousel-control" aria-hidden="true"><i class="lni-chevron-left"></i></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#carousel-slider" role="button" data-slide="next">
                <span class="carousel-control" aria-hidden="true"><i class="lni-chevron-right"></i></span>
                <span class="sr-only">Next</span>
            </a>
    </div>

    <a class="icon-scroll page-scroll" href="#competences"></a>
    </div>  

</header>
<!-- Header Section End -->

<?php if(have_posts()) : while(have_posts()) : the_post(); if(get_the_content()) { ?>
    <section class="section">
        <div class="container texte">
            <?php the_content() ?>
        </div>
    </section>
<?php }; endwhile; endif ?>

<!-- Features Section Start -->
<section class="section" id="competences">
    <div class="container">
        <div class="section-header">          
            <h2 class="section-title">
                <div class="icon">
                    <svg version="1.1" id="skills" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                        width="32px" height="26.8px" viewBox="0 0 32 26.8" style="enable-background:new 0 0 32 26.8;" xml:space="preserve">
                    <style type="text/css">
                        .skills-st0{fill:#263238;}
                    </style>
                    <path class="skills-st0" d="M0.5,26.8h18.6c0.3,0,0.5-0.2,0.5-0.5v-3.6c0-2.4-1.6-4.5-3.8-5.1l-3.4-1v-0.8c1.3-0.7,2.2-2,2.5-3.4H15
                        c1.1,0,2.1-0.9,2.1-2.1c0-0.5-0.2-1-0.5-1.4V4.6c0-1.3-0.9-2.3-2.1-2.5C14.2,0.9,13.1,0,11.9,0H8.3C5.4,0,3.1,2.3,3.1,5.2V9
                        c-0.3,0.4-0.5,0.8-0.5,1.4c0,1.1,0.9,2.1,2.1,2.1h0.1C5,13.9,6,15.1,7.2,15.8v0.8l-3.4,1C1.6,18.3,0,20.4,0,22.7v3.6
                        C0,26.6,0.2,26.8,0.5,26.8z M7.7,17.6l1.2,0.6l-1.2,1.2L6.3,18L7.7,17.6z M11.9,17.6l1.4,0.4l-1.4,1.4l-1.2-1.2L11.9,17.6z
                        M9.8,18.8l1.1,1.1l-0.4,0.8H9.1l-0.4-0.8L9.8,18.8z M9.2,21.7h1.1l0.4,4.1h-2L9.2,21.7z M18.6,22.7v3.1h-2.1v-2.6h-1v2.6h-3.7
                        l-0.5-4.5l0.3-0.6c0.1,0,0.1,0,0.2,0c0.1,0,0.3-0.1,0.4-0.2l2.2-2.2l1.1,0.3C17.3,19.1,18.6,20.8,18.6,22.7z M15,11.4V9.3
                        c0.6,0,1,0.5,1,1C16,10.9,15.5,11.4,15,11.4z M8.3,1h3.6c0.9,0,1.5,0.7,1.5,1.5c0,0.3,0.2,0.5,0.5,0.5c0.9,0,1.5,0.7,1.5,1.5v3.7
                        c-0.2,0-0.3-0.1-0.5-0.1c0-0.1-0.1-0.3-0.2-0.4l-2.6-2.6c-0.1-0.1-0.3-0.2-0.5-0.1c-0.2,0-0.3,0.2-0.4,0.3c-0.5,1.4-1.9,2.3-3.3,2.3
                        H5.2C4.9,7.7,4.6,8,4.6,8.3c-0.2,0-0.3,0-0.5,0.1V5.2C4.1,2.9,6,1,8.3,1z M3.6,10.3c0-0.6,0.5-1,1-1v2.1C4.1,11.4,3.6,10.9,3.6,10.3
                        z M5.7,11.4V8.8h2.4c1.6,0,3.1-0.9,4-2.2l1.9,1.9v2.9c0,2.3-1.9,4.1-4.1,4.1S5.7,13.6,5.7,11.4z M9.8,16.5c0.5,0,1.1-0.1,1.5-0.2
                        v0.4l-1.5,0.8l-1.5-0.8v-0.4C8.7,16.4,9.3,16.5,9.8,16.5z M1,22.7c0-1.9,1.3-3.6,3.1-4.1l1.1-0.3l2.2,2.2c0.1,0.1,0.2,0.2,0.4,0.2
                        c0.1,0,0.1,0,0.2,0l0.3,0.6l-0.5,4.5H4.1v-2.6h-1v2.6H1V22.7z"/>
                    <rect x="26.8" class="skills-st0" width="3.6" height="1"/>
                    <rect x="26.8" y="2.1" class="skills-st0" width="5.2" height="1"/>
                    <rect x="26.8" y="4.1" class="skills-st0" width="2.6" height="1"/>
                    <rect x="26.8" y="7.2" class="skills-st0" width="3.6" height="1"/>
                    <rect x="26.8" y="9.3" class="skills-st0" width="5.2" height="1"/>
                    <rect x="26.8" y="11.4" class="skills-st0" width="2.6" height="1"/>
                    <rect x="26.8" y="14.5" class="skills-st0" width="3.6" height="1"/>
                    <rect x="26.8" y="16.5" class="skills-st0" width="5.2" height="1"/>
                    <rect x="26.8" y="18.6" class="skills-st0" width="2.6" height="1"/>
                    <rect x="26.8" y="21.7" class="skills-st0" width="3.6" height="1"/>
                    <rect x="26.8" y="23.7" class="skills-st0" width="5.2" height="1"/>
                    <rect x="26.8" y="25.8" class="skills-st0" width="2.6" height="1"/>
                    <path class="skills-st0" d="M23.2,26.8c1.4,0,2.6-1.2,2.6-2.6c0-0.4-0.1-0.8-0.3-1.2l0.6-0.5l-0.7-0.8l-0.6,0.5c-0.4-0.4-1-0.6-1.7-0.6
                        c-1.4,0-2.6,1.2-2.6,2.6S21.8,26.8,23.2,26.8z M23.2,22.7c0.3,0,0.6,0.1,0.8,0.3l-1.7,1.4l0.7,0.8l1.7-1.4c0,0.1,0.1,0.3,0.1,0.5
                        c0,0.9-0.7,1.5-1.5,1.5c-0.9,0-1.5-0.7-1.5-1.5S22.4,22.7,23.2,22.7z M23.2,19.6c1.4,0,2.6-1.2,2.6-2.6c0-0.4-0.1-0.8-0.3-1.2
                        l0.6-0.5l-0.7-0.8l-0.6,0.5c-0.4-0.4-1-0.6-1.7-0.6c-1.4,0-2.6,1.2-2.6,2.6S21.8,19.6,23.2,19.6z M23.2,15.5c0.3,0,0.6,0.1,0.8,0.3
                        l-1.7,1.4l0.7,0.8l1.7-1.4c0,0.1,0.1,0.3,0.1,0.5c0,0.9-0.7,1.5-1.5,1.5c-0.9,0-1.5-0.7-1.5-1.5S22.4,15.5,23.2,15.5z M23.2,12.4
                        c1.4,0,2.6-1.2,2.6-2.6c0-0.4-0.1-0.8-0.3-1.2l0.6-0.5l-0.7-0.8l-0.6,0.5c-0.4-0.4-1-0.6-1.7-0.6c-1.4,0-2.6,1.2-2.6,2.6
                        S21.8,12.4,23.2,12.4z M23.2,8.3c0.3,0,0.6,0.1,0.8,0.3l-1.7,1.4l0.7,0.8l1.7-1.4c0,0.1,0.1,0.3,0.1,0.5c0,0.9-0.7,1.5-1.5,1.5
                        c-0.9,0-1.5-0.7-1.5-1.5C21.7,9,22.4,8.3,23.2,8.3z M25.5,0.1l-0.6,0.5c-0.4-0.4-1-0.6-1.7-0.6c-1.4,0-2.6,1.2-2.6,2.6
                        s1.2,2.6,2.6,2.6s2.6-1.2,2.6-2.6c0-0.4-0.1-0.8-0.3-1.2l0.6-0.5L25.5,0.1z M24.8,2.6c0,0.9-0.7,1.5-1.5,1.5c-0.9,0-1.5-0.7-1.5-1.5
                        S22.4,1,23.2,1c0.3,0,0.6,0.1,0.8,0.3l-1.7,1.4L23,3.5l1.7-1.4C24.7,2.3,24.8,2.4,24.8,2.6z"/>
                    </svg>
                </div>
                <?= (get_field('titre_section_compciblees')) ? get_field('titre_section_compciblees') : 'Compétences ciblées'; ?>
            </h2>
        </div>
        <?php if(have_rows('competences_liees')) : ?>
        <div class="row" id="competences-list">
            <?php while(have_rows('competences_liees')) : the_row() ?>
            <div class="col-lg-6 col-md-6 col-xs-12 py-5">
                <div class="featured-box">
                    <div class="featured-icon">
                        <i class="<?= get_sub_field('icone') ?>"></i>
                    </div>
                    <div class="featured-content">
                        <?= get_sub_field('contenu') ?>
                    </div>
                </div>
            </div>
            <?php endwhile ?>
        </div>
        <?php endif ?>
    </div>
</section>
<!-- Features Section End -->

<section class="call-action section" id="home-articles">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">
                <div class="icon">
                    <svg version="1.1" id="news" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                        width="32px" height="32.7px" viewBox="0 0 32 32.7" style="enable-background:new 0 0 32 32.7;" xml:space="preserve">
                    <style type="text/css">
                        .st0{fill:#263238;}
                    </style>
                    <path class="st0" d="M26.6,32.7H5.2c-0.5,0-1-0.4-1-1c0-0.5,0.4-1,1-1c1.8,0,3.3-1.5,3.3-3.3V1c0-0.5,0.4-1,1-1H31c0.5,0,1,0.4,1,1
                        v26.4C32,30.3,29.6,32.7,26.6,32.7z M9.2,30.8h17.4c1.9,0,3.4-1.5,3.4-3.4V1.9H10.4v25.6C10.4,28.7,10,29.9,9.2,30.8z"/>
                    <path class="st0" d="M5.2,32.7c-2.9,0-5.2-2.3-5.2-5.2V16.4c0-0.5,0.4-1,1-1h8.5c0.5,0,1,0.4,1,1v11.1C10.4,30.4,8.1,32.7,5.2,32.7z
                        M1.9,17.3v10.2c0,1.8,1.5,3.3,3.3,3.3s3.3-1.5,3.3-3.3V17.3H1.9z M27.6,10.7H13.5c-0.5,0-1-0.4-1-1V5.4c0-0.5,0.4-1,1-1h14.1
                        c0.5,0,1,0.4,1,1v4.3C28.5,10.2,28.1,10.7,27.6,10.7z M14.4,8.7h12.2V6.3H14.4V8.7z M19.3,20.2h-5.8c-0.5,0-1-0.4-1-1v-5.8
                        c0-0.5,0.4-1,1-1h5.8c0.5,0,1,0.4,1,1v5.8C20.2,19.8,19.8,20.2,19.3,20.2z M14.4,18.3h3.8v-3.8h-3.8C14.4,14.4,14.4,18.3,14.4,18.3z
                        M27.6,20.2h-4.8c-0.5,0-1-0.4-1-1c0-0.5,0.4-1,1-1h4.8c0.5,0,1,0.4,1,1C28.5,19.8,28.1,20.2,27.6,20.2z M27.6,25H13.5
                        c-0.5,0-1-0.4-1-1c0-0.5,0.4-1,1-1h14.1c0.5,0,1,0.4,1,1C28.5,24.6,28.1,25,27.6,25z"/>
                    </svg>
                </div>
                Les dernières actualités de Tekfutura
            </h2>
        </div>
        <?php
            $queryPosts = new WP_Query( array(
                'post_type'  => 'post',
                'posts_per_page' => 3
            ) );

            if ( $queryPosts->have_posts() ) :
        ?>
        <div class="posts-list">
        <?php while ( $queryPosts->have_posts() ) : $queryPosts->the_post(); ?>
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
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
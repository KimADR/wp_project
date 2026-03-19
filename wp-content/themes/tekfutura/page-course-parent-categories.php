<?php
/*
Template Name: Parent Course Categories
*/

get_header('learnpress'); 
$args = array(
    'taxonomy'   => 'course_category',
    'parent'     => 0,
    'hide_empty' => false
);
?>
<style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Open Sans', sans-serif; background: #FFF; padding: 5px; line-height: 1.5; padding: 0 10% 5% 10%; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; padding: 0 12px; border-bottom: solid 2px #D9D9D9 }
        .logo { font-size: 24px; font-weight: bold; color: #007bff;  } /* Bleu logo */
        .nav { display: flex; gap: 20px; }
        .nav a { color: #333; text-decoration: none; font-size: 14px; }
        .title { text-align: center; margin-bottom: 10px; font-size: 32px; font-weight: 600; color: #333; }
        .subtitle { text-align: center; color: #666; font-size: 16px; margin-bottom: 50px; }
        .cards { display: flex; gap: 20px; justify-content: center; flex-wrap: wrap; }
        .card { background: white; border-radius: 12px; padding: 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); transition: transform 0.2s; text-align: center;
            display: flex; flex-direction: column; }
        .card:hover { transform: translateY(-5px); cursor: pointer; }
        main {
            margin-top: 10%;
        }
        .icon { font-size: 48px; display: block; margin-bottom: 15px; }
        .electric { color: #007bff; } /* Bleu électricité */
        .maintenance { color: #dc3545; } /* Rouge maintenance */
        .status { background: #28a745; color: white; border-radius: 20px; padding: 5px 15px; font-size: 12px; margin-left: 10px; display: inline-block; }
        .card-title { font-size: 20px; font-weight: 600; margin-bottom: 10px; color: #333; text-align:left; }
        .card-desc { color: #666; margin-bottom: 20px; font-size: 14px; border-bottom: solid 2px #B2B2B2; max-width: 250px; text-align:left; }
        .modules { display: flex; gap: 30%; font-size: 14px; color: #999; margin-top: auto; }
        .module { padding: 0; border-radius: 6px; color: #000; }
        .account-icon{ margin-top: 0px; }
        @media (max-width: 768px) { .cards { flex-direction: column; align-items: center; } .header { flex-direction: column; gap: 10px; text-align: center; } }
        .module > img { vertical-align: bottom; }
    	.card a,
		.card a:hover,
		.card a:focus,
		.card a:active,
		.card a:visited {
		  text-decoration: none;
          color:#000;
		}
    .breadcrumb {
      display: flex;
      flex-wrap: nowrap;
      overflow-x: auto;
      padding: 8px 12px;
      border-radius: 8px;
      list-style: none;
      white-space: nowrap;
      margin-top: -25px;
    }

    .breadcrumb li {
      display: flex;
      align-items: center;
      font-size: 14px;
    }

    .breadcrumb li + li::before {
      content: "›";
      margin: 0 8px;
      color: #999;
    }

    .breadcrumb a {
      text-decoration: none;
      color: #0C3182;
      font-weight: bold;
    }

    .breadcrumb a:hover {
      text-decoration: underline;
    }

    .breadcrumb .active {
      color: #555;
      font-weight: 600;
      pointer-events: none;
    }

    /* Mobile optimisation */
    @media (max-width: 600px) {
      .breadcrumb {
        font-size: 13px;
      }
    }
    </style>
	<ul class="breadcrumb">
      <li  class="active"><a href="/categorie-parent/">Parcours</a></li>
    </ul>
<main>
    
    <h1 class="title">Explorez nos parcours</h1>
    <p class="subtitle">Du sur-mesure pour explorer votre cursus fugal nulle part.</p>
    <div class="cards">
        <?php
        $categories = get_terms($args);

        if (!empty($categories) && !is_wp_error($categories)) {
            foreach ($categories as $category) {
			$link = get_term_link($category);
            $thumbnail = 'thumbnail-categorie.png';
            if ( $category->slug == 'electricite' )
            {
                $thumbnail = 'electricite.svg';
            }
                
            if ( $category->slug == 'maintenance' )
            {
                $thumbnail = 'maintenance.svg';
            }

                $subarg = array(
                    'taxonomy'   => 'course_category',
                    'hide_empty' => false,
                    'parent'     => $category->term_id
                );

                $sub_categories = get_terms($subarg);
                $total_courses = get_term_meta($category->term_id, 'total_courses', true);
        ?>
        <div class="card">
            <span class="icon electric">
                <a href="/bloc/?categorie_id=<?= $category->term_id ?>"><img src="<?= bloginfo('template_url'); ?>/img/<?= $thumbnail ?>" alt="Tekfutura"></a>
            </span>
            <h2 class="card-title"><a href="/bloc/?categorie_id=<?= $category->term_id ?>"><?= $category->name; ?></a></h2>
            <p class="card-desc"><?= esc_html($category->description); ?></p>
            <div class="modules">
                <div class="module">
                    <img src="<?= bloginfo('template_url'); ?>/img/module.svg" alt="Tekfutura"> Bloc <?= count($sub_categories) ?>
                </div>
                <div class="module">
                    <img src="<?= bloginfo('template_url'); ?>/img/module.svg" alt="Tekfutura"> Modules <?= $total_courses ?>
                </div>
            </div>
        </div>
        <?php
            }
        }
        ?>
    </div>
</main>

<?php get_footer('learnpress'); ?>
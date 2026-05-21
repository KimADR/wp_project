<?php
/*
Template Name: Parent Course Categories
*/

get_header('learnpress'); 
$args = array(
        'taxonomy'   => 'course_category',
        'parent'     => intval($_GET["categorie_id"]),
        'hide_empty' => false
    );

setcookie(
    'lp_last_category',
    $_GET["categorie_id"],
    time() + 3600 * 24 * 30, // 30 jours
    COOKIEPATH,
    COOKIE_DOMAIN
);

$term = get_term($_GET["categorie_id"]);
$cat_name = '';
if ($term && !is_wp_error($term)) {
    $cat_name = $term->name;   // Fonctionne pour toutes taxonomies
}
?>
<style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Open Sans', sans-serif; background: #FFF; padding: 5px; line-height: 1.5; padding: 0 10% 5% 10%;}
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; padding: 0 12px; border-bottom: solid 2px #D9D9D9 }
        .logo { font-size: 24px; font-weight: bold; color: #007bff;  } /* Bleu logo */
        .nav { display: flex; gap: 20px; }
        .nav a { color: #333; text-decoration: none; font-size: 14px; }
        .title { text-align: left; margin-bottom: 10px; font-size: 32px; font-weight: 600; color: #333; }
        .cards { display: flex; gap: 20px; justify-content: flex-start; flex-wrap: wrap; margin-top: 3%; }
        .card { background: white; border-radius: 12px; padding: 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); transition: transform 0.2s; text-align: center; }
        .card:hover { transform: translateY(-5px); cursor: pointer; }
		main {
			
		}
        .icon { font-size: 48px; display: block; margin-bottom: 15px; }
        .electric { color: #007bff; } /* Bleu électricité */
        .maintenance { color: #dc3545; } /* Rouge maintenance */
        .status { background: #28a745; color: white; border-radius: 20px; padding: 5px 15px; font-size: 12px; margin-left: 10px; display: inline-block; }
        .card-title { font-size: 20px; font-weight: 600; margin-bottom: 10px; color: #0C3182; text-align: left; }
        .card-desc { color: #666; margin-bottom: 20px; font-size: 14px; border-bottom: solid 2px #B2B2B2; padding-bottom: 60%; text-align: left;max-width: 280px;}
        .modules { display: flex; gap: 45%; font-size: 14px; color: #999; }
        .module { padding: 0; border-radius: 6px; color: #000; }
		.account-icon{ margin-top: 0px; }
        @media (max-width: 768px) { .cards { flex-direction: column; align-items: center; } .header { flex-direction: column; gap: 10px; text-align: center; } }
		.module > img { vertical-align: bottom; }
    	.card-title a,
		.card-title a:hover,
		.card-title a:focus,
		.card-title a:active,
		.card-title a:visited {
		  text-decoration: none;
          color:#0C3182;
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

    .cat_title
    {
        font-style: italic;
    }
    </style>
	<ul class="breadcrumb">
      <li><a href="/categorie-parent/">Parcours</a></li>
      <li class="active"><a href="/categorie-parent/">Bloc</a></li>
    </ul>
    <main>
        <h1 class="title">Blocs du parcours <span class="cat_title"><?php echo $cat_name; ?></span></h1>
        <div class="cards">
            <?php
            $categories = get_terms($args);

            if (!empty($categories) && !is_wp_error($categories)) {
                foreach ($categories as $category) {
                    $total_course  = get_term_meta($category->term_id, 'total_courses', true);
					$total_hours   = get_term_meta($category->term_id, 'total_hours', true);
            ?>
                <div class="card">
                    <h2 class="card-title"><a href="/liste-cours/?categorie=<?= $category->slug ?>"><?= $category->name; ?></a></h2>
                    <p class="card-desc"><?= $category->description; ?></p>
                    <div class="modules">
                        <div class="module">
                            <img src="<?= bloginfo('template_url'); ?>/img/module.svg" alt="Tekfutura"> Module <?= $total_course ?>
                        </div>
                        <div class="module">
                            <img src="<?= bloginfo('template_url'); ?>/img/time.svg" alt="Tekfutura"> <?= $total_hours ?>H
                        </div>
                    </div>
                </div>
			<?php
                }
            }else{
                ?>
            <p>Pas de bloc de cours pour ce parcours</p>
            <?php
            }
            ?>
        </div>
    </main>

<?php get_footer('learnpress'); ?>
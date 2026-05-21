<?php
/*
Template Name: Parent Course
*/

get_header('learnpress');

?>
<style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Open Sans', sans-serif; background: #FFF; padding: 5px; line-height: 1.5; padding: 0 10% 5% 10%;}
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; padding: 0 12px; border-bottom: solid 2px #D9D9D9 }
        .logo { font-size: 24px; font-weight: bold; color: #007bff;  } /* Bleu logo */
        .nav { display: flex; gap: 20px; }
        .nav a { color: #333; text-decoration: none; font-size: 14px; }
        .title { text-align: left; margin-bottom: 10px; font-size: 32px; font-weight: 600; color: #333; }
        .cards { display: flex; gap: 2%; justify-content: flex-start; flex-wrap: wrap; }
        .card { background: white; border-radius: 12px; padding: 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); transition: transform 0.2s; text-align: center; flex: 1 1 calc(33.333% - 16px); max-width: 320px; margin-top: 2%;flex-direction: column;display: flex;}
        .card:hover { transform: translateY(-5px); cursor: pointer; }
		main {
			
		}
        .icon { font-size: 48px; display: block; margin-bottom: 15px; }
        .electric { color: #007bff; } /* Bleu électricité */
        .maintenance { color: #dc3545; } /* Rouge maintenance */
        .status { background: #28a745; color: white; border-radius: 20px; padding: 5px 15px; font-size: 12px; margin-left: 10px; display: inline-block; }
        .card-title { font-size: 20px; font-weight: 600; margin-bottom: 10px; color: #0C3182; text-align: left; }
        .card-desc { color: #666; margin-bottom: 20px; font-size: 14px; }
        .modules { display: flex; gap: 27%; font-size: 14px; color: #999;margin-top: auto; }
        .module { padding: 0; border-radius: 6px; color: #000; }
		.account-icon{ margin-top: 0px; }
        @media (max-width: 768px) { .cards { flex-direction: column; align-items: center; } .header { flex-direction: column; gap: 10px; text-align: center; } }
		.card-desc > img { width: 100%; }
		.module > img { vertical-align: bottom; }
		.btn-enroll-course {
		  background-color: #0C3182;
		  color: white;
		  border: none;
		  padding: 10px 20px;
		  border-radius: 25px;
		  cursor: pointer;
		  font-size: 12px;
		  transition: all 0.3s ease;
		  margin-top: -5px;
		}

		.btn-enroll-course:hover {
		  background-color: #0056b3;
		  transform: scale(1.05);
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
<?php
$slug = $_GET["categorie"];
$categorie_id = '';
if (isset($_COOKIE['lp_last_category'])) {
    $categorie_id = $_COOKIE['lp_last_category'];
}else{
    $category = get_term_by('slug', $slug, 'course_category');
    $categorie_id = $category->term_id;
}
setcookie(
    'lp_last_module',
    $slug,
    time() + 3600 * 24 * 30, // 30 jours
    COOKIEPATH,
    COOKIE_DOMAIN
);
$category = get_term_by('slug', $slug, 'course_category');

?>
<ul class="breadcrumb">
  <li><a href="/categorie-parent/">Parcours</a></li>
  <li><a href="/bloc/?categorie_id=<?= $categorie_id ?>">Bloc</a></li>
  <li class="active">Module</li>
</ul>
<?php
global $wpdb;

// Récupère l'utilisateur connecté et ses rôles
$current_user = wp_get_current_user();
$user_roles = $current_user->roles;

// Préparer la meta_query pour gérer plusieurs rôles
$meta_query = ['relation' => 'OR'];

// Inclure les posts sans restriction
$meta_query[] = [
    'key'     => 'um_content_restriction',
    'compare' => 'NOT EXISTS'
];

// Ajouter une clause LIKE pour chaque rôle de l’utilisateur
foreach ($user_roles as $role) {
    $meta_query[] = [
        'key'     => 'um_content_restriction',
        'value'   => '"' . $role . '"',
        'compare' => 'LIKE',
    ];
}

$categorie = isset($_GET['categorie']) ? sanitize_text_field($_GET['categorie']) : '';

$term = get_term_by('slug', $categorie, 'course_category');
$categorie_title = '';

if ($term && !is_wp_error($term)) {
    $categorie_title =  $term->name;
}
$args = array(
    'post_type' => 'lp_course',
    'posts_per_page' => -1,
    'orderby' => 'title',
    'order' => 'ASC',
    'tax_query' => array(
        array(
            'taxonomy' => 'course_category',
            'field'    => 'slug',
            'terms'    => $categorie,
        ),
    ),
    'meta_query'     => $meta_query,
);

$query = new WP_Query($args);

if ($query->have_posts()) {
    ?>

<main>
    <h1 class="title">Modules du bloc <span class="cat_title"><?php echo $categorie_title ?></span></h1>
    <div class="cards">
        <?php
            while ($query->have_posts()) {
                $query->the_post();
                $course_id = get_the_ID(); // or the specific course ID
				$full_description = get_post_field('post_content', $course_id);
				$course_url = get_permalink($course_id);
				$enroll_url = site_url("/checkout/?add-course={$course_id}&redirect_to={$course_url}");
                $duration = get_post_meta($course_id, '_lp_duration', true);
                preg_match('/\d+/', $duration, $matches_duration);
                ?>
        <div class="card">
                <h2 class="card-title"><?= get_the_title() ?></h2>
                <p class="card-desc">
					<img src="<?= has_post_thumbnail(get_the_ID()) ? get_the_post_thumbnail_url(get_the_ID(), 'full') :  bloginfo('template_url') .'/img/thumbnail-tekfutura.png'; ?>" alt="Tekfutura">
				</p>
                <p class="card-desc"><?= $full_description ?></p>
                <div class="modules">
                    <div class="module">
						<img src="<?= bloginfo('template_url'); ?>/img/time.svg" alt="Tekfutura"> <?= $matches_duration[0] ?>H
					</div>
                    <div class="module">
						<button class="btn-enroll-course" onclick="window.location.href='<?= $course_url ?>'">Voir le module</button>
					</div>
                </div>
            </div>
        <?php
            }

            
        ?>
    </div>
            <?php
    } else {
                echo '<p>Aucun cours trouvé pour cette catégorie.</p>';
            }
wp_reset_postdata();

get_footer('learnpress'); ?>
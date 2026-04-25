<?php
function liaison_scripts(){
    wp_enqueue_style('style', get_template_directory_uri() . '/style.css', array(), '1.0', 'all' );
    wp_dequeue_style('sm-style');
}
add_action('wp_enqueue_scripts', 'liaison_scripts');

function remove_jquery_migrate( $scripts ) {
    if ( ! is_admin() && isset( $scripts->registered['jquery'] ) ) {
        $script = $scripts->registered['jquery'];
        if ( $script->deps ) { $script->deps = array_diff( $script->deps, array( 'jquery-migrate' ) ); }
    }
}
add_action( 'wp_default_scripts', 'remove_jquery_migrate' );

function utile_back_office(){
    add_theme_support( 'post-thumbnails' );
    add_image_size('banner-hero', 1920, 9999, true);
    add_image_size('post-card-size', 370, 250, true);

    remove_action( 'wp_head', 'wp_generator');
    remove_filter( 'the_content', 'wptexturize');
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'admin_print_styles', 'print_emoji_styles' );
    add_filter( 'swp_header_html', '__return_false', PHP_INT_MAX );
    add_theme_support('title-tag');
    register_nav_menus( array('primary' => "Principal", 'second' => "Secondaire", 'tierce' => 'Troisieme' ) );
    add_theme_support( 'custom-logo', array() );
    add_post_type_support( 'page', 'excerpt' );
    register_sidebar( [ 'name' => 'Google review', 'id' => 'greview_widget', 'before_widget' => '', 'after_widget' => '' ] );
}
add_action('after_setup_theme', 'utile_back_office');

function mytheme_custom_excerpt_length( $length ) {
    return 25;
}
add_filter( 'excerpt_length', 'mytheme_custom_excerpt_length', 999 );

function new_excerpt_more( $more ) {
    return ' ...';
}
add_filter('excerpt_more', 'new_excerpt_more');

function wp_author_pre_get( $query ) {
    if ( $query->is_author() && $query->is_main_query() ) :
        $query->set( 'posts_per_page', 9 );
        $query->set( 'post_type', 'post' );
    endif;
}
add_action( 'pre_get_posts', 'wp_author_pre_get' );

function add_class_next_post_link($html){
    $html = str_replace('<a','<a class="next"',$html);
    return $html;
}
add_filter('next_post_link','add_class_next_post_link',10,1);

function add_class_previous_post_link($html){
    $html = str_replace('<a','<a class="prev"',$html);
    return $html;
}
add_filter('previous_post_link','add_class_previous_post_link',10,1);

function dm_remove_wp_block_library_css(){
    wp_dequeue_style( 'wp-block-library' );
}
add_action( 'wp_enqueue_scripts', 'dm_remove_wp_block_library_css' );

function cc_mime_types( $mimes ){
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter( 'upload_mimes', 'cc_mime_types' );

add_filter( 'body_class','cst_body_class' );
function cst_body_class( $classes ) {
    if ( is_page_template( 'contact.php' ) ) {
        $classes[] = 'contact-page';
    } elseif ( is_page_template( 'page-default.php') || is_page_template( 'page-pro.php')) {
        $classes[] = 'default-page-template';
    } elseif ( is_page_template( 'page-realisation.php')	) {
        $classes[] = 'single';
    }
    return $classes;
}

add_filter( 'get_custom_logo', 'change_logo_class' );

function change_logo_class( $html ) {

    $html = str_replace( 'custom-logo-link', 'navbar-brand', $html );

    return $html;
}

// require_once('inc/custom_theme_options.php');
require_once('inc/custom_menu_walker.php');
/*add_action('show_user_profile', 'add_course_access_multi_checkbox');
add_action('edit_user_profile', 'add_course_access_multi_checkbox');

function add_course_access_multi_checkbox($user) {
    // Options d�finies manuellement (copi�es depuis UM)
    $options = [
        'electricite' => '�lectricit�',
        'plomberie'   => 'Plomberie',
        'chauffage'   => 'Chauffage'
    ];

    // R�cup�re les valeurs actuelles (tableau ou cha�ne s�par�e par des virgules)
    $current_values = get_user_meta($user->ID, 'course_access', true);
    if (!is_array($current_values)) {
        $current_values = $current_values ? explode(',', $current_values) : [];
    }

    echo '<h3>Acc�s aux cours</h3><table class="form-table"><tr><th>Choix du cours</th><td>';

    foreach ($options as $value => $label) {
        $checked = in_array($value, $current_values) ? 'checked' : '';
        echo '<label style="display:block;margin-bottom:3px;">';
        echo '<input type="checkbox" name="course_access[]" value="'.esc_attr($value).'" '.$checked.' /> ';
        echo esc_html($label);
        echo '</label>';
    }

    echo '</td></tr></table>';
}

add_action('personal_options_update', 'save_course_access_multi_checkbox');
add_action('edit_user_profile_update', 'save_course_access_multi_checkbox');

function save_course_access_multi_checkbox($user_id) {
    if (!current_user_can('edit_user', $user_id)) return false;

    if (isset($_POST['course_access']) && is_array($_POST['course_access'])) {
        // Convertit en cha�ne s�par�e par des virgules pour UM
        $value = implode(',', array_map('sanitize_text_field', $_POST['course_access']));
    } else {
        $value = '';
    }
    update_user_meta($user_id, 'course_access', $value);
}*/

/*function init_course_category_meta(){

    $categories = get_terms([
        'taxonomy' => 'course_category',
        'hide_empty' => false
    ]);

    foreach($categories as $cat){

        if(!get_term_meta($cat->term_id,'total_courses',true)){
            update_term_meta($cat->term_id,'total_courses',0);
        }

        if(!get_term_meta($cat->term_id,'total_hours',true)){
            update_term_meta($cat->term_id,'total_hours',0);
        }

        if(!get_term_meta($cat->term_id,'total_lessons',true)){
            update_term_meta($cat->term_id,'total_lessons',0);
        }

    }

}

add_action('admin_init','init_course_category_meta');*/

add_action('course_category_add_form_fields','course_category_stats_fields');

function course_category_stats_fields(){
    ?>

    <div class="form-field">
        <label>Nombre total de Module</label>
        <input type="number" name="total_courses">
    </div>

    <div class="form-field">
        <label>Nombre total d'heures</label>
        <input type="number" name="total_hours">
    </div>

    <div class="form-field">
        <label>Nombre total de cours</label>
        <input type="number" name="total_lessons">
    </div>

    <?php
}

add_action('created_course_category','save_course_category_stats');

function save_course_category_stats($term_id){

    if(isset($_POST['total_courses'])){
        update_term_meta($term_id,'total_courses',$_POST['total_courses']);
    }

    if(isset($_POST['total_hours'])){
        update_term_meta($term_id,'total_hours',$_POST['total_hours']);
    }

    if(isset($_POST['total_lessons'])){
        update_term_meta($term_id,'total_lessons',$_POST['total_lessons']);
    }

}

add_action('course_category_edit_form_fields', 'edit_course_category_stats');

function edit_course_category_stats($term){

    $total_courses = get_term_meta($term->term_id,'total_courses',true);
    $total_hours = get_term_meta($term->term_id,'total_hours',true);
    $total_lessons = get_term_meta($term->term_id,'total_lessons',true);
    ?>

    <tr class="form-field">
        <th scope="row">
            <label>Total Courses</label>
        </th>
        <td>
            <input type="number" name="total_courses" value="<?php echo esc_attr($total_courses); ?>">
            <p class="description">Nombre total de cours</p>
        </td>
    </tr>

    <tr class="form-field">
        <th scope="row">
            <label>Total Hours</label>
        </th>
        <td>
            <input type="number" name="total_hours" value="<?php echo esc_attr($total_hours); ?>">
            <p class="description">Nombre total d'heures</p>
        </td>
    </tr>

    <tr class="form-field">
        <th scope="row">
            <label>Total Lessons</label>
        </th>
        <td>
            <input type="number" name="total_lessons" value="<?php echo esc_attr($total_lessons); ?>">
            <p class="description">Nombre total de cours</p>
        </td>
    </tr>

    <?php
}

add_action('edited_course_category','update_course_category_stats');

function update_course_category_stats($term_id){

    if(isset($_POST['total_courses'])){
        update_term_meta($term_id,'total_courses',intval($_POST['total_courses']));
    }

    if(isset($_POST['total_hours'])){
        update_term_meta($term_id,'total_hours',intval($_POST['total_hours']));
    }

    if(isset($_POST['total_lessons'])){
        update_term_meta($term_id,'total_lessons',intval($_POST['total_lessons']));
    }

}

add_filter('learn-press/login-redirect', function($redirect, $user){

    if (in_array('administrator', $user->roles)) {
        return admin_url();
    }

    if (in_array('lp_teacher', $user->roles)) {
        return site_url('/teacher-dashboard/');
    }

    return site_url('/categorie-parent/');

}, 10, 2);

function learnpress_breadcrumb_course() {
    echo '<div class="breadcrumb">';

    // Accueil
    echo '<a href="' . home_url() . '">Accueil</a> � ';

    // Cat�gorie du cours
    $terms = get_the_terms(get_the_ID(), 'course_category');

    if ($terms && !is_wp_error($terms)) {
        $term = $terms[0];
        echo '<a href="' . get_term_link($term) . '">' . $term->name . '</a> � ';
    }

    // Cours
    echo '<span>' . get_the_title() . '</span>';

    echo '</div>';
}

add_action('wp_head', function() {
    if (!is_singular(array('lp_course','lp_lesson'))) return;

    // ID du cours
    $course_id = get_post_type() === 'lp_lesson' ? learn_press_get_course_id() : get_the_ID();
    $terms = get_the_terms($course_id, 'course_category');
    $category = ($terms && !is_wp_error($terms)) ? $terms[0] : null;

    $idbloc = !empty($_COOKIE['lp_last_category']) ? $_COOKIE['lp_last_category'] : null;
    $idmodule = !empty($_COOKIE['lp_last_module']) ? $_COOKIE['lp_last_module'] : null;

    echo '<ul class="breadcrumb">';
    echo '<li><a href="/categorie-parent/">Parcours</a></li>';
    if ($idbloc) echo '<li><a href="/bloc/?categorie_id='.$idbloc.'">Blocs</a></li>';
    if ($idmodule) echo '<li><a href="/liste-cours/?categorie='.$idmodule.'">Modules</a></li>';
    echo '<li class="active">'.get_the_title($course_id).'</li>';
    echo '</ul>';
});


add_action('show_user_profile', 'um_multi_roles_meta_box');
add_action('edit_user_profile', 'um_multi_roles_meta_box');

function um_multi_roles_meta_box($user) {
    $roles = wp_roles()->roles;
    $user_roles = get_user_meta($user->ID, 'wp_capabilities', true);
    if (!$user_roles) $user_roles = [];

    echo '<h2>Rôles multiples</h2>';
    echo '<table class="form-table"><tr><th><label for="multi_um_roles">Choisir les rôles</label></th><td>';
    echo '<select name="multi_um_roles[]" multiple style="width: 300px; height: 120px;">';
    foreach ($roles as $role_key => $role_data) {
        $selected = isset($user_roles[$role_key]) ? 'selected' : '';
        echo "<option value='{$role_key}' {$selected}>{$role_data['name']}</option>";
    }
    echo '</select>';
    echo '<p class="description">Sélectionnez un ou plusieurs rôles pour cet utilisateur.</p>';
    echo '</td></tr></table>';
}

// Sauvegarde des rôles sélectionnés
add_action('personal_options_update', 'um_save_multi_roles');
add_action('edit_user_profile_update', 'um_save_multi_roles');

function um_save_multi_roles($user_id) {
    if (!current_user_can('edit_user', $user_id)) return;
    $user = new WP_User( $user_id );

    if (!empty($_POST['multi_um_roles']) && is_array($_POST['multi_um_roles'])) {
        $roles = [];
        $user->roles = [];
        foreach ($_POST['multi_um_roles'] as $role) {
            $roles[$role] = true; // format attendu par WordPress
            $user->add_role($role);
        }
        update_user_meta($user_id, 'wp_capabilities', $roles);
    }
}

add_action('profile_update', function($user_id, $old_user_data) {
    if (is_admin() && current_user_can('edit_users')) {
        $user = new WP_User( $user_id );

        if (!empty($_POST['multi_um_roles']) && is_array($_POST['multi_um_roles'])) {
            $user->roles = [];
            foreach ($_POST['multi_um_roles'] as $role) {
                $user->add_role($role);
            }
        }
    }
}, 10, 2);

add_action('admin_enqueue_scripts', function($hook){
    if( $hook === 'user-edit.php' ) {
        // CSS Select2
        wp_enqueue_style('select2', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css');
        // JS Select2
        wp_enqueue_script('select2', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', ['jquery'], null, true);

        // Initialiser Select2 sur notre champ
        wp_add_inline_script('select2', "
            jQuery(document).ready(function($){
                $('select[name=\"multi_um_roles[]\"]').select2({
                    placeholder: 'Sélectionnez les rôles',
                    width: '300px'
                });
            });
        ");
    }
});

add_action('admin_head', function() {
    $screen = get_current_screen();
    if($screen->base === 'user-edit' || $screen->base === 'user') {
        echo '<style>
           #um_user_screen_block, #um_role_selector_wrapper, .user-role-wrap { display: none !important; }
        </style>';
    }
});
add_action('wp_footer', function(){

    if ( function_exists('um_is_core_page') && um_is_core_page('account') ) {
        ?>
        <script>
            function injectBreadcrumb() {

                let path = window.location.pathname;

                if (path.includes('/account/password')) {

                    let existing = document.querySelector('.custom-breadcrumb');
                    if (existing) existing.remove();

                    let html = `
                    <ul class="breadcrumb">
                      <li><a href="/categorie-parent/"><< Retour à l'espace formation</a></li>
                    </ul>
                `;

                    let container = document.querySelector('.um-account');
                    if (container) {
                        container.insertAdjacentHTML('afterbegin', html);
                    }

                    /*document.querySelector('.um-account-meta').remove();
                    document.querySelector('body > section:nth-child(2) > div > div > div > form > div.um-account-main > div:nth-child(1) > a').remove();
                    document.querySelector('body > section:nth-child(2) > div > div > div > form > div.um-account-main > div:nth-child(5) > a').remove();
                    document.querySelector('body > section:nth-child(2) > div > div > div > form > div.um-account-main > div:nth-child(6) > a').remove();
                    document.querySelector('body > section:nth-child(2) > div > div > div > form > div.um-account-main > div:nth-child(7) > a').remove();
                    document.querySelector('body > section:nth-child(2) > div > div > div > form > div.um-account-main > div:nth-child(7)').remove();*/
                }
            }

            document.addEventListener("DOMContentLoaded", injectBreadcrumb);
            jQuery(document).on('um_account_tab_changed', injectBreadcrumb);
        </script>
        <?php
    }

});

add_filter('wp_send_new_user_notification_to_user', '__return_false');

function track_user_login($user_login, $user) {
    $user_id = $user->ID;

    // Récupérer le nombre de connexions actuel
    $login_count = get_user_meta($user_id, 'login_count', true);

    if (!$login_count) {
        $login_count = 0;
    }

    // Incrémenter
    $login_count++;
    update_user_meta($user_id, 'login_count', $login_count);

    // Enregistrer la dernière connexion
    update_user_meta($user_id, 'last_login', current_time('mysql'));
}

add_action('wp_login', 'track_user_login', 10, 2);

function lp_user_progress_page_old() {
    global $wpdb;

    $table = $wpdb->prefix . 'learnpress_user_items';

    $users = get_users();

    echo '<div class="wrap">';
    echo '<h1>Suivi des utilisateurs LearnPress</h1>';
    echo '<table border="1" cellpadding="10" style="border-collapse:collapse;width:100%"  id="completed-courses" class="display">';
    echo '<tr>
            <th>Utilisateur</th>
            <th>Email</th>
            <th>Rôle</th>
            <th>Cours en cours</th>
            <th>Cours terminés</th>
            <th>Progression Générale</th>
          </tr>';

    foreach ($users as $user) {

        $roles = implode(', ', $user->roles);

        $progress = '0';
        $last_course_title = '';

        $last_course_id = $wpdb->get_var($wpdb->prepare("
            SELECT item_id
            FROM $table
            WHERE user_id = %d
            AND item_type = 'lp_course'
            AND status = 'in-progress'
            ORDER BY start_time DESC
            LIMIT 1
        ", $user->ID));

        if ($last_course_id) {
            $last_course_title = get_the_title($last_course_id);
            $course_data = $user->get_course_data($last_course_id);

            if ($course_data)
                $progress = $course_data->get_result('result');
        } else {
            $last_course_title = 'Aucun cours en cours';
        }

        // cours terminés
        $completed_courses = $wpdb->get_col($wpdb->prepare("
            SELECT item_id
            FROM $table
            WHERE user_id = %d
            AND item_type = 'lp_course'
            AND status = 'completed'
        ", $user->ID));

        $completed_html = '';
        if (!empty($completed_courses)) {
            $completed_html += '<ul>';

            foreach ($completed_courses as $course_id) {
                $completed_html += '<li>' . esc_html(get_the_title($course_id)) . '</li>';
            }

            $completed_html += '</ul>';
        } else {
            $completed_html = 'Aucun cours terminé';
        }


        echo "<tr>
                <td>{$user->display_name}</td>
                <td>{$user->user_email}</td>
                <td>{$roles}</td>
                <td>{$last_course_title} {$progress}%</td>
                <td>{$completed_html}</td>
                <td></td>
              </tr>";
    }

    echo '</table>';
    echo '</div>';
}

add_action('template_redirect', function() {
    global $wp;
    if (is_page('login') && is_user_logged_in()) {
        wp_redirect(home_url('/categorie-parent/'));
        exit;
    }

    $current_url = home_url(add_query_arg(array(), $wp->request));

    $is_target =
        strpos($current_url, 'categorie-parent') !== false ||
        strpos($current_url, 'liste-cours') !== false ||
        strpos($current_url, 'courses') !== false
        || strpos($current_url, 'bloc') !== false;


    if ($is_target && !is_user_logged_in()) {
        wp_redirect(home_url());
        exit;
    }
});


add_action('wp_logout', function() {
    wp_redirect(home_url('/'));
    exit();
});

add_action('admin_menu', function () {

    add_menu_page(
        'Reporting',
        'Reporting',
        'manage_options',
        'lp-dashboard',
        'lp_user_progress_page',
        'dashicons-welcome-learn-more',
        25
    );

    add_submenu_page(
        'lp-dashboard',
        'Suivi utilisateurs',
        'Suivi utilisateurs',
        'manage_options',
        'lp-user-progress',
        'lp_user_progress'
    );

    add_submenu_page(
        'lp-dashboard',
        'Progression globale',
        'Progression globale',
        'manage_options',
        'lp-user-general-progress',
        'lp_user_general_progress'
    );

    add_submenu_page(
        'lp-dashboard',
        'Suivi scores et des évaluations',
        'Suivi scores et des évaluations',
        'manage_options',
        'lp-user-quizzes',
        'lp_quiz_page'
    );

    add_submenu_page(
        'lp-dashboard',
        'Indicateurs d\'engagement',
        'Indicateurs d\'engagement',
        'manage_options',
        'lp-user-engagment',
        'lp_user_engagment'
    );
});

add_action('admin_menu', function () {
    remove_submenu_page('lp-dashboard', 'lp-dashboard');
}, 999);

function lp_user_general_progress() {

    $table = new LP_User_Progress_Table();
    $table->prepare_items();

    echo '<div class="wrap">';
    echo '<h1 class="wp-heading-inline">Progression globales <input type="submit" name="export_csv" class="button button-primary" value="Exporter CSV" /></h1>';

    echo '<form method="get">';
    echo '<input type="hidden" name="page" value="lp-user-progress" />';

    $table->search_box('Rechercher', 'search_id');

    $table->display();

    echo '</form>';
    echo '</div>';
}
function lp_user_progress() {

    $table = new LP_User_Progress_Table();
    $table->prepare_items();

    echo '<div class="wrap">';
    echo '<h1 class="wp-heading-inline">Suivi utilisateurs <input type="submit" name="export_csv" class="button button-primary" value="Exporter CSV" /></h1>';

    echo '<form method="get">';
    echo '<input type="hidden" name="page" value="lp-user-progress" />';

    $table->search_box('Rechercher', 'search_id');

    $table->display();

    echo '</form>';
    echo '</div>';
}
function lp_quiz_page() {

    $table = new LP_User_Quiz_Table();
    $table->prepare_items();

    echo '<div class="wrap">';
    echo '<h1 class="wp-heading-inline">Suivi scores et des évaluations <input type="submit" name="export_csv" class="button button-primary" value="Exporter CSV" /></h1>';

    echo '<form method="get">';
    echo '<input type="hidden" name="page" value="lp-user-progress" />';

    $table->search_box('Rechercher', 'search_id');

    $table->display();

    echo '</form>';
    echo '</div>';
}
function lp_user_engagment() {

    $table = new LP_Engagement_Table();
    $table->prepare_items();

    echo '<div class="wrap">';
    echo '<h1 class="wp-heading-inline">Indicateurs d\'engagement <input type="submit" name="export_csv" class="button button-primary" value="Exporter CSV" /></h1>';

    echo '<form method="get">';
    echo '<input type="hidden" name="page" value="lp-user-progress" />';

    $table->search_box('Rechercher', 'search_id');

    $table->display();

    echo '</form>';
    echo '</div>';
}

add_action('admin_init', function () {

    if (
        isset($_GET['page']) &&
        $_GET['page'] === 'lp-user-progress' &&
        isset($_GET['export_csv'])
    ) {
        $table = new LP_User_Progress_Table();
        $table->export_excel();
        exit;
    }

    if (
        isset($_GET['page']) &&
        $_GET['page'] === 'lp-user-quizzes' &&
        isset($_GET['export_csv'])
    ) {
        $table = new LP_User_Quiz_Table();
        $table->export_csv();
        exit;
    }
});
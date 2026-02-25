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

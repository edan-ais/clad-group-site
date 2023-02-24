<?php

/* --------------------------------------------------------------- */
/* --------------------------- SCRIPTS --------------------------- */
/* --------------------------------------------------------------- */

function my_theme_enqueue_styles() {    
    global $post; 

    wp_enqueue_style( 'adobe-fonts', 'https://use.typekit.net/qfl1fgd.css' );

    $data_to_pass = array();
    $data_to_pass['fullpage_licenseKey'] = 'LD7KH-6JG27-IN8K9-JXZ1H-VQWKM';
    $data_to_pass['fullpageScrollHorizontally_activationKey'] = get_SH_activation_key();

    if(is_front_page()) {
        // fullpage.js scripts
        wp_enqueue_script( 'easings', get_stylesheet_directory_uri() . '/js/fullpage/vendors/easings.min.js', array(  'jquery' ), false, false );
        wp_enqueue_script( 'scrolloverflow', get_stylesheet_directory_uri() . '/js/fullpage/vendors/scrolloverflow.min.js', array(  'jquery' ), false, false );
        wp_enqueue_script( 'scrollhorizontally', get_stylesheet_directory_uri() . '/js/fullpage/vendors/fullpage.scrollHorizontally.min.js', array(  'jquery' ), false, false );
        wp_enqueue_script( 'fullpage', get_stylesheet_directory_uri() . '/js/fullpage/fullpage.extensions.min.js', array(  'jquery', 'easings', 'scrolloverflow', 'scrollhorizontally' ), false, true );
        wp_enqueue_script( 'fullpage-init', get_stylesheet_directory_uri() . '/js/fullpage/fullpage-init.js', array(  'jquery', 'fullpage' ), false, true );
        wp_localize_script( 'fullpage-init', 'php_vars', $data_to_pass );
        wp_enqueue_style( 'fullpage-style', get_stylesheet_directory_uri().'/js/fullpage/fullpage.min.css' );
    }

    if(is_front_page() || is_singular('home_section') || ($post && has_shortcode($post->post_content, 'team_slider'))){
        wp_enqueue_script( 'slick', get_stylesheet_directory_uri() . '/js/slick/slick.min.js', array(  'jquery' ), false, false );
        wp_enqueue_style( 'slick-style', get_stylesheet_directory_uri().'/js/slick/slick.css' );
        wp_enqueue_style( 'slick-theme', get_stylesheet_directory_uri().'/js/slick/slick-theme.css' );

        wp_enqueue_script( 'team-slider', get_stylesheet_directory_uri() . '/js/team-slider.js', array(  'slick' ), false, false );
    }

    wp_enqueue_script( 'theme-scripts', get_stylesheet_directory_uri() . '/js/theme-scripts.js', array(  'jquery' ), false, false );
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
}
add_action( 'wp_enqueue_scripts', 'my_theme_enqueue_styles' );

/* --------------------------------------------------------------- */
/* -------------------- GET SH ACTIVATION KEY -------------------- */
/* --------------------------------------------------------------- */

function get_SH_activation_key() {
    $SH_activation_key = 'UTljR0Z1ZEdobGIyNXphWFJsTG1sdmpTX3BVeGMyTnliMnhzU0c5eWFYcHZiblJoYkd4NTdHbA==';

    if (isset($_ENV['PANTHEON_ENVIRONMENT'])) {
        if (in_array($_ENV['PANTHEON_ENVIRONMENT'], array( 'live' ))) {
            $SH_activation_key = 'MEVkMjl5YTNkcGRHaGpiR0ZrTG1OdmJRPT05al9mS25jMk55YjJ4c1NHOXlhWHB2Ym5SaGJHeDVBTzA=';
        }
    }

    return $SH_activation_key;
}


/* --------------------------------------------------------------- */
/* ---------------------------- FONTS ---------------------------- */
/* --------------------------------------------------------------- */

function load_divi_custom_font($fonts) {
    $custom_font = array(
        'sofia-pro' => array(
            'styles'        => '300,400,500,700,300italic,400italic,500italic,700italic',
            'character_set' => 'latin',
            'type'          => 'sans-serif',
            'standard'      => 1
        ),
        'factoria' => array(
            'styles'        => '800',
            'character_set' => 'latin',
            'type'          => 'serif',
            'standard'      => 1
        ),
    );
    return array_merge($custom_font,$fonts);
}
add_filter('et_websafe_fonts', 'load_divi_custom_font', 10, 2);


/* --------------------------------------------------------------- */
/* --------------- MAKE DIVI PROJECTS NOT PUBLIC ----------------- */
/* --------------------------------------------------------------- */


add_filter( 'et_project_posttype_args', 'mytheme_et_project_posttype_args', 10, 1 );

function mytheme_et_project_posttype_args( $args ) {
	return array_merge( $args, array(
		'public'              => false,
		'exclude_from_search' => true,
		'publicly_queryable'  => false
	));
}

/* --------------------------------------------------------------- */
/* ----------- [CUSTOM POST TYPE] HOME PAGE SECTIONS ------------- */
/* --------------------------------------------------------------- */

function codex_custom_init_hp_sections() {
    $labels = array(
        'name'               => 'Home Page Section',
        'singular_name'      => 'Section',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Section',
        'edit_item'          => 'Edit Section',
        'new_item'           => 'New Section',
        'all_items'          => 'All Sections',
        'view_item'          => 'View Section',
        'search_items'       => 'Search Sections',
        'not_found'          => 'No Sections found',
        'not_found_in_trash' => 'No Sections found in Trash',
        'parent_item_colon'  => '',
        'menu_name'          => 'Home Page Sections'
    );
    
    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_rest'       => true,
        'exclude_from_search' => true,
        'show_in_nav_menus'  => false,
        'has_archive'        => false,
        'rewrite'            => false,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'home_section' ),
        'capability_type'    => 'post',
        'menu_icon'          => 'dashicons-slides',
        'hierarchical'       => false,
        'menu_position'      => null,
        'supports'           => array( 'title', 'editor', 'page-attributes' )
    );
    
    register_post_type( 'home_section', $args );
    }
    add_action( 'init', 'codex_custom_init_hp_sections' );

/* --------------------------------------------------------------- */
/* ------------------ [CUSTOM POST TYPE] TEAM -------------------- */
/* --------------------------------------------------------------- */

function register_cpt_team() {
    $labels = array(
        'name'               => 'Team',
        'singular_name'      => 'Person',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Person',
        'edit_item'          => 'Edit Person',
        'new_item'           => 'New Person',
        'all_items'          => 'All People',
        'view_item'          => 'View Person',
        'search_items'       => 'Search People',
        'not_found'          => 'No people found',
        'not_found_in_trash' => 'No people found in Trash',
        'parent_item_colon'  => '',
        'menu_name'          => 'Team'
    );
    
    $args = array(
        'labels'             => $labels,
        'public'             => false,
        'publicly_queryable' => false,
        'show_ui'            => true,
        'show_in_rest'       => true,
        'exclude_from_search' => true,
        'show_in_nav_menus'  => false,
        'has_archive'        => false,
        'rewrite'            => false,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'person' ),
        'capability_type'    => 'post',
        'menu_icon'          => 'dashicons-businessman',
        'hierarchical'       => false,
        'menu_position'      => null,
        'supports'           => array( 'title', 'page-attributes', 'thumbnail' )
    );
    
    register_post_type( 'person', $args );
    }
    add_action( 'init', 'register_cpt_team' );

/* --------------------------------------------------------------- */
/* -------------- [SHORTCODE] DISPLAY PROJECT SLIDES ------------- */
/* --------------------------------------------------------------- */

function display_project_slides( $atts ) {
    $project_content = '<div class="project-slider-section home-section home-section-projects" data-anchor="our-work">';
    $project_query = new WP_Query(array( 'post_type' => 'project', 'orderby' => 'date', 'order' => 'DESC', 'posts_per_page' => -1 ));

    $counter = 1;

    if ( $project_query->have_posts() ) {
        while ( $project_query->have_posts() ) {
            $project_query->the_post();

            ob_start();
            get_template_part('/templates/project', 'slide', array('index' => $counter, 'total_count' => $project_query->post_count));
            $project_content .= ob_get_clean();

            $counter++;
        }

        ob_start();
        get_template_part('/templates/project', 'pagination');
        $project_content .= ob_get_clean();
    }

    $project_content .= '</div>';

    wp_reset_postdata();
    
    return $project_content;
}

add_shortcode( 'project_slides', 'display_project_slides');

/* --------------------------------------------------------------- */
/* --------------- [SHORTCODE] DISPLAY TEAM SLIDER --------------- */
/* --------------------------------------------------------------- */

function display_team_slider($atts) {
    $title = 'Our Team';
    
    if($atts &&  $atts['title']) {
        $title = $atts['title'];
    }

    $slider_content = '<div class="team-slider-section home-section home-section-team" data-anchor="our-team">';
    $slider_content .= '<div class="team-section-title"><h2>' . $title . '</h2></div>';

    $team_query = new WP_Query(array( 'post_type' => 'person', 'orderby' => 'menu_order', 'order' => 'ASC', 'posts_per_page' => -1 ));

    if ( $team_query->have_posts() ) {
        $slider_content .= '<div class="team-slider">';


        while ( $team_query->have_posts() ) {
            $team_query->the_post();

            ob_start();
            get_template_part('/templates/team', 'slide');
            $slider_content .= ob_get_clean();
        }

        ob_start();
        get_template_part('/templates/team', 'pagination');
        $slider_content .= ob_get_clean();
        
        $slider_content .= '</div>';
    }

    $slider_content .= '</div>';

    wp_reset_postdata();

    return $slider_content;
}

add_shortcode( 'team_slider', 'display_team_slider');

/* --------------------------------------------------------------- */
/* ------------------- GET NUMBER PAGINATION --------------------- */
/* --------------------------------------------------------------- */

function get_number_pagination($i = 1, $post_count = 0) {
    $total = $post_count < 10 ? '0' . $post_count : $post_count;
    $index = $i < 10 ? '0' . $i : $i;

    return '<div class="number-pagination">
        <span class="num-index">'. $index . '</span>/<span class="num-total">' . $total . '</span>
    </div>';
}


/* --------------------------------------------------------------- */
/* --------------------- [SHORTCODE] SHOW YEAR ------------------- */
/* --------------------------------------------------------------- */

function displayTodaysDate( $atts ) {
    return date('Y');
}

add_shortcode( 'showyear', 'displayTodaysDate');

/* --------------------------------------------------------------- */
/* ------------ [HELPER FUNCTION] GET NUMBER AS ARRAY ------------ */
/* --------------------------------------------------------------- */

function get_number_as_array($num) {
    if($num < 0 || $num > 99) {
        return;
    }

    if($num < 10) {
        return array(0, $num);
    }

    return str_split($num);
}

/* --------------------------------------------------------------- */
/* ---------------- [HELPER FUNCTION] GET MAIN MENU -------------- */
/* --------------------------------------------------------------- */

function get_main_menu() {
    $menu_locations = get_nav_menu_locations();
    $main_menu_id = $menu_locations['primary-menu'];

    $main_menu = wp_nav_menu(array('menu' => $main_menu_id, 'container' => '', 'echo' => false));

    return $main_menu;
}
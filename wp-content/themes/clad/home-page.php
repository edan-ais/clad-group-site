<?php
/* Template Name: Home Page */

get_header();
    echo '<div id="home-page-slider">';

    echo get_template_part('/templates/header', 'home');

    $args = array( 
        'post_type' => 'home_section', 
        'orderby' => 'menu_order', 
        'order' => 'ASC',
        'numberposts' => -1,
        'post_status' => 'publish' );

    query_posts($args);
    
    // The Loop
    while ( have_posts() ) : the_post(); 
        global $post;
    
        $content = get_the_content();
        $anchor = get_field('anchor_slug', $post->ID) ? get_field('anchor_slug', $post->ID) : $post->post_name;
     
        $needs_wrapper = strpos( $content, 'home-section' ) === false;

        if ($needs_wrapper) {
            echo '<div class="home-section" data-anchor="' . $anchor . '">';
            apply_filters('the_content', $content);
            echo '</div>';
        } else {
            $new_string = 'data-anchor="' . $anchor . '" class="et_pb_section';
            echo str_replace('class="et_pb_section', $new_string, apply_filters('the_content', $content));
        }

    endwhile;
    
    wp_reset_query();

    // $home_sections = get_posts($args);
    
    // foreach($home_sections as $section) { 
    //     $content = $section->post_content;
    //     $anchor = get_field('anchor_slug', $section->ID) ? get_field('anchor_slug', $section->ID) : $section->post_name;
     
    //     $needs_wrapper = strpos( $content, 'home-section' ) === false;

    //     if ($needs_wrapper) {
    //         echo '<div class="home-section" data-anchor="' . $anchor . '">';
    //         echo do_shortcode($content);
    //         echo '</div>';
    //     } else {
    //         $new_string = 'data-anchor="' . $anchor . '" class="et_pb_section';
    //         echo str_replace('class="et_pb_section', $new_string, do_shortcode($content));
    //     }
    // }

    echo '</div>';

get_footer(); ?>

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
        $shortcode_content = do_shortcode($content);
        $anchor = get_field('anchor_slug', $post->ID) ? get_field('anchor_slug', $post->ID) : $post->post_name;
     
        $needs_wrapper = strpos( $shortcode_content, 'home-section' ) === false;
        $is_divi = strpos( $shortcode_content, 'et_pb_section' ) === true;

        if ($needs_wrapper) {
            echo '<div class="home-section" data-anchor="' . $anchor . '">';
            if($is_divi) {
                echo  apply_filters('the_content', $content);
            } else {
                echo $shortcode_content;
            }
            echo '</div>';
        } else {
            $new_string = 'data-anchor="' . $anchor . '" class="et_pb_section';
            echo str_replace('class="et_pb_section', $new_string,  apply_filters('the_content', $content));
        }

    endwhile;
    
    wp_reset_query();

    echo '</div>';

get_footer(); ?>

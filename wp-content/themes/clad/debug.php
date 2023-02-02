<?php
/* Template Name: Debug */
get_header(); ?>

<?php
if ( have_posts() ) {
    while ( have_posts() ) {
        the_post(); 
        
        the_content();
        ?>

<?php } // end while
} // end if
?>

<?php get_footer(); ?>
<?php 

if(isset($_GET['et_fb'])) {

    get_header();

    if ( have_posts() ) {
        while ( have_posts() ) {
            the_post(); 

            the_content(); 
        
        } // end while
    } // end if

    get_footer(); 
}
else {
    http_response_code(404);
    die();
}

?>
<?php 

global $post;

$location = get_field('location');
$location_2 = get_field('location_line_2');
$description = get_field('short_description');
$feat_image_url = wp_get_attachment_url( get_post_thumbnail_id() );

$i = $args['index'];
$total = $args['total_count'];

?>

<div class="project-slide slide" data-anchor="<?php echo $post->post_name; ?>">
    <div class="project-photo" style="background-image: url(<?php echo $feat_image_url; ?>);"></div>
    <div class="project-details">
        <?php if($i && $total) { 
            echo get_number_pagination($i, $total);
        } ?>
        <div class="project-content">
            <div class="project-columns">
                <div class="project-title">
                    <h3 class="h4"><?php the_title(); ?></h3>
                    <?php if($location) { ?>
                        <h4 class="h6 project-location"><?php echo $location; ?>
                        <?php if($location_2) { echo '<br />' . $location_2; } ?>
                        </h4>
                    <?php } ?>
                </div>

                <?php if($description) { ?>
                <div class="project-desc-container">
                    <div class="project-desc-wrap">
                        <div class="project-desc">
                            <?php echo '<p>' . $description . '</p>'; ?>
                        </div>
                    </div>
                    <button class="et_pb_button desc-toggle">Read Summary</button>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
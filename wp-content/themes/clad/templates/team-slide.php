<?php 

$title = get_field('title');
$bio = get_field('bio');
$photo_crop_position = get_field('photo_crop_position');
?>

<div class="team-slide">
    <div class="team-columns">
        <div class="team-photo <?php echo $photo_crop_position === 'top' ? 'crop-top' : ''; ?> ">
            <?php echo get_the_post_thumbnail(null, 'full', array('class' => 'no-lazy')); ?>
        </div>
        <div class="team-content">
            <h3 class="person-name"><?php the_title(); ?></h3>
            <h4 class="person-title h6"><?php echo $title; ?></h4>
            <div class="person-bio-container">
                <div class="person-bio-wrap">
                    <div class="person-bio">
                        <?php echo $bio; ?> 
                    </div>
                </div>
                <button class="et_pb_button bio-toggle">Read Bio</button>
            </div>
            <div class="team-dots"></div>
        </div>
    </div>
</div>
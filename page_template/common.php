<?php

/**
 * Template Name: Common Page HVVBBN
 *
 * @package WordPress
 * @subpackage Twenty_Thirteen
 * @since Twenty Thirteen 1.0
 */



get_header('new');

?>

<?php
while (have_posts()) : the_post();
?>

<div class="container">
    <div class="row">
        <h3><?php //the_title(); ?></h3>
        <div class="comm_cont">
            <?php the_content(); ?>
        </div>
    </div>
</div>




<?php endwhile; ?>
<?php
//get_sidebar();
get_footer();
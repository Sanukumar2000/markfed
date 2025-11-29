<?php

/**
 * Template Name: Directory Page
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
<?php 
			$pid = get_the_ID(); 
		    if($pid == 11){   
		?>


<section>
                <div class="container">

                    <div class="row">
                        <div class="col-lg-12 text-center">
                            <button type="button" class="tab-btn govt-staff-btn active">GOVT. STAFF</button>
                            <button type="button" class="tab-btn markfed-staff-btn">MARKFED STAFF</button>
                        </div>
                    </div>
                </div>

                <div class="container govt-staff-row">
                    <div class="row my-4">
                    <?php
                $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
                $args = array(
                 'post_type' => 'govt_staff',
                 'posts_per_page' => -1,
                 'order' => 'ASC' 
               );
                $loop = new WP_Query( $args );
                while ( $loop->have_posts() ) : $loop->the_post();
               ?>


                        <div class="col-lg-3 cstm-bd-col">
                            <div class="employees-wrapper">
                                <img  src="<?php echo get_template_directory_uri(); ?>/images/emp-icon.png" class="img-fluid">
                                <div class="emp-details">
                                    <h4><?php the_title(); ?></h4>
                                    <h5><?php the_content(); ?></h5>
                                    <a href="tel:"><i class="fas fa-phone"></i> <?php echo the_field('contact'); ?></a>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                        <?php wp_reset_postdata(); ?>

                    </div>
                </div>

                  <div class="container markfed-staff-row">
                    <div class="row my-4">

                    <?php
                $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
                $args = array(
                 'post_type' => 'm_staff',
                 'posts_per_page' => -1,
                 'order' => 'ASC' 
               );
                $loop = new WP_Query( $args );
                while ( $loop->have_posts() ) : $loop->the_post();
               ?>

                        <div class="col-lg-3 cstm-bd-col">
                            <div class="employees-wrapper">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/emp-icon.png" class="img-fluid">
                                <div class="emp-details">
                                    <h4><?php the_title(); ?></h4>
                                    <!-- <h5>Chief Accountant</h5>
                                    <h6>MARKFED Head Office </h6> -->
                                    <?php the_content(); ?>
                                    <a href="tel:"><i class="fas fa-phone"></i><?php echo the_field('contact'); ?></a>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                        <?php wp_reset_postdata(); ?>
                    </div>
                </div>


            </section>
<?php  } elseif( $pid == 13)
        { ?>

<section>
            <div class="container">
                <div class="site-heading text-center">
                    <!-- <h4>Members</h4> -->
                    <h2>Members</h2>
                </div>

                <div id=" GOVT. STAFF" class="city scrollbar">
                    <div class="container">

                        <div class="row my-4">
                        <?php
                $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
                $args = array(
                 'post_type' => 'directors',
                 'posts_per_page' => -1,
                 'order' => 'ASC' 
               );
                $loop = new WP_Query( $args );
                while ( $loop->have_posts() ) : $loop->the_post();
               ?>
                            <div class="col-lg-3 cstm-bd-col">
                                <div class="employees-wrapper">
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/emp-icon.png" class="img-fluid">
                                    <div class="emp-details">
                                        <h4><?php the_title(); ?> </h4>
                                        <h5> <?php the_content(); ?></h5>
                                    </div>
                                </div>
                            </div>

                            <?php endwhile; ?>
                            <?php wp_reset_postdata(); ?>
                          



                        </div>
                    </div>
                </section>
<?php } ?>


<!-- <div class="container">
    <div class="row">
        <h3><?php the_title(); ?></h3>
        <div class="comm_cont">
            <?php the_content(); ?>
        </div>
    </div>
</div> -->




<?php endwhile; ?>
<?php
//get_sidebar();
get_footer();
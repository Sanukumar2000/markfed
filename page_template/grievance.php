<?php

/**
 * Template Name: Grievance Page
 *
 * @package WordPress
 * @subpackage Twenty_Thirteen
 * @since Twenty Thirteen 1.0
 */



get_header('new');

?>

<style>
    #myForm {
        /* display: none; */
        /* margin-top: 20px;
        padding: 15px;
        border: 1px solid #ccc;
        width: 300px;
        border-radius: 8px; */
        /* z-index: -9; */
    }

    .card {
        margin-top: 20px;
        padding: 15px;
        width: 365px;
        border-radius: 10px;
        background: #f1f1f1;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    }

    .card h3 {
        margin: 0 0 10px 0;
    }

    .myButton {
        background-color: #4CAF50;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 16px;
    }

    .myButton:hover {
        background-color: #45a049;
    }
</style>
<?php
while (have_posts()) : the_post();
?>
    <?php
    $pid = get_the_ID();
    if ($pid == 440) {
    ?>
        <section class="about-markfed about-content-area single-thumb overflow-hidden inc-shape">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 info">
                        <?php echo do_shortcode('[grievance_form]'); ?>
                    </div>
                </div>
            </div>
        </section>
    <?php  } elseif ($pid == 0) { ?>
      

    <?php } ?>

<?php endwhile; ?>
<?php
//get_sidebar();
get_footer();

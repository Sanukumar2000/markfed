<?php

/**
 * Template Name: Calendar Page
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
<main>
    <div class="main-container">
        <section id="demos">
            <div class="console-log">
                <div class="log-content">
                    <div class="--noshadow" id="demoEvoCalendar"></div>
                </div>
            </div>
        </section>
    </div>
</main>

<?php endwhile; ?>
<?php
//get_sidebar();
get_footer();
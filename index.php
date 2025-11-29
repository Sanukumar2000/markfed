<?php

/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme and one of the
 * two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * For example, it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WordPress
 * @subpackage Twenty_Thirteen
 * @since Twenty Thirteen 1.0
 */

get_header(); ?>
<style>
    .txt>h4 {
        font-weight: 400;
        font-size: 13px;
        margin-top: 5px;
    }

    .row.slick-team.mt-4 {
        padding: 0px;

    }

    .col-md-3.team_members {
        background-color: #cedce6;
        height: 100%;
        max-height: 584px;
        padding: 3rem 1rem;
    }

    /* .twrapper {
    border-left: 3px solid #009572;
   
} */

    .twrapper {
        background: #ffffff85 none repeat scroll 0 0;
        box-shadow: 3px 2px 4px #777777;
        overflow: hidden;
        /* border-bottom: 3px solid #ff8100; */
        border-left: 3px solid #009572;
        padding: 10px;
        color: #212121;
        width: 100%;
        /* margin-top: 3px; */
    }

    .team_members {
        position: relative;
        overflow: hidden;
        /* Hide overflowing content */
        /* height: 300px;  */
    }

    .team_members .scroll-container {
        position: absolute;
        top: 0;
        animation: scroll-up linear infinite;
    }

    @keyframes scroll-up {
        0% {
            transform: translateY(0);
        }

        100% {
            transform: translateY(-100%);
        }
    }

    .team_members .container1 {
        height: 100px;
        /* Ensure each item matches the visible area */
    }

    .team_members {
        overflow: hidden;
        position: relative;
        height: 300px;
        /* Adjust height as needed */
        width: 100%;
    }

    .team_member {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 10px;
        margin: 10px 0;
        padding: 10px;
        transition: transform 0.5s ease-in-out;
    }

    .t-image img {
        max-width: 100px;
        /* border-radius: 50%; */
    }

    .t-info h3,
    .t-info h4 {
        margin: 0;
        padding: 0;
    }

    @media (max-width: 992px) {
        .team_member {
            flex: 1 1 calc(50% - 20px);
            /* 2 items per row on medium screens */
        }

    }

    @media (max-width: 768px) {
        .team_member {
            flex: 1 1 100%;
            /* 1 item per row on smaller screens */
        }

    }

    @media screen and (min-width: 480px) {

        .t-info h3,
        .t-info h4 {
            font-size: 15px;
        }
    }
</style>

<!-- Start Banner 
        ============================================= -->
<section class="banner-sec">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-9 px-0">


                <div class="banner-area content-less text-center">
                    <div id="bootcarousel" class="carousel large-text text-light slide carousel-fade animate_text" data-ride="carousel">

                        <!-- Wrapper for slides -->
                        <div class="carousel-inner carousel-zoom">
                            <div class="carousel-item active">
                                <div class="slider-thumb bg-fixed"
                                    style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/slide1.jpg);"></div>
                                <div class="box-table">
                                    <div class="box-cell shadow dark">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="content">
                                                        <h3 data-animation="animated zoomInRight"> <?php _e('[:or]ମାର୍କଫେଡ୍[:en]Markfed[:]'); ?></h3>
                                                        <h2 data-animation="animated fadeInUp"> <?php _e('[:or]ଓଡ଼ିଶା ରାଜ୍ୟ ସମବାୟ ମାର୍କେଟିଂ[:en]Odisha State Co-Operative Marketing
                                                Society[:]'); ?> </h2>
                                                        <div class="button animated fadeInUp">
                                                            <a class="btn btn-gradient green circle effect btn-md"
                                                                href="<?php echo home_url(); ?>/about-markfed/"><?php _e('[:or]ମାର୍କଫେଡ୍ ବିଷୟରେ[:en]About Markfed [:]'); ?></a>
                                                            <a class="popup-youtube relative video-play-button" href="#">
                                                                <i class="fa fa-play"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="slider-thumb bg-fixed"
                                    style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/slide2.jpg);"></div>
                                <div class="box-table">
                                    <div class="box-cell shadow dark">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="content">
                                                        <h3 data-animation="animated slideInLeft"><?php _e('[:or]ମାର୍କଫେଡ୍[:en]Markfed[:]'); ?></h3>
                                                        <h2 data-animation="animated slideInRight"><?php _e('[:or]ଓଡ଼ିଶା ରାଜ୍ୟ ସମବାୟ ମାର୍କେଟିଂ[:en]Odisha State Co-Operative Marketing
                                                Society[:]'); ?> </h2>
                                                        <div class="button animated fadeInUp">
                                                            <a class="btn btn-gradient green circle effect btn-md"
                                                                href="<?php echo home_url(); ?>/about-markfed/"><?php _e('[:or]ମାର୍କଫେଡ୍ ବିଷୟରେ[:en]About Markfed [:]'); ?></a>
                                                            <a class="popup-youtube relative video-play-button"
                                                                href="#">
                                                                <i class="fa fa-play"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- End Wrapper for slides -->

                        <!-- Left and right controls -->
                        <a class="left carousel-control shadow light" href="#bootcarousel" data-slide="prev">
                            <i class="ti-angle-left"></i>
                            <span class="sr-only">Previous</span>
                        </a>
                        <a class="right carousel-control shadow light" href="#bootcarousel" data-slide="next">
                            <i class="ti-angle-right"></i>
                            <span class="sr-only">Next</span>
                        </a>
                    </div>
                </div>

            </div>


            <div class="col-md-3 team_members">
                <?php
                $args = array(
                    'post_type' => 'teams',
                    'posts_per_page' => -1,
                    'order' => 'ASC'
                );
                $loop = new WP_Query($args);
                while ($loop->have_posts()) : $loop->the_post();
                ?>

                    <div class="team_member">
                        <div class="twrapper">
                            <div class="row">

                                <div class="col-sm-4 t-image">
                                    <?php the_post_thumbnail('full', ['class' => 'img-fluid']); ?>
                                </div>
                                <div class="col-sm-8 t-info mt-4">
                                    <h3><?php the_title(); ?></h3>
                                    <h4 style="font-family: 'Poppins', sans-serif; font-size:14px; margin-top:4px"><?php the_content(); ?></h4>
                                </div>

                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            </div>
        </div>
    </div>
</section>
<!-- End Banner -->


<main>

    <!-- <section class="staff-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">

                    <div class="staff-carousel owl-carousel owl-theme">

                        <?php
                        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                        $args = array(
                            'post_type' => 'teams',
                            'posts_per_page' => -1,
                            'order' => 'ASC'
                        );
                        $loop = new WP_Query($args);
                        while ($loop->have_posts()) : $loop->the_post();
                        ?>
                        <div class="item">
                            <div class="staff-item-wrapper">
                                <div class="thumb">

                                    <?php the_post_thumbnail('full', ['class' => 'img-fluid']); ?>
                                   
                                </div>
                                <div class="content">
                                    <div class="title">
                                        <h5><a href="#"><?php the_title(); ?></a></h5>
                                        <p><?php the_content(); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                        <?php wp_reset_postdata(); ?>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

    <section class="d-none d-md-block" style="background-color:rgb(1,125,63); background: linear-gradient(97deg, rgba(1,125,63,1) 36%, rgba(252,197,27,1) 100%); padding: 0px !important;">
        <div class="row m-0">
            <div class="col-md-2 text-center">
            </div>
            <div class="col-md-8 text-center">
                <div class="row">

                    <div class="col-md-2 col-6 p-0">
                        <div class="pt-1 pb-1">
                            <a href="https://odishaone.gov.in/" target="_blank" style="text-decoration: none;"><img src="https://oswc.in/public/assets/images/odisha-one-logo.png" width="25%">&nbsp;<span style="color: #fff; font-size: 14px;">Odisha One</span></a>
                        </div>
                    </div>

                    <div class="col-md-2 col-6 p-0">
                        <div class="pt-1 pb-1">
                            <a href="https://e-diary.odisha.gov.in/" target="_blank" style="text-decoration: none;"><img src="https://oswc.in/public/assets/images/diary.png" width="25%">&nbsp;<span style="color: #fff; font-size: 14px;">e-Govt. Diary</span></a>
                        </div>
                    </div>

                    <div class="col-md-2 col-6 p-0">
                        <div class="pt-1 pb-1">
                            <a href="https://edodisha.gov.in/" target="_blank" style="text-decoration: none;"> <img src="https://oswc.in/public/assets/images/e-dispatch_0.png" width="25%">&nbsp;<span style="color: #fff; font-size: 14px;">eDespatch</span></a>
                        </div>
                    </div>

                    <div class="col-md-2 col-6 p-0">
                        <div class="pt-1 pb-1">
                            <a href="https://epravesh.odisha.gov.in/" target="_blank" style="text-decoration: none;"><img src="https://oswc.in/public/assets/images/secreteriat-pass_1.png" width="25%">&nbsp;<span style="color: #fff; font-size: 14px;">ePravesh</span></a>
                        </div>
                    </div>

                    <div class="col-md-2 col-6 p-0">
                        <div class="pt-1 pb-1">
                            <a href="https://odisha.gov.in/state-tenders-advertisement" target="_blank" style="text-decoration: none;"> <img src="https://oswc.in/public/assets/images/tender_1.png" width="25%">&nbsp;<span style="color: #fff; font-size: 14px;">Tender</span></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-2 text-center">
            </div>
        </div>
    </section>
    <!-- Star About Area
        ============================================= -->
    <section id="about-markfed" class="about-content-area single-thumb overflow-hidden inc-shape">
        <!-- Illustration -->
        <div class="illustration">
            <img src="<?php echo get_template_directory_uri(); ?>/images/shape/4.png" alt="Illustration">
        </div>
        <!-- Illustration -->
        <div class="container">
            <div class="row">

                <div class="col-lg-6 info">
                    <div class="content">
                        <h5> <?php _e('[:or]ଆମ ବିଷୟରେ[:en]About Us[:]'); ?></h5>
                        <h2 class="area-title"><?php _e('[:or]ଓଡିଶା-ମାର୍କଫେଡ୍ ବିଷୟରେ[:en]About Odisha-Markfed [:]'); ?></h2>
                        <p><?php _e('[:or]ମାର୍କଫେଡ୍-ଓଡିଶା ରାଜ୍ୟର କୃଷକମାନଙ୍କୁ ବିଭିନ୍ନ ଉପାୟରେ ଗୁଣାତ୍ମକ ସେବା ଯୋଗାଇଥାଏ |
                            ରାସାୟନିକ ବାୟୋ-ସାର ଏବଂ କୀଟନାଶକ କ୍ରୟ ଏବଂ ବଣ୍ଟନ ପରି | ମାର୍କଫେଡ୍ | ସେମାନଙ୍କୁ ପ୍ରଦାନ କରି କୃଷକମାନଙ୍କଠାରୁ ଅତିରିକ୍ତ ଡାଲି ଏବଂ ତେଲ ମଞ୍ଜି କ୍ରୟ କରନ୍ତି |
                            ସେମାନଙ୍କର ଉତ୍ପାଦର ଉଚିତ ମୂଲ୍ୟ |[:en]MARKFED-Odisha provides qualitative services to Farmers of the state in different ways
                            like procurement & distribution of chemical bio-fertilizers & pesticides. <br>MARKFED
                            procures surplus pulses & oil seeds from the farmers Under Price Support Scheme (PSS) by giving them
                            fair price of their produce.[:]'); ?>


                        </p>
                        <a class="btn circle btn-theme border btn-md"
                            href="<?php echo home_url(); ?>/about-markfed/"> <?php _e('[:or]ଅଧିକ ପଢ[:en]Read More[:]'); ?></a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="thumb">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/about.jpg" alt="Thumb">
                        <div class="experience">
                            <h2><strong>36+</strong> <?php _e('[:or]ବର୍ଷର ଅଭିଜ୍ଞତା [:en]Years of experience [:]'); ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-lg-12">
                    <div class=" row achivement">
                        <div class="col-lg-3 achivement-wrapper">
                            <div class="fun-fact">
                                <div class="counter">
                                    <div class="timer" data-to="371" data-speed="5000">371</div>
                                </div>
                                <span class="medium"> <?php _e('[:or]କର୍ମଚାରୀ[:en]Staff Strength[:]'); ?></span>
                                <a href="<?php echo home_url(); ?>/employees/"><?php _e('[:or]ବିବରଣୀ ଦେଖନ୍ତୁ[:en]View Details [:]'); ?></a>
                            </div>
                        </div>
                        <div class="col-lg-3 achivement-wrapper">
                            <div class="fun-fact">
                                <div class="counter">
                                    <div class="timer" data-to="19" data-speed="5000">19</div>
                                </div>
                                <span class="medium"> <?php _e('[:or]କ୍ଷେତ୍ର କାର୍ଯ୍ୟାଳୟ ଅବସ୍ଥାନ ବିବରଣୀ [:en]Area Office Location Details[:]'); ?></span>
                                <a href="<?php echo home_url(); ?>/area-office-location-details/"><?php _e('[:or]ବିବରଣୀ ଦେଖନ୍ତୁ[:en]View Details [:]'); ?></a>
                            </div>
                        </div>
                        <div class="col-lg-3 achivement-wrapper">
                            <div class="fun-fact">
                                <div class="counter">
                                    <div class="timer" data-to="2223" data-speed="5000">2223</div>
                                </div>
                                <span class="medium"> <?php _e('[:or]ଅଡିଟ୍ ପାଇଁ ସଂସ୍ଥାନ ଯୋଜନା [:en]Institutions Planned for Audit[:]'); ?></span>
                                <a href="#"><?php _e('[:or]ବିବରଣୀ ଦେଖନ୍ତୁ[:en]View Details [:]'); ?></a>
                            </div>
                        </div>
                        <div class="col-lg-3 achivement-wrapper">
                            <div class="fun-fact">
                                <div class="counter">
                                    <div class="timer" data-to="3" data-speed="5000">3</div>
                                </div>
                                <span class="medium"> <?php _e('[:or]ଅଡିଟ୍ ରିପୋର୍ଟ ପ୍ରକାଶିତ[:en] Audit Reports generated[:]'); ?></span>
                                <a href="#"><?php _e('[:or]ବିବରଣୀ ଦେଖନ୍ତୁ[:en]View Details [:]'); ?></a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- End About Area -->



    <!-- Start Services 
        ============================================= -->
    <section class="news-tender-sec thumb-services-area bg-gradient-green">
        <div class="container">
            <div class="heading-left text-light">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="site-heading text-left">
                            <h2> <?php _e('[:or]ସମ୍ବାଦ, ଟେଣ୍ଡର, ସୋସିଆଲ ମିଡିଆ[:en]News, Tenders, Social Media[:]'); ?></h2>
                        </div>
                    </div>
                    <div class="col-lg-3 text-right">
                        <a class="btn circle btn-md btn-theme effect"
                            href="<?php echo home_url(); ?>/news-tenders/"> <?php _e('[:or]ସମସ୍ତ ଦେଖନ୍ତୁ[:en]View All[:]'); ?> <i
                                class="fas fa-angle-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="services-content-box">
            <div class="container">
                <div class="services-items services-carousel owl-carousel owl-theme">

                    <!-- Single Item -->
                    <div class="item">
                        <div class="thumb">
                            <h5> <?php _e('[:or]ସମ୍ବାଦ[:en]News[:]'); ?></h5>
                        </div>
                        <div class="content">
                            <!-- <div class="icon">
                                <i class="flaticon-grain"></i>
                            </div> -->
                            <marquee direction="up" scrollamount="0" height="350px"
                                onmouseout="this.setAttribute('scrollamount', 5, 0);this.start();"
                                onmouseover="this.setAttribute('scrollamount', 0, 0);this.stop();">
                                <ul style="list-style-type: none; padding-left: 0px;">

                                    <?php
                                    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                                    $args = array(
                                        'post_type' => 'news',
                                        'posts_per_page' => -1,
                                        'order' => 'ASC'
                                    );
                                    $loop = new WP_Query($args);
                                    while ($loop->have_posts()) : $loop->the_post();
                                    ?>

                                        <li>
                                            <div class="date">
                                                <span class="day"><?php echo the_date('d-m-Y'); ?></span>
                                            </div>
                                            <a href="<?php echo the_field('pdf'); ?>" target="_blank">
                                                <?php the_title(); ?>
                                            </a>
                                            <!-- <img class="imBlinking" src="../wp-content/uploads/2024/03/newBlink.gif" alt=""> -->
                                        </li>
                                    <?php endwhile; ?>
                                    <?php wp_reset_postdata(); ?>
                                </ul>
                            </marquee>

                        </div>
                    </div>
                    <!-- End Single Item -->


                    <!-- Single Item -->
                    <div class="item">
                        <div class="thumb">
                            <h5> <?php _e('[:or] ଟେଣ୍ଡର[:en]Tenders[:]'); ?></h5>
                        </div>
                        <div class="content">
                            <!-- <div class="icon">
                                <i class="flaticon-grain"></i>
                            </div> -->
                            <marquee direction="up" scrollamount="0" height="350px"
                                onmouseout="this.setAttribute('scrollamount', 5, 0);this.start();"
                                onmouseover="this.setAttribute('scrollamount', 0, 0);this.stop();">
                                <ul style="list-style-type: none; padding-left: 0px;">

                                    <?php
                                    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                                    $args = array(
                                        'post_type' => 'tender',
                                        'posts_per_page' => -1,
                                        'order' => 'ASC'
                                    );

                                    //   $date = get_the_date('d');
                                    //   $month = get_the_date('M');
                                    //   $year = get_the_date('Y');

                                    $loop = new WP_Query($args);
                                    while ($loop->have_posts()) : $loop->the_post();
                                    ?>

                                        <li>
                                            <div class="date">
                                                <span class="day"><?php echo the_date('d-m-Y'); ?></span>
                                                <!-- <span class="day"><?php // echo $date ."-". $month ."-". $year ; 
                                                                        ?></span> -->
                                            </div>
                                            <a href="<?php echo the_field('pdf'); ?>" target="_blank">
                                                <?php the_title(); ?>
                                            </a>
                                        </li>
                                    <?php endwhile; ?>
                                    <?php wp_reset_postdata(); ?>
                                </ul>
                            </marquee>

                        </div>
                    </div>
                    <!-- End Single Item -->

                    <!-- Single Item -->
                    <div class="item bg-green">
                        <div class="thumb">
                            <h5> <?php _e('[:or]ସୋସିଆଲ ମିଡିଆ[:en]Social Media[:]'); ?></h5>
                        </div>
                        <div class="content">
                            <!-- <div class="icon">
                                <i class="flaticon-grain"></i>
                            </div> -->
                        </div>
                    </div>
                    <!-- End Single Item -->


                </div>
            </div>
        </div>
    </section>
    <!-- End Services Area -->

    <!-- Start Team 
        ============================================= -->
    <!-- <div class="team-area  default-padding bottom-less"> -->
    <!-- Start Partner 
        ============================================= -->
    <div class="partner-area text-center">

        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <div class="site-heading text-center">
                        <h2><?php _e('[:or]ଆମର ସହଭାଗୀ[:en]Our Partner [:]'); ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="partner-items">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="partner-carousel owl-carousel owl-theme">
                            <!--                             <img src="<?php echo get_template_directory_uri(); ?>/images/partner1.png" alt="Partner">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/partner2.png" alt="Partner">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/partner3.png" alt="Partner">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/partner4.png" alt="Partner">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/partner5.png" alt="Partner"> -->

                            <img src="https://markfedodisha.in/wp-content/uploads/2025/04/odisha-samabaya.png" alt="Partner">
                            <img src="https://markfedodisha.in/wp-content/uploads/2025/04/civil-supplier.png" alt="Partner">
                            <img src="https://markfedodisha.in/wp-content/uploads/2025/04/fci-india.png" alt="Partner">
                            <img src="https://markfedodisha.in/wp-content/uploads/2025/04/digital-india.png" alt="Partner">
                            <img src="https://markfedodisha.in/wp-content/uploads/2025/04/bharatiya-bhandar-nigama.png">
                            <img src="https://markfedodisha.in/wp-content/uploads/2025/04/e-abhijoga.png" alt="Partner">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Partner Area -->


    <!-- Start Gallery Area
    ============================================= -->
    <div class="gallery-area">
        <!-- Shape -->
        <div class="fixed-shape">
            <img src="<?php echo get_template_directory_uri(); ?>/images/shape/5.png" alt="Shape">
        </div>
        <!-- Shape -->
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <div class="site-heading text-center">
                        <h2> <?php _e('[:or]ଇଭେଣ୍ଟ ଫଟୋ[:en]Event Photos[:]'); ?></h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="case-items-area">
                <div class="masonary">
                    <div id="portfolio-grid" class="gallery-items colums-4">
                        <!-- Single Item -->
                        <div class="pf-item">
                            <div class="item">
                                <div class="thumb">
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/gal1.jpg" alt="Thumb">
                                    <a href="<?php echo get_template_directory_uri(); ?>/images/gal1.jpg"
                                        class="item popup-gallery"><i class="fa fa-plus"></i></a>
                                </div>
                            </div>
                        </div>
                        <!-- End Single Item -->

                        <!-- Single Item -->
                        <div class="pf-item">
                            <div class="item">
                                <div class="thumb">
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/gal2.jpg" alt="Thumb">
                                    <a href="<?php echo get_template_directory_uri(); ?>/images/gal2.jpg"
                                        class="item popup-gallery"><i class="fa fa-plus"></i></a>
                                </div>
                            </div>
                        </div>
                        <!-- End Single Item -->

                        <!-- Single Item -->
                        <div class="pf-item">
                            <div class="item">
                                <div class="thumb">
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/gal3.jpg" alt="Thumb">
                                    <a href="<?php echo get_template_directory_uri(); ?>/images/gal3.jpg"
                                        class="item popup-gallery"><i class="fa fa-plus"></i></a>
                                </div>
                            </div>
                        </div>
                        <!-- End Single Item -->

                        <!-- Single Item -->
                        <div class="pf-item">
                            <div class="item">
                                <div class="thumb">
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/gal4.jpg" alt="Thumb">
                                    <a href="<?php echo get_template_directory_uri(); ?>/images/gal4.jpg"
                                        class="item popup-gallery"><i class="fa fa-plus"></i></a>
                                </div>
                            </div>
                        </div>
                        <!-- Single Item -->

                    </div>
                </div>
            </div>
        </div>

        <a class="btn circle btn-theme border btn-md gal-btn" href="#" data-toggle="modal"
            data-target="#exampleModal"> <?php _e('[:or]ଅଧିକ ଦେଖନ୍ତୁ[:en]View More[:]'); ?></a>

    </div>
    <!-- End Gallery Area -->



    <!-- Start Contact 
        ============================================= -->
    <div class="contact-area default-padding">
        <div class="container-full">
            <div class="contact-items">
                <div class="row align-center">
                    <div class="col-lg-3 contact-info">
                        <ul>
                            <li>
                                <h4> <?php _e('[:or]ଆମର ଅବସ୍ଥାନ[:en]Our Location[:]'); ?></h4>
                                <span><?php _e('[:or]ଭୁବନେଶ୍ୱର ରେଲୱେ ଷ୍ଟା ଆରଡି, ବୁଦ୍ଧେଶ୍ୱରୀ କଲୋନୀ, ଲକ୍ଷ୍ମୀସାଗର, ଭୁବନେଶ୍ୱର, ଓଡିଶା
                                    751006[:en]Bhubaneswar Railway Sta Rd, Budheswari Colony, Laxmisagar, Bhubaneswar, Odisha
                                    751006 [:]'); ?></span>
                            </li>
                            <li>
                                <h4> <?php _e('[:or]ଫୋନ୍ [:en]Phone[:]'); ?></h4>
                                <span>+91 67-4350-1399 <br>+91 67-4350-1518</span>
                            </li>
                            <li>
                                <h4> <?php _e('[:or]ଇମେଲ୍[:en]Email[:]'); ?></h4>
                                <span>markfert@rediffmail.com<br>odishamarkfed@gmail.com</span>
                            </li>
                        </ul>
                    </div>
                    <div class="col-lg-5">
                        <div class="form-content">
                            <h2> <?php _e('[:or]ଗୋଟିଏ ସନ୍ଦେଶକୁ ଛାଡ଼ିଦିଅନ୍ତୁ[:en]Leave a message[:]'); ?></h2>
                            <form action="assets/mail/contact.php" method="POST" class="contact-form">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <input class="form-control" id="name" name="name" placeholder="Name"
                                                type="text">
                                            <span class="alert-error"></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <input class="form-control" id="email" name="email" placeholder="Email*"
                                                type="email">
                                            <span class="alert-error"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <input class="form-control" id="phone" name="phone" placeholder="Phone"
                                                type="text">
                                            <span class="alert-error"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group comments">
                                            <textarea class="form-control" id="comments" name="comments"
                                                placeholder="Please describe what you need."></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <button type="submit" name="submit" id="submit">
                                            <?php _e('[:or]ବର୍ତ୍ତମାନ ପଠାନ୍ତୁ[:en]Send Now[:]'); ?>
                                        </button>
                                    </div>
                                </div>
                                <!-- Alert Message -->
                                <div class="col-md-12 alert-notification">
                                    <div id="message" class="alert-msg"></div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="google-maps">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3742.9501235560915!2d85.84130287500959!3d20.26090318120317!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a19a74a2cb70e8f%3A0x48a16f2c585d80e5!2s3104%2C%20Puri%20-%20Cuttack%20Rd%2C%20Kalpana%20Square%2C%20Laxmisagar%2C%20Bhubaneswar%2C%20Odisha%20751006!5e0!3m2!1sen!2sin!4v1718709499351!5m2!1sen!2sin"></iframe>
        </div>
    </div>
    <!-- End Contact Area -->


</main>
<?php get_footer(); ?>
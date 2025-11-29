<?php

/**
 * The Header template for our theme
 *
 * Displays all of the <head> section and everything up till <div id="main">
 *
 * @package WordPress
 * @subpackage Twenty_Thirteen
 * @since Twenty Thirteen 1.0
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width">
    <title><?php wp_title('|', true, 'right'); ?></title>
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <link rel="pingback" href="<?php echo esc_url(get_bloginfo('pingback_url')); ?>">

    <link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/img/favicon.png" type="image/x-icon">
    <link href="<?php echo get_template_directory_uri(); ?>/css/bootstrap.min.css" rel="stylesheet" />
    <link href="<?php echo get_template_directory_uri(); ?>/css/font-awesome.min.css" rel="stylesheet" />
    <link href="<?php echo get_template_directory_uri(); ?>/css/themify-icons.css" rel="stylesheet" />
    <link href="<?php echo get_template_directory_uri(); ?>/css/flaticon-set.css" rel="stylesheet" />
    <link href="<?php echo get_template_directory_uri(); ?>/css/magnific-popup.css" rel="stylesheet" />
    <link href="<?php echo get_template_directory_uri(); ?>/css/owl.carousel.min.css" rel="stylesheet" />
    <link href="<?php echo get_template_directory_uri(); ?>/css/owl.theme.default.min.css" rel="stylesheet" />
    <link href="<?php echo get_template_directory_uri(); ?>/css/animate.css" rel="stylesheet" />
    <link href="<?php echo get_template_directory_uri(); ?>/css/bootsnav.css" rel="stylesheet" />
    <link href="<?php echo get_template_directory_uri(); ?>/css/responsive.css" rel="stylesheet" />

    <link rel="stylesheet" href="<?php // echo get_template_directory_uri(); 
                                    ?>/css/evo-calendar.css">
    <link rel="stylesheet" href="<?php //echo get_template_directory_uri(); 
                                    ?>/css/evo-calendar.min.css">
    <link rel="stylesheet" href="<?php //echo get_template_directory_uri(); 
                                    ?>/css/demo.css">
    <link rel="stylesheet" href="<?php //echo get_template_directory_uri(); 
                                    ?>/css/evo-calendar.midnight-blue.css">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <!-- Preloader Start -->
    <div class="se-pre-con"></div>

    <!-- Start Header Top 
        ============================================= -->
    <div class="top-bar-area bg-dark inc-shape text-light inc-pad">
        <div class="container-full">
            <div class="row align-center">
                <div class="col-lg-8 pl-0">
                    <div class="flex-item left">
                        <p class="txt-yellow">Odisha State Co-operative Marketing Federation Limited</p>
                        <ul>
                            <li>
                                <i class="fas fa-envelope-open"></i> odishamarkfed@gmail.com
                            </li>
                            <li>
                                <a href="">Skip to main content</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 text-right">
                    <div class="">
                        <ul>
                            <li>
                                <a href="<?php
                                            //$url = site_url();
                                            $protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
                                            echo $url = $protocol . $_SERVER['HTTP_HOST'];
                                            $uri = '/' . str_replace(array('/markfed/en/', '/markfed/or/', '/markfed/'), '', $_SERVER['REQUEST_URI']);
                                            echo '/markfed';
                                            echo _e('[:or]/en[:en]/or[:]');
                                            echo $uri; ?>"
                                    class="skip-main oriya"><?php _e('[:or]English[:en]ଓଡ଼ିଆ[:]'); ?>
                                </a>
                            </li>
                            <li><a id="btn-increase" class="changer" onclick="set_font_size('increase')"
                                    href="javascript:void(0)" title="Increase font size">+A</a></li>

                            <li><a id="btn-orig" class="changer" onclick="set_font_size('')" href="javascript:void(0)"
                                    title="Reset font size">A</a></li>

                            <li><a id="btn-decrease" class="changer" href="javascript:void(0)"
                                    onclick="set_font_size('decrease')" title="Decrease font size">-A</a></li>
                            <li>
                                <a href="https://markfedodisha.in/wp-admin"><span>Login</span></a>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="headerMarquee">

        <marquee>
            <?php
            $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
            $args = array(
                'post_type' => 'scroll',
                'posts_per_page' => -1,
                'order' => 'ASC'
            );
            $loop = new WP_Query($args);
            while ($loop->have_posts()) : $loop->the_post();

            ?>
                <a href="<?php the_permalink(); ?>" target="_blank"><?php the_title(); ?></a>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>

        </marquee>
    </div>


    <section class="logoHeaderSec">
        <div class="container-full">
            <div class="row">
                <div class="col-md-5 px-0">
                    <div class="logoWrap">
                        <?php dynamic_sidebar('logo') ?>
                        <h4> <?php _e('[:or] ଓଡ଼ିଶା ରାଜ୍ୟ ସମବାୟ ବାଣିଜ୍ୟ ମହାସଂଘ ଲିମିଟେଡ୍[:en] Odisha State Co-operative [:]'); ?><span><?php _e('[:or]ମାର୍କଫେଡ୍ ଓଡ଼ିଶା[:en] Marketing Federation Limited [:]'); ?> </span></h4>
                    </div>

                </div>
                <div class="col-md-7 px-0 mob-none">
                    <div class="cmm-wrapper">

                        <?php $lang = qtranxf_getLanguage();
                        if ($lang == 'en') {
                        ?>
                            <?php dynamic_sidebar('cm_logo') ?>
                        <?php } else { ?>
                            <?php dynamic_sidebar('cm_odia_logo'); ?>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Header 
        ============================================= -->
    <header id="home">
        <nav class="navbar navbar-default navbar-sticky bootsnav">

            <div class="container-full">
                <!-- Start Header Navigation -->
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
                        <i class="fa fa-bars"></i>
                    </button>
                </div>

                <div class="collapse navbar-collapse" id="navbar-menu">
                    <?php
                    wp_nav_menu(
                        array(
                            'menu' => 'Menu',
                            'theme_location' => 'main_menu',
                            'container' => 'false',
                            'menu_id'        => 'primary_menu',
                            'menu_class'     => 'nav navbar-nav navbar-center'
                        )
                    );
                    ?>
                </div>
                <div class="cmm-wrapper d-md-none">
                    <?php dynamic_sidebar('cm_logo') ?>
                </div>
            </div>
        </nav>
    </header>
    <!-- End Header -->




    <?php
    /**
     * The Header template for our theme
     *
     * Displays all of the <head> section and everything up till <div id="main">
     *
     * @package WordPress
     * @subpackage Twenty_Thirteen
     * @since Twenty Thirteen 1.0
     */
    ?>
    <!DOCTYPE html>
    <!--[if IE 7]>
<html class="ie ie7" <?php language_attributes(); ?>>
<![endif]-->
    <!--[if IE 8]>
<html class="ie ie8" <?php language_attributes(); ?>>
<![endif]-->
    <!--[if !(IE 7) & !(IE 8)]><!-->
    <html <?php language_attributes(); ?>>
    <!--<![endif]-->

    <head>
        <meta charset="<?php bloginfo('charset'); ?>">
        <meta name="viewport" content="width=device-width">
        <title><?php wp_title('|', true, 'right'); ?></title>
        <link rel="profile" href="https://gmpg.org/xfn/11">
        <link rel="pingback" href="<?php echo esc_url(get_bloginfo('pingback_url')); ?>">
        <!--[if lt IE 9]>
	<script src="<?php echo get_template_directory_uri(); ?>/js/html5.js?ver=3.7.0"></script>
	<![endif]-->

        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.3/css/fontawesome.min.css">
        <!-- Vendor CSS Files -->
        <link href="<?php echo get_template_directory_uri(); ?>/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
        <link href="<?php echo get_template_directory_uri(); ?>/vendor/icofont/icofont.min.css" rel="stylesheet">
        <link href="<?php echo get_template_directory_uri(); ?>/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
        <link href="<?php echo get_template_directory_uri(); ?>/vendor/animate.css/animate.min.css" rel="stylesheet">
        <link href="<?php echo get_template_directory_uri(); ?>/vendor/owl.carousel.min.css" rel="stylesheet">
        <link href="<?php echo get_template_directory_uri(); ?>/vendor/venobox/venobox.css" rel="stylesheet">
        <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css" media="screen">
        <!-- Template Main CSS File -->
        <!-- <link href="assets/css/style.css" rel="stylesheet"> -->
        <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/font-awesome.min.css">
        <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/calender.css">
        <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/5-t.css">
        <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/custom.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.0.1/css/font-awesome.min.css" integrity="sha512-H/zVLBHVS8ZRNSR8wrNZrGFpuHDyN6+p6uaADRefLS4yZYRxfF4049g1GhT+gDExFRB5Kf9jeGr8vueDsyBhhA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <?php wp_head(); ?>


    </head>



    <body <?php body_class(); ?>>
        <?php wp_body_open(); ?>
        <!-- ======= Top Bar ======= -->
        <div id="topbar" class="d-lg-flex align-items-center fixed-top">
            <div class="container-fluid d-flex">
                <div class="contact-info mr-auto">
                    <span>Government of Odisha | ଓଡିଶା ସରକାର</span>
                </div>
                <div class="social-links">
                    <a href="#mainContent" id="skipper" class="skip-main"><?php _e('[:en]SKIP TO MAIN CONTENT[:or]ମୁଖ୍ୟ ବିଷୟବସ୍ତୁକୁ ସ୍କିପ୍ କରନ୍ତୁ [:]'); ?> </a>
                    <a href="javascript:void(0)" role="button" id="btn-decrease" class="facebook">A-</a>
                    <a href="javascript:void(0)" role="button" id="btn-orig" class="skype">A</a>
                    <a href="javascript:void(0)" role="button" id="btn-increase" class="instagram">A+</a>

                    <a href="<?php

                                $protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
                                echo $url = $protocol . $_SERVER['HTTP_HOST'];
                                $uri = '/' . str_replace(array('/en/', '/or/', '/'), '', $_SERVER['REQUEST_URI']);
                                //echo '/esi';
                                echo _e('[:or]/en[:en]/or[:]');
                                echo $uri;
                                ?>" class="skip-main oriya"><?php _e('[:or]English[:en]ଓଡ଼ିଆ[:]'); ?></a>


                    <a href="#" class="click color green" data-color='#00725d'><span></span></a>
                    <a href="#" class="click color blue" data-color='#004572'><span></span></a>
                    <div class="login mob_log">
                        <a href="#das" class="get-started-btn scrollto">Log in</a>
                        <div class="sub_login">
                            <ul>
                                <li>
                                    <h3>IP :</h3>
                                    <div class="log_link">
                                        <a href="<?php echo get_site_url(); ?>/esisapps">Login</a>
                                        <a href="<?php echo get_site_url(); ?>/esisapps/register">Register11</a>
                                    </div>
                                </li>
                                <li>
                                    <h3>Esi Staff :</h3>
                                    <div class="log_link">
                                        <a href="<?php echo get_site_url(); ?>/esisapps">Login</a>

                                    </div>
                                </li>
                                <li>
                                    <h3>Tie-up Hospital :</h3>
                                    <div class="log_link">
                                        <a href="<?php echo get_site_url(); ?>/esisapps/ref-hos-login">Login</a>
                                    </div>
                                </li>
                                <li>
                                    <h3>Admin-login :</h3>
                                    <div class="log_link">
                                        <a href="<?php wp_login_url(); ?>">Log In</a>

                                    </div>
                                </li>
                                <!-- <li>
                          <h3>MO Seva:</h3>
                          <div class="log_link">
                            <a href="#">Login</a>
                            <a href="#">Register</a>
                          </div>
                      </li> -->

                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-top2">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-8 col-12">
                        <div class="logo">


                            <?php dynamic_sidebar('logo'); ?>

                        </div>
                    </div>
                    <div class="col-lg-4 naven">
                        <a href="https://cm.odisha.gov.in/" title="Shri Naveen Patnaik " target="_blank"><?php _e('[:en]Shri Mohan Charan Majhi[:or]ଶ୍ରୀ ମୋହନ ଚରଣ ମାଝି [:]'); ?><br>
                            <span><?php _e('[:en]Honourable Chief Minister[:or]ମାନ୍ୟବର ମୁଖ୍ୟମନ୍ତ୍ରୀ[:]'); ?> </span></a>
                        <img src="http://esis.odisha.gov.in/wp-content/uploads/2024/06/CM2.png" class="img-fluid" style="padding-top: 5px;">
                    </div>
                </div>
            </div>
        </div>
        <!-- ======= Header ======= -->

        <header id="header" class="fixed-top">
            <div class="container-fluid d-flex align-items-center justify-content-center">


                <!-- Uncomment below if you prefer to use an image logo -->
                <!-- <a href="http://115.243.153.202/esi/" class="logo mr-auto"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->

                <nav class="nav-menu d-none d-lg-flex">
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'primary',
                            'menu_class'     => 'nav-menu',
                            'menu_id'        => 'nav',
                            'container' => '',

                            //'items_wrap' => '<ul class="sub-menu">%3$s</ul>',
                        )
                    );
                    ?>


                    <div class="login">
                        <a href="javascript:void(0)" class="get-started-btn scrollto" style="height: 35px; margin-top: 5px;">Log in</a>
                        <div class="sub_login">
                            <ul>
                                <li>
                                    <h3>IP :</h3>
                                    <div class="log_link">
                                        <a href="<?php echo get_site_url(); ?>/esisapps/get_otppreview/ip" target="blank">Login</a>
                                        <!--                             <a href="<?php //echo get_site_url();
                                                                                    ?>/esisapps/register" target="blank">Register11</a> -->
                                        <a href="https://esis.odisha.gov.in/esisapps/registerip" target="blank">Register</a>
                                    </div>
                                </li>
                                <li>
                                    <h3>ESI Staff :</h3>
                                    <div class="log_link">
                                        <a href="<?php echo get_site_url(); ?>/esisapps/">Login</a>
                                    </div>
                                </li>
                                <li>
                                    <h3>Tie-Up Hospital :</h3>
                                    <div class="log_link">
                                        <a href="http://esis.odisha.gov.in/esisapps/ref-hos-login">Login</a>
                                    </div>
                                </li>
                                <li>
                                    <h3>Pharma Login :</h3>
                                    <div class="log_link">
                                        <a href="<?php echo get_site_url(); ?>/esisapps/pharma-login">LogIn</a>
                                    </div>
                                </li>

                            </ul>
                        </div>
                    </div>
                    
                </nav><!-- .nav-menu -->
            </div>
        </header><!-- End Header -->


        <!-- ======= Hero Section ======= -->
        <div class="slider_sec d-flex">
            <div class="slid_L">
                <!-- <img src="https://via.placeholder.com/1900x500"> -->
                <?php
                echo do_shortcode('[smartslider3 slider="2"]');
                ?>
            </div>
            <div class="slid_R2">
                <div class="content-item flex1-child new-mem ">
                    <!-- <header>
        <h4>Members</h4> <img src="assets/img/member1.png" alt="Important Offices" title="Important Offices"> 
        </header> -->
                    <!-- Important offices Section block starts -->
                    <div class="important-offices-data">
                        <div class="single-item-text single-item-text1" id="style-2">
                            <!--              <div class="twrapper1">
                <div class="t-image">
                    <img src="wp-content/uploads/2023/05/images.jpg" alt="">
                </div>
               <div class="txt">
                  <h3><?php _e('[:en]Shri Sarada Prasad Nayak[:or]ଶ୍ରୀ ସାରଦା ପ୍ରସାଦ ନାୟକ [:]'); ?></h3>
                  <h4><?php _e('[:en]Honble Cabinet Minister; ESI [:or]ମାନ୍ୟବର କ୍ୟାବିନେଟ୍ ମନ୍ତ୍ରୀ[:]'); ?></h4>
               </div>           
             </div> -->
                            <!--              <div class="twrapper1">
              <div class="t-image">
                <img src="wp-content/uploads/2023/01/ias-gopalan-1.jpg" alt="">
               </div>
               <div class="txt">
                  <h3><?php _e('[:en]Shri Santhanagopalan R., IAS[:or]ଶ୍ରୀ ସନ୍ଥାନାଗୋପାଲାନ୍ ଆର, ଆଇ.ଏ.ସ[:]'); ?></h3>
                  <h4><?php _e('[:en]Principal Secretary, Labour &amp; ESI <br> Department[:or]ମୁଖ୍ୟ ସଚିବ, ଶ୍ରମ ଏବଂ ESI <br> ବିଭାଗ[:]'); ?></h4>
               </div>           
             </div> -->

                            <div class="twrapper1">
                                <div class="t-image">
                                    <img src="wp-content/uploads/2024/05/chitra.jpg" alt="">
                                </div>
                                <div class="txt">
                                    <h3><?php _e('[:en]Chithra Arumugam, IAS, [:or]ଚିତ୍ରା ଅରୁମୁଗମ୍  ଆଇ.ଏ.ସ[:]'); ?></h3>
                                    <h4><?php _e('[:en]Principal Secretary, Labour &amp; ESI <br> Department[:or]ମୁଖ୍ୟ ସଚିବ, ଶ୍ରମ ଏବଂ ESI <br> ବିଭାଗ[:]'); ?></h4>
                                </div>
                            </div>

                            <div class="twrapper1">
                                <div class="t-image">
                                    <img src="/wp-content/uploads/2025/01/madhumita.jpg" alt="">
                                </div>
                                <div class="txt">
                                    <h3><?php _e('[:en]Madhumita Nayak, OAS (SAG)[:or]ମଧୁମିତା ନାୟକ[:]'); ?></h3>
                                    <h4><?php _e('[:en] Director, ESI Scheme[:or]ନିର୍ଦ୍ଦେଶକ, ESI ଯୋଜନା [:]'); ?></h4>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
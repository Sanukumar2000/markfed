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
    <!-- ====Calendar CSS=== -->
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/evo-calendar.css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/evo-calendar.min.css">
    <link rel="stylesheet" href="<?php //echo get_template_directory_uri(); 
                                    ?>/css/demo.css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/evo-calendar.midnight-blue.css">
    <!-- <link href="style.css" rel="stylesheet"> -->
    <link href="<?php echo get_template_directory_uri(); ?>/css/responsive.css" rel="stylesheet" />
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

                            <li> <a href="<?php
                                            //$url = site_url();
                                            $protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
                                            echo $url = $protocol . $_SERVER['HTTP_HOST'];
                                            $uri = '/' . str_replace(array('/markfed/en/', '/markfed/or/', '/markfed/'), '', $_SERVER['REQUEST_URI']);
                                            echo '/markfed';
                                            echo _e('[:or]/en[:en]/or[:]');
                                            echo $uri; ?>"
                                    class="skip-main oriya"><?php _e('[:or]English[:en]ଓଡ଼ିଆ[:]'); ?></a>
                            </li>

                            <!-- <li><a href="https://markfedodisha.in/markfed2/or//"
                                    class="skip-main oriya"><span>ଓଡ଼ିଆ</span></a>
                            </li> -->
                            <li><a id="btn-increase" class="changer" onclick="set_font_size('increase')"
                                    href="javascript:void(0)" title="Increase font size">+A</a></li>

                            <li><a id="btn-orig" class="changer" onclick="set_font_size('')" href="javascript:void(0)"
                                    title="Reset font size">A</a></li>

                            <li><a id="btn-decrease" class="changer" href="javascript:void(0)"
                                    onclick="set_font_size('decrease')" title="Decrease font size">-A</a></li>
                            <li>
                                <a href="javascript:void(0)" onclick="scrollto('main_content')"><span>Login</span></a>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <section class="logoHeaderSec">
        <div class="container-full">
            <div class="row">
                <div class="col-md-5 px-0">
                    <div class="logoWrap">
                        <?php dynamic_sidebar('logo') ?>
                        <!-- <h4>Odisha State Co-operative <span> Marketing Federation Limited</span></h4> -->
                        <h4> <?php _e('[:or] ଓଡ଼ିଶା ରାଜ୍ୟ ସମବାୟ ବାଣିଜ୍ୟ ମହାସଂଘ ଲିମିଟେଡ୍[:en] Odisha State Co-operative [:]'); ?><span><?php _e('[:or]ମାର୍କଫେଡ୍ ଓଡ଼ିଶା[:en] Marketing Federation Limited [:]'); ?> </span></h4>

                    </div>
                </div>
                <div class="col-md-7 px-0 mob-none">
                    <div class="cmm-wrapper">
                        <?php // dynamic_sidebar('cm_logo') 
                        ?>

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

    <div class="breadcrumb-area text-center shadow dark bg-fixed text-light"
        style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/inner-banner1.jpg);">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <h1><?php the_title(); ?></h1>
                    <ul class="breadcrumb">
                        <li><a href="<?php echo home_url(); ?>"><i
                                    class="fas fa-home"></i><?php _e('[:or]ମୂଳ ପୃଷ୍ଠା[:en]Home[:]'); ?></a></li>
                        <li class="active"><?php the_title(); ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
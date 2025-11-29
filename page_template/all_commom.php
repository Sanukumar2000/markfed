<?php

/**
 * Template Name: All Commom Page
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
		    if($pid == 17){   
		?>

<section>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="site-heading text-center">
                    <h2>Statutes (Act/ Rule)</h2>
                </div>
            </div>
            <div class="col-lg-12 text-center mb-3">
                <button type="button" class="tab-btn act-btn active">ACT</button>
                <button type=" button" class="tab-btn rule-btn">RULES</button>
            </div>
        </div>
    </div>
    <div class="container act-row">
        <div class="row">
            <?php
                $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
                $args = array(
                 'post_type' => 'act',
                 'posts_per_page' => -1,
                 'order' => 'ASC' 
               );
               $no = 1;
                $loop = new WP_Query( $args );
                while ( $loop->have_posts() ) : $loop->the_post();
               ?>
            <div class="col-lg-3">
                <div class="sub-details">
                    <div class="act-rule"><?php echo $no++?></div>
                    <h6><?php the_title(); ?></h6>
                    <span><strong>Publish Date : </strong><?php echo the_date('Y-m-d'); ?></span>
                    <a href="<?php echo the_field('pdf'); ?>" target="_blank">Download</a>
                </div>
            </div>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
        </div>
    </div>

    <div class="container rule-row">
        <div class="row ">
            <?php
                $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
                $args = array(
                 'post_type' => 'rule',
                 'posts_per_page' => -1,
                 'order' => 'ASC' 
               );
               $no = 1;
                $loop = new WP_Query( $args );
                while ( $loop->have_posts() ) : $loop->the_post();
               ?>
            <div class="col-lg-3 cstm-bd-col">
                <div class="sub-details">
                    <div class=" act-rule"><?php echo $no++?></div>
                    <h6><?php the_title(); ?></h6>
                    <span><strong>Publish Date :</strong> <?php echo the_date('Y-m-d'); ?></span>
                    <a href="<?php echo the_field('pdf'); ?>" target="_blank">Download</a>
                </div>
            </div>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
        </div>
    </div>
</section>
<?php  } elseif( $pid == 21)
        { ?>
<div class="contact-area default-padding">
    <div class="container-full">
        <div class="contact-items">
            <div class="row align-center">
                <div class="col-lg-3 contact-info">
                    <ul>
                        <li>
                            <h4>Our Location</h4>
                            <span>Bhubaneswar Railway Sta Rd, Budheswari Colony, Laxmisagar, Bhubaneswar, Odisha
                                751006</span>
                        </li>
                        <li>
                            <h4>Phone</h4>
                            <span>+91 67-4350-1399 <br>+91 67-4350-1518</span>
                        </li>
                        <li>
                            <h4>Email</h4>
                            <span>markfert@rediffmail.com<br>odishamarkfed@gmail.com</span>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-5">
                    <div class="form-content">
                        <h2>Leave a message</h2>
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
                                        Send Now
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

<?php  } elseif( $pid == 45)
        { ?>
<section>
    <div class="container">
        <div class="row">

            <div class="col-lg-12">
                <div class="site-heading text-center">
                    <h2>Area Office Location Details</h2>
                </div>
            </div>

            <div class="col-md-3 cstm-bd-col">
                <div class="area-wrapper">
                    <h4>Jharsuguda</h4>
                    <p>
                        <span> At -Goudpada ,Post-Sarbahal.Ps-jharsuguda,</span>
                        <span>Near Kalyani Transport</span>
                        <span>768201</span>
                    </p>
                </div>
            </div>
            <div class="col-md-3 cstm-bd-col">
                <div class="area-wrapper">
                    <h4>Boudh</h4>
                    <p>
                        <span> At/po- Nuasahi,</span>
                        <span>In front of collector officeNuasahi, Boudh</span>
                        <span>762014</span>
                    </p>
                </div>
            </div>
            <div class="col-md-3 cstm-bd-col">
                <div class="area-wrapper">
                    <h4>Jeypore</h4>
                    <p>
                        <span> Raju Street, Jeypore ,</span>
                        <span>Near Panchanana Temple</span>
                        <span>764001</span>
                    </p>
                </div>
            </div>
            <div class="col-md-3 cstm-bd-col">
                <div class="area-wrapper">
                    <h4>Balasore</h4>
                    <p>
                        <span> Bampada,Chhanpur,</span>
                        <span>Near by industrial Police station, Near side of Central Warehouse</span>
                        <span>756056</span>
                    </p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3 cstm-bd-col">
                <div class="area-wrapper">
                    <h4>Baripada</h4>
                    <p>
                        <span> Convent Road, Prafulla Nagar,</span>
                        <span>Baripada Railway Station </span>
                        <span>757001</span>
                    </p>
                </div>
            </div>
            <div class="col-md-3 cstm-bd-col">
                <div class="area-wrapper">
                    <h4>Bhadrak</h4>
                    <p>
                        <span> RMC campou , Bhadrak,</span>
                        <span>Opposite side of rural police station</span>
                        <span>756100</span>
                    </p>
                </div>
            </div>
            <div class="col-md-3 cstm-bd-col">
                <div class="area-wrapper">
                    <h4>Jajpur</h4>
                    <p>
                        <span> Vyasangar, Jajpur Road,</span>
                        <span>Near Gandhi Engineering, Jajpur Road</span>
                        <span>755019</span>
                    </p>
                </div>
            </div>
            <div class="col-md-3 cstm-bd-col">
                <div class="area-wrapper">
                    <h4>Jagannathpur</h4>
                    <p>
                        <span> Markfed Odisha Jagannathpur, Mandiapalli Square,</span>
                        <span>Near FCI </span>
                        <span>760007</span>
                    </p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3 cstm-bd-col">
                <div class="area-wrapper">
                    <h4>Rayagada</h4>
                    <p>
                        <span>Gandhi Nagar 3rd Ln, OMP Rd, Rayagada, Odisha 765001,</span>
                        <span>Hotel Tejasvi International</span>
                        <span>765001</span>
                    </p>
                </div>
            </div>
            <div class="col-md-3 cstm-bd-col">
                <div class="area-wrapper">
                    <h4>Balangir</h4>
                    <p>
                        <span> At- Manoharpur, po/dist- Balangir (odisha),</span>
                        <span>Circuit House Road , Near SBI ATM Manoharpur</span>
                        <span>768201</span>
                    </p>
                </div>
            </div>
            <div class="col-md-3 cstm-bd-col">
                <div class="area-wrapper">
                    <h4>Sambalpur</h4>
                    <p>
                        <span> Munga para, Khetrajpur, Sambalpur, Odisha</span>
                        <span>Near sai Mandir , AND Brahma kumaris khetrajpur</span>
                        <span>768003</span>
                    </p>
                </div>
            </div>
            <div class="col-md-3 cstm-bd-col">
                <div class="area-wrapper">
                    <h4>Bargarh</h4>
                    <p>
                        <span> Bhatli road,danadar fartilisers plant, Bargarh,</span>
                        <span>Bhatli,dang</span>
                        <span>768038</span>
                    </p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3 cstm-bd-col">
                <div class="area-wrapper">
                    <h4>Sundargarh</h4>
                    <p>
                        <span>Rangadhipa,Sundargarh ,</span>
                        <span>Near govt. College</span>
                        <span>770002</span>
                    </p>
                </div>
            </div>
            <div class="col-md-3 cstm-bd-col">
                <div class="area-wrapper">
                    <h4>Bhawanipatna, kalahandi</h4>
                    <p>
                        <span> Irrigation colony,bhawanipatna,</span>
                        <span>Land no 12,bhawanipatna</span>
                        <span>766001</span>
                    </p>
                </div>
            </div>
            <div class="col-md-3 cstm-bd-col">
                <div class="area-wrapper">
                    <h4>Puri-Jatni AO </h4>
                    <p>
                        <span> OSCMF Jatni, khordha,</span>
                        <span>In front of Veterinary Dispensary, Jatni</span>
                        <span>752050</span>
                    </p>
                </div>
            </div>
            <div class="col-md-3 cstm-bd-col">
                <div class="area-wrapper">
                    <h4>Cuttack, Sikharpur</h4>
                    <p>
                        <span>Area office Markfed Cuttack, At post Nayabazar, Cuttack 04,</span>
                        <span>Bhubaneswar to Chandikhol Sikharpur, Cuttack East , Mahandivihaar</span>
                        <span>753004</span>
                    </p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3 cstm-bd-col">
                <div class="area-wrapper">
                    <h4>Keonjhar</h4>
                    <p>
                        <span>Mining road, Near manoj manjari sishu vabhan,</span>
                        <span>Near Jamuhota colony</span>
                        <span>758001</span>
                    </p>
                </div>
            </div>
            <div class="col-md-3 cstm-bd-col">
                <div class="area-wrapper">
                    <h4>Angul</h4>
                    <p>
                        <span> RCMS Campus Hakimpada, </span>
                        <span>Near Weekly Market</span>
                        <span>759143</span>
                    </p>
                </div>
            </div>
            <div class="col-md-3 cstm-bd-col">
                <div class="area-wrapper">
                    <h4>Nuapada</h4>
                    <p>
                        <span>Nilasyla Nagar,</span>
                        <span>Agriculture colony</span>
                        <span>766105</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php  } elseif( $pid == 59)
        { ?>
<section>
    <div class="container">
        <div class="row">
            <!-- <div class="col-lg-12">
                <div class="site-heading text-center">
                    <h2>News, Tenders</h2>
                </div>
            </div> -->
            <div class="col-lg-12 text-center mb-3">
                <button type="button" class="tab-btn act-btn active">News</button>
                <button type=" button" class="tab-btn rule-btn">Tenders</button>
            </div>
        </div>
    </div>
    <div class="container act-row">
        <div class="row">
            <div class="col-lg-12">
            <table class="table table-bordered table-striped example">
                    <thead>
                        <tr>
                            <th scope="col">Sl no.</th>
                            <th scope="col">Subject</th>
                            <th scope="col">File</th>
                            <th scope="col">Publish Date</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
                $args = array(
                 'post_type' => 'news',
                 'posts_per_page' => -1,
                 'order' => 'ASC' 
               );
               $no=1;
                $loop = new WP_Query( $args );
                while ( $loop->have_posts() ) : $loop->the_post();
               ?>

                        <tr>
                            <th scope="row"><?php echo $no++?></th>
                            <td><?php the_title(); ?></td>
                            <td><a href="<?php echo the_field('pdf'); ?>" target="_blank">Download</a></td>
                            <td><?php echo the_date('d-m-Y'); ?></td>
                        </tr>
                        <?php endwhile; ?>
                        <?php wp_reset_postdata(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="container rule-row">
        <div class="row ">

            <div class="col-lg-12 cstm-bd-col">
            <table class="table table-bordered table-striped example">
                    <thead>
                        <tr>
                            <th scope="col">Sl no.</th>
                            <th scope="col">Subject</th>
                            <th scope="col">File</th>
                            <th scope="col">Publish Date</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
                $args = array(
                 'post_type' => 'tender',
                 'posts_per_page' => -1,
                 'order' => 'ASC' 
               );
               $no=1;
                $loop = new WP_Query( $args );
                while ( $loop->have_posts() ) : $loop->the_post();
               ?>

                        <tr>
                            <th scope="row"><?php echo $no++?></th>
                            <td><?php the_title(); ?></td>
                            <td><a href="<?php echo the_field('pdf'); ?>" target="_blank">Download</a></td>
                            <td><?php echo the_date('d-m-Y'); ?></td>
                        </tr>
                        <?php endwhile; ?>
                        <?php wp_reset_postdata(); ?>
                    </tbody>
                </table>
                </table>
            </div>
        </div>
    </div>

</section>
<?php } ?>




<?php endwhile; ?>
<?php
//get_sidebar();
get_footer();
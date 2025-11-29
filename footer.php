<?php

/**
 * The template for displaying the footer
 *
 * Contains footer content and the closing of the #main and #page div elements.
 *
 * @package WordPress
 * @subpackage Twenty_Thirteen
 * @since Twenty Thirteen 1.0
 */
?>

</div><!-- #main -->
<footer class="bg-dark text-light">
    <!-- Fixed Shape -->
    <div class="fixed-shape">
        <img src="<?php echo get_template_directory_uri(); ?>/images/shape/2.png" alt="Shape">
    </div>
    <!-- Fixed Shape -->
    <div class="container">
        <div class="f-items default-padding">
            <div class="row">


                <div class="col-lg-4 col-md-6 item">
                    <div class="f-item about">
                        <?php dynamic_sidebar('logo') ?>
                        <!-- <a href="index.html"><img src="<?php echo get_template_directory_uri(); ?>/images/logo.jpg" alt="Logo"></a> -->
                        <p><?php _e('[:or]ମାର୍କଫେଡ୍-ଓଡିଶା ରାସାୟନିକ ବାୟୋ ସାର ଏବଂ କୀଟନାଶକ କ୍ରୟ ତଥା ବିତରଣ ଭଳି ବିଭିନ୍ନ ଉପାୟରେ ରାଜ୍ୟ କୃଷକମାନଙ୍କୁ ଗୁଣାତ୍ମକ ସେବା ଯୋଗାଇଥାଏ |[:en]MARKFED-Odisha provides qualitative services to Farmers of the state in different ways like procurement & distribution of chemical bio-fertilizers & pesticides.[:]'); ?>

                        </p>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6 item">
                    <div class="f-item link">
                        <h4 class="widget-title"> <?php _e('[:or]ଦ୍ରୁତ ଲିଙ୍କ୍ [:en]Quick Links[:]'); ?></h4>

                        <?php
                        wp_nav_menu(
                            array(
                                'theme_location' => 'quick-links',
                            )
                        );
                        ?>
                    </div>
                </div>


                <div class="col-lg-3 col-md-6 item">
                    <div class="f-item link">
                        <h4 class="widget-title"> <?php _e('[:or]ଗୁରୁତ୍ୱପୂର୍ଣ୍ଣ ଲିଙ୍କ୍ [:en]Important Links[:]'); ?></h4>

                        <?php
                        wp_nav_menu(
                            array(
                                'theme_location' => 'imp-links',
                            )
                        );
                        ?>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 item">
                    <div class="f-item">
                        <h4 class="widget-title"><?php _e('[:or]ଯୋଗାଯୋଗ[:en]Contact Info [:]'); ?></h4>
                        <div class="address">
                            <ul>
                                <li>
                                    <strong> <?php _e('[:or]ଠିକଣା:[:en]Address:[:]'); ?></strong>
                                    <?php _e('[:or]ଭୁବନେଶ୍ୱର ରେଲୱେ ଷ୍ଟା ଆରଡି, ବୁଦ୍ଧେଶ୍ୱରୀ କଲୋନୀ, ଲକ୍ଷ୍ମୀସାଗର, ଭୁବନେଶ୍ୱର, ଓଡିଶା 751006[:en]Bhubaneswar Railway Sta Rd,
                                            Budheswari Colony,
                                            Laxmisagar, Bhubaneswar,
                                            Odisha 751006[:]'); ?>

                                </li>
                                <li>
                                    <strong><?php _e('[:or]ଇମେଲ୍:[:en]Email:[:]'); ?></strong>
                                    <a href="mailto:odishamarkfed@gmail.com"> odishamarkfed@gmail.com</a>
                                </li>
                                <li>
                                    <strong>Phone: </strong>
                                    <a href="#"> +123 456 7890</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <div class="row">
                <div class="col-md-6">

                    <p>Copyright &copy; 2024. Designed by <a href="#">Markfed</a></p>
                </div>
                <div class="col-md-6 text-right link">
                    <p>Developed by Oasys Tech Solutions Pvt.Ltd. & Maintained by NSIC</p>
                </div>
            </div>
        </div>
    </div>
</footer>

<div class=" modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="container">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="image-view">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/non-corporate/nc1.jpg"
                                    alt="">
                                <h3><a href="<?php echo home_url(); ?>/gallery/">Non Corporate</a></h3>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="image-view">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/corporate/c1.jpg" alt="">
                                <h3><a href="<?php echo home_url(); ?>/gallery/">Corporate</a></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div><!-- #page -->


<!-- jQuery Frameworks
        ============================================= -->
<script src="<?php //echo get_template_directory_uri(); 
                ?>/js/jquery-1.12.4.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/popper.min.js"></script>
<script src="<?php //echo get_template_directory_uri(); 
                ?>/js/bootstrap.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/equal-height.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/jquery.appear.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/jquery.easing.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/jquery.magnific-popup.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/modernizr.custom.13711.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/owl.carousel.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/wow.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/progress-bar.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/isotope.pkgd.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/imagesloaded.pkgd.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/count-to.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/YTPlayer.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/jquery.nice-select.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/bootsnav.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/main.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script defer src="https://www.lfaodisha.nic.in/js_home/jquery.flexslider.js?version=3.0"></script>

<script src="<?php echo get_template_directory_uri(); ?>/js/evo-calendar.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/demo.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/evo-calendar.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/calendar.js"></script>



<script>
    $(function() {
        $('.marquee').marquee({
            speed: 20,
            gap: 0,
            delayBeforeStart: 0,
            direction: 'left',
            duplicated: true,
            pauseOnHover: true
        });
        $('.marquee1').marquee({
            speed: 15,
            gap: 0,
            delayBeforeStart: 0,
            direction: 'up',
            duplicated: true,
            pauseOnHover: true
        });
    });
</script>

<!-- Calendar Holiday Call -->
<script>
    $(document).ready(function() {
        $("#demoEvoCalendar").evoCalendar({
            format: "MM dd, yyyy",
            titleFormat: "MM",
            calendarEvents: [{
                    id: "sKn89hi",
                    //date: [ today.getMonth() + 1 + "/" + week_date.start + "/" + today.getFullYear(), today.getMonth() + 1 + "/" + week_date.end + "/" + today.getFullYear() ],
                    type: "event"
                },

                <?php
                $args = array(
                    'posts_per_page' => -1,
                    'post_type' => 'holidaylist',
                    'order'  => 'DESC'
                );
                $loop = new WP_Query($args);
                if ($loop->have_posts()) : while ($loop->have_posts()) : $loop->the_post();

                        echo '{';  ?>
                        id: "in8bha4",
                        name: "<?php echo the_field('holiday_name'); ?>",
                        description: "<?php echo the_field('holiday_date'); ?>",
                        date: "<?php echo the_field('holiday_day'); ?>",
                        type: "holiday",
                        <?php echo '},'; ?>
                <?php endwhile;
                endif;
                wp_reset_postdata(); ?>
            ]
        });


        $("[data-set-theme]").click(function(b) {
            a(b.target);
        });
        $("#addBtn").click(function(a) {
            curAdd = getRandom(events.length);
            $("#demoEvoCalendar").evoCalendar("addCalendarEvent", events[curAdd]);
            active_events.push(events[curAdd]);
            events.splice(curAdd, 1);
            if (0 === events.length) a.target.disabled = !0;
            if (active_events.length > 0) $("#removeBtn").prop("disabled", !1);
        });
        $("#removeBtn").click(function(a) {
            curRmv = getRandom(active_events.length);
            $("#demoEvoCalendar").evoCalendar("removeCalendarEvent", active_events[curRmv].id);
            events.push(active_events[curRmv]);
            active_events.splice(curRmv, 1);
            if (0 === active_events.length) a.target.disabled = !0;
            if (events.length > 0) $("#addBtn").prop("disabled", !1);
        });
        a($("[data-set-theme]")[defaultTheme]);

        function a(a) {
            var b = a.dataset.setTheme;
            $("[data-set-theme]").removeClass("active");
            $(a).addClass("active");
            $("#demoEvoCalendar").evoCalendar("setTheme", b);
        }
        var b = getRandom($("[data-settings]").length);
        var c = $("[data-settings]")[b];
        var d = getRandom($("[data-method]").length);
        var e = $("[data-method]")[d];
        var f = getRandom($("[data-event]").length);
        var g = $("[data-event]")[f];
        showSettingsSample($(c).data().settings);
        showMethodSample($(e).data().method);
        showEventSample($(g).data().event);
        $("[data-settings]").on("click", function(a) {
            var b = $(a.target).closest("[data-settings]");
            var c = b.data().settings;
            showSettingsSample(c);
        });
        $("[data-method]").on("click", function(a) {
            var b = $(a.target).closest("[data-method]");
            var c = b.data().method;
            showMethodSample(c);
        });
        $("[data-event]").on("click", function(a) {
            var b = $(a.target).closest("[data-event]");
            var c = b.data().event;
            showEventSample(c);
        });
    });
</script>


<!-- Statutes (Act/ Rule)  Tab-->
<script>
    $(document).ready(function() {
        $('.act-btn').click(function() {
            $('.act-row').show();
            $('.rule-row').hide();
            $('.act-btn').addClass('active');
            $('.rule-btn').removeClass('active');
        });

        $('.rule-btn').click(function() {
            $('.rule-row').show();
            $('.act-row').hide();
            $('.rule-btn').addClass('active');
            $('.act-btn').removeClass('active');
        });

    });
</script>

<!-- Employees tab-->
<script>
    $(document).ready(function() {
        $('.govt-staff-btn').click(function() {
            $('.govt-staff-row').show();
            $('.markfed-staff-row').hide();
            $('.govt-staff-btn').addClass('active');
            $('.markfed-staff-btn').removeClass('active');
        });

        $('.markfed-staff-btn').click(function() {
            $('.markfed-staff-row').show();
            $('.govt-staff-row').hide();
            $('.markfed-staff-btn').addClass('active');
            $('.govt-staff-btn').removeClass('active');
        });

    });
</script>
<!-- button Increase & Decrease -->
<script>
    var $affectedElements = $("p,span,a,h3,h4,div,i,td");

    $affectedElements.each(function() {
        var $this = $(this);
        $this.data("orig-size", $this.css("font-size"));
    });

    $("#btn-increase").click(function() {
        changeFontSize(1);
    })

    $("#btn-decrease").click(function() {
        changeFontSize(-1);
    })

    $("#btn-orig").click(function() {
        $affectedElements.each(function() {
            var $this = $(this);
            $this.css("font-size", $this.data("orig-size"));
        });
    })

    function changeFontSize(direction) {
        $affectedElements.each(function() {
            var $this = $(this);
            $this.css("font-size", parseInt($this.css("font-size")) + direction);
        });
    }
</script>


<script>
    jQuery(document).ready(function($) {
        $('.team_members').slick({
            infinite: true,
            vertical: true,
            autoplay: true,
            autoplaySpeed: 2000,
            slidesToShow: 1,
            slidesToScroll: 1
        });
    });
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    jQuery(document).ready(function($) {
        const $teamMembers = $('.team_members');
        const $members = $teamMembers.children('.team_member');
        const scrollSpeed = 2000; // Time in ms between scrolls

        let index = 0;
        let scrollInterval;

        function scrollTeamMembers() {
            $members.each(function(i, el) {
                $(el).css('transform', `translateY(-${index * 100}%)`);
            });

            index++;
            if (index >= $members.length) {
                index = 0; // Reset to the first item after the last one
            }
        }

        // Start scrolling
        function startScrolling() {
            scrollInterval = setInterval(scrollTeamMembers, scrollSpeed);
        }

        // Stop scrolling
        function stopScrolling() {
            clearInterval(scrollInterval);
        }

        // Start scrolling on page load
        startScrolling();

        // Stop scrolling on hover and resume on mouse leave
        $teamMembers.hover(stopScrolling, startScrolling);
    });
</script>
<!-- <script>
    document.getElementById("showFormBtn").onclick = function() {
        document.getElementById("myForm").style.display = "block";
    };
    document.getElementById("myForm").addEventListener("submit", function(event) {
        event.preventDefault();
        let name = document.getElementById("name").value;
        let message = document.getElementById("message").value;
        document.getElementById("myForm").style.display = "none";
        document.getElementById("result").innerHTML = `
                <div class="card">
                    <h3>${name}</h3>
                   
                    <p><strong>Message:</strong> ${message}</p>
                </div>
            `;
    });
</script> -->

<!-- <script>
    // Show form when button is clicked
    document.getElementById("showFormBtn").onclick = function() {
        document.getElementById("myForm").style.display = "block";
    };

    // Handle multiple submissions
    document.getElementById("myForm").addEventListener("submit", function(event) {
        event.preventDefault();

        let name = document.getElementById("name").value;
        let message = document.getElementById("message").value;

        // Hide form after submit
        document.getElementById("myForm").style.display = "none";

        // Create a new card each time
        let newCard = document.createElement("div");
        newCard.classList.add("card");
        newCard.style.marginTop = "20px";
        newCard.style.padding = "15px";
        newCard.style.border = "1px solid #ccc";
        newCard.style.borderRadius = "10px";
        newCard.style.background = "#f7f7f7";

        newCard.innerHTML = `
            <h3>${name}</h3>
            <p><strong>Message:</strong> ${message}</p>
        `;

        // Append card to result DIV
        document.getElementById("result").appendChild(newCard);

        // Reset form for next entry
        document.getElementById("myForm").reset();
    });
</script> -->

<?php wp_footer(); ?>
</body>

</html>
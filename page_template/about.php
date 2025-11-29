<?php

/**
 * Template Name: About Page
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

<!-- <div class="container">
    <div class="row">
        <h3><?php the_title(); ?></h3>
        <div class="comm_cont">
            <?php the_content(); ?>
        </div>
    </div>
</div> -->

<!-- Star About Area
    ============================================= -->
<section class="about-markfed about-content-area single-thumb overflow-hidden inc-shape">
    <div class="container">
        <div class="row">

            <div class="col-lg-6 info">
                <div class="content">
                    <h2 class="area-title"> <?php _e('[:or]ମାର୍କଫେଡ୍ ବିଷୟରେ[:en]About Markfed[:]');?></h2>

                    <p><?php _e('[:or]ଓଡ଼ିଶା ରାଜ୍ୟ ସମବାୟ ମାର୍କେଟିଂ ଫେଡେରେସନ୍ ଲିମିଟେଡ୍ (ମାର୍କଫେଡ୍) ପୂର୍ବରୁ ଓଡ଼ିଶା ଭାବରେ ଜଣାଶୁଣା | 
                            ରାଜ୍ୟ ସମବାୟ ମାର୍କେଟିଂ ସୋସାଇଟି | 1949 ମସିହାରେ ବିହାର-ଓଡ଼ିଶା ସମବାୟ ସମିତି ଅଧୀନରେ ପଞ୍ଜିକୃତ ହୋଇଥିଲା | 
                            ସମାଜ ଅଧିନିୟମ, 1935 11/06/1949 ପରଠାରୁ ଏହା କାର୍ଯ୍ୟ ଆରମ୍ଭ କଲା | ସମାଜର ନାମ ଥିଲା | 
                            11/05/1976 ପରଠାରୁ ଓଡ଼ିଶା ରାଜ୍ୟ ସମବାୟ ମାର୍କେଟିଂ ଫେଡେରେସନ୍ (OSCMF) ଲିମିଟେଡ୍ ରେ ସଂଶୋଧିତ ଏବଂ 
                            ନିମ୍ନଲିଖିତ କ୍ଷେତ୍ରରେ ଗୁଣାତ୍ମକ ସେବା ପ୍ରଦାନ କରିବାକୁ ବାଧ୍ୟତାମୂଳକ: -[:en]Odisha State Co-Operative Marketing Federation Ltd. (MARKFED) was previously known as Orissa 
                            State Co-op Marketing Society. Registered in the year 1949 under Bihar-Orissa Co-operative 
                            Societies Act,1935. It Started functioning since 11/06/1949. The The name of the society was 
                            amended to Orissa State Co-operative Marketing Federation (OSCMF) Ltd. since 11/05/1976 and 
                            mandated to provide qualitative service in the following fields like :-[:]');?>
                    </p>

                </div>
            </div>

            <div class="col-lg-6">
                <div class="thumb">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/about.jpg" alt="Thumb">
                </div>
            </div>

            <div class="col-lg-12 about-top-col">
                <p><?php _e('[:or]ମାର୍କଫେଡ୍-ଓଡିଶା ବିଭିନ୍ନ ଉପାୟରେ ରାଜ୍ୟ କୃଷକମାନଙ୍କୁ ଗୁଣାତ୍ମକ ସେବା ଯୋଗାଏ | 
                        ରାସାୟନିକ ବାୟୋ ସାର ଏବଂ କୀଟନାଶକ କ୍ରୟ ଏବଂ ବଣ୍ଟନ | ମାର୍କଫେଡ୍ ଅତିରିକ୍ତ କ୍ରୟ କରେ | 
                        ଚାଷୀଙ୍କ ଠାରୁ ଡାଲି ଏବଂ ତେଲ ମଞ୍ଜି ମୂଲ୍ୟ ସହାୟତା ଯୋଜନା (PSS) ସେମାନଙ୍କୁ ଉଚିତ ମୂଲ୍ୟ ଦେଇ | 
                        ସେମାନଙ୍କର ଉତ୍ପାଦଗୁଡ଼ିକର ମାର୍କଫେଡ୍ର ପ୍ରାଥମିକ ବ୍ୟବସାୟ ହେଉଛି ଚାଷୀଙ୍କୁ ଆବଶ୍ୟକ ସମୟରେ ସାର ଯୋଗାଇବା | 
                        ‘ବି’ ଉପାଦାନ ଅନ୍ତର୍ଗତ ସମବାୟ ସମିତି ମାଧ୍ୟମରେ |[:en]MARKFED-Odisha provides qualitative services to Farmers of the state in different ways like 
                        procurement & distribution of chemical bio-fertilizers & pesticides. MARKFED procures surplus 
                        pulses & oil seeds from the farmers Under Price Support Scheme (PSS) by giving them fair price 
                        of their produce. The primary business of MARKFED is to supply fertilizers to the farmers at the time of their need 
                        through the Cooperative Societies under ‘B’ component.[:]');?>
                </p>
            </div>

        </div>
    </div>
</section>
<!-- End About Area -->


<section class="manpower-sec bg-gradient-green about-content-area single-thumb overflow-hidden inc-shape">
    <div class="container">
        <div class="row">


            <div class="col-lg-6">
                <img src="<?php echo get_template_directory_uri(); ?>/images/manpower.jpg" alt="Thumb">
            </div>

            <div class="col-lg-6 info">
                <div class="content">
                    <h2 class="area-title"><?php _e('[:or]ମାନବ ଶକ୍ତି[:en]Manpower Strength [:]');?></h2>

                    <p>
                        <?php _e('[:or]ଆରସିଏସ୍ (ଓ), ଭୁବନେଶ୍ୱର ଭିଡିଓ ଅର୍ଡର ନମ୍ବର 7934 02/03/2009 କର୍ମଚାରୀଙ୍କୁ ଅନୁମୋଦନ କରିଛି 
                            ମାର୍କଫେଡ୍ ର ଶକ୍ତି 371 ପର୍ଯ୍ୟନ୍ତ ସୀମିତ | MARKFED ର 126 ୟୁନିଟ୍ ଅଛି | କିନ୍ତୁ, ବର୍ତ୍ତମାନର କର୍ମଚାରୀ | 
                            RCS (O), ଭୁବନେଶ୍ୱର ଏବଂ 371 ର ଅନୁମୋଦିତ ଶକ୍ତି ବିରୁଦ୍ଧରେ ଶକ୍ତି କେବଳ 121 | 
                            ମୋଟ ଖାଲି ହେଉଛି 250 |[:en]The RCS(O), Bhubaneswar vide order No. 7934 dated 02/03/2009 has approved the staff 
                            strength of MARKFED limiting to 371. MARKFED has 126 units. But, the present staff 
                            strength is only 121 against sanctioned strength of 371 by RCS(O), Bhubaneswar and 
                            total vacany is 250.[:]');?> </p>

                    <div class=" row achivement">
                        <div class="col-lg-6 achivement-wrapper">
                            <div class="fun-fact">
                                <div class="counter">
                                    <div class="timer" data-to="371" data-speed="5000">371</div>
                                </div>
                                <span class="medium"><?php _e('[:or]ଅନୁମୋଦିତ ଶକ୍ତି[:en]Approved Strength [:]');?>
                                </span>
                            </div>
                        </div>
                        <div class="col-lg-6 achivement-wrapper">
                            <div class="fun-fact">
                                <div class="counter">
                                    <div class="timer" data-to="19" data-speed="5000">121</div>
                                </div>
                                <span class="medium">
                                    <?php _e('[:or]ବିଦ୍ୟମାନ ଅବସ୍ଥାନ[:en]Existing Position[:]');?></span>
                            </div>
                        </div>
                        <div class="col-lg-6 achivement-wrapper">
                            <div class="fun-fact">
                                <div class="counter">
                                    <div class="timer" data-to="7" data-speed="5000">7</div>
                                </div>
                                <span class="medium"> <?php _e('[:or]ସରକାରୀ କର୍ମଚାରୀ[:en]Govt. Staff[:]');?></span>
                            </div>
                        </div>
                        <div class="col-lg-6 achivement-wrapper">
                            <div class="fun-fact">
                                <div class="counter">
                                    <div class="timer" data-to="114" data-speed="5000">114</div>
                                </div>
                                <span class="medium"> <?php _e('[:or]ନିୟମିତ କର୍ମଚାରୀ[:en]Regular Staff[:]');?></span>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
</section>


<section class="objecttive-sec">
    <div class="container">
        <div class="row">

            <div class="col-lg-6">
                <div class="row">
                    <div class="col-lg-12 pr-5">
                        <div class="sales-tab-btn">
                            <button type="button" class="btn active">
                                <?php _e('[:or]ବିକ୍ରୟ କାରବାର[:en]Sales Turn Over[:]');?></button>
                            <button type="button" class="btn">
                                <?php _e('[:or]ମାର୍କଫେଡ୍ର ଆର୍ଥିକ ସ୍ଥିତି [:en]Financial Status of MARKFED[:]');?></button>
                            <hr>
                        </div>
                        <div class="sales-wrapper">
                            <div class="table-responsive">  
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="info-data" scope="col">Year</th>
                                            <th class="info-data" scope="col">Turnover (in Cr.)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>2018-19</td>
                                            <td>485.04</td>
                                        </tr>
                                        <tr>
                                            <td>2019-20</td>
                                            <td>422.74</td>
                                        </tr>
                                        <tr>
                                            <td>2020-21</td>
                                            <td>403.95</td>
                                        </tr>
                                        <tr>
                                            <td>2021-22</td>
                                            <td>349.71</td>
                                        </tr>
										 <tr>
                                            <td>2022-23</td>
                                            <td>400.9</td>
                                        </tr>
                                        <tr>
                                            <td>2023-24</td>
                                            <td>347.21</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="objective-wrapper">
                    <h2 class="area-title"> <?php _e('[:or]ଲକ୍ଷ୍ୟ ଏବଂ ଉଦ୍ଦେଶ୍ୟଗୁଡିକ[:en]Aims & Objectives[:]');?></h2>
                    <p><?php _e('[:or]ଓଡ଼ିଶା ରାଜ୍ୟ ସମବାୟ ମାର୍କେଟିଂ ଫେଡେରେସନ୍ ଲିମିଟେଡ୍ ଅନ୍ୟଥା ମାର୍କଫେଡ୍-ଓଡିଶା ଭାବରେ ଜଣାଶୁଣା, 
                            ଆପେକ୍ସ କୋଅପରେଟିଭ୍ ଇନଷ୍ଟିଚ୍ୟୁସନ୍ ବିହାର-ଓଡ଼ିଶା କୋଅପରେଟିଭ୍ ସୋସାଇଟି ଅଧୀନରେ ପଞ୍ଜିକୃତ ହୋଇଛି | 
                            ମାର୍କେଟ / ପରି ନିମ୍ନ କ୍ଷେତ୍ରରେ ଗୁଣାତ୍ମକ ସେବା ପ୍ରଦାନ କରିବାକୁ ଆକ୍ଟ’1935 ବାଧ୍ୟତାମୂଳକ | 
                            କୃଷକମାନଙ୍କୁ ରାସାୟନିକ ସାର, କୀଟନାଶକ ଏବଂ କୃଷି ଉପକରଣ ବଣ୍ଟନ କରନ୍ତୁ | 
                            ରାଜ୍ୟ, ରାଜ୍ୟ ଏଜେନ୍ସି ଭାବରେ ଧାନ କ୍ରୟ ଏବଂ ଅତିରିକ୍ତ କୃଷି କ୍ରୟ | 
                            କୃଷକମାନଙ୍କୁ ସେମାନଙ୍କର ଉତ୍ପାଦର ଉଚିତ ମୂଲ୍ୟ ପାଇବାରେ ମୂଲ୍ୟ ସହାୟତା ଯୋଜନା ଅନ୍ତର୍ଗତ ଦ୍ରବ୍ୟ |[:en]The Orissa State Co-operative Marketing Federation Ltd. otherwise known as MARKFED-Odisha, 
                            is the Apex Cooperative Institution was registered under Bihar-Orissa Cooperative Societies 
                            Act’1935 mandated to provide qualitative service in the following fields like Market / 
                            distribute chemical fertilizer, pesticides and agricultural implements to the farmers of 
                            the State, Procurement of paddy as State Agency & Procurement of Surplus Agricultural 
                            commodities under Price Support Scheme to help farmers get fair price of their produce.[:]');?>
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>




<!-- Start Faq 
    ============================================= -->
<section class="faq-area bg-gray fertilizer-sec">
    <div class="container">
        <div class="faq-items">
            <div class="row align-center">
                <div class="col-lg-12 wow fadeInRight">
                    <div class="faq-content">
                        <div class="accordion" id="accordionExample">
                            <div class="card">
                                <div class="card-header" id="headingOne">
                                    <h4 class="mb-0" data-toggle="collapse" data-target="#collapseOne"
                                        aria-expanded="true" aria-controls="collapseOne">
                                        <?php _e('[:or]ସାର ବ୍ୟବସାୟ [:en]Fertilizer Business[:]');?>
                                    </h4>
                                </div>

                                <div id="collapseOne" class="collapse show" aria-labelledby="headingOne"
                                    data-parent="#accordionExample">
                                    <div class="card-body">
                                        <p><?php _e('[:or]ମାର୍କଫେଡ୍ର ପ୍ରାଥମିକ ବ୍ୟବସାୟ ହେଉଛି ‘ବି’ ଉପାଦାନ ଅନ୍ତର୍ଗତ କୋଅପରେଟିଭ୍ ସୋସାଇଟି ଏବଂ ବ valid ଧ ସାର ଲାଇସେନ୍ସ ଥିବା ବେସରକାରୀ ଡିଲରଙ୍କ ମାଧ୍ୟମରେ କୃଷକମାନଙ୍କୁ ରାସାୟନିକ ସାର ବଣ୍ଟନ |
                ଗତ 5 ବର୍ଷ ମଧ୍ୟରେ ଏବଂ 31.03.2023 ସୁଦ୍ଧା ସାର ବିକ୍ରିରେ କୃତିତ୍ୱର ପ୍ରତିଶତ ଦିଆଯାଇଛି |
                ନିମ୍ନରେ:[:en] Primary business of MARKFED is distribution of chemical fertilizer to the farmers through the Cooperative Societies under ‘B’ component and private dealers having valid fertilizer license.
                The percentage of achievement in sale of fertilizers during last 5 years and as on 31.03.2023 is given
                below:[:]');?>

                                        </p>

                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th class="info-data" scope="col">Year</th>
                                                        <th class="info-data" scope="col">Target Fixed (in MT.)</th>
                                                        <th class="info-data" scope="col">Total achievement (in MT)</th>
                                                        <th class="info-data" scope="col">Achievement (%)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>2018-19</td>
                                                        <td>3,86,000</td>
                                                        <td>2,74,209</td>
                                                        <td>76</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2019-20</td>
                                                        <td>3,75,000</td>
                                                        <td>2,90,474</td>
                                                        <td>77</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2020-21</td>
                                                        <td>3,75,000</td>
                                                        <td>2,88,896</td>
                                                        <td>77</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2021-22</td>
                                                        <td>3,75,000</td>
                                                        <td>2,67,950</td>
                                                        <td>71</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2022-23</td>
                                                        <td>3,75,000</td>
                                                        <td>2,34,868</td>
                                                        <td>63</td>
                                                    </tr>
													<tr>
                                                        <td>2023-24</td>
                                                        <td>375000</td>
                                                        <td>235502</td>
                                                        <td>63</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2024-25</td>
                                                        <td>375000</td>
                                                        <td>239214</td>
                                                        <td>64</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <p>The sale position of fertilizers (Kharif & Rabi wise) of last 5 years and as
                                            on 31.03.23 is given below</p>


                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th class="info-data" scope="col">Year</th>
                                                        <th class="info-data" scope="col">Kharif (in MT)</th>
                                                        <th class="info-data" scope="col">Rabi (in MT)</th>
                                                        <th class="info-data" scope="col">Total (in MT)</th>
                                                        <th class="info-data" scope="col">‘B’ Comp. sale (%)</th>
                                                        <th class="info-data" scope="col">Turnover (in crore of Rs.)
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>2018-19</td>
                                                        <td>229386.346</td>
                                                        <td>44365.604</td>
                                                        <td>2,74,209</td>
                                                        <td>59</td>
                                                        <td>322.76</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2019-20</td>
                                                        <td>243234.209</td>
                                                        <td>47364.111</td>
                                                        <td>2,90,474</td>
                                                        <td>58</td>
                                                        <td>349.18</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2020-21</td>
                                                        <td>240396.348</td>
                                                        <td>48506.432</td>
                                                        <td>2,88,896</td>
                                                        <td>59</td>
                                                        <td>356.25</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2021-22</td>
                                                        <td>215004.396</td>
                                                        <td>52945.312</td>
                                                        <td>2,67,950</td>
                                                        <td>63</td>
                                                        <td>345.24</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2022-23</td>
                                                        <td>199772.419</td>
                                                        <td>35099.579</td>
                                                        <td>2,34,868</td>
                                                        <td>73</td>
                                                        <td>390.80</td>
                                                    </tr>
													 <tr>
                                                        <td>2023-24</td>
                                                        <td>206877</td>
                                                        <td>28625</td>
                                                        <td>235502</td>
                                                        <td>87</td>
                                                        <td>347.01</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2024-25</td>
                                                        <td>192399</td>
                                                        <td>46815</td>
                                                        <td>239214</td>
                                                        <td>80</td>
                                                        <td>328.76</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>


                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header" id="headingTwo">
                                    <h4 class="mb-0 collapsed" data-toggle="collapse" data-target="#collapseTwo"
                                        aria-expanded="false" aria-controls="collapseTwo">
                                        <?php _e('[:or]ମୂଲ୍ୟ ସହାୟତା ଯୋଜନା (PSS) କାର୍ଯ୍ୟ[:en]Price Support Scheme (PSS) Operation [:]');?>
                                    </h4>
                                </div>
                                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo"
                                    data-parent="#accordionExample">
                                    <div class="card-body">
                                        <ul>
                                            <li><?php _e('[:or]ଭାରତ ସରକାର ସର୍ବନିମ୍ନ ସହାୟତା ମୂଲ୍ୟ (ଏମଏସପି) ଘୋଷଣା କରିଛନ୍ତି
                                                ଏହାର ଅଧୀନରେ ଥିବା ପ୍ରତ୍ୟେକ ଫସଲ season ତୁ ପାଇଁ ବିଭିନ୍ନ ବିଜ୍ଞପ୍ତି ତ Oil ଳବୀଜ ଏବଂ ଡାଲି |
                                                ସ୍ୱାର୍ଥର ସୁରକ୍ଷା ଉଦ୍ଦେଶ୍ୟରେ ମୂଲ୍ୟ ସହାୟତା ଯୋଜନା (PSS) |
                                                କୃଷକମାନଙ୍କର ଭାରତ ସରକାରଙ୍କ କୃଷି ମନ୍ତ୍ରଣାଳୟ ଅଛି
                                                ଏହାର କାର୍ଯ୍ୟକାରିତା ପାଇଁ ନୋଡାଲ୍ ସଂଗଠନ ଭାବରେ NAFED ନିୟୋଜିତ |
                                                ତେଲ ବିହନ ଏବଂ ଡାଲି ପାଇଁ PSS ଅପରେସନ୍ | କିଣିବା ପାଇଁ NAFED ଆବଶ୍ୟକ |
                                                କ Fair ଣସି ବିଜ୍ ified ପ୍ତିଯୁକ୍ତ ତ Oil ଳବୀଜ ଏବଂ ପଲ୍ସ ହାରାହାରି ଗୁଣବତ୍ତା (FAQ)
                                                ଦେଶର ଯେକ part ଣସି ଅଂଶରୁ ଯେଉଁଠାରେ ଏହାର ମୂଲ୍ୟ MSP ତଳେ ପଡେ |
                                                ବିଜ୍ଞପ୍ତି ଅବଧି ମଧ୍ୟରେ |[:en] The Government of India announces Minimum Support Prices (MSP) for
                                                various notified Oilseeds and Pulses for every crop season under its
                                                Price Support Scheme (PSS) for the purpose of protecting the interests
                                                of the farmers. The ministry of Agriculture, Government of India, has
                                                engaged NAFED as the nodal organization for the implementation of its
                                                PSS operations for Oilseeds and Pulses. NAFED is required to purchase
                                                any of the notified Oilseeds and Pulses of Fair Average Quality(FAQ)
                                                from any part of the country where its price falls below the MSP
                                                within the notified period.[:]');?>
                                                
                                            </li>
                                            <li><?php _e('[:or]କୃଷକଙ୍କ ସ୍ୱାର୍ଥ ରକ୍ଷା ପାଇଁ, ଅନ୍ୟ କୃଷି ଉତ୍ପାଦନ |
                                                ଯେପରି ଗ୍ରୀନଗ୍ରାମ (ମୁଙ୍ଗ), ଗ୍ରାଉଣ୍ଡନାଟ୍ ପୋଡ୍ ଏବଂ ସୂର୍ଯ୍ୟମୁଖୀ ମଞ୍ଜି ଇତ୍ୟାଦି ଅଛି |
                                                ଅତୀତରେ PSS ଅଧୀନରେ ମାର୍କଫେଡ୍ ଦ୍ୱାରା କ୍ରୟ କରାଯାଇଥିଲା | କିନ୍ତୁ ଏହାର ଫଳାଫଳ |
                                                ଅତୀତରେ ଏହିପରି କ୍ରୟ ବିଭିନ୍ନ କାରଣରୁ ଉତ୍ସାହଜନକ ନୁହେଁ |
                                                ଏହା କେବଳ ସଂଗଠନର ଲାଭ ମାର୍ଜିନକୁ ପ୍ରଭାବିତ କରିନାହିଁ, ବରଂ
                                                ସାର ବ୍ୟବସାୟ ପରିଚାଳନାରେ ମଧ୍ୟ ସ୍ଥାନାନ୍ତର ହୋଇଥିଲା |[:en]To protect the interest of the farmers, other agricultural produces
                                                like Greengram(Moong), Groundnut pods and Sunflower seeds etc. have
                                                been procured by MARKFED in the past under PSS. But the outcome of
                                                such procurement in the past is not encouraging for different reasons.
                                                It has not only affected the profit margin of the organisation, but
                                                also there was dislocation in management of the fertiliser business.[:]');?> 
                                            </li>
                                            <li><?php _e('[:or]ଏହାର ସାମାଜିକ ଦାୟିତ୍ୱବୋଧର ଏକ ଅଂଶ ଭାବରେ, ମାର୍କଫେଡ୍ କ୍ରୟ କରିଛି |
                                                ଗ୍ରୀନଗ୍ରାମ (ମୁଙ୍ଗ), ସୂର୍ଯ୍ୟମୁଖୀ ମଞ୍ଜି ଏବଂ ଗ୍ରାଉଣ୍ଡନାଟ୍ ପୋଡରୁ ସିଧାସଳଖ |
                                                ସଞ୍ଚୟ କରିବାକୁ NAFED ମାଧ୍ୟମରେ GOI ର ମୂଲ୍ୟ ସହାୟତା ଯୋଜନା (PSS) ଅନ୍ତର୍ଗତ କୃଷକମାନେ |
                                                ଦୁ distress ଖ ବିକ୍ରୟ ଏବଂ ମଧ୍ୟସ୍ଥିଙ୍କ ଶୋଷଣରୁ |[:en]As a part of its social obligation, MARKFED has undertaken procurement
                                                of Greengram (Moong), Sunflower seeds & Groundnut pods directly from
                                                farmers under Price Support Scheme (PSS) of GOI through NAFED to save
                                                from distress sale and exploitation of middleman.[:]');?>
                                                
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header" id="headingFour">
                                    <h4 class="mb-0 collapsed" data-toggle="collapse" data-target="#collapseFour"
                                        aria-expanded="false" aria-controls="collapseFour">
                                        <?php _e('[:or]ଅସ୍ଥାୟୀ ଉପରେ ଆଧାର କରି 2016-17 ରୁ 2021-22 ପର୍ଯ୍ୟନ୍ତ ମାର୍କଫେଡ୍ ସମୟର କାରବାର |
                                        ଆର୍ଥିକ ବିବରଣୀ[:en]Turnover of Markfed period from 2016-17 to 2021-22 basing on Provisional
                                        Financial statement[:]');?>
                                        
                                    </h4>
                                </div>
                                <div id="collapseFour" class="collapse" aria-labelledby="headingFour"
                                    data-parent="#accordionExample">
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered" cellpadding="2">
                                                <thead>
                                                    <tr>
                                                        <th class="info-data" rowspan="2">Year</th>
                                                        <th class="info-data" rowspan="2">Turnover</th>
                                                        <th class="info-data" colspan="2">Operational Profit/Loss</th>
                                                    </tr>
                                                    <tr>
                                                        <th>Profit</th>
                                                        <th>Loss</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>2016-17</td>
                                                        <td>468.38</td>
                                                        <td>5.06</td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="auto-style6">2017-18</td>
                                                        <td class="auto-style6">485.06</td>
                                                        <td class="auto-style6">1.33</td>
                                                        <td class="auto-style6"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>2018-19</td>
                                                        <td>485.04</td>
                                                        <td></td>
                                                        <td>0.36</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2019-20</td>
                                                        <td>422.74</td>
                                                        <td>1.21</td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td>2020-21</td>
                                                        <td>403.95</td>
                                                        <td>1.62</td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td>2021-22</td>
                                                        <td>349.71</td>
                                                        <td>0.11</td>
                                                        <td></td>
                                                    </tr>
													<tr>
                                                        <td>2022-23</td>
                                                        <td>400.9</td>
                                                        <td>2.13</td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td>2023-24</td>
                                                        <td>347.21</td>
                                                        <td>3.12</td>
                                                        <td></td>
                                                    </tr>
													
                                                </tbody>
                                            </table>
                                        </div>
                                        <p>N.B: The Provisional Balance sheet of FY- 2022-23 is not furnished due to non
                                            completion of Tax Audit.</p>

                                        <div class="table-responsive">
                                            <table class="table table-bordered" cellpadding="2">
                                                <thead>
                                                    <tr>
                                                        <th class="info-data" style="width: 100px;">year</th>
                                                        <th class="info-data">commodity</th>
                                                        <th class="info-data">quantity(in MT)</th>
                                                        <th class="info-data">Total no of farmer’s Benificiaries</th>
                                                        <th class="info-data">value in(Rs.)</th>
                                                        <th class="info-data">District</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td rowspan="4">2019-20</td>
                                                        <td>Greengram</td>
                                                        <td>6148,186</td>
                                                        <td>7386</td>
                                                        <td>4288,36,182.75</td>
                                                        <td>Kendrapada,Jagatsighpur,Cuttack,Puri,jajpur,Khurda &amp;
                                                            Bhadrak</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Black gram</td>
                                                        <td>1103</td>
                                                        <td>1048</td>
                                                        <td>6,17,68,000</td>
                                                        <td>Kendrapada,Jagatsighpur,Cuttack,Puri,jajpur,Khurda &amp;
                                                            Bhadrak</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Groundnut</td>
                                                        <td>130.76</td>
                                                        <td>55</td>
                                                        <td>63,94,164.00</td>
                                                        <td>Malkangiri</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Sunflower</td>
                                                        <td>211.331</td>
                                                        <td>360</td>
                                                        <td>1,13,86,514.28</td>
                                                        <td>Puri &amp; Bhadrak</td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td><b>Total</b></td>
                                                        <td><b>7593.28</b></td>
                                                        <td><b>8849</b></td>
                                                        <td><b>50,83,84,861.03</b></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td rowspan="4">2020-21</td>
                                                        <td>Redgram</td>
                                                        <td>97.18</td>
                                                        <td>225</td>
                                                        <td>56,36,440.00</td>
                                                        <td>Kalahandi &amp; Sundargarh</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Greengram</td>
                                                        <td>7011.381</td>
                                                        <td>6204</td>
                                                        <td>49,43,02360.50</td>
                                                        <td>Kalahandi,Malkangiri,Puri,Khurda,Jaipur,Cuttack,Jagatsinghpur,Kendrapada,Bhadrak
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Groundnut</td>
                                                        <td>2007.997</td>
                                                        <td>997</td>
                                                        <td>10,22,07,047.30</td>
                                                        <td>Kalahandi,Malkangiri,Puri,Khurda,Jaipur,Cuttack,Jagatsinghpur,Kendrapada,Bhadrak
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Sunflower</td>
                                                        <td>121.097</td>
                                                        <td>291</td>
                                                        <td>68,40,993.50</td>
                                                        <td>Kalahandi,Malkangiri,Puri,Khurda,Jaipur,Cuttack,Jagatsinghpur,Kendrapada,Bhadrak
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td><b>Total</b></td>
                                                        <td><b>9237.655</b></td>
                                                        <td><b>7492</b></td>
                                                        <td><b>60,89,86,811.30</b></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td rowspan="3">2021-22</td>
                                                        <td>Greengram</td>
                                                        <td>862</td>
                                                        <td>711</td>
                                                        <td>6,20,54,706.00</td>
                                                        <td>Jagatsinghpur, Puri, Khurda, Malkangiri</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Groundnut</td>
                                                        <td>22031.1</td>
                                                        <td>1297</td>
                                                        <td>116214052.50</td>
                                                        <td>Deogarh,Sundergarh,Malkangiri,Khurda</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Sunflower</td>
                                                        <td>1857.24</td>
                                                        <td>354</td>
                                                        <td>1,09,29,857.40</td>
                                                        <td>Puri,Bhadrak</td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td><b>Total</b></td>
                                                        <td><b>9237.655</b></td>
                                                        <td><b>7492</b></td>
                                                        <td><b>60,89,86,811.30</b></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td rowspan="3">2022-23</td>
                                                        <td>Greengram</td>
                                                        <td>3800.95</td>
                                                        <td>4402</td>
                                                        <td>2,76,519,112.50</td>
                                                        <td>Jagatsinghpur, Puri, Khurda,
                                                            Malkangiri,Kalahandi,Jaipur,Cuttack,Kendrapada,Mayurbhanj
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Groundnut</td>
                                                        <td>248.43</td>
                                                        <td>319</td>
                                                        <td>1,37,84,865.00</td>
                                                        <td>Deogarh,Sundergarh,Malkangiri,Nuapada</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Sunflower</td>
                                                        <td>1857.24</td>
                                                        <td>354</td>
                                                        <td>1,09,29,857.40</td>
                                                        <td>Puri,Bhadrak</td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td><b>Total</b></td>
                                                        <td><b>4072.365</b></td>
                                                        <td><b>4806</b></td>
                                                        <td><b>29,16,89,525.25</b></td>
                                                        <td></td>
                                                    </tr>
													<tr>
                                                        <td rowspan="3">2023-24</td>
                                                        <td>Greengram(Mung)</td>
                                                        <td>₹ 7,755.00</td>
                                                        <td>18788.8418</td>
                                                        <td>14,57,07,468.16 </td>
                                                        <td>Puri, Khurdha, Malkangiri, Bhadrak, Jagatsinghpur, Cuttack, Kendrapada & Jajpur  </td>
                                                    </tr>
                                                    <tr>
                                                        <td> Groundnut pods</td>
                                                        <td>5,850.00</td>
                                                        <td>1169.700</td>
                                                        <td>68,42,745.00 </td>
                                                        <td>Mayurbhanj, Malkangiri, Sundargarh & Deogarh</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Sunflower seeds </td>
                                                        <td>6,400.00</td>
                                                        <td>877.230</td>
                                                        <td>56,14,272.00 </td>
                                                        <td>Bhadrak, Jajpur & Kendrapada</td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td><b>Total</b></td>
                                                        <td><b>20835.7718</b></td>
                                                        <td><b>15,81,64,485.16</b></td>
                                                        <td><b></b></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td rowspan="3">2024-25</td>
                                                        <td>Greengram(Mung)</td>
                                                        <td>8,558.00</td>
                                                        <td>37575.6817</td>
                                                        <td>32,15,72,683.99</td>
                                                        <td>Puri, Khurdha, Malkangiri, Kalahandi, Jagatsinghpur, Cuttack, Kendrapada, Mayurbhanj, Nayagarh & Jajpur  
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Groundnut pods</td>
                                                        <td>6,377.00</td>
                                                        <td>13291.800</td>
                                                        <td>8,47,61,808.60 </td>
                                                        <td>Nuapada,Mayurbhanj, Malkangiri, Jagatsinghpur, Jajpur Sundargarh & Deogarh</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Sunflower seeds</td>
                                                        <td>6,760.00</td>
                                                        <td>691.000</td>
                                                        <td>46,71,160.00 </td>
                                                        <td>Bhadrak</td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td><b>Total</b></td>
                                                        <td><b>51558.4817</b></td>
                                                        <td><b>41,10,05,652.59</b></td>
                                                        <td><b></b></td>
                                                        <td></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>


<section class="assets-markfed-sec">
    <div class="container">
        <div class=" row">
            <div class="col-lg-12">
                <div class="site-heading text-center">
                    <h2><?php _e('[:or]ମାର୍କଫେଡର ସମ୍ପତ୍ତି [:en]Assets of Markfed[:]');?></h2>
                    <h5 class="mt-3 font-weight=500"> <?php _e('[:or]ଭୂମିହୀନ ସମ୍ପତ୍ତି: -[:en]Landed properties:-[:]');?></h5>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="assets-wrapper">
                    <h3>Ac 82.490</h3>
                    <span class="medium"> <?php _e('[:or]ସମୁଦାୟ ଜମି ଉପଲବ୍ଧ |[:en]Total land available[:]');?></span>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="assets-wrapper">
                    <h3>Ac.62.226</h3>
                    <span class="medium"> <?php _e('[:or]ଯେଉଁଥିରୁ ମାର୍କେଡ୍ ସପକ୍ଷରେ ROR / ଲିଜ୍ ଡିଲ୍ ଏବଂ ବିକ୍ରୟ କାରବାର ଉପଲବ୍ଧ |[:en]Out of which ROR/ Lease deed & sale deed available in favour of MARKED[:]');?></span>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="assets-wrapper">
                    <h3>Ac.20.075</h3>
                    <span class="medium"> <?php _e('[:or]ମାର୍କେଡ୍ ଅଧୀନରେ ଥିବା ଜମି [:en]Land in possession of MARKED[:]');?></span>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="assets-wrapper">
                    <h3>1,29,500 MT</h3>
                    <span class="medium"><?php _e('[:or]ମାର୍କେଡ୍ ଦ୍ୱାରା ସୃଷ୍ଟି ହୋଇଥିବା ଗୋଡାଉନ୍ କ୍ଷମତାର ମୋଟ ସଂଖ୍ୟା[:en]Total numbers of godown capacity created by MARKED [:]');?></span>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="cold-storage-sec">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="site-heading text-center">
                    <h2><?php _e('[:or]ଶୀତଳ ଭଣ୍ଡାର [:en]Cold Storages [:]');?></h2>
                    <p>
                    <?php _e('[:or]ମାର୍କେଡ୍ 3 ନଂ। 5000 ର ଭୁବନେଶ୍ୱର, ରାୟଗଡା, ଏବଂ ଜଗତପୁରରେ ମଲ୍ଟି କମୋଡିଟି କୋଲ୍ଡ ଷ୍ଟୋରେଜ୍ |
                        MT,
                        ଯଥାକ୍ରମେ 5000MT ଏବଂ 4000 MT କ୍ଷମତା[:en]MARKED has 3 no. of multi-commodity Cold Storages at Bhubaneswar, Rayagada, and Jagatpur of 5000
                        MT,
                        5000MT & 4000 MT capacity respectively.[:]');?>    
                    </p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="thumb">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/about.jpg" alt="Thumb">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="cold-storage-wrapper">

                    <h4>Bhubaneswar cold storage. (Patia)</h4>
                    <ul>
                        <li>Capacity:5000MT</li>
                        <li>Status: Tender has been floated for leasing out of Cold</li>
                    </ul>

                    <h4>Jagatpur cold storage, Jagatour</h4>
                    <ul>
                        <li>Capacity: 4000MT</li>
                        <li>Status: Leased out to Sri Radhakanta Sahoo, Baripada</li>
                        <li>Period: 5 years w.e.f. 01.04.2019.</li>
                        <li>Rent per month: Rs. 58,000/- P.M (+) GST</li>
                    </ul>

                    <h4>Rayagada Cold Storage, Rayagada (5000 MT)</h4>
                    <ul>
                        <li>Capacity: 50000MT</li>
                        <li>Status: Tender has been floated for leasing out of Cold store.</li>
                    </ul>

                </div>
            </div>
        </div>
        <div class="row unit-row">
            <div class="col-lg-12">
                <h2 class="area-title">Other Units</h2>
            </div>

            <div class="col-lg-4">
                <div class="">
                    <h4>Status:</h4>
                    <p>Leased out to Sri. Krishna solvent extrusion plant, Bargarh</p>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="">
                    <h4>Period:</h4>
                    <p>3 (three) years w.e.f 01.02.2019</p>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="">
                    <h4>Rent per month:</h4>
                    <p> Rs 4,78,416/- + salary of staff (41,695/-)=Rs 5,20,211</p>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- Start Faq 
    ============================================= -->
<section class="faq-area bg-gray fertilizer-sec">
    <div class="container">
        <div class="faq-items">
            <div class="row align-center">
                <div class="col-lg-12 wow fadeInRight">
                    <div class="faq-content">
                        <div class="accordion" id="wareaccordion">
                            <div class="card">
                                <div class="card-header" id="wareheading1">
                                    <h4 class="mb-0" data-toggle="collapse" data-target="#collapse1"
                                        aria-expanded="true" aria-controls="collapse1">
                                        <?php _e('[:or]ଗୋଦାମ[:en]Warehouses[:]');?>
                                    </h4>
                                </div>

                                <div id="collapse1" class="collapse show" aria-labelledby="wareheading1"
                                    data-parent="#wareaccordion">
                                    <div class="card-body">
                                        <p><?php _e('[:or]ମାର୍କେଡରେ 1.00 ଲକ୍ଷ MT ଅଛି | ପରିଚାଳନା ପାଇଁ ନିଜର କ୍ଷମତା ଗଡାଉନ୍ |
                                            ସାର ଏବଂ ଧାନ
                                            ବ୍ୟବସାୟ ବେଳେବେଳେ ଆମେ ସମବାୟ ସମିତି ଏବଂ ବେସରକାରୀ ସଂସ୍ଥାଗୁଡ଼ିକରୁ ଗୋଡାଉନ୍ ନିଯୁକ୍ତ କରୁ |
                                            ବ୍ୟବସାୟ
                                            ଉଦ୍ଦେଶ୍ୟଗୁଡିକ ଏବଂ ଯେତେବେଳେ ଆବଶ୍ୟକ ହୁଏ |

                                            RKVY ସହାୟତା 26.50 Cr। ଏଥିପାଇଁ ସରକାର ଅନୁମୋଦନ କରିଛନ୍ତି
                                            ନୂତନ ନିର୍ମାଣ
                                            ଗୋଦାମ ନିର୍ମିତ ଗୋଦାମଗୁଡ଼ିକର ବିସ୍ତୃତ ସ୍ଥିତି ନିମ୍ନରେ ଅଛି |[:en]MARKED has 1.00 lakh MT. capacity godowns of its own for conducting
                                            fertilizer & paddy
                                            business. At times we hire godowns from cooperatives & private bodies for
                                            business
                                            purposes as & when required.

                                            RKVY assistance of Rs.26.50 Cr. has been sanctioned by Government for
                                            construction of new
                                            warehouses. The detailed status of warehouses constructed is as under[:]');?>
                                            
                                        </p>

                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th class="info-data">Year</th>
                                                        <th class="info-data">Existing capacity of Godowns</th>
                                                        <th class="info-data">Year wise new rkvy Godowns constructed(MT)
                                                        </th>
                                                        <th class="info-data">Totla capacity of Godowns(MT)</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    <tr>
                                                        <td>2016-17</td>
                                                        <td>1,00,000 Mt(144Nos)</td>
                                                        <td>18000 MT (22Nos)</td>
                                                        <td>1,18,000 MT</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2017-18</td>
                                                        <td>1,18,000 MT</td>
                                                        <td>3500 MT (6Nos)</td>
                                                        <td>1,21,500 MT</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2017-18</td>
                                                        <td>1,21,500 MT</td>
                                                        <td>6500 MT (7Nos)</td>
                                                        <td>1,28,000 MT</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2019-20</td>
                                                        <td>1,28,000 MT</td>
                                                        <td>1500 MT (2Nos)</td>
                                                        <td>1,29,500 MT(181 Nos)</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2019-20</td>
                                                        <td>1,29,500 MT</td>
                                                        <td>1000 MT (1 No.)</td>
                                                        <td>1,30,500 MT(182 Nos)</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                </div>
                            </div>


                            <div class="card">
                                <div class="card-header" id="wareheading2">
                                    <h4 class="mb-0" data-toggle="collapse" data-target="#collapse2"
                                        aria-expanded="false" aria-controls="collapse2">
                                        <?php _e('[:or]ଶୀତଳ ଭଣ୍ଡାର[:en]Cold Storages[:]');?>
                                    </h4>
                                </div>

                                <div id="collapse2" class="collapse" aria-labelledby="wareheading2"
                                    data-parent="#wareaccordion">
                                    <div class="card-body">
                                        <p><?php _e('[:or]ମାର୍କଫେଡ୍ 3 ନଂ ଅଛି | ଭୁବନେଶ୍ୱରରେ ବହୁ-ଦ୍ରବ୍ୟ ଶୀତଳ ଭଣ୍ଡାର,
                                            ରାୟାଗଡା, ଏବଂ ଜାଗାଟପୁର ଯଥାକ୍ରମେ 5000 MT, 5000MT ଏବଂ 4000 MT କ୍ଷମତା |
                                            21.01.2012 ର ପରିଚାଳନା କମିଟିର ରିଜୋଲ୍ୟୁସନ୍ ଅନୁଯାୟୀ,
                                            ଭୁବନେଶ୍ୱର ଏବଂ ଜଗତପୁରରେ ଥିବା ଶୀତଳ ଭଣ୍ଡାରକୁ ବ୍ୟକ୍ତିଗତ ଭାବରେ ଲିଜ୍ ଦିଆଯାଇଛି
                                            ପାର୍ଟୀ @ Rs। ପ୍ରତି ମାସରେ ଯଥାକ୍ରମେ 50,000 / -45,000 / - ଏବଂ
                                            ଲିଜ୍ଧାରୀମାନେ ମାସିକ ବେତନକୁ ଦୁଇଟି ନୋସ୍ ଫେରସ୍ତ କରିବେ | କର୍ମଚାରୀଙ୍କ
                                            ଯଥାକ୍ରମେ

                                            ପରେ ରାୟାଗଡା ଶୀତଳ ଭଣ୍ଡାରରୁ ଲିଜ୍ ଦେବା ପାଇଁ ପ୍ରୟାସ କରାଯାଇଛି |
                                            ଆଶାକର୍ମୀ ବିଡର ପାଇବା | ତେବେ ପଦକ୍ଷେପ ନେବାକୁ ମଧ୍ୟ ପଦକ୍ଷେପ ନିଆଯାଉଛି
                                            TDCCOL ମାଧ୍ୟମରେ ରାୟାଗଡା ଶୀତଳ ଭଣ୍ଡାର କାର୍ଯ୍ୟକ୍ଷମ |[:en] MARKFED has 3 no. of multi-commodity Cold Storages at Bhubaneswar,
                                            Rayagada, and Jagatpur of 5000 MT, 5000MT & 4000 MT capacity respectively.
                                            As per resolution of the Committee of Management of dated 21.01.2012,
                                            the cold Storage at Bhubaneswar & Jagatpur has been leased out to private
                                            parties @ Rs. 50,000/-and 45,000/- per month respectively and the
                                            lease-holders are to reimburse the monthly salary of two nos. of staff
                                            respectively.

                                            Efforts have been made for leasing out of Rayagada Cold Storage after
                                            getting prospective bidders. However, steps are also being taken to make
                                            the Rayagada cold storage operational through TDCCOL.[:]');?>
                                           
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header" id="wareheading3">
                                    <h4 class="mb-0" data-toggle="collapse" data-target="#collapse3"
                                        aria-expanded="false" aria-controls="collapse3">
                                        <?php _e('[:or]ଗୋଦାମ[:en]Warehouses[:]');?>
                                    </h4>
                                </div>

                                <div id="collapse3" class="collapse" aria-labelledby="wareheading3"
                                    data-parent="#wareaccordion">
                                    <div class="card-body">
                                        <p><?php _e('[:or]ମାର୍କଫେଡ୍ ରେ 1.00 ଲକ୍ଷ MT ଅଛି | ପରିଚାଳନା ପାଇଁ ନିଜର କ୍ଷମତା ଗଡାଉନ୍ |
                                            ସାର ଏବଂ ଧାନ
                                            ବ୍ୟବସାୟ ବେଳେବେଳେ ଆମେ ସମବାୟ ସମିତି ଏବଂ ଘରୋଇ ସଂସ୍ଥାଗୁଡ଼ିକରୁ ଗୋଡାଉନ୍ ନିଯୁକ୍ତ କରୁ |
                                            ବ୍ୟବସାୟ
                                            ଉଦ୍ଦେଶ୍ୟଗୁଡିକ ଏବଂ ଯେତେବେଳେ ଆବଶ୍ୟକ ହୁଏ |[:en]MARKFED has 1.00 lakh MT. capacity godowns of its own for conducting
                                            fertilizer & paddy
                                            business. At times we hire godowns from co-operatives & private bodies for
                                            business
                                            purposes as & when required.[:]');?>
                                            </p>

                                        <p><?php _e('[:or]ସରକାରୀ ରାଜ୍ୟ ଯୋଜନା ଅଧୀନରେ 1.50 କୋଟି ଟଙ୍କା ଆର୍ଥିକ ସହାୟତା ପ୍ରଦାନ କରିଛି |
                                            ମରାମତି ଏବଂ
                                            ବିଦ୍ୟମାନ ଗୋଡାଉନ୍ ଗୁଡିକର ନବୀକରଣ, ଯାହା NCDC ପର୍ଯ୍ୟାୟରେ ନିର୍ମିତ - I |
                                            & III ତଳେ |
                                            1980-81 ରୁ 1988-1989 ମଧ୍ୟରେ ବିଶ୍ Bank ବ୍ୟାଙ୍କ ସଂରକ୍ଷଣ ପ୍ରକଳ୍ପ | The
                                            ମରାମତି କାମ ଅଛି |
                                            2015-16 ମଧ୍ୟରେ OSAM ବୋର୍ଡକୁ ନ୍ୟସ୍ତ କରାଯାଇଛି | ସନ୍ତୁଳନର କାର୍ଯ୍ୟ ମରାମତି |
                                            ଗୋଡାଉନ୍ ନିଆଯିବ |
                                            Rs, ୦୦୦ କୋଟିର ଆନୁମାନିକ ଖର୍ଚ୍ଚ ସହିତ | 1.50 କ୍ର।[:en]Govt. has provided financial assistance of Rs.1.50 Crore under State Plan for
                                            repair and
                                            renovation of existing godowns, which were constructed during NCDC phase – I
                                            & III under
                                            World Bank storage project during the period 1980-81 to 1988-1989. The
                                            repairing work has
                                            been assigned to OSAM board during 2015-16. Repairing work of balance
                                            godowns will be taken
                                            up with an estimated expenditure of Rs. 1.50 Cr.[:]');?>
                                            </p>

                                        <p><?php _e('[:or]ସେହି ଅନୁଯାୟୀ ମାର୍କଫେଡ୍ ନୂତନ ଗୋଦାମ ନିର୍ମାଣ ପାଇଁ ପଦକ୍ଷେପ ନେଇଛି |
                                            ଆର୍ଥିକ ସହାୟତା ଅନୁଦାନ ସହିତ 52,500 MT କ୍ଷମତା |
                                            RKVY ଅଧୀନରେ .39.16 କୋଟି ଟଙ୍କା ଏହା ବିକ୍ରୟକୁ ବୃଦ୍ଧି କରିବ |
                                            ମାର୍କଫେଡ୍ର ସାର ଏବଂ ସାଧାରଣତ State ରାଜ୍ୟର ବ୍ୟବହାର |
                                            2016-17 ରେ: -20 ସଂଖ୍ୟା ବିଶିଷ୍ଟ ଗୋଡାଉନ୍ 17,500 MT କ୍ଷମତା ବିଶିଷ୍ଟ |
                                            RKVY ଅଧୀନରେ ନିର୍ମିତ ଏବଂ ଏହିପରି ସମୁଦାୟ ସଂରକ୍ଷଣ କ୍ଷମତା ଅଛି |
                                            1,30,000 MT କୁ ବୃଦ୍ଧି ପାଇଛି (ନିଜର -1717,500 MT + RCMS-12,500MT ରୁ ନିଯୁକ୍ତ) |
                                            2017-18 ସମୟରେ: - 13,000 MT କ୍ଷମତା ବିଶିଷ୍ଟ 17 ଟି ଗୋଡାଉନ୍ |
                                            ମାର୍କଫେଡ୍ ଦ୍ୱାରା ନିର୍ମିତ ହେଉଛି ଏବଂ ଏହିପରି ସମୁଦାୟ ସଂରକ୍ଷଣ କ୍ଷମତା ହେବ |
                                            1,43,000 MT କୁ ବୃଦ୍ଧି ପାଇଛି |[:en]Accordingly MARKFED has taken up steps for creation of new warehouses of
                                            52,500 MT capacity with grant of financial assistance to the tune of
                                            Rs.39.16 crore under RKVY.This will in turn give a boost to the sale of
                                            fertiliser of MARKFED as well as consumption of State in general.
                                            In 2016-17:-20 numbers of godowns having capacity 17,500 MT have been
                                            constructed under RKVY and thus the total storage capacity have been
                                            increased to 1,30,000 MT ( own-1,17,500 MT+ hired from RCMS-12,500MT).
                                            During 2017-18:- 17 numbers of godowns having capacity 13,000 MT are
                                            being constructed by MARKFED and thus the total storage capacity will be
                                            increased to 1,43,000 MT.[:]');?>
                                            </p>
                                        </p>
                                        <h3 class="fertilizer">Places for construction of Multi-complexes under PPP
                                            mode:-</h3>
                                        <div class="table-responsive">
                                            <table class="table table-bordered" cellpadding="2">
                                                <thead>
                                                    <tr>
                                                        <th>Sl.No</th>
                                                        <th>Place with Locality</th>
                                                        <th>Detailed Area</th>
                                                        <th>Remark</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>Head Office Premises of MARKFED at Laxmisagar-1.</td>
                                                        <td>Ac.1.230, Plot No:-2991,Khata No: 1986/81, Tahasil:
                                                            Bhubaneswar.</td>
                                                        <td>ROR available(Govt. lease plot)</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2</td>
                                                        <td>Sikharpur, Cuttack</td>
                                                        <td>Ac. 0.450, Plot No: 827/965,Khata No: 642, Tahasil:
                                                            cuttackNo:239.</td>
                                                        <td>ROR available(Own land)</td>
                                                    </tr>
                                                    <tr>
                                                        <td>3</td>
                                                        <td>Nayagada (Nayagada Buffer)</td>
                                                        <td>Ac. 0.500, Plot No: 1346/3960 &amp; 179/ 3961, Tahasil:
                                                            Nayagada</td>
                                                        <td>ROR available(Own land)</td>
                                                    </tr>
                                                    <tr>
                                                        <td>4</td>
                                                        <td>Baragarh(Fertilizer plant area), Dang.</td>
                                                        <td>Ac. 4.805, Plot No: 1088,1089,1090/2065 &amp; 1091, Tahasil:
                                                            Baragarh.</td>
                                                        <td>ROR available(Own land )</td>
                                                    </tr>
                                                    <tr>
                                                        <td>5</td>
                                                        <td>Jaganathpur (Chatrapur),Raghunathpur</td>
                                                        <td>Ac. 1.882, Plot No: 921/1936,920/4130,910 &amp; 912 Tahasil:
                                                            Chatrapur.</td>
                                                        <td>ROR available(Own land)</td>
                                                    </tr>
                                                    <tr>
                                                        <td>6</td>
                                                        <td>Jeypore (Souragarh)</td>
                                                        <td>
                                                            <p class="auto-style8">Ac. 2.670, Plot No:
                                                                <u>160/1</u>,<u>160/1</u></p>
                                                            <p class="auto-style8"><span lang="EN-IN"> 301 1189</span>
                                                            </p>
                                                            <p class="auto-style8"><span lang="EN-IN">Khata No:
                                                                    75/700.</span></p>
                                                            <p> Tahasil: Jeypore.</p>
                                                        </td>
                                                        <td>ROR available.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>



<?php endwhile; ?>
<?php
//get_sidebar();
get_footer();
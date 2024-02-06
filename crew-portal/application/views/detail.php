<!doctype html>
<html lang="en">
<head>
    <?php $this->view('inc/header_tag');?>

</head>
<body>

<div id="wrapper">

    <?php $this->view('inc/site_header');?>

    <div class="single-page-header" data-background-image="images/single-job.jpg">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="single-page-header-inner">
                        <div class="left-side">
                            <div class="header-image"  style="display: none">
                                <a href=""><img src="images/company-logo-03a.png" alt=""></a>
                            </div>
                            <div class="header-details">
                                <h3><?= $one_vacancy->VacancyTitle ?></h3>
                                <h5><?= $one_vacancy->CategoryTitle ?></h5>
<!--                                <ul>-->
<!--                                    <li><a href=""><i class="icon-material-outline-business"></i> King</a></li>-->
<!--                                    <li><div class="star-rating" data-rating="4.9"><span class="star"></span><span class="star"></span><span class="star"></span><span class="star"></span><span class="star"></span></div></li>-->
<!--                                    <li><img class="flag" src="images/gb.svg" alt=""> United Kingdom</li>-->
<!--                                    <li><div class="verified-badge-with-title">Verified</div></li>-->
<!--                                </ul>-->
                            </div>
                        </div>
                        <div class="right-side" style="display: none">
                            <div class="salary-box">
                                <div class="salary-type">Annual Salary</div>
                                <div class="salary-amount">$35k - $38k</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="background-image-container" style="background-image: url(&quot;images/single-job.jpg&quot;);"></div></div>

<div class="container">
    <div class="row">
        <?php
        $notification = $this->session->flashdata('notification');
        if (isset($notification)) { ?>
            <div class="col-xl-12">
                <div class="notification <?= $notification['alert'] ?> closeable">
                    <p>  <?= $notification['text'] ?></p>
                    <a class="close"></a>
                </div>
            </div>
        <?php } ?>
        <!-- Content -->
        <div class="col-xl-8 col-lg-8 content-right-offset">

            <div class="single-page-section">
                <h3 class="margin-bottom-25">Job Description</h3>
                <p>
                    <?= $one_vacancy->Description ?>
                </p>
            </div>


        </div>


        <!-- Sidebar -->
        <div class="col-xl-4 col-lg-4">
            <div class="sidebar-container">

                <a href="<?= base_url('Apply-Job/').url_title($one_vacancy->VacancyTitle).'/'.$one_vacancy->VacancyId ?>" class="apply-now-button ">Apply Now <i class="icon-material-outline-arrow-right-alt"></i></a>

               <!--  <div class="sidebar-widget">
                    <div class="job-overview">
                        <div class="job-overview-headline">Job Summary</div>
                        <div class="job-overview-inner">
                            <ul>
                                <li style="display: none">
                                    <i class="icon-material-outline-location-on"></i>
                                    <span>Location</span>
                                    <h5>London, United Kingdom</h5>
                                </li>
                                <li>
                                    <i class="icon-material-outline-business-center"></i>
                                    <span>Job Type</span>
                                    <h5>Full Time</h5>
                                </li>
                                <li style="display: none">
                                    <i class="icon-material-outline-local-atm"></i>
                                    <span>Salary</span>
                                    <h5>$35k - $38k</h5>
                                </li>
                                <li >
                                    <i class="icon-material-outline-access-time"></i>
                                    <span>Post Date</span>
                                    <h5><?= $one_vacancy->CreatedDate ?></h5>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div> -->

              


            </div>
        </div>

    </div>
</div>









    <?php $this->view('inc/site_footer');?>


</div>



<?php $this->view('inc/footer_js');?>


</body>
</html>
<!doctype html>
<html lang="en">
<head>
    <?php $this->view('inc/header_tag');?>
    <style type="text/css">
        .single-page-header {
    margin-bottom: 14px;
    padding: 60px 0;
    position: relative;
}
.text-right{
    text-align: right !important;
}
    </style>
    <!-- special custom css for pagination only -->
<link rel="stylesheet" href="<?= base_url()?>media/css/bootstrap.min.css">
</head>
<body>

<div id="wrapper">

    <?php $this->view('inc/site_header');?>
<div class="single-page-header" data-background-image="<?= base_url('media/images/single-company.jpg') ?>">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="single-page-header-inner">
                    <div class="left-side">
                      <!--   <div class="header-image"><a href=""><img src="images/browse-companies-02.png" alt=""></a></div> -->
                        <div class="header-details">
                            <h3>Vacancies</h3>
                            <p>If you’re looking for a job, we’re sure to have it! Browse through different types of vacancies and openings until you find one that best suits your interests. 

To make your search easier, type in key words or phrases that will help narrow down the vacancies to make finding the ideal job role even easier!
</p>
                           
                        </div>
                    </div>
                    <div class="right-side">
                       <nav id="breadcrumbs" class="white">
                            <ul>
                                <li><a href="#">Home</a></li>
                               
                                <li>Vacancies</li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="background-image-container" style="background-image: url(&quot;images/single-task.jpg&quot;);"></div></div>
    <div style="padding: 2% 0 0 0; ">
        <div class="container">

            <!-- Intro Headline -->


            <!-- Search Bar -->
           <!--  <div class="row">
                <div class="col-md-12">
             
                    <div class="intro-banner-search-form ">

                       
                        <div class="intro-search-field with-autocomplete">

                            <div class="input-with-icon">
                                <input id="autocomplete-input" type="text" placeholder="Cruise Jobs">
                                <i class="icon-material-outline-location-on"></i>
                            </div>
                        </div>

                       
                        <div class="intro-search-field">

                            <input id="intro-keywords" type="text" placeholder="Job Title or Keywords">
                        </div>

                        
                        <div class="intro-search-button">
                            <button class="button ripple-effect" onclick="window.location.href='jobs-list-layout-full-page-map.html'">Search</button>
                        </div>
                    </div>
                </div>
            </div> -->

            <!-- Stats -->

        </div>
    </div>
    <div>
        <div class="container">
            <div class="row">
                <?php foreach($jobs as $job): ?>
                <div class="col-md-6">
                    <a href="<?= base_url('Job-Details/').url_title($job->VacancyTitle).'/'.$job->VacancyId ?>" class="job-listing">

                        <!-- Job Listing Details -->
                        <div class="job-listing-details">
                            <!-- Logo -->
                            <div class="job-listing-company-logo">
                                <?php foreach($foreign as $row):?>
                                    <?php if($row->ForeignId == $job->ForeignId ): ?>
                                    <img src="<?=base_url('media/img/')?><?= $row->Image ?>" alt="">
                                    <?php endif; ?>
                                <?php endforeach; ?>
                                <!--<img src="<?=base_url('media/images/')?>company-logo-01.png" alt="">-->
                            </div>

                            <!-- Details -->
                            <div class="job-listing-description">
                                <h4 class="job-listing-company"><?= $job->CategoryTitle ?>
                                    
                                </h4>
                                <h3 class="job-listing-title"><?= $job->VacancyTitle ?></h3>

                            </div>
                            <span class="list-apply-button ripple-effect">Apply Now</span>
                        </div>


                        <!-- Job Listing Footer -->
                      
                    </a>
                </div>


                <?php endforeach; ?>


            </div>
            <div class="row">
                <div class="col-md-12 text-right">
                    <nav aria-label="Page navigation example ">
                        <?=$links?> 
                      <!-- <ul class="pagination">
                        <li class="page-item">
                          <a class="page-link" href="#" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                            <span class="sr-only">Previous</span>
                          </a>
                        </li>
                        <li class="page-item"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                          <a class="page-link" href="#" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                            <span class="sr-only">Next</span>
                          </a>
                        </li>
                      </ul> -->
                    </nav>
                </div>
            </div>  
        </div>
    </div>









    <?php $this->view('inc/site_footer');?>


</div>



<?php $this->view('inc/footer_js');?>


</body>
</html>
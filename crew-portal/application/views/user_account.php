<!doctype html>
<html lang="en">
<head>
    <?php $this->view('inc/header_tag');?>

</head>
<body>

<div id="wrapper">

    <?php $this->view('inc/site_header');?>



    <!-- Dashboard Container -->
    <div class="dashboard-container">

        <!-- Dashboard Sidebar
        ================================================== -->
        <div class="dashboard-sidebar">
            <div class="dashboard-sidebar-inner" data-simplebar>
                <div class="dashboard-nav-container">

                    <!-- Responsive Navigation Trigger -->
                    <a href="#" class="dashboard-responsive-nav-trigger">
					<span class="hamburger hamburger--collapse" >
						<span class="hamburger-box">
							<span class="hamburger-inner"></span>
						</span>
					</span>
                        <span class="trigger-title">Dashboard Navigation</span>
                    </a>

                    <!-- Navigation -->
                    <div class="dashboard-nav">
                        <div class="dashboard-nav-inner">

                            <ul >
                                <li class="active"><a href="<?=base_url()?>User/My-Account"><i class="icon-material-outline-dashboard"></i> Dashboard</a></li>
                                <li><a href="<?= base_url('User/Feedback') ?>"><i class="icon-material-outline-question-answer"></i> Messages </a></li>
                                <li><a href="<?=base_url()?>User/Job-Applied"><i class="icon-material-outline-star-border"></i> Job Applied</a></li>
                                <li><a href="<?= base_url('User/Create-Your-CV') ?>"><i class="icon-material-outline-rate-review"></i> Modify CV</a></li>
                            </ul>



                        </div>
                    </div>
                    <!-- Navigation / End -->

                </div>
            </div>
        </div>
        <!-- Dashboard Sidebar / End -->


        <!-- Dashboard Content
        ================================================== -->
        <div class="dashboard-content-container" data-simplebar>
            <div class="dashboard-content-inner" >

                <!-- Dashboard Headline -->
                <div class="dashboard-headline">
                    <h3>Hi, <?=$this->session->front_user_main->Name; ?>!</h3>
                    <span>We are glad to see you again!</span>

                    <!-- Breadcrumbs -->
                    <nav id="breadcrumbs" class="dark">
                        <ul>
                            <li><a href="<?=base_url()?>">Home</a></li>
                            <li>Dashboard</li>
                        </ul>
                    </nav>
                </div>

                <div class="fun-facts-container">
                    <div class="fun-fact" data-fun-fact-color="#36bd78">
                        <div class="fun-fact-text">
                            <span>Messages</span>
                        </div>
                        <div class="fun-fact-icon">
                            <i class="icon-material-outline-rate-review"></i>
                        </div>
                    </div>
                    <div class="fun-fact" data-fun-fact-color="#b81b7f">
                        <div class="fun-fact-text">
                            <span>Jobs Applied</span>
                        </div>
                        <div class="fun-fact-icon"><i class="icon-material-outline-business-center"></i></div>
                    </div>
                    <div class="fun-fact" data-fun-fact-color="#efa80f">
                        <div class="fun-fact-text">
                            <span>Modify CV</span>
                        </div>
                        <div class="fun-fact-icon"><i class="icon-material-outline-gavel"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Dashboard Container / End -->

    <?php $this->view('inc/site_footer');?>


</div>



<?php $this->view('inc/footer_js');?>


</body>
</html>
<?php
$page = current_url();
$sec = "60";

//p($page);exit;
?>
<!doctype html>
<html lang="en">
<head>
    <?php $this->view('inc/header_tag');?>
    <meta http-equiv="refresh" content="<?php echo $sec?>;URL='<?php echo $page?>'">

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
                                <li ><a href="<?=base_url()?>User/My-Account"><i class="icon-material-outline-dashboard"></i> Dashboard</a></li>
                                <li class="active"><a href="<?= base_url('User/Feedback') ?>"><i class="icon-material-outline-question-answer"></i> Messages </a></li>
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
    <h3>Messages</h3>

    <!-- Breadcrumbs -->
    <nav id="breadcrumbs" class="dark">
        <ul>
            <li><a href="<?=base_url()?>">Home</a></li>
            <li><a href="javascript:">Dashboard</a></li>
            <li>Messages</li>
        </ul>
    </nav>
</div>

<div class="messages-container margin-top-0">

    <div class="messages-container-inner">


        <!-- Messages / End -->

        <!-- Message Content -->
        <div class="message-content">

            <div class="messages-headline">
                <h4>System Admin</h4>

            </div>

            <!-- Message Content Inner -->
            <div class="message-content-inner">

                <!-- Time Sign -->
                <!--<div class="message-time-sign">
                    <span>28 June, 2019</span>
                </div>
-->
                <?php foreach ($records as $k => $row): ?>


                    <div class="message-bubble <?= ($row->Type==555)?'me':'' ?>">
                        <div class="message-bubble-inner">
                            <div class="message-avatar">
                                <img src="<?= ($row->Type==555)?
                                    'https://cdn4.iconfinder.com/data/icons/small-n-flat/24/user-512.png':
                                    'https://cdn1.iconfinder.com/data/icons/ecommerce-and-business-icon-set/256/admin.png'   ?>"  alt="">

                            </div>
                            <div class="message-text">
                                <p><?= $row->Massage ?> </p>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                    </div>


                <?php endforeach; ?>


            </div>
            <!-- Message Content Inner / End -->
            <?= form_open() ?>
            <!-- Reply Area -->
            <div class="message-reply">
                <textarea cols="1" rows="1" placeholder="Your Message" data-autoresize name="form[Massage]"></textarea>
                <button class="button ripple-effect">Send</button>
            </div>
            <?= form_close() ?>
        </div>
        <!-- Message Content -->

    </div>
</div>
<!-- Messages Container / End -->




<!-- Footer -->
<div class="dashboard-footer-spacer"></div>
<!-- <div class="small-footer margin-top-15">
    <div class="small-footer-copyrights">
        © 2019 Cruise Jobs 365. All Rights Reserved. | By Mind space Lab
    </div>
    <ul class="footer-social-links">
        <li>
            <a href="#" title="Facebook" data-tippy-placement="top">
                <i class="icon-brand-facebook-f"></i>
            </a>
        </li>
        <li>
            <a href="#" title="Twitter" data-tippy-placement="top">
                <i class="icon-brand-twitter"></i>
            </a>
        </li>
        <li>
            <a href="#" title="Google Plus" data-tippy-placement="top">
                <i class="icon-brand-google-plus-g"></i>
            </a>
        </li>
        <li>
            <a href="#" title="LinkedIn" data-tippy-placement="top">
                <i class="icon-brand-linkedin-in"></i>
            </a>
        </li>
    </ul>
    <div class="clearfix"></div>
</div> -->
<!-- Footer / End -->

</div>
</div>
<!-- Dashboard Content / End -->

</div>
<!-- Dashboard Container / End -->

    <?php $this->view('inc/site_footer');?>


</div>



<?php $this->view('inc/footer_js');?>


</body>
</html>
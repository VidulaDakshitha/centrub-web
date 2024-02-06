<!doctype html>
<html lang="en">
<head>
    <?php $this->view('inc/header_tag');?>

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
                            <h3>Resumes</h3>
                            
                           
                        </div>
                    </div>
                    <div class="right-side">
                       <nav id="breadcrumbs" class="white">
                            <ul>
                                <li><a href="#">Home</a></li>
                               
                                <li>Resumes</li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
   
    <style>
        .error{
            color: red;
        }
        .mb-20{
        	margin-bottom: 20px;
        }
    </style>
    <div class="container">
        <div class="row">
        	<div class="col-xl-6">
        		<div class="welcome-text">
                        <h3 style="font-size: 26px;" class="mb-20">Download CV Format</h3>
                        <p>We would like to get to know you better. Please take the time to fill our company CV template to the best of your ability</p>


                        <a href="<?= base_url('media/cv/Centrum-Marine-CV.doc')?>" class="button button-sliding-icon ripple-effect margin-top-10 downloadbtn" download>Download Centrum CV Format</a>
                    </div>


        	</div>
            <div class="col-xl-6">

                <div class="login-register-page">
                    <!-- Welcome Text -->
                    <div class="welcome-text">
                        <h3 style="font-size: 26px;" class="mb-20">Upload your CV</h3>
                        <p>Once you have taken the time to complete the Centrum CV, please email the word document to <a href="mailto:chathuri@centrum-marine.net"> chathuri@centrum-marine.net</a></p>


                        <?php echo validation_errors('<div class="error">', '</div>'); ?>
                    </div>
                   
                    
                </div>
                
                <?php
                $notification = $this->session->flashdata('notification');
                if (isset($notification)) { ?>
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="notification <?= $notification['alert'] ?> closeable">
                                <p>  <?= $notification['text'] ?></p>
                                <a class="close"></a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>

        </div>
    </div>
    <div class="margin-top-70"></div>
    <?php $this->view('inc/site_footer');?>


</div>



<?php $this->view('inc/footer_js');?>
<script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/3/jquery.inputmask.bundle.js"></script>
<script>
    $("#mobilenumber").inputmask({"mask": "+\\94-999-999999"});
</script>


</body>
</html>
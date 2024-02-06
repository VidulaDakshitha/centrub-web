<!doctype html>
<html lang="en">
<head>
    <?php $this->view('inc/header_tag');?>

</head>
<body>

<div id="wrapper">

    <?php $this->view('inc/site_header');?>

    <div id="titlebar" class="gradient">
        <div class="container">
            <div class="row">
                <div class="col-md-12">

                    <h2>Log In</h2>

                    <!-- Breadcrumbs -->
                    <nav id="breadcrumbs" class="dark">
                        <ul>
                            <li><a href="#">Home</a></li>
                            <li>Log In</li>
                        </ul>
                    </nav>

                </div>
            </div>
        </div>
    </div>
    <style>
        .error{
            color: red;
        }
    </style>
    <div class="container" style="padding-bottom: 3%;">
        <div class="row">
            <div class="col-xl-5 offset-xl-3">


                <div class="login-register-page">
                    <!-- Welcome Text -->
                    <div class="welcome-text">
                        <?=@$message;?>
                        <h3>We're glad to see you again!</h3>
                        <span>Don't have an account? <a href="<?=base_url('User/Register')?>">Sign Up!</a></span>
                        <?php echo validation_errors('<div class="error">', '</div>'); ?>
                    </div>

                    <!-- Form -->
                    <form method="post" id="login-form" action="">
                        <div class="input-with-icon-left">
                            <i class="icon-material-baseline-mail-outline"></i>
                            <input type="text" class="input-text with-border" name="form[Email]" id="emailaddress" placeholder="Email Address" >
                        </div>

                        <div class="input-with-icon-left">
                            <i class="icon-material-outline-lock"></i>
                            <input type="password" class="input-text with-border" name="form[Password]" id="password" placeholder="Password" >
                        </div>
                        <a href="" class="forgot-password">Forgot Password?</a>


                    <!-- Button -->
                    <button class="button full-width button-sliding-icon ripple-effect margin-top-10" type="submit" form="login-form">Log In
                        <i class="icon-material-outline-arrow-right-alt"></i></button>
                    </form>
                    <!-- Social Login -->

                </div>

            </div>
        </div>
    </div>

    <?php $this->view('inc/site_footer');?>


</div>



<?php $this->view('inc/footer_js');?>


</body>
</html>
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

                    <h2>Register</h2>

                    <!-- Breadcrumbs -->
                    <nav id="breadcrumbs" class="dark">
                        <ul>
                            <li><a href="#">Home</a></li>
                            <li>Register</li>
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
    <div class="container">
        <div class="row">
            <div class="col-xl-6 offset-xl-3">

                <div class="login-register-page">
                    <!-- Welcome Text -->
                    <div class="welcome-text">
                        <h3 style="font-size: 26px;">Let's create your account!</h3>
                        <p>Begin by registering with us. Once you have created an account, proceed to uploading your CV or creating one with our special CV builder. </p>
                        <span>Already have an account? <a href="<?=base_url('User/Sign-In')?>">Log In!</a></span>

                        <?php echo validation_errors('<div class="error">', '</div>'); ?>
                    </div>
                    <form method="post" id="register-account-form" action="">
                    <!-- Account Type -->
                    <div class="account-type">
                        <div>
                            <input type="radio" name="form[AccountType]" id="freelancer-radio" class="account-type-radio" value="1">
                            <label for="freelancer-radio" class="ripple-effect-dark"><i class="icon-material-outline-account-circle"></i> Fresher</label>
                        </div>

                        <div>
                            <input type="radio" name="form[AccountType]" id="employer-radio" class="account-type-radio" value="2">
                            <label for="employer-radio" class="ripple-effect-dark"><i class="icon-material-outline-business-center"></i> Experience</label>
                        </div>
                    </div>

                    <!-- Form -->

                        <div class="input-with-icon-left">
                            <i class="icon-material-outline-account-circle"></i>
                            <input type="text" class="input-text with-border" name="form[Name]" id="emailaddress-register" placeholder="Name"  value="<?= set_value('form[Name]') ?>">
                        </div>

                        <div class="input-with-icon-left">
                            <i class="icon-material-outline-contact-support"></i>
                            <input type="text" class="input-text with-border" name="form[MobileNumber]" id="mobilenumber" maxlength="14" placeholder="Mobile Number" value="<?= set_value('form[MobileNumber]') ?>">
                        </div>

                        <div class="input-with-icon-left">
                            <i class="icon-material-baseline-mail-outline"></i>
                            <input type="email" class="input-text with-border" name="form[Email]" id="emailaddress-register" placeholder="Email Address" value="<?= set_value('form[Email]') ?>">
                        </div>

                        <div class="input-with-icon-left" data-tippy-placement="bottom" data-tippy="" data-original-title="Should be at least 8 characters long">
                            <i class="icon-material-outline-lock"></i>
                            <input type="password" class="input-text with-border" name="form[Password]" id="password-register" placeholder="Password" >
                        </div>

                        <div class="input-with-icon-left">
                            <i class="icon-material-outline-lock"></i>
                            <input type="password" class="input-text with-border" name="form[MatchPassword]" id="password-repeat-register" placeholder="Repeat Password" >
                        </div>



                        <input type="submit" value="Register" class="button full-width button-sliding-icon ripple-effect margin-top-10"/>

                    <!--<button class="button full-width button-sliding-icon ripple-effect margin-top-10" type="submit" form="login-form">Register
                        <i class="icon-material-outline-arrow-right-alt"></i>
                    </button>-->

                    </form>
                </div>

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
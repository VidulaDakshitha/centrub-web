<?php $this->view('include/header.php'); ?>
<link rel='stylesheet' href='<?= base_url() ?>html/css/dynamic-header.css' type='text/css' />
<style>
    .error-text>h1 {
        font-size: 270px;
        color: #727171;
        font-weight: 900;
        letter-spacing: 10px;
        line-height: 220px;
        margin-bottom: 30px;
    }
    .error-text>h2 {
        font-size: 35px;
        line-height: 47px;
        font-weight: 500;
        text-transform: uppercase;
        margin-bottom: 5px;
        color: #000;
    }
    .error-text>p {
        font-size: 22px;
        font-weight: 300;
        line-height: 25px;
        margin: 20px auto 30px;
        color: #000;
        max-width: 700px;
    }
    .error-button a:first-child {
        background: #36b8ad none repeat scroll 0 0;
        border-radius: 35px;
        color: #fff;
        display: inline-block;
        font-size: 12px;
        font-weight: bold;
        line-height: 40px;
        margin-top: 30px;
        padding: 0 30px;
        text-transform: uppercase;
    }
    .error-button a {
        background: #1063c3 none repeat scroll 0 0;
        border-radius: 35px;
        color: #fff;
        display: inline-block;
        font-size: 12px;
        font-weight: bold;
        line-height: 40px;
        margin-top: 30px;
        padding: 0 30px;
        text-transform: uppercase;
    }
</style>
<section class="wp-block-e25m-section bs-section bs-section-1 bs-section---default bs-section--events pt-9 pb-5">
    <div class="container">
        <div class="wp-block-e25m-row bs-row row bs-row---default">
            <div class=" bs-column col-sm-12 bs-column-1 bs-column---default">
                <div class="error-wrapper text-center comming-soon-wrap text-center">
                    <div class="error-text">
                        <h1>404</h1>
                        <h2>Opps! PAGE NOT BE FOUND</h2>
                        <p>Sorry but the page you are looking for does not exist, have been removed, name changed or is temporarity unavailable.</p>
                    </div>
                    <div class="error-button">
                        <a href="<?= base_url() ?>">Back to Home page</a>
                        <!--<a href="<?= base_url() ?>/crew-portal">Back to Crew Portal</a>-->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $this->view('include/footer.php'); ?>
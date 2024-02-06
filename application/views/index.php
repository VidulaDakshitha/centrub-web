<?php $this->view('include/header.php'); ?>
<style>
    .homebarpage {
        display: none !important;
    }
    iframe {
            position: fixed;
            bottom: 0;
            right: 0;
            width:40%;
            height: 90%;
            z-index: 1000;
        }
</style>
<!-- <script>
        // Function to toggle between iframe sizes
        function toggleIframeSize() {
            var iframe = document.getElementById('reactIframe');
            var currentWidth = iframe.clientWidth;
            var currentHeight = iframe.clientHeight;

            // Define your two sizes (you can customize these)
            var size1 = { width: '800px', height: '1000px' };
            var size2 = { width: '300px', height: "100px" };

            // Toggle between the two sizes
            if (currentWidth === size1.width && currentHeight === size1.height) {
                iframe.style.width = size2.width;
                iframe.style.height = size2.height;
            } else {
                iframe.style.width = size1.width;
                iframe.style.height = size1.height;
            }
        }

        // Attach the click event listener to the iframe
        document.addEventListener('DOMContentLoaded', function () {
            var iframe = document.getElementById('reactIframe');
            iframe.addEventListener('click', function () {
                toggleIframeSize();
            });
        });
    </script> -->
<main role="main" class='page_home'>
    <section class="wp-block-e25m-section bs-section bs-section-0 bs-section---default bs-section--home-banner">
        <div class="container-fluid">
            <div data-slick="{&quot;dots&quot;:true,&quot;infinite&quot;:false,&quot;slidesToShow&quot;:1,&quot;slidesToScroll&quot;:1,&quot;focusOnSelect&quot;:true,&quot;arrows&quot;:false,&quot;fade&quot;:false,&quot;variableWidth&quot;:false,&quot;adaptiveHeight&quot;:false,&quot;autoplay&quot;:false,&quot;autoplaySpeed&quot;:3000,&quot;centerMode&quot;:false,&quot;centerPadding&quot;:&quot;40px&quot;,&quot;mobileFirst&quot;:false,&quot;responsive&quot;:[{},{&quot;breakpoint&quot;:1200,&quot;settings&quot;:{&quot;slidesToShow&quot;:1,&quot;slidesToScroll&quot;:1,&quot;arrows&quot;:false,&quot;dots&quot;:true,&quot;infinite&quot;:true,&quot;fade&quot;:false,&quot;variableWidth&quot;:false,&quot;adaptiveHeight&quot;:false,&quot;autoplay&quot;:false,&quot;autoplaySpeed&quot;:3000,&quot;focusOnSelect&quot;:true}},{&quot;breakpoint&quot;:992,&quot;settings&quot;:{&quot;slidesToShow&quot;:1,&quot;slidesToScroll&quot;:1,&quot;arrows&quot;:false,&quot;dots&quot;:true,&quot;infinite&quot;:true,&quot;fade&quot;:false,&quot;variableWidth&quot;:false,&quot;adaptiveHeight&quot;:false,&quot;autoplay&quot;:false,&quot;autoplaySpeed&quot;:3000,&quot;focusOnSelect&quot;:true}},{&quot;breakpoint&quot;:576,&quot;settings&quot;:{&quot;slidesToShow&quot;:1,&quot;slidesToScroll&quot;:1,&quot;arrows&quot;:false,&quot;dots&quot;:true,&quot;infinite&quot;:true,&quot;fade&quot;:false,&quot;variableWidth&quot;:false,&quot;adaptiveHeight&quot;:false,&quot;autoplay&quot;:false,&quot;autoplaySpeed&quot;:3000,&quot;focusOnSelect&quot;:true}}]}" id="slick-0" class="wp-block-e25m-slider bs-slider bs-slider-0 bs-slider---default">
                <div class="wp-block-e25m-single-slide bs-single-slide">
                    <div class="wp-block-e25m-div bs-div bs-div-0 bs-div---default">
                        <style>
                            .bs-div.bs-div-0 {
                                background-image: url(<?= base_url() ?>html/uploads/2019/06/hero-1-1.jpg);
                            }
                        </style>
                        <div class="bs-div__inner d-flex flex-wrap align-items-start    ">
                            <div class="wp-block-e25m-div bs-div bs-div-1 bs-div---default bs-div--home-banner-top has-text-color">
                                <style>
                                    .bs-div.bs-div-1 {
                                        color: #fff;
                                    }
                                </style>
                                <div class="bs-div__inner">
                                    <h1>Making Sri Lankan <br>Marine HR Accessible
                                    </h1>


                                    <p>Solving the complex challenges of <br> recruitment, placement & retention for <br>Ship Owners and Managers globally.</p>


                                    <button class="bs-pro-button bs-pro-button---default bs-pro-button--primary bs-pro-button-0 crew-portal-btncrew-portal-btn crew-portal-btn">
                                        <style>
                                            .bs-pro-button-0 .bs-pro-button__container {
                                                background-color: #abb8c3;
                                                color: #000000;
                                            }
                                        </style>
                                        <a href="<?= base_url() ?>crew-portal" class="bs-pro-button__container crew-portal-btn">Crew portal </a>
                                    </button>
                                </div>
                            </div>


                            <div class="wp-block-e25m-div bs-div bs-div-2 bs-div---default bs-div--home-banner-bottom has-text-color">
                                <style>
                                    .bs-div.bs-div-2 {
                                        color: #fff;
                                    }
                                </style>
                                <div class="bs-div__inner d-flex flex-wrap">
                                    <div class="wp-block-e25m-div bs-div bs-div-3 bs-div---default">
                                        <div class="bs-div__inner     ">
                                            <p>Centrum Marine is the emerging face of Sri Lankan seafaring <br> and we support seagoing specialists with passion and professionalism</p>
                                        </div>
                                    </div>


                                    <div class="wp-block-e25m-div bs-div bs-div-4 bs-div---default">
                                        <div class="bs-div__inner     ">
                                            <div class="bs-counter bs-counter---default">
                                                <div class="bs-counter__container">
                                                    <div class="bs-counter__title">
                                                        <h4>Title</h4>
                                                    </div>
                                                    <div class="bs-counter__prefix">
                                                        <p>45</p>
                                                    </div>
                                                    <!-- <div class="bs-counter__count"><span data-counterup="true" data-options="{&quot;startVal&quot;:4.7,&quot;endVal&quot;:4.7,&quot;decimalPlaces&quot;:0,&quot;duration&quot;:2,&quot;separator&quot;:&quot;,&quot;}">4.7</span></div> -->


                                                    <div class="bs-counter__postfix">
                                                        <p class="ml-2"> Years </p>
                                                    </div>
                                                    <div class="bs-counter__summary">
                                                        <p>Of collective crew <br> Management experience</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="wp-block-e25m-div bs-div bs-div-5 bs-div---default">
                                        <div class="bs-div__inner     ">
                                            <div class="bs-counter bs-counter---default">
                                                <div class="bs-counter__container">
                                                    <div class="bs-counter__title">
                                                        <h4>Title</h4>
                                                    </div>
                                                    <div class="bs-counter__count"><span data-counterup="true" data-options="{&quot;startVal&quot;:2000,&quot;endVal&quot;:2000,&quot;decimalPlaces&quot;:0,&quot;duration&quot;:2,&quot;separator&quot;:&quot;,&quot;}">2000
                                                        </span>
                                                    </div>
                                                    <div class="bs-counter__postfix">


                                                        <!-- <div class="bs-counter__count"><span data-counterup="true" data-options="{&quot;startVal&quot;:2000,&quot;endVal&quot;:2000,&quot;decimalPlaces&quot;:1,&quot;duration&quot;:2,&quot;separator&quot;:&quot;,&quot;}">2000</span></div>
                                                <div class="bs-counter__postfix"> -->
                                                        <p>+</p>
                                                    </div>
                                                    <div class="bs-counter__summary">
                                                        <p>Officers & Ratings in <br> the Crew Database </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="wp-block-e25m-div bs-div bs-div-6 bs-div---default">
                                        <div class="bs-div__inner     ">
                                            <div class="bs-counter bs-counter---default">
                                                <div class="bs-counter__container">
                                                    <div class="bs-counter__title">
                                                        <h4>Title</h4>
                                                    </div>
                                                    <div class="bs-counter__count"><span data-counterup="true" data-options="{&quot;startVal&quot;:16000,&quot;endVal&quot;:16000,&quot;decimalPlaces&quot;:0,&quot;duration&quot;:2,&quot;separator&quot;:&quot;,&quot;}">16000
                                                        </span>
                                                    </div>
                                                    <div class="bs-counter__postfix">
                                                        <p>+</p>
                                                    </div>
                                                    <div class="bs-counter__summary">
                                                        <p>Active Crew Pool <br> Vessel Types
                                                        </p>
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
            </div>
        </div>
    </section>



    <section class="wp-block-e25m-section bs-section bs-section-5 bs-section---default bs-section--enabling-merchant pb-5 mpt-0" id="about-us">
        <style>
            .bs-section.bs-section-5 {
                background-image: url(<?= base_url() ?>html/uploads/2019/03/section-background-croped-round-blue.svg);
            }
        </style>
        <div class="container">
            <div class="wp-block-e25m-row bs-row row  bs-row---default">
                <div class=" bs-column col-sm-12 col-md-6   bs-column-8 bs-column---default     ">
                    <div class="wp-block-e25m-div bs-div bs-div-46 bs-div---default">
                        <div class="bs-div__inner     ">
                            <div class='media-elements'>
                                <div class='bs-common-image'>
                                    <figure class='figure'>
                                        <img src='<?= base_url() ?>html/iphonex.png' class='img-fluid' />

                                    </figure>
                                </div>
                            </div>

                            <div class='media-elements new-1'>
                                <div class='bs-common-image'>
                                    <figure class='figure'>
                                        <img src='<?= base_url() ?>html/centrum-about-us.png' class='img-fluid' />

                                    </figure>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class=" bs-column col-sm-12 col-md-6   bs-column-9 bs-column---default   d-md-flex align-items-md-center  ">
                    <div class="wp-block-e25m-div bs-div bs-div-47 bs-div---default">
                        <div class="bs-div__inner     ">
                            <h2 class="  font-weight-bold">ABOUT US
                            </h2>


                            <h3 style="font-size: 1.5em;">We are all about People, Passion and Professionalism. </h3>

                            <p>Founded in 2020, we are a team that is highly focused around the Maritime Industry. Thriving on three business verticals, our lean structure helps us to remain cost conscious at all times and in whatever we do. This along with our increased investment in digitalization enables us to focus on quality and adding value to our Principals’</p>


                            <div class="wp-block-e25m-div bs-div bs-div-48 bs-div---default bs-div--three-col-merchant">
                                <div class="bs-div__inner   d-md-flex flex-md-row flex-md-wrap justify-content-md-between  ">
                                    <div class="bs-blurb bs-blurb---default">
                                        <div class="bs-blurb__container">
                                            <div class="bs-blurb__title">
                                                <h5>Marine HR </h5>
                                            </div>
                                            <div class="bs-blurb__description">
                                                <p>Managing Sri Lankan Seafarers on behalf of Ship Owners and Managers for long term and short-term requirements with a strong affinity to seagoing assets.</p>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="bs-blurb bs-blurb---default">
                                        <div class="bs-blurb__container">
                                            <div class="bs-blurb__title">
                                                <h5>Ship Broking
                                                </h5>
                                            </div>
                                            <div class="bs-blurb__description">
                                                <p>Providing effective options for voyage and time charters in partnership with renowned Ship Owners and principal Ship Brokers.</p>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="bs-blurb bs-blurb---default">
                                        <div class="bs-blurb__container">
                                            <div class="bs-blurb__title">
                                                <h5>Trading Facilitation
                                                </h5>
                                            </div>
                                            <div class="bs-blurb__description">
                                                <p>Improving efficiencies in sourcing and logistics for commodity trading. Our focus encompasses Petroleum products, LPG, Clinker, Bulk Cement, Gypsum and Coal.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>






                        </div>
                    </div>
                </div>
                <style>
                    @media only screen and (max-width: 600px) {
                        .my-logos img {
                            padding: 10px 0px;
                        }
                    }
                </style>
                <div class=" bs-column col-sm-12 col-md-12   bs-column-8 bs-column---default     ">
                    <h2 class="text-center  font-weight-bold">WHO WE WORK WITH</h2>


                    <div class="wp-block-e25m-div bs-div bs-div-49 bs-div---default bs-div--work-with-logo">


                        <div class="row home-padge-logos-collection my-logos">
                            <div class="col-md-3 col-6">
                                <img src='<?= base_url() ?>html/home-images/Far-Shipping-Logo.png' class='img-fluid' />
                            </div>
                            <div class="col-md-3 col-6">
                                <img src='<?= base_url() ?>html/home-images/SSSM-logo.png' class='img-fluid' />
                            </div>
                            <div class="col-md-3 col-6">
                                <img src='<?= base_url() ?>html/home-images/cosmoship-Management-S.A-logo.png' class='img-fluid' />
                            </div>
                            <div class="col-md-3 col-6">
                                <img src='<?= base_url() ?>html/home-images/AL-Logo.png' class='img-fluid' />
                            </div>
                            <div class="col-md-3 col-6">
                                <img src='<?= base_url() ?>html/home-images/swire-bulk.png' class='img-fluid' />

                            </div>
                            <div class="col-md-3 col-6">
                                <img src='<?= base_url() ?>html/home-images/Sunav-Marine-Horizontal-logo.png' class='img-fluid' />

                            </div>
                            <div class="col-md-3 col-6">
                                <img src='<?= base_url() ?>html/home-images/the-neptune-declaration.png' class='img-fluid' />

                            </div>
                            <div class="col-md-3 col-6">
                                <img src='<?= base_url() ?>html/home-images/shakthi-shipping.jpg' class='img-fluid' />

                            </div>
                            <div class="col-md-3 col-6">
                                <img src='<?= base_url() ?>html/home-images/IRS-Class-logo.jpg' class='img-fluid' />

                            </div>
                            <!-- <div class="col-md-3 col-6">
                                <img src='<?= base_url() ?>html/home-images/Ceylinco-life.png' class='img-fluid' />

                            </div> -->


                            <!-- new  -->
                            <div class="col-md-3 col-6">
                                <img src='<?= base_url() ?>html/home-images/hermes.jpg' class='img-fluid' />
                            </div>
                            <div class="col-md-3 col-6">
                                <img src='<?= base_url() ?>html/home-images/north-star.jpg' class='img-fluid' />
                            </div>
                            <div class="col-md-3 col-6">
                                <img src='<?= base_url() ?>html/home-images/marshal.jpg' class='img-fluid' />
                            </div>
                            <div class="col-md-3 col-6">
                                <img src='<?= base_url() ?>html/home-images/marlow.jpg' class='img-fluid' />
                            </div>
                            <div class="col-md-3 col-6">
                                <img src='<?= base_url() ?>html/home-images/hammonia.jpg' class='img-fluid' />
                            </div>
                            <div class="col-md-3 col-6">
                                <img src='<?= base_url() ?>html/home-images/victoria.jpg' class='img-fluid' />
                            </div>
                            <div class="col-md-3 col-6">
                                <img src='<?= base_url() ?>html/home-images/peter.jpg' class='img-fluid' />
                            </div>




                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="wp-block-e25m-section bs-section bs-section-2 bs-section--history-counter  mobile-hide">
        <style>
            .bs-section.bs-section-2 {
                background-image: url(<?= base_url() ?>html/centrum-founder.png);
            }
        </style>
        <div class="container">
            <div class="wp-block-e25m-row bs-row row justify-content-end  bs-row---default">
                <div class=" bs-column col-sm-12 col-lg-8   bs-column-3 bs-column---default">
                    <h4 class="has-white-color has-text-color">Managing Director's Message</h4>


                    <p class="has-white-color has-text-color mb-5">Welcome to Centrum Marine, an emerging leader in the provision of Maritime solutions in Sri Lanka. We are sensitive towards the present-day economics behind the industry, making us a lean yet empowered Marine HR organisation. As our Principals’, you can be assured of us delivering measurable and cost-effective results in a timely manner. Whether it’s the delivery of a brand-new vessel from Wuhu in China, performing an essential crew change in Galle, Sri Lanka or urgently deploying a Chief Engineer to Rio de Janeiro, Brazil. We at Centrum truly understand People, and our Passionate and Professional teams take a steadfast approach to facilitate these global needs.</p>


                    <h4 class="has-white-color has-text-color mb-2">Kalinga De Silva</h4>

                    <p class="has-white-color has-text-color">Managing Director - Centrum Marine Consultancy</p>


                </div>
            </div>
        </div>
    </section>
    <section class=" pc-hide">
        <div class="container">
            <div class="row">
                <div class="col-md-6 p-0">
                    <img src="<?= base_url() ?>html/centrum-founder.png" class="img-responsive" alt="">
                </div>
                <div class="col-md-6 bg-dark">
                    <h4 class="has-white-color has-text-color pt-3">Founder's Message</h4>


                    <p class="has-white-color has-text-color mb-5 text-justify">Welcome to Centrum Marine, an emerging leader in the provision of Maritime solutions in Sri Lanka. We are sensitive towards the present-day economics behind the industry, making us a lean yet empowered Marine HR organisation. As our Principals’, you can be assured of us delivering measurable and cost-effective results in a timely manner. Whether it’s the delivery of a brand-new vessel from Wuhu in China, performing an essential crew change in Galle, Sri Lanka or urgently deploying a Chief Engineer to Rio de Janeiro, Brazil. We at Centrum truly understand People, and our Passionate and Professional teams take a steadfast approach to facilitate these global needs.</p>


                    <h4 class="has-white-color has-text-color mb-2">Kalinga De Silva</h4>

                    <p class="has-white-color has-text-color">Managing Director - Centrum Marine Consultancy</p>


                </div>
            </div>
        </div>
    </section>

    <!-- <iframe src="https://centrum-sdk-live.spemai.com/" id="reactIframe" frameborder="0"></iframe> -->
    
</main>
<?php $this->view('include/footer.php'); ?>
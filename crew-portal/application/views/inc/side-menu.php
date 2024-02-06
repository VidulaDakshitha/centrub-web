<div class="column col-xs-12 col-sm-3" id="left_column">

<!-- block category -->

<div class="block left-module">

    <p class="title_block">Categories</p>

    <div class="block_content">

        <!-- layered -->

        <div class="layered layered-category">

            <div class="layered-content">

                <ul class="tree-menu">
                    <?php foreach ($categories_menu as $k => $category_menu): ?>
                    <li class="<?= ($k==0)? 'active':''  ?>">

                        <span></span>
                        <a href="<?= base_url('Product-Range/').url_title($category_menu->CategoryTitle).'/'.$category_menu->CategoryId ?>">
                            <?= $category_menu->CategoryTitle?>
                        </a>
                        <?php if(count($category_menu->subCategories) >0){  ?>
                        <ul>
                            <?php foreach ($category_menu->subCategories as $key => $subcategory_menu): ?>
                            <li><span></span>
                                <a href="<?= base_url('Product-Range/').url_title($category_menu->CategoryTitle).'/'.url_title($subcategory_menu->SubCategoryTitle).'/'.$subcategory_menu->SubCategoryId ?>">
                                    <?= $subcategory_menu->SubCategoryTitle?>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        <?php } ?>
                    </li>

                    <?php endforeach; ?>

                </ul>



            </div>

        </div>

        <!-- ./layered -->

    </div>

</div>

<!-- ./block category  -->

<!-- block filter -->

<div class="block left-module">

<p class="title_block">Brand</p>

<div class="block_content">

<!-- layered -->

    <div class="layered-content filter-brand">

        <ul class="tree-menu">
            <?php foreach ($brands as $key => $brand) { ?>
                <li>

                    <!--            <input type="checkbox" id="brand1" name="cc">-->



                    <span></span>

                    <a href="<?= base_url('Brand/').url_title($brand->BrandTitle).'/'.$brand->BrandId ?>">
                        <?= $brand->BrandTitle ?>
                    </a>



                </li>

            <?php } ?>

        </ul>

    </div>
<div class="layered layered-filter-price">

<!-- filter categgory -->


<!--<div class="layered_subtitle"></div>-->


<!-- ./filter brand -->

<!-- ./filter size -->



</div>

<!-- ./layered -->



</div>

</div>

<!-- ./block filter  -->



<!-- left silide -->

<div class="col-left-slide left-module">

    <ul class="" >

        <li><a href="<?= $subpageBanner[10]->AddURL ?>"><img src="<?= UP .$subpageBanner[10]->Image ?>" alt="slide-left"></a></li>





    </ul>



</div>

<!--./left silde-->

<!-- SPECIAL -->

<div class="block left-module">

    <p class="title_block">SPECIAL PRODUCTS</p>

    <div class="block_content">

        <ul class="products-block">

            <li>

                <div class="products-block-left">

                    <a href="<?= base_url('Product-Details/').url_title($subPageSpecialProduct[0]->ProductTitle).'/'.$subPageSpecialProduct[0]->ProductId ?>">

                        <img src="<?= UP.$subPageSpecialProduct[0]->Image ?>" alt="SPECIAL PRODUCTS">

                    </a>

                </div>

                <div class="products-block-right">

                    <p class="product-name">

                        <a href="<?= base_url('Product-Details/').url_title($subPageSpecialProduct[0]->ProductTitle).'/'.$subPageSpecialProduct[0]->ProductId ?>"><?= $subPageSpecialProduct[0]->ProductTitle;?></a>

                    </p>

                    <p class="product-price">Rs.<?= number_format($subPageSpecialProduct[0]->Price, 2)?></p>



                </div>

            </li>

        </ul>

        <div class="products-block">

            <div class="products-block-bottom">

                <a class="link-all" href="<?= base_url('Special-Offers')?>">All Products</a>

            </div>

        </div>

    </div>

</div>

<!-- ./SPECIAL -->



<!-- Testimonials -->

<div class="block left-module">

    <p class="title_block">Testimonials</p>

    <div class="block_content">

        <ul class="testimonials owl-carousel"  data-nav = "false" data-margin = "30" data-autoplayTimeout="1000" data-autoplay="true" data-autoplayHoverPause = "true" data-items="1">

            <?php foreach ($testimonial_side_menu as $key => $testimonial) { ?>
            <li>

                <div class="client-mane"><?= $testimonial->TestimonialTitle ?></div>

                <div class="client-avarta">

                    <img src="<?= UP.$testimonial->Image ?>" alt="client-avarta">

                </div>

                <div class="testimonial">

                    <?= $testimonial->Description ?>

                </div>

            </li>
            <?php } ?>
        </ul>



    </div>

</div>

<!-- ./Testimonials -->

</div>
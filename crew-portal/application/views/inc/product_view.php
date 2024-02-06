

<div class="product-item style1  padding-0 col-md-3 col-sm-6 col-md-3 equal-elem" >
    <div class="product-inner">
        <div class="product-thumb">
            <div class="thumb-inner">
                <a href="<?= base_url('Product-Details/').url_title($product->ProductTitle).'/'.$product->ProductId ?>">
                    <img src="<?= UP . $product->Image ?>" alt="<?= $product->ProductTitle; ?>">
                </a>
            </div>



            <?php
            $price = '';
            if($product->DsiscountStartDate!='0000-00-00' AND $product->DsiscountExpireDate!='0000-00-00'){
                if($product->DsiscountStartDate<= $today AND $product->DsiscountExpireDate >= $today){
                    if ($product->DiscountValue != 0) {
                        echo '<span class="onsale">-';
                        echo  round($product->DiscountValue).'%';
                        echo '</span>';
                    }
                }
            }
            ?>

<!--            <a href="" class="quick-view">Quick View</a>-->
        </div>
        <div class="product-innfo">
            <div class="product-name">
                <a href="<?= base_url('Product-Details/').url_title($product->ProductTitle).'/'.$product->ProductId ?>">
                    <?= $product->ProductTitle; ?>
                </a>
            </div>
                                            <span class="price">

                                                 <?php
                                                 $price = '';
                                                 if($product->DsiscountStartDate!='0000-00-00' AND $product->DsiscountExpireDate!='0000-00-00'){
                                                     if($product->DsiscountStartDate<= $today AND $product->DsiscountExpireDate >= $today){
                                                         if ($product->DiscountValue == 0) {
                                                             $price = $product->Price;
                                                             echo '<ins>LKR ' . number_format((int)$price, 2) . '</ins>';
                                                         } else {
                                                             if ($product->DiscountType == 2) {
                                                                 $price = $product->Price - $product->DiscountValue;
                                                                 echo '<ins>LKR ' . number_format((int)$price, 2) . '</ins>';
                                                             } else {
                                                                 $price = $product->Price - ($product->Price * $product->DiscountValue / 100);
                                                                 echo '<ins>LKR ' . number_format((int)$price, 2) . '</ins>';
                                                             }
                                                             echo '  <del>LKR ' . number_format((int)$product->Price, 2) . '</del> ';
                                                         }
                                                     }else{
                                                         $price = $product->Price;
                                                         echo '<ins>LKR ' . number_format((int)$price, 2) . '</ins>';
                                                     }
                                                 }else{
                                                     if ($product->DiscountValue == 0) {
                                                         $price = $product->Price;
                                                         echo '<ins>LKR ' . number_format((int)$price, 2) . '</ins>';
                                                     } else {
                                                         if ($product->DiscountType == 2) {
                                                             $price = $product->Price - $product->DiscountValue;
                                                             echo '<ins>LKR ' . number_format((int)$price, 2) . '</ins>';
                                                         } else {
                                                             $price = $product->Price - ($product->Price * $product->DiscountValue / 100);
                                                             echo '<ins>LKR ' . number_format((int)$price, 2) . '</ins>';
                                                         }
                                                         echo '<del>LKR ' . number_format((int)$product->Price, 2) . '</del> ';
                                                     }
                                                 }

                                                 ?>

<!--                                                <ins>$229.00</ins>-->
<!--                                                <del>$259.00</del>-->
                                            </span>

            <!--                                        <div class="info-product">-->
            <!--                                            <p>Weigh:  8.25 kg</p>-->
            <!--                                            <p>Size:  One Size Fits All </p>-->
            <!--                                            <p>Guarantee:  2 Year</p>-->
            <!--                                        </div>-->
            <div class="single-add-to-cart">
<!--                <a href="" class="btn-add-to-cart">Add to cart</a>-->

                <button data-product-id="<?= $product->ProductId ?>" data-product-option-id="<?= $product->ProductOptionId ?>" data-min-qty="1" data-avl-qty="<?= $product->Qty ?>"
                        data-product-price="<?= $price ?>"
                        class="ajax_add_to_cart_button btn-add-to-cart">add to cart
                </button>

<!--                <a href="" class="wishlist"><i class="fa fa-heart-o" aria-hidden="true"></i>Wishlist</a>-->
            </div>
        </div>
    </div>
</div>

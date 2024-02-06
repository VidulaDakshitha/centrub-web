<?php $this->view('includes/header_start.php'); ?>
<!-- extra css start -->
<link rel="stylesheet" type="text/css"
      href="<?= base_url("assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker.min.css") ?>">
<!-- extra css end -->
<?php $this->view('includes/header_end.php'); ?>

<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->


<div class="content-page">
    <!-- Start content -->
    <div class="content">
        <div class="container">
            <div class="row">
                <div class="col-xs-12">
                    <div class="page-title-box">
                        <h4 class="page-title">Reversed Order </h4>
                        <ol class="breadcrumb p-0">
                            <li><a href="<?= base_url('') ?>">Dashboard</a></li>
                            <li><a href="<?= base_url('Reversed') ?>"> Reversed Orders</a></li>
                            <li class="active"> Reversed Order </li>
                        </ol>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>
            <!-- end row -->

            <?php $this->view('includes/notification.php'); ?>

            <div class="row">
                <div class="col-sm-12">
                    <?= form_open() ?>
                    <div class="card-box">
                        <h4 class="header-title m-t-0 m-b-30">Reversed  Information</h4>

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-lg-6">




                                            <div class="form-group">
                                                <label for="description">Reverse Comment</label>
                                                <textarea rows="5" name="form[CommentCancel]" disabled
                                                          class="form-control"><?= $records->CommentCancel ?></textarea>
                                                <?= form_error('form[CommentCancel]') ?>
                                            </div>
                                        </div>


                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>


                    <div>
                        <div class="card-box">
                            <h4 class="header-title m-t-0 m-b-30">Reversed Components
                                <small> Cart Details</small>
                            </h4>

                            <div class="row ">
                                <div class="col-lg-12">
                                    <div class="table-content table-responsive">
                                        <table  class=" table table-striped ">
                                            <thead>
                                            <tr>
                                                <th class="product-remove"></th>
                                                <th class="product-thumbnail"></th>
                                                <th class="product-name">Product</th>
                                                <th class="product-price">Price</th>
                                                <th class="product-quantity">Quantity</th>
                                                <th class="product-subtotal">Total</th>
                                            </tr>
                                            </thead>
                                            <tbody>

                                            <?php

                                            $cart=json_decode($records->Cart);
                                            $x=0; foreach ($cart as $items): $x++;?>
                                                <tr class="cart-item">
                                                    <td class="product-remove">
                                                        <a href="javascript::" class="remove"><?= $x; ?></a>
                                                    </td>
                                                    <td class="product-thumbnail">
                                                        <a href="#">
                                                            <img src="<?= UP.$items->image ?>" alt="" width="60" height="60"/>
                                                        </a>
                                                    </td>
                                                    <td class="product-name">
                                                        <a href="#"><?= $items->name; ?> </a><br/>
                                                        <span>SKU: <?= $items->options->OptionTitle; ?></span>
                                                    </td>
                                                    <td class="product-price">
                                        <span class="amounte">
                                          <!--  LKR --><?/*= number_format($items['price'],2); */?>


                                            <?php

                                            $price = '';
                                            //                                            if($items->options->DsiscountExpireDate!=0000-00-00){
                                            if($items->options->DsiscountStartDate!='0000-00-00' AND $items->options->DsiscountExpireDate!='0000-00-00'){
//                                                if($items->options->DsiscountExpireDate >= $today){
                                                if($items->options->DsiscountStartDate<= $today AND $items->options->DsiscountExpireDate >= $today){


                                                    if ($items->options->DiscountValue == 0) {
                                                        $price = $items->options->Price;
                                                        echo '<span class="special-price">LKR ' . number_format($price, 2) . '</span>';
                                                    } else {
                                                        if ($items->options->DiscountType == 2) {
                                                            $price = $items->options->Price - $items->options->DiscountValue;
                                                            echo '<span class="special-price">LKR ' . number_format($price, 2) . '</span>';
                                                        } else {
                                                            $price = $items->options->Price - ($items->options->Price * $items->options->DiscountValue / 100);
                                                            echo '<span class="special-price">LKR ' . number_format($price, 2) . '</span>';
                                                        }
                                                        echo'<br/>';
                                                        echo ' <span class="old-price" style="color: #a0a0a0;"> <del>LKR ' . number_format($items->options->Price, 2) . '</del> </span>';
                                                    }
                                                }else{

                                                    $price = $items->options->Price;
                                                    echo '<span class="special-price">LKR ' . number_format($price, 2) . '</span>';
                                                }
                                            }else{
                                                if ($items->options->DiscountValue == 0) {
                                                    $price = $items->options->Price;
                                                    echo '<span class="special-price">LKR ' . number_format($price, 2) . '</span>';
                                                } else {
                                                    if ($items->options->DiscountType == 2) {
                                                        $price = $items->options->Price - $items->options->DiscountValue;
                                                        echo '<span class="special-price">LKR ' . number_format($price, 2) . '</span>';
                                                    } else {
                                                        $price = $items->options->Price - ($items->options->Price * $items->options->DiscountValue / 100);
                                                        echo '<span class="special-price">LKR ' . number_format($price, 2) . '</span>';
                                                    }
                                                    echo'<br/>';
                                                    echo ' <span class="old-price" style="color: #a0a0a0;"> <del>LKR ' . number_format($items->options->Price, 2) . '</del> </span>';
                                                }
                                            }

                                            ?>
                                        </span>
                                                    </td>
                                                    <td class="product-quantity">
                                                        <span class="sub-total"><?= $items->qty; ?></span>
                                                    </td>
                                                    <td class="product-subtotal">
                                                        <span class="sub-total">LKR <?= number_format($items->subtotal, 2) ?></span>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>




                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="card-box">
                            <h4 class="header-title m-t-0 m-b-30">Payment <strong style="color: red"> [ Reversed ] </strong></h4>

                            <div class="row ">

                                    <div class="col-lg-6">
                                        <h4 class="header-title m-t-0 m-b-30">Payment Details

                                        </h4>
                                        <div class="table-content table-responsive">
                                            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">

                                                <div class="your-order bg-1">
                                                    <div class="your-order-table table-responsive">
                                                        <table  class=" table table-striped ">

                                                            <tbody>
                                                            <tr class="cart_item">
                                                                <td class="product-name">
                                                                    Receipt Number
                                                                </td>
                                                                <td class="product-total">
                                                                    <span class="amount"><?= $records->ReceiptNo ?></span>
                                                                </td>
                                                            </tr>
                                                            <tr class="cart_item">
                                                                <td class="product-name">
                                                                    TxtReference
                                                                </td>
                                                                <td class="product-total">
                                                                    <span class="amount"><?= $records->TxtReference ?></span>
                                                                </td>
                                                            </tr>


                                                            <tr class="cart-subtotal">
                                                                <th>CreditCardType</th>
                                                                <td><span class="amount"><?= $records->CreditCardType ?></span></td>
                                                            </tr>
                                                            <tr class="shipping">
                                                                <th>Credit Card Holder Name</th>
                                                                <td>
                                                                    <?= $records->CreditCardHolderName ?>
                                                                </td>
                                                            </tr>

                                                            </tbody>
                                                        </table>
                                                    </div>

                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <h4 class="header-title m-t-0 m-b-30">Order Total </h4>
                                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">

                                            <div class="table-content table-responsive mb-30">
                                                <table  class=" table table-striped ">
                                                    <tbody>
                                                    <tr>
                                                        <td><strong>Subtotal</strong></td>
                                                        <td><b>LKR <?= $this->cart->format_number($records->CartTotal) ?></b></td>
                                                    </tr>

                                                    <?php
                                                    if($records->CouponDiscountType AND $records->CouponValue){
                                                        if($records->CouponDiscountType==1) {
                                                            $new_coupon_price = ($records->CartTotal * $records->CouponValue / 100);
                                                        }else{
                                                            $new_coupon_price=  $records->CouponValue;
                                                        }
                                                        ?>
                                                        <tr>
                                                            <td><strong>Coupon Discount</strong></td>
                                                            <td><b>LKR <?= $this->cart->format_number($new_coupon_price) ?> (-)</b></td>
                                                        </tr>
                                                        <?php
                                                    }
                                                    ?>
                                                    <?php
                                                    if($records->VoucherCode AND $records->VoucherNumber AND $records->VoucherValue){
                                                        $new_voucher_price= $records->CartTotal- $records->VoucherValue;
                                                        ?>
                                                        <tr>
                                                            <td><strong>Voucher Value</strong></td>
                                                            <td>
                                                                <b>
                                                                    LKR
                                                                    <?= $this->cart->format_number($records->VoucherValue); ?> (-)
                                                                </b>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                    }
                                                    ?>

                                                    <tr>
                                                        <td><strong>Shipping Cost</strong></td>
                                                        <td><b>LKR <?= $this->cart->format_number($records->DeliveryCost) ?> (+)</b></td>
                                                    </tr>

                                                    <tr>
                                                        <td><strong>Total</strong></td>
                                                        <?php
                                                        $new_voucher_total=0;
                                                        $new_coupon_total=0;
                                                        if($records->CouponDiscountType AND $records->CouponValue){
                                                            if($records->CouponDiscountType==1) {
                                                                $new_coupon_total = ($records->CartTotal * $records->CouponValue / 100);
                                                            }else{
                                                                $new_coupon_total=  $records->CouponValue;
                                                            }
                                                        }

                                                        if($records->VoucherCode AND $records->VoucherNumber AND $records->VoucherValue){
                                                            $new_voucher_total= $records->VoucherValue;
                                                        }


                                                        ?>

                                                        <td>
                                                            <b>
                                                                LKR
                                                                <?php
                                                                //                                    $this->cart->format_number($this->cart->total()-($new_coupon_total+$new_voucher_total))
                                                                if($this->cart->format_number($records->CartTotal-($new_coupon_total+$new_voucher_total)+$records->DeliveryCost) > 0){
                                                                    echo $this->cart->format_number($records->CartTotal-($new_coupon_total+$new_voucher_total)+$records->DeliveryCost);
                                                                }else{
                                                                    echo '0.00';
                                                                }
                                                                ?>
                                                            </b>
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>
                                    </div>

                             </div>

                        </div>


                        <div class="card-box">
                            <h4 class="header-title m-t-0 m-b-30">Shipping </h4>

                            <div class="row ">

                                <div class="col-lg-6">
                                    <h4 class="header-title m-t-0 m-b-30">Shipping Details </h4>
                                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">

                                        <div class="your-order bg-1">
                                            <div class="your-order-table table-responsive">
                                                <table  class=" table table-striped ">

                                                    <tbody>
                                                    <tr class="cart_item">
                                                        <td class="product-name">
                                                            Carrier
                                                        </td>
                                                        <td class="product-total">
                                                            <span class="amount"><?= $delivery->MediaComTitle ?></span>
                                                        </td>
                                                    </tr>
                                                    <tr class="cart_item">
                                                        <td class="product-name">
                                                            Shipping Country
                                                        </td>
                                                        <td class="product-total">
                                                            <span class="amount"><?= $one_customer_country->CountryTitle ?></span>
                                                        </td>
                                                    </tr>


                                                    <tr class="cart-subtotal">
                                                        <th>Shipping City/Town</th>
                                                        <td><span class="amount"><?= $one_customer_city->CityTitle ?></span></td>
                                                    </tr>
                                                    <tr class="shipping">
                                                        <th>Payment</th>
                                                        <td>
                                                            Credit Card (: <?= $records->CreditCardType ?>)
                                                        </td>
                                                    </tr>

                                                    <tr class="shipping">
                                                        <th>Shipping Status</th>
                                                        <td>
                                        <span>
                                            <strong style="color: red">Order Canceled</strong>
                                                </span>
                                                        </td>
                                                    </tr>

                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>

                                    </div>
                                </div>

                                <div class="col-lg-6">


                                    <h4 class="header-title m-t-0 m-b-30">Shipping Address </h4>
                                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                        <!-- product area start -->

                                        <div class="table-content table-responsive mb-30">
                                            <table  class=" table table-striped ">
                                                <tbody>
                                                <tr>
                                                    <td>
                                                        <?= $records->FirstName;  ?>
                                                        <?= $records->LastName;  ?>

                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <?= $records->Address1;  ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <?= $records->Address2;  ?>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <?= $one_customer_city->CityTitle ?>, <?= $one_customer_country->CountryTitle ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        Mobile No:- <?= $records->MobileNo ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        Telephone No:-  <?= $records->TelephoneNo ?>
                                                    </td>
                                                </tr>




                                                </tbody></table>
                                        </div>

                                        <!-- product area end -->
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>




                    <!--<button class="btn btn-success pull-right"> Save</button>-->

                    <?= form_close() ?>
                </div>
                <!-- end row -->
            </div>
        </div>
        <!-- end col -->
    </div>
    <!-- end row -->

</div>
<!-- container -->


<!-- ============================================================== -->
<!-- End Right content here -->
<!-- ============================================================== -->

<?php $this->view('includes/footer_start.php') ?>
<!-- extra js start -->
<!-- multiupload -->
<script src="<?= base_url() ?>assets/plugins/jquery-ui/jquery.ui.widget.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/jQuery-File-Upload/js/jquery.fileupload.js"></script>
<script src="<?= base_url() ?>assets/plugins/jQuery-File-Upload/js/jquery.iframe-transport.js"></script>
<script src="<?= base_url() ?>assets/plugins/jQuery-File-Upload/js/extras/load-image.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/jQuery-File-Upload/js/jquery.fileupload-process.js"></script>
<script src="<?= base_url() ?>assets/plugins/jQuery-File-Upload/js/jquery.fileupload-image.js"></script>
<!-- magnific popup -->

<script src="<?= base_url() ?>assets/ckeditor/ckeditor.js"></script>
<script src="<?= base_url("assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js") ?>"></script>

<script>

    $(function () {
        $('#EventDate').datepicker({
            autoclose: true,
            todayHighlight: true,
            minDate: 0
        });
        CKEDITOR.replace('description');
        image_upload.init();
        image_upload.default_image();
    });

    image_upload = {
        init: function () {
            if ($("#image_upload").length) {
                var e = $("<button/>").addClass("btn btn-success btn-block").prop("disabled", !0).text("Processing...").on("click", function (e) {
                    var a = $(this), i = a.data();
                    a.off("click").text("Abort").on("click", function () {
                        a.remove(), i.abort()
                    }), i.submit().always(function () {
                        a.remove()
                    }), e.preventDefault()
                });
                $("#image_upload").fileupload({
                    url: URL.base + CONTROLLER + "/do_upload/",
                    dataType: "json",
                    autoUpload: !1,
                    acceptFileTypes: /(\.|\/)(gif|jpe?g|png)$/i,
                    maxFileSize: 5e6,
                    disableImageResize: /Android(?!.*Chrome)|Opera/.test(window.navigator.userAgent),
                    previewMaxWidth: 220,
                    previewMaxHeight: 220,
                    previewCrop: !0
                }).on("fileuploadsubmit", function (e, a) {
                    var i = $("#image_upload");
                    return a.formData = {files: i.data(a)}, a.formData.files ? void 0 : (i.focus(), !1)
                }).on("fileuploadadd", function (a, i) {
                    i.context = $("<li/>").appendTo("#img_grid_upload"), $("#upload_progress").length || $("body").append('<div id="upload_progress"><i class="fa fa-spinner fa-spin"></i></div>'), $.each(i.files, function (a, o) {
                        var t = $('<div class="upload_img_actions">').wrapInner('<span class=" fa fa-times pull-right btn  btn-danger  " onclick="image_upload.remove($(this))" > </span>  '), n = $('<div class="upload_img_single thumbnail" />').append(t);
                        a || t.append(e.clone(!0).data(i)), n.appendTo(i.context)
                    })
                }).on("fileuploadprocessalways", function (e, a) {
                    var i = a.index, o = a.files[i], t = $(a.context.children()[i]);
                    o.preview && t.prepend(o.preview), o.error && t.find(".upload_img_actions").append($('<div class="alert alert-danger"/>').text(o.error)), i + 1 === a.files.length && a.context.find("button").text("Upload").prop("disabled", !!a.files.error)
                }).on("fileuploadprogressall", function (e, a) {
                    $("#upload_progress").addClass("show_progress");
                    var i = parseInt(a.loaded / a.total * 100, 10);
                    $("#upload_progress div").width(i + "%").html(i + "%");
                    100 == i && setTimeout("$('#upload_progress').removeClass('show_progress')", 500)
                }).on("fileuploaddone", function (e, a) {
                    $.each(a.result.files, function (e, i) {
                        i.url ? $(a.context.children()[e]).find(".upload_img_actions").append('<div class="alert alert-success">   <input type="hidden" name="image[]" value="' + i.name + '" > </div>') : i.error && $(a.context.children()[e]).find(".upload_img_actions").append($('<div class="alert alert-danger"/>').text(i.error))
                    })
                }).on("fileuploadfail", function (e, a) {
                    $("#upload_progress").addClass("show_progress"), $.each(a.files, function (e, i) {
                        $(a.context.children()[e]).find(".upload_img_actions").append($('<div class="alert alert-danger"/>').text("File upload failed."))
                    }), setTimeout("$('#upload_progress').removeClass('show_progress')", 500)
                }).prop("disabled", !$.support.fileInput).parent().addClass($.support.fileInput ? void 0 : "disabled")
            }
        }, remove: function (e) {
            confirm("Do you want to remove this file ") && e.closest("li").remove()
        },
        default_image: function () {
            var e = $("<button/>").addClass("btn btn-success btn-block").prop("disabled", !0).text("Processing...").on("click", function (e) {
                var a = $(this), i = a.data();
                a.off("click").text("Abort").on("click", function () {
                    a.remove(), i.abort()
                }), i.submit().always(function () {
                    a.remove()
                }), e.preventDefault()
            }), a = null;
            $(".image_upload").click(function () {
                a = $(this)
            }).fileupload({
                url: URL.base + CONTROLLER + "/do_upload/",
                dataType: "json",
                autoUpload: !1,
                acceptFileTypes: /(\.|\/)(gif|jpe?g|png)$/i,
                maxFileSize: 5e6,
                disableImageResize: /Android(?!.*Chrome)|Opera/.test(window.navigator.userAgent),
                previewMaxWidth: 220,
                previewMaxHeight: 220,
                previewCrop: !0
            }).on("fileuploadsubmit", function (e, a) {
                var i = $(".image_upload");
                return a.formData = {files: i.data(a)}, a.formData.files ? void 0 : (i.focus(), !1)
            }).on("fileuploadadd", function (i, o) {
                $(a.data("for")).html(" "), o.context = $("<li/>").appendTo(a.data("for")), $("#upload_progress").length || $("body").append('<div id="upload_progress"><i class="fa fa-spinner fa-spin"></i></div>'), $.each(o.files, function (a, i) {
                    var t = $('<div class="upload_img_actions">').wrapInner('<span class=" fa fa-times pull-right btn  btn-danger  " onclick="image_upload.remove($(this))" > </span> '), n = $('<div class="upload_img_single thumbnail" />').append(t);
                    a || t.append(e.clone(!0).data(o)), n.appendTo(o.context)
                })
            }).on("fileuploadprocessalways", function (e, a) {
                var i = a.index, o = a.files[i], t = $(a.context.children()[i]);
                o.preview && t.prepend(o.preview), o.error && t.find(".upload_img_actions").append($('<div class="alert alert-danger"/>').text(o.error)), i + 1 === a.files.length && a.context.find("button").text("Upload").prop("disabled", !!a.files.error)
            }).on("fileuploadprogressall", function (e, a) {
                $("#upload_progress").addClass("show_progress");
                var i = parseInt(a.loaded / a.total * 100, 10);
                $("#upload_progress div").width(i + "%").html(i + "%");
                100 == i && setTimeout("$('#upload_progress').removeClass('show_progress')", 500)
            }).on("fileuploaddone", function (e, i) {
                $.each(i.result.files, function (e, o) {
                    o.url ? $(i.context.children()[e]).find(".upload_img_actions").append('<div class="alert alert-success">Upload success <br/><input type="hidden" name="form[' + a.data("name") + ']" value="' + o.name + '" > </div>') : o.error && $(i.context.children()[e]).find(".upload_img_actions").append($('<div class="alert alert-danger"/>').text(o.error))
                })
            }).on("fileuploadfail", function (e, a) {
                $("#upload_progress").addClass("show_progress"), $.each(a.files, function (e, i) {
                    $(a.context.children()[e]).find(".upload_img_actions").append($('<div class="alert alert-danger"/>').text("File upload failed."))
                }), setTimeout("$('#upload_progress').removeClass('show_progress')", 500)
            }).prop("disabled", !$.support.fileInput).parent().addClass($.support.fileInput ? void 0 : "disabled")
        }
    }
</script>

<!-- extra js end -->
<?php $this->view('includes/footer_end.php') ?>

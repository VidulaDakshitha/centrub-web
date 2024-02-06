<?php
//p($obj[0]->ProductOptionId);exit;
?>
<?php $this->view('includes/header_start.php'); ?>
<!-- extra css start -->
<link href="<?= base_url("assets/plugins/datatables/dataTables.bootstrap4.min.css") ?>" rel="stylesheet"
      type="text/css"/>
<link href="<?= base_url("assets/plugins/datatables/buttons.bootstrap4.min.css") ?>" rel="stylesheet" type="text/css"/>
<link href="<?= base_url("assets/plugins/datatables/responsive.bootstrap4.min.css") ?>" rel="stylesheet"
      type="text/css"/>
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
                        <h4 class="page-title">Product Option Information</h4>
                        <ol class="breadcrumb p-0">
                            <li><a href="<?= base_url('') ?>">Dashboard</a></li>
                            <li><a href="<?= base_url('product') ?>"> Products</a></li>
                            <li><a href="<?= base_url('product/edit/'.$records->ProductId) ?>"> <?= $records->ProductTitle ?></a></li>
                            <li><a href="<?= base_url('product/option/'.$records->ProductId) ?>"> Options</a></li>
                            <li class="active"> Product Option <?= empty($obj->ProductOptionId) ? "Create" : "Edit" ?> </li>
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
                        <h4 class="header-title m-t-0 m-b-30"><?= $records->ProductTitle ?></h4>

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <div class="row">




                                        <div class="col-lg-12"></div>


                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="name">Option Title</label>
                                                <input type="hidden"  name="form[ProductId]" value="<?= $records->ProductId ?>">
                                                <select class="form-control" name="form[OptionId]" id="OptionId" <?=  $obj->OptionId !=null ?'disabled':'asd'?> >
                                                    <option value=""> Select Option</option>
                                                    <?php foreach ($options as $option):  ?>
                                                        <option
                                                            value="<?= $option->OptionId  ?>" <?= set_value('form[OptionId]', $obj->OptionId) == $option->OptionId ? "selected" : ""  ?> > <?= $option->OptionTitle  ?> </option>
                                                   <?php endforeach;  ?>
                                                </select>
                                                <?= form_error('form[OptionId]') ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-6" >
                                            <div class="form-group">
                                                <label for="name">Price [LKR] </label>
                                                <input type="text" id="ModelNumber" name="form[Price]"
                                                       value="<?= set_value('form[Price]',number_format($obj->Price,2,'.','')) ?>"
                                                       class="form-control">
                                                <?= form_error('form[Price]') ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-6" >
                                            <div class="form-group">
                                                <label for="name">Qty <small>In Hand</small></label>
                                                <input type="text" id="SerialNumber" name="form[Qty]"
                                                       value="<?= set_value('form[Qty]',$obj->Qty) ?>"
                                                       class="form-control">
                                                <?= form_error('form[Qty]') ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-6" >
                                            <div class="form-group">
                                                <label for="name">Re-order Level </label>
                                                <input type="text" id="SerialNumber" name="form[ReorderLevel]"
                                                       value="<?= set_value('form[ReorderLevel]',$obj->ReorderLevel) ?>"
                                                       class="form-control">
                                                <?= form_error('form[ReorderLevel]') ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-6"></div>



                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>


                    <div>
                        <div class="card-box">
                            <h4 class="header-title m-t-0 m-b-30">Discount Data
                                <small> About <?= $records->ProductTitle ?></small>
                            </h4>

                            <div class="row ">
                                <div class="col-lg-6">
                                    <div class="form-group">

                                        <label> Discount Type </label>

                                        <div class="form-group">

                                            <label> Percentage
                                                <input
                                                    onclick="$('.discountType').addClass('hidden'),$('#discountPercentage').removeClass('hidden')"
                                                    name="form[DiscountType]" value="1"
                                                    type="radio" <?= set_value('form[DiscountType]', $obj->DiscountType) == 1 ? "checked" : "" ?> <?= ($obj->DiscountType)==null ? "checked" : "" ?>>
                                            </label>
                                            <label style="display: none"> Float
                                                <input
                                                    onclick="$('.discountType').addClass('hidden'),$('#discountFloat').removeClass('hidden')"
                                                    name="form[DiscountType]" value="2"
                                                    type="radio" <?= set_value('form[DiscountType]', $obj->DiscountType) == 2 ? "checked" : "" ?>>
                                            </label>
                                            <?= form_error('form[DiscountType]') ?>
                                        </div>


                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">

                                        <div class="" id="">
                                            <div class="form-group">

                                                <?php
                                                if ($obj->DiscountType == 1) {
                                                    echo '<label class="discountType" id="discountPercentage"> Discount Percentage [%] <small> Eg: 50.55  </small> </label>';
                                                    echo '<label  class="hidden discountType" id="discountFloat"> Discount Float [LKR] <small>Eg: 50.00 </small></label>';
                                                } elseif ($obj->DiscountType == 2) {
                                                    echo '<label class="hidden discountType" id="discountPercentage"> Discount Percentage [%] <small> Eg: 50.55  </small> </label>';
                                                    echo '<label  class="discountType" id="discountFloat"> Discount Float [LKR] <small>Eg: 50.00 </small></label>';
                                                } else {
                                                    echo '<label class="discountType" id="discountPercentage"> Discount Percentage [%] <small> Eg: 50.55  </small> </label>';
                                                    echo '<label  class="hidden discountType" id="discountFloat"> Discount Float [LKR] <small>Eg: 50.00 </small></label>';
                                                }
                                                ?>

                                                <input id="DiscountPercentage" name="form[DiscountValue]"
                                                       value="<?= set_value('form[DiscountValue]', number_format($obj->DiscountValue,2,'.','')) ?>"
                                                       class="form-control price" type="text">
                                            </div>
                                            <?= form_error('form[DiscountValue]') ?>
                                        </div>

<!--                                        071-4353088-->

                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Discount Start Date</label>

                                        <div>
                                            <div class="input-group">
                                                <input
                                                    value="<?= set_value('form[DsiscountStartDate]', $obj->DsiscountStartDate) ?>"
                                                    class="form-control datepicker_disable_future" name="form[DsiscountStartDate]"
                                                    placeholder="YYYY-MM-DD" id="datepicker" type="text">
                                                        <span class="input-group-addon bg-custom b-0"><i
                                                                class="icon-calender"></i></span>
                                            </div>
                                            <!-- input-group -->
                                            <?= form_error('form[DsiscountStartDate]') ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Discount Expire Date</label>

                                        <div>
                                            <div class="input-group">
                                                <input
                                                    value="<?= set_value('form[DsiscountExpireDate]', $obj->DsiscountExpireDate) ?>"
                                                    class="form-control datepicker" name="form[DsiscountExpireDate]"
                                                    placeholder="YYYY-MM-DD" id="datepicker" type="text">
                                                        <span class="input-group-addon bg-custom b-0"><i
                                                                class="icon-calender"></i></span>
                                            </div>
                                            <!-- input-group -->
                                            <?= form_error('form[DsiscountExpireDate]') ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>




                    <button class="btn btn-success pull-right"> Save</button>

                    <?= form_close() ?>

<br/>
<br/>
                    <div>
                        <div class="card-box">
                            <h4 class="header-title m-t-0 m-b-30">Current Options
                                <small> Product</small>
                            </h4>

                            <div class="row ">
                                <div class="col-lg-12 col-sm-12 col-xs-12 col-md-12 col-xl-12">
                                    <table id="datatable" class=" table table-striped ">
                                        <thead>
                                        <tr>
                                            <th> #</th>
                                            <th> Option</th>
                                            <th> Price</th>
                                            <th> AvaQty</th>
                                            <th> Re-order</th>
                                            <th> Has Discount</th>
                                            <th> Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php foreach ($avaOption as $k => $row): ?>
                                            <tr>
                                                <td> <?= $k+1 ?> </td>
                                                <td> <?= $row->OptionTitle ?></td>
                                                <td> <?= number_format($row->Price,2)  ?> </td>
                                                <td> <?= $row->Qty  ?> </td>
                                                <td> <?= $row->ReorderLevel  ?> </td>
                                                <td> <?= ($row->DiscountValue) > 0 ? 'Yes' : 'No' ;  ?> </td>
                                                <td class="text-center">
                                                    <a href="<?= base_url() . "Product/option_edit/".$row->ProductId.'/'.$row->ProductOptionId  ?>"
                                                       class="btn btn-warning fa fa-edit "> Edit </a>
                                                    <a href="<?= base_url() . "Product/option_delete/".$row->ProductId.'/'.$row->ProductOptionId  ?>"
                                                       class="btn btn-danger fa fa-times delete-btn "> Delete </a>
                                                </td>
                                            </tr>
                                       <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end row -->
            </div>
        </div>
        <!-- end col -->
    </div>
    <!-- end row -->

</div>
<!-- container -->

</div>
<!-- content -->

</div>
<!-- End content-page -->

<!-- ============================================================== -->
<!-- End Right content here -->
<!-- ============================================================== -->

<?php $this->view('includes/footer_start.php') ?>

<!-- Required datatable js -->
<script src="<?= base_url("assets/plugins/datatables/jquery.dataTables.min.js") ?>"></script>
<script src="<?= base_url("assets/plugins/datatables/dataTables.bootstrap4.min.js") ?>"></script>

<script type="text/javascript">
    $(document).ready(function () {
        $('#datatable').DataTable();
    });


</script>



<!-- extra js end -->
<?php $this->view('includes/footer_end.php') ?>

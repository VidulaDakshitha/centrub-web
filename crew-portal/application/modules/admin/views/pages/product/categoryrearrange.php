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
    <div class="content">
        <div class="container">

            <div class="row">
                <div class="col-xs-12">
                    <div class="page-title-box">
                        <h4 class="page-title">Category Products Re-arrange </h4>
                        <ol class="breadcrumb p-0">
                            <li><a href="<?= base_url('') ?>">Dashboard</a></li>
                            <li class="active"> Category Products Re-arrange</li>
                        </ol>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col-sm-12">

                    <div class="card-box">
                        <?= form_open() ?>
                        <div class="row">

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="name">Select Category Name</label>
                                    <select class="form-control" name="form[CategoryId]" id="category">
                                        <option value=""> Select Category</option>
                                        <?php foreach ($categories as $category): ?>
                                            <option
                                                value="<?= $category->CategoryId ?>" <?= set_value('form[CategoryId]', $obj->CategoryId) == $category->CategoryId ? "selected" : "" ?> > <?= $category->CategoryTitle ?> </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?= form_error('form[CategoryId]') ?>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <button class="btn btn-success pull-right"> Filter</button>
                                </div>
                            </div>

                        </div>
                        <?= form_close() ?>
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col-sm-12">

                    <div class="card-box">
                        <h4 class="header-title m-t-0 m-b-30">Category Products List</h4>

                        <p id="status"></p>

                        <input type="hidden" id="view" value="product_category"/>
                        <input type="hidden" id="id" value="ProductId"/>
                        <input type="hidden" id="CategoryId" value="<?=$cat_id ?>"/>
                        <input type="hidden" id="table_field" value="CategoryOrder"/>
                        <input type="hidden" id="action" value="<?= base_url('reorder/do_category_update') ?>"/>

                        <div class="row" id="sortable">
                            <?php
                            if (is_array($records)):
                                foreach ($records as $k => $row):
                                    ?>
                                    <div class="col-lg-12 col-sm-12 col-xs-12 col-md-12 col-xl-6"
                                         id="conid_<?= $row->ProductId ?>">

                                        <div class="alert alerts-demo" role="alert" style="cursor: move">
                                            <strong> Order No :</strong><?= $row->CategoryOrder ?>
                                            <br/>
                                            <!-- <strong> Sub Category :</strong><?/*= $row->SubCategoryTitle */
                                            ?><br/>-->
                                            <strong> Product Title :</strong><?= $row->ProductTitle ?>

                                        </div>

                                    </div>

                                    <?php
                                endforeach;
                            endif;
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- container -->
</div> <!-- content -->
</div><!-- End content-page -->

<!-- ============================================================== -->
<!-- End Right content here -->
<!-- ============================================================== -->

<?php $this->view('includes/footer_start.php') ?>
<!-- extra js start -->
<!-- Required datatable js -->

<script src="<?= base_url("assets/plugins/datatables/jquery.dataTables.min.js") ?>"></script>
<script src="<?= base_url("assets/plugins/datatables/dataTables.bootstrap4.min.js") ?>"></script>


<script type="text/javascript">
    $(document).ready(function () {
        $('#datatable').DataTable();

    });
</script>
<script>
    //    $('#sortable').onclick(function() {
    $(function () {

        $("#sortable").sortable({

            opacity: 0.6, cursor: 'move', update: function () {
                var self = $(this);
//                bootbox.confirm("Are you sure to re-arrange the record order ?", function (result) {
                var result = confirm("Are you sure to re-arrange the record order ?");
                if (result == true) {
                    var table = $("#view").val();
                    var id = $("#id").val();
                    var path = $("#action").val();
                    var table_field = $("#table_field").val();
                    var categoryId = $("#CategoryId").val();
//                        console.log(table);
//                        console.log(path);
                    var order = self.sortable("serialize") + '&table=' + table + '&id=' + id+ '&table_field=' + table_field+ '&categoryId=' + categoryId;
//                        console.log(order);
                    $.post(path, order, function (theResponse) {
                        $('#legend').removeClass('preloader');
                        $("#status").html("<div class='animated fadeIn text-center alert alert-success'>Re-arrange Success </div>");
                        location.reload()
                    });
                }
//                });
            }
        });

    });
</script>
<!-- extra js end -->
<?php $this->view('includes/footer_end.php') ?>


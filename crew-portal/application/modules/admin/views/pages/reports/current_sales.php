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
                        <h4 class="page-title">Current Sales</h4>
                        <ol class="breadcrumb p-0">
                            <li><a href="<?= base_url('') ?>">Dashboard</a></li>
                            <li class="active">Current Sales</li>
                        </ol>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-12">
                    <div class="row">
                        <form method="post">
                        <div class="col-lg-6">

                            <div class="form-group">
                                <label>Date Range</label>
                                <div>
                                    <div class="input-daterange input-group" id="date-range">
                                        <input class="form-control" name="start" type="text" value="<?= ($start!=null)?date("m/d/Y", strtotime($start)):''; ?>">
                                        <span class="input-group-addon bg-custom b-0">to</span>
                                        <input class="form-control" name="end" type="text" value="<?= ($end!=null)?date("m/d/Y", strtotime($end)):''; ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group" style="padding-bottom: 10%;">
                                <input class="btn btn-success pull-right" type="submit" name="submit" value="Search" />
                            </div>





                        </div>
                        </form>

                        <div class="col-lg-6">
                            <div class="form-group pull-right">
                                <label>Total Sales [LKR] </label>
                                <div>
                                    <?= number_format($records_total[0]->amount,2) ?>
                                </div>
                            </div>

                            </div>
                    </div>
                    <div class="card-box">
                        <h4 class="header-title m-t-0 m-b-30">Current Sales</h4>



                        <div class="row">
                            <div class="col-lg-12 col-sm-12 col-xs-12 col-md-12 col-xl-12">
                                <table id="datatable" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                    <thead>
                                    <tr>
                                        <th> #</th>
                                        <th> Order Date</th>
                                        <th> Customer Name</th>
                                        <th> Receipt No</th>
                                        <th> Cart Total</th>
<!--                                        <th> Product Status</th>-->

                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($records as $k => $row): ?>

                                        <tr>
                                            <td> <?= $k + 1 ?>  </td>
                                            <td> <?= date("Y-m-d", strtotime($row->OrderDate));  ?>  </td>
                                            <td> <?= $row->FirstName ?> <?= $row->LastName ?>   </td>
                                            <td> <?= $row->ReceiptNo ?> </td>
                                            <td> <?= number_format($row->CartTotal,2) ?>  </td>

                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- container -->
    </div>
    <!-- content -->
</div><!-- End content-page -->

<!-- ============================================================== -->
<!-- End Right content here -->
<!-- ============================================================== -->

<?php $this->view('includes/footer_start.php') ?>
<!-- extra js start -->
<!-- Required datatable js -->
<script src="<?= base_url("assets/plugins/datatables/jquery.dataTables.min.js") ?>"></script>
<script src="<?= base_url("assets/plugins/datatables/dataTables.bootstrap4.min.js") ?>"></script>

<script src="<?= base_url("assets/plugins/datatables/dataTables.buttons.min.js") ?>"></script>
<script src="<?= base_url("assets/plugins/datatables/buttons.bootstrap4.min.js") ?>"></script>
<script src="<?= base_url("assets/plugins/datatables/jszip.min.js") ?>"></script>
<script src="<?= base_url("assets/plugins/datatables/pdfmake.min.js") ?>"></script>
<script src="<?= base_url("assets/plugins/datatables/vfs_fonts.js") ?>"></script>
<script src="<?= base_url("assets/plugins/datatables/buttons.html5.min.js") ?>"></script>
<script src="<?= base_url("assets/plugins/datatables/buttons.print.min.js") ?>"></script>
<script src="<?= base_url("assets/plugins/datatables/buttons.colVis.min.js") ?>"></script>

<script type="text/javascript">
    $(document).ready(function () {
//        $('#datatable').DataTable();

        $(".button-menu-mobile").click();

        var table = $('#datatable').DataTable({
            lengthChange: false,
            buttons: ['copy', 'excel', 'pdf', 'print','colvis']
        });

        table.buttons().container().appendTo('#datatable_wrapper .col-md-6:eq(0)');
    });

    wrapper
</script>

<!-- extra js end -->
<?php $this->view('includes/footer_end.php') ?>


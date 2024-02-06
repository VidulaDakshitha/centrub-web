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
                        <h4 class="page-title">Customer Details</h4>
                        <ol class="breadcrumb p-0">
                            <li><a href="<?= base_url('') ?>">Dashboard</a></li>
                            <li class="active">Customer List</li>
                        </ol>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-12">
                    <div class="row">
                        <div class="col-lg-12">

                        </div>
                    </div>
                    <div class="card-box">
                        <h4 class="header-title m-t-0 m-b-30">Customer Details</h4>


                        <div class="row">
                            <div class="col-lg-12 col-sm-12 col-xs-12 col-md-12 col-xl-12">
                                <table id="datatable" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                    <thead>
                                    <tr>
                                        <th> #</th>
                                        <th> Reg: Date/Time</th>
                                        <th> Customer Name</th>
                                        <th> eMail</th>
                                        <th> Mobile Number</th>
                                        <th> Land Number</th>
                                        <th> Address</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($records as $k => $row): ?>

                                        <tr>
                                            <td> <?= $k + 1 ?>  </td>
                                            <td> <?= $row->CreatedDate ?>  </td>
                                            <td> <?= $row->FirstName ?> <?= $row->LastName ?>  </td>
                                            <td> <?= $row->Email ?>  </td>
                                            <td> <?= $row->MobileNumber ?>  </td>
                                            <td> <?= $row->LandPhoneNumber ?>  </td>
                                            <td>
                                                <?= $row->Address1 ?>  <br/>
                                                <?= $row->Address2 ?><br/>
                                                <?= $row->CityTitle ?>,
                                                <?= $row->CountryTitle ?><br/>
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


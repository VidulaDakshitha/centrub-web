<?php  $this->view('includes/header_start.php'); ?>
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
                        <h4 class="page-title">Expired Documents App:</h4>
                        <ol class="breadcrumb p-0">
                            <li><a href="<?= base_url('') ?>">Dashboard</a></li>
                            <li><a href="<?= base_url('applications') ?>"> Application</a></li>
                            <li class="active"> Expired Documents App: List</li>
                        </ol>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-12">

                    <div class="card-box">
                        <h4 class="header-title m-t-0 m-b-30">Application Details</h4>

                        <div class="row">
                            <div class="col-lg-12 col-sm-12 col-xs-12 col-md-12 col-xl-12">
                                <table id="datatable" class=" table table-striped ">
                                    <thead>
                                    <tr>
                                        <th> Name</th>
                                        <th> CDC No</th>
                                        <th> Passport No</th>
                                        <th> Application No</th>
                                        <th> Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    date_default_timezone_set('Asia/Colombo');
                                    $today=date('Y-m-d');
                                    ?>
                                    <?php foreach ($records as $k => $row): ?>
                                    <?php if($today>$row->PassportExDate || $today>$row->NCDCExDate || $today>$row->OCDCExDate): ?>

                                        <tr>
                                            <td> <?= $row->Surname ?> <?= $row->GivenName ?>  </td>
                                            <td> <?= $row->NCDCNo ?> </td>
                                            <td> <?= $row->PassportNO ?> </td>
                                            <td> <?= $row->ApplicationNo ?> </td>
                                            <td>
                                                <a target="_blank" href="<?= base_url('AssignApplications') . "/view_app/$row->ApplicationsId" ?>"
                                                   class="btn btn-primary fa fa-bars "> View </a>
                                            </td>

                                        </tr>

                                    <?php  endif; ?>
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

<script type="text/javascript">
    $(document).ready(function () {
        $('#datatable').DataTable();

    });
</script>

<!-- extra js end -->
<?php $this->view('includes/footer_end.php') ?>


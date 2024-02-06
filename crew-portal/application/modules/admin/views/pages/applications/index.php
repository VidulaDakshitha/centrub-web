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
                        <h4 class="page-title">Application</h4>
                        <ol class="breadcrumb p-0">
                            <li><a href="<?= base_url('') ?>">Dashboard</a></li>
                            <li><a href="<?= base_url('admin/applications') ?>"> Application</a></li>
                            <li class="active"> Application List</li>
                        </ol>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>
            <?php $this->view('includes/notification.php'); ?>
            <div class="row">
                <div class="col-sm-12">
                    <div class="row" style="display: none">
                        <div class="col-lg-12">
                            <a class="btn btn-info m_b_10 pull-left fa fa-plus "
                               href="<?= current_url() . "/create" ?>"> Create New </a>
                        </div>
                    </div>
                    <div class="card-box">
                        <h4 class="header-title m-t-0 m-b-30">Application Details</h4>

                        <div class="row">
                            <div class="col-lg-12 col-sm-12 col-xs-12 col-md-12 col-xl-12">
                                <table id="datatable" class=" table table-striped ">
                                    <thead>
                                    <tr>
                                        <th> #</th>
                                        <th> Name</th>
                                        <th> Email</th>
                                        <th> Telephone</th>
                                        <th> Verify Status</th>
                                        <th> Created Date</th>
                                        <th> Option</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($records as $k => $row): ?>
                                        <tr>
                                            <td> <?= $k + 1 ?>  </td>
                                            <td> <?= $row->OtherNames ?> <?= $row->Surname ?>  </td>
                                            <td> <?= $row->PEmail ?> </td>
                                            <td> <?= $row->PTelephone ?> </td>
                                            <td>
                                                <?php
                                                if($row->Verify==1){
                                                    echo 'Verified Application';
                                                }else{ ?>
                                                    <a href="<?= current_url() ?>/verify/<?=$row->CustomerId ?>"
                                                       class="btn btn-primary-outline fa fa-user verify-btn "> Verify </a>
                                                    <?php   }
                                                ?>
                                            </td>
                                            <td> <?= $row->CreatedDate ?> </td>
                                            <td class="text-center">

                                                <a href="<?= current_url() . "/edit/$row->ApplicationsId" ?>"
                                                   class="btn btn-warning fa fa-edit " style="display: none;"> Edit </a>

                                                <a href="<?= current_url() . "/download_pdf/$row->CustomerId" ?>" target="_blank"
                                                   class="btn btn-success btn-sm fa fa-view fa-file-pdf-o"> View(PDF) </a>

                                                <a href="<?= current_url() . "/download_word/$row->CustomerId" ?>"
                                                   class="btn btn-success btn-sm fa fa-view fa-file-word-o"> View(Word) </a>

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

<script type="text/javascript">
    $(document).ready(function () {
        $('#datatable').DataTable();

    });
</script>

<!-- extra js end -->
<?php $this->view('includes/footer_end.php') ?>


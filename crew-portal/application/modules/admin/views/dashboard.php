<?php $this->view('includes/header_start.php'); ?>
<!-- extra css start -->
<!-- extra css end -->
<?php $this->view('includes/header_end.php'); ?>


<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->

<style>
    .m-b-20 {
        margin-bottom: 35px !important;
    }
</style>
<div class="content-page">
    <!-- Start content -->
    <div class="content">
        <div class="container">

            <div class="row">
                <div class="col-xs-12">
                    <div class="page-title-box">
                        <h4 class="page-title">Dashboard</h4>
                        <ol class="breadcrumb p-0">
                            <li>
                                <a href="<?= base_url('admin') ?>"><?= title ?></a>
                            </li>
                            <li class="active">
                                Dashboard
                            </li>
                        </ol>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>
            <!-- end row -->

            <div class="row">

                <div class="col-xs-12 col-md-6 col-lg-6 col-xl-3" style="display: <?= ($user->Type==999 ) ?'none':'' ?>">
                    <div class="card-box tilebox-one">
                        <i class="fa fa-cogs pull-xs-right text-muted"></i>
                        <h6 class="text-muted text-uppercase m-b-20"> Master Settings </h6>

                       <a href="<?= base_url('admin/category/create') ?>" class="btn btn-success btn-sm w-sm waves-effect waves-light ">Create</a>
                        <a href="<?= base_url('admin/category/') ?>"><span class="btn btn-danger btn-sm w-sm waves-effect waves-light pull-right">Manage</span></a>
                    </div>
                </div>
                <div class="col-xs-12 col-md-6 col-lg-6 col-xl-3" style="display: <?= ($user->Type==999 ) ?'none':'' ?>">
                    <div class="card-box tilebox-one">
                        <i class="fa fa-anchor pull-xs-right text-muted"></i>
                        <h6 class="text-muted text-uppercase m-b-20">Applications</h6>

                        <a href="<?= base_url('admin/applications/create') ?>" class="btn btn-success btn-sm w-sm waves-effect waves-light "> Create</a>
                        <a href="<?= base_url('admin/applications/') ?>" class="btn btn-danger btn-sm w-sm waves-effect waves-light pull-right">Manage</a>
                    </div>
                </div>
                <div class="col-xs-12 col-md-6 col-lg-6 col-xl-3" style="display: <?= ($user->Type==999 ) ?'none':'' ?>">
                    <div class="card-box tilebox-one">
                        <i class="icon-chart pull-xs-right text-muted"></i>
                        <h6 class="text-muted text-uppercase m-b-20"> Foreign Principal </h6>

                        <a href="<?= base_url('admin/foreign/create') ?>" class="btn btn-success btn-sm w-sm waves-effect waves-light "> Create</a>
                        <a href="<?= base_url('admin/foreign/') ?>" class="btn btn-danger btn-sm w-sm waves-effect waves-light pull-right ">Manage</a>
                    </div>
                </div>
                <div class="col-xs-12 col-md-6 col-lg-6 col-xl-3" style="display: <?= ($user->Type==999 ) ?'none':'' ?>">
                    <div class="card-box tilebox-one">
                        <i class="icon-rocket pull-xs-right text-muted"></i>
                        <h6 class="text-muted text-uppercase m-b-20">Assign Applications  </h6>

                        <a href="<?= base_url('admin/admin/AssignApplications') ?>" class="btn btn-danger btn-sm w-sm waves-effect waves-light ">
                       Manage
                        </a>
                    </div>
                </div>


                <div class="col-xs-12 col-md-6 col-lg-6 col-xl-3" style="display: <?= ($user->Type==1 ) ?'none':'' ?>">
                    <div class="card-box tilebox-one">
                        <i class="fa fa-anchor pull-xs-right text-muted"></i>
                        <h6 class="text-muted text-uppercase m-b-20">View Applications  </h6>

                        <a href="<?= base_url('admin/AssignApplications/view_applications') ?>" class="btn btn-danger btn-md w-sm waves-effect waves-light ">
                            View</a>
                    </div>
                </div>

            </div>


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
<!-- extra js start -->
<!-- extra js end -->
<?php $this->view('includes/footer_end.php') ?>

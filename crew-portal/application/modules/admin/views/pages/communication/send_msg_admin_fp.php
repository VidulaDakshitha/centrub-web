<?php
$page = current_url();
$sec = "30";

//p($page);exit;
?>

<?php $this->view('includes/header_start.php'); ?>
<!-- extra css start -->
<meta http-equiv="refresh" content="<?php echo $sec?>;URL='<?php echo $page?>'">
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
                        <h4 class="page-title">Inbox</h4>
                        <ol class="breadcrumb p-0">
                            <li><a href="<?= base_url('') ?>">Dashboard</a></li>
                            <li><a href=""> Inbox</a></li>
                            <li class="active"> Inbox </li>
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

                    <div class="col-xs-12 col-md-6">

                        <div class="card-box">







                            <h4 class="header-title m-t-0 m-b-20">Inbox</h4>
                            <div class="message-content-inner">

                                <!-- Time Sign -->
<!--                                <div class="message-time-sign">-->
<!--                                    <span>28 June, 2019</span>-->
<!--                                </div>-->
                                <?php foreach ($records as $k => $row): ?>


                                    <div class="message-bubble <?= ($row->Type==1)?'me':'' ?>">
                                    <div class="message-bubble-inner">
                                        <div class="message-avatar">
                                            <img src="<?= ($row->Type==999)?
                                                'https://cdn4.iconfinder.com/data/icons/small-n-flat/24/user-512.png':
                                                'https://cdn1.iconfinder.com/data/icons/ecommerce-and-business-icon-set/256/admin.png'   ?>"  alt="">

                                        </div>
                                        <div class="message-text">
                                            <small><?= $row->ApplicationsData ?></small>
                                            <p><?= $row->Massage ?> </p>
                                        </div>
                                    </div>
                                    <div class="clearfix"></div>
                                </div>


                                <?php endforeach; ?>


                            </div>







                        </div>
                    </div>


                    <div class="card-box">
                        <h4 class="header-title m-t-0 m-b-30">Information</h4>

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <div class="row">

                                        <div class="col-lg-6" >
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <label for="description">Application </label>
                                                    <select class="form-control select2" name="form[ApplicationsId]" required>.
                                                        <option value=""> Select Application No</option>
                                                        <?php foreach ($fp_app_list as $list): ?>
                                                            <option
                                                                value="<?= $list->ApplicationsId ?>"  > <?= $list->FirstName.'-'.$list->PassportNo ?> </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-12" >
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <label for="description">Message</label>
                                                    <textarea rows="5" name="form[Massage]"
                                                              class="form-control" required><?= $obj->Massage ?></textarea>

<!--                                                    <input type="text" id="price" name="form[BankName]"-->
<!--                                                           value=""-->
<!--                                                           class="form-control">-->
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>






                    <button class="btn btn-success pull-right"> Send</button>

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

</div>
<!-- content -->

</div>
<!-- End content-page -->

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








<!-- extra js end -->
<?php $this->view('includes/footer_end.php') ?>

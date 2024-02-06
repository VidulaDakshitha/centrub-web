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
                        <h4 class="page-title">Currents Orders</h4>
                        <ol class="breadcrumb p-0">
                            <li><a href="<?= base_url('') ?>">Dashboard</a></li>
                            <li><a href="<?= base_url('Transaction') ?>"> Transaction</a></li>
                            <li class="active"> Transaction List</li>
                        </ol>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>
            <?php $this->view('includes/notification.php'); ?>
            <div class="row">
                <div class="col-sm-12">
                    <div class="row">

                    </div>
                    <div class="card-box">
                        <h4 class="header-title m-t-0 m-b-30">Transaction Details</h4>

                        <div class="row">
                            <div class="col-lg-12 col-sm-12 col-xs-12 col-md-12 col-xl-12">
                                <table id="datatable" class=" table table-striped ">
                                    <thead>
                                    <tr>
                                        <th> #</th>
                                        <th> Receipt No</th>
                                        <th> Receipt Total</th>
                                        <th> Order Date</th>
                                        <th> TxtReference</th>
                                        <th> Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i=0;foreach ($records as $k => $row):
                                        if($row->Dispatch != 1 AND $row->Cancel != 1){
                                            $i++;
                                        ?>
                                        <tr>
                                            <td> <?= $i  ?>  </td>
                                            <td> <?= $row->ReceiptNo ?> </td>
                                            <td> <?= number_format($row->CartTotal,2) ?> </td>
                                            <td> <?= $row->OrderDate ?> </td>
                                            <td> <?= $row->TxtReference ?> </td>
                                            <td class="text-center">
                                                <a href="<?= current_url() . "/dispatch/$row->OrderId" ?>"
                                                   class="btn btn-warning fa fa-cloud "  target="_blank"> Dispatch </a>


                                                <a href="<?= current_url() . "/cancel/$row->OrderId" ?>"
                                                   class="btn btn-danger fa fa-recycle cancel-btn "> Reverse </a>
                                            </td>
                                        </tr>
                                    <?php }
                                    endforeach; ?>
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

<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/4.4.0/bootbox.min.js"></script>-->

<script type="text/javascript">
    $(document).ready(function () {
        $('#datatable').DataTable();

    });

    /*function win_alert(){
        bootbox.prompt("This is the default prompt!", function(result){
            //console.log(result);
           if(result ){
               alert(result);
           }
        });
    }*/


</script>

<!-- extra js end -->
<?php $this->view('includes/footer_end.php') ?>


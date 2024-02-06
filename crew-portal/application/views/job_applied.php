<!doctype html>
<html lang="en">
<head>
    <?php $this->view('inc/header_tag');?>
    <link href="https://cdn.datatables.net/1.10.22/css/jquery.dataTables.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
</head>
<body>

<div id="wrapper">

    <?php $this->view('inc/site_header');?>



    <!-- Dashboard Container -->
    <div class="dashboard-container">

        <!-- Dashboard Sidebar
        ================================================== -->
        <div class="dashboard-sidebar">
            <div class="dashboard-sidebar-inner" data-simplebar>
                <div class="dashboard-nav-container">

                    <!-- Responsive Navigation Trigger -->
                    <a href="#" class="dashboard-responsive-nav-trigger">
					<span class="hamburger hamburger--collapse" >
						<span class="hamburger-box">
							<span class="hamburger-inner"></span>
						</span>
					</span>
                        <span class="trigger-title">Dashboard Navigation</span>
                    </a>

                    <!-- Navigation -->
                    <div class="dashboard-nav">
                        <div class="dashboard-nav-inner">

                            <ul >
                                <li ><a href="<?=base_url()?>User/My-Account"><i class="icon-material-outline-dashboard"></i> Dashboard</a></li>
                                <li><a href="<?= base_url('User/Feedback') ?>"><i class="icon-material-outline-question-answer"></i> Messages </a></li>
                                <li class="active"><a href="<?=base_url()?>User/Job-Applied"><i class="icon-material-outline-star-border"></i> Job Applied</a></li>
                                <li><a href="<?= base_url('User/Create-Your-CV') ?>"><i class="icon-material-outline-rate-review"></i> Modify CV</a></li>
                            </ul>



                        </div>
                    </div>
                    <!-- Navigation / End -->

                </div>
            </div>
        </div>
        <!-- Dashboard Sidebar / End -->


        <!-- Dashboard Content
        ================================================== -->
        <div class="dashboard-content-container" data-simplebar>
            <div class="dashboard-content-inner" >

                <!-- Dashboard Headline -->
                <div class="dashboard-headline">
                    <h3>Job Applied</h3>
                    <!-- <span>We are glad to see you again!</span> -->

                    <!-- Breadcrumbs -->
                    <nav id="breadcrumbs" class="dark">
                        <ul>
                            <li><a href="<?=base_url()?>">Home</a></li>
                            <li>Dashboard</li>
                            <li>Job Applied</li>
                        </ul>
                    </nav>
                </div>

                <!-- Fun Facts Container -->
            <div class="" >
                <div class="container-fluid" style="padding: 50px; background-color: white; box-shadow: 0 0 12px 0 rgba(0, 0, 0, .06); border-radius: 4px;">
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table">
                                <thead>
                                  <tr>
                                    <th>Title</th>
                                    <th>Category</th>
                                    <th>Date</th>
                                    
                                  </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($records as $row) {
                                       
                                     ?>
                                  <tr>
                                    <td><?=$row->VacancyTitle?></td>
                                    <td><?=$row->CategoryTitle?></td>
                                    <td><?=date('d-M-Y', strtotime($row->CreatedDate))?></td>
                                  </tr>
                                  <?php } ?>
                                </tbody>
                              </table>
                        </div>
                    </div>

                </div>
            </div>

                <!-- Row -->

                <!-- Row / End -->

                <!-- Footer -->

                <!-- Footer / End -->

            </div>
        </div>
        <!-- Dashboard Content / End -->

    </div>
    <!-- Dashboard Container / End -->

    <?php $this->view('inc/site_footer');?>


</div>

<script type="text/javascript">
    $(document).ready( function () {
    $('#myTable').DataTable();
    // alert('ela');
} );
</script>

<?php $this->view('inc/footer_js');?>

<script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
</body>
</html>
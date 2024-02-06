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

<style>
    .hidden{
        display: none;
    }
</style>

<div class="content-page">
    <!-- Start content -->
    <div class="content">
        <div class="container">
            <div class="row">
                <div class="col-xs-12">
                    <div class="page-title-box">
                        <h4 class="page-title">Vacancy Question Information</h4>
                        <ol class="breadcrumb p-0">
                            <li><a href="<?= base_url('') ?>">Dashboard</a></li>
                            <li><a href="<?= base_url('') ?>"> Vacancy</a></li>
                            <li><a href="<?= base_url('') ?>"> <?= $records->VacancyTitle ?></a></li>
                            <li class="active"> Vacancy Question <?= empty($obj->ProductOptionId) ? "Create" : "Edit" ?> </li>
                        </ol>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>
            <!-- end row -->

            <?php $this->view('includes/notification.php'); ?>
            <style>
                .error{
                    color: red;
                }
            </style>

            <div class="row">
                <div class="col-sm-12">
                    <?= form_open() ?>
                    <div class="card-box">
                        <?php echo validation_errors('<div class="error">', '</div>'); ?>
                        <h4 class="header-title m-t-0 m-b-30"><?= $records->VacancyTitle ?></h4>

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <div class="row">




                                        <div class="col-lg-12">

                                        </div>

                                        <div class="col-lg-12">

                                            <div class="form-group">
                                                <div class="form-group">
                                                    <label for="description">Question</label>
                                                    <textarea rows="5" name="form[Question]"
                                                              class="form-control"><?= $obj->Question ?></textarea>
                                                    <?= form_error('form[Question]') ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="name">Answer Type</label>
                                                <input type="hidden"  name="form[VacancyId]" value="<?= $records->VacancyId ?>">
                                                <select class="form-control" name="form[AnswerType]" id="AnswerType" required>
                                                    <option value=""> Select Answer Type</option>
                                                        <option value="1" <?= set_value('form[AnswerType]', $obj->AnswerType) == 1 ? "selected" : ""  ?>> Essay </option>
                                                        <option value="2" <?= set_value('form[AnswerType]', $obj->AnswerType) == 2 ? "selected" : ""  ?>> Multiple choice 2 </option>
                                                        <option value="4" <?= set_value('form[AnswerType]', $obj->AnswerType) == 4 ? "selected" : ""  ?>> Multiple choice 4 </option>
                                                        <option value="6" <?= set_value('form[AnswerType]', $obj->AnswerType) == 6 ? "selected" : ""  ?>> Multiple choice 6 </option>
                                                </select>
                                                <?= form_error('form[AnswerType]') ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-6"></div>



                                        <div class="col-lg-12 hidden" id="Essay">
                                            <div class="form-group">
                                                <label for="name"> Essay Label</label>
                                                <input type="text" id="EssayLabel" name="form[EssayLabel]"
                                                       value="<?= set_value('form[EssayLabel]',$obj->EssayLabel) ?>"
                                                       class="form-control">
                                                <?= form_error('form[EssayLabel]') ?>
                                            </div>
                                        </div>



                                        <div class="col-lg-6 hidden" id="Answer1">
                                            <div class="form-group">
                                                <label for="name">Answer Label 01</label>
                                                <input type="text" id="Answer1" name="form[Answer1]"
                                                       value="<?= set_value('form[Answer1]',$obj->Answer1) ?>"
                                                       class="form-control">
                                                <?= form_error('form[Answer1]') ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 hidden" id="Answer2">
                                            <div class="form-group">
                                                <label for="name">Answer Label 02</label>
                                                <input type="text" id="EssayLabel02" name="form[Answer2]"
                                                       value="<?= set_value('form[Answer2]',$obj->Answer2) ?>"
                                                       class="form-control">
                                                <?= form_error('form[Answer2]') ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 hidden" id="Answer3">
                                            <div class="form-group">
                                                <label for="name">Answer Label 03</label>
                                                <input type="text" id="Answer3" name="form[Answer3]"
                                                       value="<?= set_value('form[Answer3]',$obj->Answer3) ?>"
                                                       class="form-control">
                                                <?= form_error('form[Answer3]') ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 hidden" id="Answer4">
                                            <div class="form-group">
                                                <label for="name">Answer Label 04</label>
                                                <input type="text" id="Answer4" name="form[Answer4]"
                                                       value="<?= set_value('form[Answer4]',$obj->Answer4) ?>"
                                                       class="form-control">
                                                <?= form_error('form[Answer4]') ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 hidden" id="Answer5">
                                            <div class="form-group">
                                                <label for="name">Answer Label 05</label>
                                                <input type="text" id="Answer5" name="form[Answer5]"
                                                       value="<?= set_value('form[Answer5]',$obj->Answer5) ?>"
                                                       class="form-control">
                                                <?= form_error('form[Answer5]') ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 hidden" id="Answer6">
                                            <div class="form-group">
                                                <label for="name">Answer Label 06</label>
                                                <input type="text" id="Answer6" name="form[Answer6]"
                                                       value="<?= set_value('form[Answer6]',$obj->Answer6) ?>"
                                                       class="form-control">
                                                <?= form_error('form[Answer6]') ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-6"></div>



                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>


                   




                    <button class="btn btn-success pull-right"> Save</button>

                    <?= form_close() ?>







                    <br/>
                    <br/>
                    <div >
                        <div class="card-box">
                            <h4 class="header-title m-t-0 m-b-30">Current Questions
                                <small> <?= $records->VacancyTitle ?></small>
                            </h4>

                            <div class="row ">
                                <div class="col-lg-12 col-sm-12 col-xs-12 col-md-12 col-xl-12">
                                    <table id="datatable" class=" table table-striped ">
                                        <thead>
                                        <tr>
                                            <th> #</th>
                                            <th> Question</th>
                                            <th> Answer Type</th>
                                            <th> Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php foreach ($avaQuestion as $k => $row): ?>
                                            <tr>
                                                <td> <?= $k+1 ?> </td>
                                                <td> <?= $row->Question ?></td>
                                                <td>

                                                    <?php

                                                    switch ($row->AnswerType) {
                                                        case 1:
                                                            echo 'Essay';
                                                            break;
                                                        case 2:
                                                            echo 'Multiple choice 2';
                                                            break;
                                                        case 4:
                                                            echo 'Multiple choice 4';
                                                            break;
                                                        case 6:
                                                            echo 'Multiple choice 6';
                                                            break;
                                                    }
                                                    ?>

                                                </td>

                                                <td class="text-center">
                                                    <a href="<?= base_url() . "admin/Vacancy/question_edit/".$row->VacancyId.'/'.$row->VacancyQuestionId  ?>"
                                                       class="btn btn-warning fa fa-edit "> Edit </a>
                                                    <a href="<?= base_url() . "admin/Vacancy/question_delete/".$row->VacancyId.'/'.$row->VacancyQuestionId  ?>"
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

<script>
    $('#AnswerType').change(function(){
        var AnswerType = $(this).val();
        console.log(AnswerType)

        if(AnswerType==1){
            $('#Answer1').addClass('hidden');
            $('#Answer2').addClass('hidden');
            $('#Answer3').addClass('hidden');
            $('#Answer4').addClass('hidden');
            $('#Answer5').addClass('hidden');
            $('#Answer6').addClass('hidden');

            $('#Essay').removeClass('hidden');

        }else if(AnswerType==2){
            $('#Essay').addClass('hidden');
            $('#Answer3').addClass('hidden');
            $('#Answer4').addClass('hidden');
            $('#Answer5').addClass('hidden');
            $('#Answer6').addClass('hidden');

            $('#Answer1').removeClass('hidden');
            $('#Answer2').removeClass('hidden');
        }else if(AnswerType==4){
            $('#Essay').addClass('hidden');
            $('#Answer5').addClass('hidden');
            $('#Answer6').addClass('hidden');

            $('#Answer1').removeClass('hidden');
            $('#Answer2').removeClass('hidden');
            $('#Answer3').removeClass('hidden');
            $('#Answer4').removeClass('hidden');
        }else if(AnswerType==6){
            $('#Essay').addClass('hidden');
            $('#Answer1').removeClass('hidden');
            $('#Answer2').removeClass('hidden');
            $('#Answer3').removeClass('hidden');
            $('#Answer4').removeClass('hidden');
            $('#Answer5').removeClass('hidden');
            $('#Answer6').removeClass('hidden');
        }else{
            $('#Answer1').addClass('hidden');
            $('#Answer2').addClass('hidden');
            $('#Answer3').addClass('hidden');
            $('#Answer4').addClass('hidden');
            $('#Answer5').addClass('hidden');
            $('#Answer6').addClass('hidden');
            $('#Essay').addClass('hidden');
        }

    }).trigger('change');
</script>

<!-- extra js end -->
<?php $this->view('includes/footer_end.php') ?>

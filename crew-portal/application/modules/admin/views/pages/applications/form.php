<?php $this->view('includes/header_start.php'); ?>
<!-- extra css start -->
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
                        <h4 class="page-title">Application</h4>
                        <ol class="breadcrumb p-0">
                            <li><a href="<?= base_url('') ?>">Dashboard</a></li>
                            <li><a href="<?= base_url('applications') ?>"> Application</a></li>
                            <li class="active"> Application <?= empty($obj->CategoryId) ? "Create" : "Edit" ?> </li>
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
                    <?php if (validation_errors()) { ?>
                    <div class=" col-lg-12 col-sm-12 col-xs-12 col-md-12 col-xl-12 alert alert-danger  alert-success alert-dismissible fade in ">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <?php echo validation_errors(); ?>
                    </div>
                    <?php } ?>
                    <div class="card-box">
                        <h4 class="header-title m-t-0 m-b-30">General Information</h4>

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="name">DOC No </label>
                                                <input type="text" id="DocNo" name="form[DocNo]"
                                                       value="<?= $obj->DocNo ?>"
                                                       class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="name">Issue No </label>
                                                <input type="text" id="IssueNo" name="form[IssueNo]"
                                                       value="<?= $obj->IssueNo ?>"
                                                       class="form-control">
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="name">Issue Date </label>
                                                <input type="text" name="form[IssueDate]"
                                                       value="<?= $obj->IssueDate ?>"
                                                       class="form-control datepicker_disable_future">
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="name">Rank </label>
                                                <input type="text" id="Rank" name="form[Rank]"
                                                       value="<?= $obj->Rank ?>"
                                                       class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="name">Application No </label>
                                                <input type="text" id="ApplicationNo" name="form[ApplicationNo]"
                                                       value="<?= $obj->ApplicationNo ?>"
                                                       class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-box">
                        <h4 class="header-title m-t-0 m-b-30">General Information</h4>

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <div class="row">

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="name">Surname </label>
                                                <input type="text" id="CategoryTitle" name="form[Surname]"
                                                       value="<?= $obj->Surname ?>"
                                                       class="form-control">
                                                <?= form_error('form[Surname]') ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="name">Given Name </label>
                                                <input type="text" id="CategoryTitle" name="form[GivenName]"
                                                       value="<?= $obj->GivenName ?>"
                                                       class="form-control">
                                                <?= form_error('form[GivenName]') ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="name">Date of Birth </label>
                                                <input type="text" name="form[BirthDay]"
                                                       value="<?= $obj->BirthDay ?>"
                                                       class="form-control datepicker_disable_future">
                                                <?= form_error('form[BirthDay]') ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="name">Place of Birth </label>
                                                <input type="text" id="CategoryTitle" name="form[BirthPlace]"
                                                       value="<?= $obj->BirthPlace ?>"
                                                       class="form-control">
                                                <?= form_error('form[BirthPlace]') ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="name">Nationality </label>
                                                <input type="text" id="CategoryTitle" name="form[Nationality]"
                                                       value="<?= $obj->Nationality ?>"
                                                       class="form-control">
                                                <?= form_error('form[Nationality]') ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="name">Religion </label>
                                                <input type="text" id="CategoryTitle" name="form[Religion]"
                                                       value="<?= $obj->Religion ?>"
                                                       class="form-control">
                                                <?= form_error('form[Religion]') ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="name">Father's Name </label>
                                                <input type="text" id="CategoryTitle" name="form[FatherName]"
                                                       value="<?= $obj->FatherName ?>"
                                                       class="form-control">
                                                <?= form_error('form[FatherName]') ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="name">Mother's Name </label>
                                                <input type="text" id="CategoryTitle" name="form[MotherName]"
                                                       value="<?= $obj->MotherName ?>"
                                                       class="form-control">
                                                <?= form_error('form[MotherName]') ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="name">Marital Status </label>
                                                <!--<input type="text" id="CategoryTitle" name="form[MaritalStatus]"
                                                       value="<?/*= $obj->Type */?>"
                                                       class="form-control">-->

                                                <select class="form-control" name="form[MaritalStatus]">.
                                                    <option value="Single" <?= ( $obj->MaritalStatus=='Single')?'selected':'' ?>> Single</option>
                                                    <option value="Married" <?= ($obj->MaritalStatus=='Married')?'selected':'' ?>> Married</option>
                                                    <option value="Widowed" <?= ($obj->MaritalStatus=='Widowed')?'selected':'' ?>> Widowed</option>
                                                    <option value="Divorceds" <?= ($obj->MaritalStatus=='Divorced')?'selected':'' ?>> Divorced</option>
                                                </select>
                                                <?= form_error('form[Type]') ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="name">Spouse's Name </label>
                                                <input type="text" id="CategoryTitle" name="form[SpouseName]"
                                                       value="<?= $obj->SpouseName ?>"
                                                       class="form-control">
                                                <?= form_error('form[SpouseName]') ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="name">Number of Children </label>
                                                <input type="text" id="CategoryTitle" name="form[NumberChildren]"
                                                       value="<?= $obj->NumberChildren ?>"
                                                       class="form-control">
                                                <?= form_error('form[NumberChildren]') ?>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class=" form-group">
                                                <label for="name">Sons</label>
                                                <input type="text" id="CategoryTitle" name="form[Sons]"
                                                       value="<?= $obj->Sons ?>"
                                                       class="form-control">
                                                <?= form_error('form[Sons]') ?>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="name">Daughters</label>
                                                <input type="text" id="Daughter" name="form[Daughter]"
                                                       value="<?= $obj->Daughter ?>"
                                                       class="form-control">
                                                <?= form_error('form[Daughter]') ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="name">Contact No Mobile</label> <br/>
<!--                                                <label>Mobile </label>-->
                                                <input type="text" id="CategoryTitle" name="form[Mobile]"
                                                       value="<?= $obj->Mobile ?>"
                                                       class="form-control">
                                                <?= form_error('form[Mobile]') ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="name">Y/Fever Card No</label> <br/>
                                                <!--                                                <label>Card No </label>-->
                                                <input type="text" id="YCardNo" name="form[YCardNo]"
                                                       value="<?= $obj->YCardNo ?>"
                                                       class="form-control">
                                                <?= form_error('form[YCardNo]') ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="name">Home</label>
                                                <input type="text" id="CategoryTitle" name="form[Home]"
                                                       value="<?= $obj->Home ?>"
                                                       class="form-control">
                                                <?= form_error('form[Home]') ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="name">Expiry Date</label>
                                                <input type="text" id="YCardExDate" name="form[YCardExDate]"
                                                       value="<?= $obj->YCardExDate ?>"
                                                       class="form-control datepicker_disable_past">
                                                <?= form_error('form[YCardExDate]') ?>
                                            </div>
                                        </div>
<!--                                        </div>-->

<!--                                            <div class="col-md-6">-->
<!--                                                <div class="row">-->


<!--                                                </div>-->
<!--                                            </div>-->

                                        <div class="col-lg-6" >
                                            <div class="form-group">
                                                <label for="description">Home Address</label>
                                                <textarea  rows="5" name="form[Address]"
                                                          class="form-control"><?= $obj->Address ?></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label> Applicant Image
                                                    <small> image size ( 450px * 450px )</small>
                                                </label>
                                            </div>
                                            <div class="fileinput-button btn btn-success sepH_b">
                                                <i class="fa fa-plus"></i>
                                                <span> Add file </span>
                                                <input class="image_upload" data-for="#default_img_grid_upload"
                                                       data-name="Image" type="file" name="userfile">
                                            </div>
                                            <input type="hidden" name="form[Image]" value="">
                                            <ul class="img-grid2 img-grid  clearfix" id="default_img_grid_upload">
                                                <?php if ($obj->Image): ?>
                                                    <li>
                                                        <div class="upload_img_single thumbnail">
                                                            <img src="<?= UP . $obj->Image ?>"
                                                                 class="thumbnail img-responsive" alt=""/>

                                                            <div class="upload_img_actions">
                                                                <span class=" fa fa-times pull-right btn  btn-danger  "
                                                                      onclick="image_upload.remove($(this))"> </span>
                                                                <a style="color: white"
                                                                   href="<?= UP . $obj->Image ?>"
                                                                   class="fa fa-search-plus pull-right btn  btn-success">
                                                                </a>
                                                                <input
                                                                    type="hidden" name="form[Image]"
                                                                    value="<?= $obj->Image ?>"></div>
                                                        </div>
                                                    </li>
                                                <?php endif; ?>
                                            </ul>
                                            <?= form_error('form[Image]') ?>
                                        </div>

                                        <div class="col-lg-3" >
                                            <div class="form-group">
                                                <label for="description">Height (CM)</label>
                                                <input type="text" id="CategoryTitle" name="form[Height]"
                                                       value="<?= $obj->Height ?>"
                                                       class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-3" >
                                            <div class="form-group">
                                                <label for="description">Weight (KG)</label>
                                                <input type="text" id="CategoryTitle" name="form[Weight]"
                                                       value="<?= $obj->Weight ?>"
                                                       class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-3" >
                                            <div class="form-group">
                                                <label for="description">Shoe Size</label>
                                                <input type="text" id="ShoeSize" name="form[ShoeSize]"
                                                       value="<?= $obj->ShoeSize ?>"
                                                       class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-3" >
                                            <div class="form-group">
                                                <label for="description">Overall Size</label>
                                                <input type="text" id="OverallSize" name="form[OverallSize]"
                                                       value="<?= $obj->OverallSize ?>"
                                                       class="form-control">
                                            </div>
                                        </div>









                                        <div class="col-lg-12">
                                            <h4 class="header-title m-t-0 m-b-30">Next of Kin</h4>
                                            <div class="row">
                                                <div class="col-lg-6" >
                                                    <div class="form-group">
                                                        <label for="description">Relationship</label>
                                                        <input type="text" id="NokRelationship" name="form[NokRelationship]"
                                                               value="<?= $obj->NokRelationship ?>"
                                                               class="form-control">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6" >
                                                    <div class="form-group">
                                                        <label for="description">Contact No</label>
                                                        <input type="text" id="NokContactNo" name="form[NokContactNo]"
                                                               value="<?= $obj->NokContactNo ?>"
                                                               class="form-control">
                                                    </div>
                                                </div>

                                                <div class="col-lg-12" >
                                                    <div class="form-group">
                                                        <label for="description">Full Name</label>
                                                        <input type="text" id="NokFullName" name="form[NokFullName]"
                                                               value="<?= $obj->NokFullName ?>"
                                                               class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>


                    <div class="card-box">


                        <div class="row">
                            <div class="col-lg-12">
                                <table id="datatable" class=" table table-striped ">
                                    <thead>
                                    <tr>
                                        <th> Description</th>
                                        <th> Number</th>
                                        <th> Place of Issue</th>
                                        <th> Date of Issue</th>
                                        <th> Date of Expiry</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    date_default_timezone_set('Asia/Colombo');
                                    $today=date('Y-m-d');
                                    ?>

                                        <tr style="background-color: <?= $today>$obj->PassportExDate?'#ee4337':'' ?>">
                                            <td style="font-weight: bold"> Passport  </td>
                                            <td> <input type="text"  name="form[PassportNO]" value="<?= $obj->PassportNO ?>" class="form-control">  </td>
                                            <td> <input type="text"  name="form[PassportPlace]" value="<?= $obj->PassportPlace ?>" class="form-control">  </td>
                                            <td> <input type="text"  name="form[PassportIssueDate]" value="<?= $obj->PassportIssueDate ?>" class="form-control datepicker_disable_future">  </td>
                                            <td> <input type="text"  name="form[PassportExDate]" value="<?= $obj->PassportExDate ?>" class="form-control datepicker_disable_past">  </td>
                                        </tr>
                                        <tr style="background-color: <?= $today>$obj->NCDCExDate?'#ee4337':'' ?>">
                                            <td style="font-weight: bold"> National CDC  </td>
                                            <td> <input type="text"  name="form[NCDCNo]" value="<?= $obj->NCDCNo ?>" class="form-control">  </td>
                                            <td> <input type="text"  name="form[NCDCPlace]" value="<?= $obj->NCDCPlace ?>" class="form-control">  </td>
                                            <td> <input type="text"  name="form[NCDCIssueDate]" value="<?= $obj->NCDCIssueDate ?>" class="form-control datepicker_disable_future">  </td>
                                            <td> <input type="text"  name="form[NCDCExDate]" value="<?= $obj->NCDCExDate ?>" class="form-control datepicker_disable_past">  </td>
                                        </tr>
                                        <tr style="background-color: <?= $today>$obj->OCDCExDate?'#ee4337':'' ?>">
                                            <td style="font-weight: bold"> Other CDC  </td>
                                            <td> <input type="text"  name="form[OCDCNo]" value="<?= $obj->OCDCNo ?>" class="form-control">  </td>
                                            <td> <input type="text"  name="form[OCDCPlace]" value="<?= $obj->OCDCPlace ?>" class="form-control">  </td>
                                            <td> <input type="text"  name="form[OCDCIssueDate]" value="<?= $obj->OCDCIssueDate ?>" class="form-control datepicker_disable_future">  </td>
                                            <td> <input type="text"  name="form[OCDCExDate]" value="<?= $obj->OCDCExDate ?>" class="form-control datepicker_disable_past">  </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card-box">
                        <h4 class="header-title m-t-0 m-b-30">Visa Information</h4>

                        <div class="row">
                            <div class="col-lg-12">
                                <table id="datatable" class=" table table-striped ">
                                    <thead>
                                    <tr>
                                        <th> Description</th>
                                        <th> Number</th>
                                        <th> Place of Issue</th>
                                        <th> Date of Issue</th>
                                        <th> Date of Expiry</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    <tr  style="background-color: <?= $today>$visa->VUSExDate?'#ee4337':'' ?>">
                                        <td style="font-weight: bold">
                                            Visa- US
                                        <input type="hidden"  name="visa[VisaType]" value=" Visa- US " class="form-control">
                                        </td>
                                        <td> <input type="text"  name="visa[VUSNo]" value="<?= $visa->VUSNo ?>" class="form-control">  </td>
                                        <td> <input type="text"  name="visa[VUSPlace]" value="<?= $visa->VUSPlace ?>" class="form-control">  </td>
                                        <td> <input type="text"  name="visa[VUSIssueDate]" value="<?= $visa->VUSIssueDate ?>" class="form-control datepicker_disable_future">  </td>
                                        <td> <input type="text"  name="visa[VUSExDate]" value="<?= $visa->VUSExDate ?>" class="form-control datepicker_disable_past">  </td>
                                    </tr>
                                    <tr style="background-color: <?= $today>$visa->OV1ExDate?'#ee4337':'' ?>">
                                        <td style="font-weight: bold">
                                            Other
                                            <input type="hidden"  name="visa[VisaType]" value="Other1" class="form-control">
                                        </td>
                                        <td> <input type="text"  name="visa[OV1No]" value="<?= $visa->OV1No ?>" class="form-control">  </td>
                                        <td> <input type="text"  name="visa[OV1Place]" value="<?= $visa->OV1Place ?>" class="form-control">  </td>
                                        <td> <input type="text"  name="visa[OV1IssueDate]" value="<?= $visa->OV1IssueDate ?>" class="form-control datepicker_disable_future">  </td>
                                        <td> <input type="text"  name="visa[OV1ExDate]" value="<?= $visa->OV1ExDate ?>" class="form-control datepicker_disable_past">  </td>
                                    </tr>
                                    <tr style="background-color: <?= $today>$visa->OV2ExDate?'#ee4337':'' ?>">
                                        <td style="font-weight: bold"> Other
                                            <input type="hidden"  name="visa[VisaType]" value="Other2" class="form-control">
                                        </td>
                                        <td> <input type="text"  name="visa[OV2No]" value="<?= $visa->OV2No ?>" class="form-control">  </td>
                                        <td> <input type="text"  name="visa[OV2Place]" value="<?= $visa->OV2Place ?>" class="form-control">  </td>
                                        <td> <input type="text"  name="visa[OV2IssueDate]" value="<?= $visa->OV2IssueDate ?>" class="form-control datepicker_disable_future">  </td>
                                        <td> <input type="text"  name="visa[OV2ExDate]" value="<?= $visa->OV2ExDate ?>" class="form-control datepicker_disable_past">  </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card-box">
                        <h4 class="header-title m-t-0 m-b-30">Certificate Information</h4>

                        <div class="row">
                        <?php if($obj->ApplicationsId){ ?>
                            <div class="col-lg-12 pull-right">
                                <a target="_blank" href="<?= base_url() . "AssignApplications/view_doc/$obj->ApplicationsId" ?>"
                                   class="btn btn-primary fa fa-file pull-right" > View Documents</a>
                            </div>
                        <?php } ?>


                            <div class="col-lg-12">
                                <table id="datatable" class=" table table-striped ">
                                    <thead>
                                    <tr>
                                        <th> Description</th>
                                        <th> Number</th>
                                        <th> Place of Issue</th>
                                        <th> Date of Issue</th>
                                        <th> Date of Expiry</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    <?php foreach ($categories as  $category):  ?>
                                        <!--check is empty or not $certificates -->
                                        <?php if($certificates){?>
                                            <?php foreach ($certificates as  $certificate):  ?>
                                            <!-- check CategoryId same to $certificate->CategoryId-->
                                                        <?php if($category->CategoryId==$certificate->CategoryId){  ?>

                                                            <tr style="background-color: <?= $today>$certificate->ExDate?'#ee4337':'' ?>">
                                                                <td  style="font-weight: bold">  <?= $category->CategoryTitle ?>  </td>
                                                                <td>
                                                                    <input type="hidden"  name="certificate[<?=$category->CategoryId ?>][CategoryId]" value="<?=$category->CategoryId ?>" class="form-control">
                                                                <input type="text"  name="certificate[<?=$category->CategoryId ?>][No]" value="<?= $certificate->No ?>" class="form-control">
                                                                </td>
                                                                <td> <input type="text"  name="certificate[<?=$category->CategoryId ?>][Place]" value="<?= $certificate->Place ?>" class="form-control">  </td>
                                                                <td> <input type="text" class="form-control datepicker_disable_future" name="certificate[<?=$category->CategoryId ?>][IssueDate]" value="<?= $certificate->IssueDate ?>" >  </td>
                                                                <td> <input type="text" class="form-control datepicker_disable_past" name="certificate[<?=$category->CategoryId ?>][ExDate]" value="<?= $certificate->ExDate ?>" >  </td>
                                                            </tr>

                                                        <?php } ?>



                                            <?php endforeach; ?>

                                        <?php }else{ ?>

                                            <tr>
                                                <td>  <?= $category->CategoryTitle ?>  </td>
                                                <td>
                                                    <input type="hidden"  name="certificate[<?=$category->CategoryId ?>][CategoryId]" value="<?=$category->CategoryId ?>" class="form-control">
                                                    <input type="text"  name="certificate[<?=$category->CategoryId ?>][No]" value="" class="form-control">
                                                </td>
                                                <td> <input type="text"  name="certificate[<?=$category->CategoryId ?>][Place]" value="" class="form-control">  </td>
                                                <td> <input type="text"  name="certificate[<?=$category->CategoryId ?>][IssueDate]" value="" class="form-control datepicker_disable_future">  </td>
                                                <td> <input type="text"  name="certificate[<?=$category->CategoryId ?>][ExDate]" value="" class="form-control datepicker_disable_past">  </td>
                                            </tr>

                                        <?php } ?>
                                    <?php endforeach; ?>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card-box">
                        <h4 class="header-title m-t-0 m-b-30">Sea Experience</h4>

                        <div class="row">
                            <div class="col-lg-12">
                                <table class="table table-bordered">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Type</th>
                                        <th>Vessel Name</th>
                                        <th>Company</th>

                                        <th>Rank</th>
                                        <th>Sing On Date</th>
                                        <th>Sign Off Date</th>
                                        <th>Reason Of Sing Off</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php for($i=1;$i<=6;$i++){?>
                                        <?php if($ships){ ?>
                                        <?php  foreach ($ships as $k => $ship): ?>
                                        <?php if($ship->RowID==$i): ?>
                                            <tr>
                                                    <th scope="row"><?= $i ?></th>
                                                    <td>
                                                        <input id="ModelNumber" name="ship[<?= $i ?>][RowID]" value="<?= $i ?>" class="form-control" placeholder="Type" type="hidden">
                                                        <input id="ModelNumber" name="ship[<?= $i ?>][Type]" value="<?= $ship->Type ?>" class="form-control" placeholder="Type" type="text">
                                                    </td>
                                                    <td>
                                                        <input id="ModelNumber" name="ship[<?= $i ?>][Name]" value="<?= $ship->Name ?>" class="form-control" placeholder="Vessel Name" type="text">
                                                    </td>

                                                    <td>
                                                        <input id="ModelNumber" name="ship[<?= $i ?>][Company]" value="<?= $ship->Company ?>" class="form-control" placeholder="Company" type="text">
                                                    </td>

                                                    <td>
                                                        <input id="ModelNumber" name="ship[<?= $i ?>][Rank]" value="<?= $ship->Rank ?>" class="form-control" placeholder="Rank" type="text">
                                                    </td>
                                                    <td>
                                                        <input class="form-control datepicker" value="<?= $ship->DateOn ?>" placeholder="YYYY-MM-DD" id="Ship<?= $i ?>Dateon" type="text" name="ship[<?= $i ?>][DateOn]">
                                                    </td>
                                                    <td>
                                                        <input class="form-control datepicker" value="<?= $ship->DateOff ?>" placeholder="YYYY-MM-DD" id="Ship<?= $i ?>Dateoff" type="text" name="ship[<?= $i ?>][DateOff]">
                                                    </td>
                                                    <td>
                                                        <input id="ModelNumber" name="ship[<?= $i ?>][SingOff]" value="<?= $ship->SingOff ?>" class="form-control" placeholder="Reason Of Sing Off" type="text">
                                                    </td>
                                            </tr>
                                        <?php endif ?>
                                        <?php endforeach; ?>
                                            <?php }else{ ?>
                                                <tr>
                                                <th scope="row"><?= $i ?></th>
                                                <td>
                                                    <input id="ModelNumber" name="ship[<?= $i ?>][RowID]" value="<?= $i ?>" class="form-control" placeholder="Type" type="hidden">
                                                    <input id="ModelNumber" name="ship[<?= $i ?>][Type]" value="<?= $ship->Type ?>" class="form-control" placeholder="Type" type="text">
                                                </td>
                                                <td>
                                                    <input id="ModelNumber" name="ship[<?= $i ?>][Name]" value="<?= $ship->Name ?>" class="form-control" placeholder="Vessel Name" type="text">
                                                </td>

                                                <td>
                                                    <input id="ModelNumber" name="ship[<?= $i ?>][Company]" value="<?= $ship->Company ?>" class="form-control" placeholder="Company" type="text">
                                                </td>

                                                <td>
                                                    <input id="ModelNumber" name="ship[<?= $i ?>][Rank]" value="<?= $ship->Rank ?>" class="form-control" placeholder="Rank" type="text">
                                                </td>
                                                <td>
                                                    <input class="form-control datepicker" value="<?= $ship->DateOn ?>" placeholder="YYYY-MM-DD" id="Ship<?= $i ?>Dateon" type="text" name="ship[<?= $i ?>][DateOn]">
                                                </td>
                                                <td>
                                                    <input class="form-control datepicker" value="<?= $ship->DateOff ?>" placeholder="YYYY-MM-DD" id="Ship<?= $i ?>Dateoff" type="text" name="ship[<?= $i ?>][DateOff]">
                                                </td>
                                                <td>
                                                    <input id="ModelNumber" name="ship[<?= $i ?>][SingOff]" value="<?= $ship->SingOff ?>" class="form-control" placeholder="Reason Of Sing Off" type="text">
                                                </td>
                                            </tr>
                                            <?php } ?>
                                    <?php }?>


                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card-box">
                        <h4 class="header-title m-t-0 m-b-30">References</h4>

                        <div class="row">
                            <div class="col-lg-12">
                                <table id="datatable" class=" table table-striped ">
                                    <thead>
                                    <tr>
                                        <th> Name</th>
                                        <th> Designation</th>
                                        <th> Company Name</th>
                                        <th> Contact Number</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td> <input type="text"  name="form[References1Name]" value="<?= $obj->References1Name ?>" class="form-control">  </td>
                                        <td> <input type="text"  name="form[References1Designation]" value="<?= $obj->References1Designation ?>" class="form-control">  </td>
                                        <td> <input type="text"  name="form[References1Company]" value="<?= $obj->References1Company ?>" class="form-control">  </td>
                                        <td> <input type="text"  name="form[References1Contact]" value="<?= $obj->References1Contact ?>" class="form-control">  </td>
                                    </tr>
                                    <tr>
                                        <td> <input type="text"  name="form[References2Name]" value="<?= $obj->References2Name ?>" class="form-control">  </td>
                                        <td> <input type="text"  name="form[References2Designation]" value="<?= $obj->References2Designation ?>" class="form-control">  </td>
                                        <td> <input type="text"  name="form[References2Company]" value="<?= $obj->References2Company ?>" class="form-control">  </td>
                                        <td> <input type="text"  name="form[References2Contact]" value="<?= $obj->References2Contact ?>" class="form-control">  </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card-box">
                        <h4 class="header-title m-t-0 m-b-30">Other</h4>

                        <div class="row">
                            <div class="col-lg-12">
                                <h6 class="header-title m-t-0 m-b-30">Knowledge of English</h6>
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="name">Reading</label>
                                            <select class="form-control" name="form[Reading]">.
                                                <option value="0" <?= ($obj->Reading==0)?'selected':'' ?>> Poor</option>
                                                <option value="1" <?= ($obj->Reading==1)?'selected':'' ?>> Good</option>
                                                <option value="2" <?= ($obj->Reading==2)?'selected':'' ?>> Fluent</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="name">Writing </label>
                                            <select class="form-control" name="form[Writing]">.
                                                <option value="0" <?= ($obj->Writing==0)?'selected':'' ?>> Poor</option>
                                                <option value="1" <?= ($obj->Writing==1)?'selected':'' ?>> Good</option>
                                                <option value="2" <?= ($obj->Writing==2)?'selected':'' ?>> Fluent</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="name">Speaking </label>
                                            <select class="form-control" name="form[Speaking]">.
                                                <option value="0" <?= ($obj->Speaking==0)?'selected':'' ?>> Poor</option>
                                                <option value="1" <?= ($obj->Speaking==1)?'selected':'' ?>> Good</option>
                                                <option value="2" <?= ($obj->Speaking==2)?'selected':'' ?>> Fluent</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="name">Interviewed By </label>
                                            <input type="text" id="InterviewedBy" name="form[InterviewedBy]"
                                                   value="<?= $obj->InterviewedBy ?>"
                                                   class="form-control">
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="name">Approved By </label>
                                            <input type="text" id="CategoryTitle" name="form[ApprovedBy]"
                                                   value="<?= $obj->ApprovedBy ?>"
                                                   class="form-control">
                                        </div>
                                    </div>

                                    <div class="col-lg-6" >
                                        <div class="form-group">
                                            <label for="description">Note</label>
                                            <textarea  rows="5" name="form[Note]" class="form-control"><?= $obj->Note ?></textarea>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>



                    <button class="btn btn-success pull-right"> Save</button>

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

<script src="<?= base_url() ?>assets/ckeditor/ckeditor.js"></script>

<script>

    $(function () {
        image_upload.init();
        image_upload.default_image();
    });

    image_upload = {
        init: function () {
            if ($("#image_upload").length) {
                var e = $("<button/>").addClass("btn btn-success btn-block").prop("disabled", !0).text("Processing...").on("click", function (e) {
                    var a = $(this), i = a.data();
                    a.off("click").text("Abort").on("click", function () {
                        a.remove(), i.abort()
                    }), i.submit().always(function () {
                        a.remove()
                    }), e.preventDefault()
                });
                $("#image_upload").fileupload({
                    url: URL.base + CONTROLLER + "/do_upload/",
                    dataType: "json",
                    autoUpload: !1,
                    acceptFileTypes: /(\.|\/)(gif|jpe?g|png)$/i,
                    maxFileSize: 5e6,
                    disableImageResize: /Android(?!.*Chrome)|Opera/.test(window.navigator.userAgent),
                    previewMaxWidth: 220,
                    previewMaxHeight: 220,
                    previewCrop: !0
                }).on("fileuploadsubmit", function (e, a) {
                    var i = $("#image_upload");
                    return a.formData = {files: i.data(a)}, a.formData.files ? void 0 : (i.focus(), !1)
                }).on("fileuploadadd", function (a, i) {
                    i.context = $("<li/>").appendTo("#img_grid_upload"), $("#upload_progress").length || $("body").append('<div id="upload_progress"><i class="fa fa-spinner fa-spin"></i></div>'), $.each(i.files, function (a, o) {
                        var t = $('<div class="upload_img_actions">').wrapInner('<span class=" fa fa-times pull-right btn  btn-danger  " onclick="image_upload.remove($(this))" > </span>  '), n = $('<div class="upload_img_single thumbnail" />').append(t);
                        a || t.append(e.clone(!0).data(i)), n.appendTo(i.context)
                    })
                }).on("fileuploadprocessalways", function (e, a) {
                    var i = a.index, o = a.files[i], t = $(a.context.children()[i]);
                    o.preview && t.prepend(o.preview), o.error && t.find(".upload_img_actions").append($('<div class="alert alert-danger"/>').text(o.error)), i + 1 === a.files.length && a.context.find("button").text("Upload").prop("disabled", !!a.files.error)
                }).on("fileuploadprogressall", function (e, a) {
                    $("#upload_progress").addClass("show_progress");
                    var i = parseInt(a.loaded / a.total * 100, 10);
                    $("#upload_progress div").width(i + "%").html(i + "%");
                    100 == i && setTimeout("$('#upload_progress').removeClass('show_progress')", 500)
                }).on("fileuploaddone", function (e, a) {
                    $.each(a.result.files, function (e, i) {
                        i.url ? $(a.context.children()[e]).find(".upload_img_actions").append('<div class="alert alert-success">  Upload success <input type="hidden" name="image[]" value="' + i.name + '" > </div>') : i.error && $(a.context.children()[e]).find(".upload_img_actions").append($('<div class="alert alert-danger"/>').text(i.error))
                    })
                }).on("fileuploadfail", function (e, a) {
                    $("#upload_progress").addClass("show_progress"), $.each(a.files, function (e, i) {
                        $(a.context.children()[e]).find(".upload_img_actions").append($('<div class="alert alert-danger"/>').text("File upload failed."))
                    }), setTimeout("$('#upload_progress').removeClass('show_progress')", 500)
                }).prop("disabled", !$.support.fileInput).parent().addClass($.support.fileInput ? void 0 : "disabled")
            }
        }, remove: function (e) {
            confirm("Do you want to remove this file ") && e.closest("li").remove()
        },
        default_image: function () {
            var e = $("<button/>").addClass("btn btn-success btn-block").prop("disabled", !0).text("Processing...").on("click", function (e) {
                var a = $(this), i = a.data();
                a.off("click").text("Abort").on("click", function () {
                    a.remove(), i.abort()
                }), i.submit().always(function () {
                    a.remove()
                }), e.preventDefault()
            }), a = null;
            $(".image_upload").click(function () {
                a = $(this)
            }).fileupload({
                url: URL.base + CONTROLLER + "/custom_upload/",
                dataType: "json",
                autoUpload: !1,
                acceptFileTypes: /(\.|\/)(gif|jpe?g|png)$/i,
                maxFileSize: 5e6,
                disableImageResize: /Android(?!.*Chrome)|Opera/.test(window.navigator.userAgent),
                previewMaxWidth: 220,
                previewMaxHeight: 220,
                previewCrop: !0
            }).on("fileuploadsubmit", function (e, a) {
                var i = $(".image_upload");
                return a.formData = {files: i.data(a)}, a.formData.files ? void 0 : (i.focus(), !1)
            }).on("fileuploadadd", function (i, o) {
                $(a.data("for")).html(" "), o.context = $("<li/>").appendTo(a.data("for")), $("#upload_progress").length || $("body").append('<div id="upload_progress"><i class="fa fa-spinner fa-spin"></i></div>'), $.each(o.files, function (a, i) {
                    var t = $('<div class="upload_img_actions">').wrapInner('<span class=" fa fa-times pull-right btn  btn-danger  " onclick="image_upload.remove($(this))" > </span> '), n = $('<div class="upload_img_single thumbnail" />').append(t);
                    a || t.append(e.clone(!0).data(o)), n.appendTo(o.context)
                })
            }).on("fileuploadprocessalways", function (e, a) {
                var i = a.index, o = a.files[i], t = $(a.context.children()[i]);
                o.preview && t.prepend(o.preview), o.error && t.find(".upload_img_actions").append($('<div class="alert alert-danger"/>').text(o.error)), i + 1 === a.files.length && a.context.find("button").text("Upload").prop("disabled", !!a.files.error)
            }).on("fileuploadprogressall", function (e, a) {
                $("#upload_progress").addClass("show_progress");
                var i = parseInt(a.loaded / a.total * 100, 10);
                $("#upload_progress div").width(i + "%").html(i + "%");
                100 == i && setTimeout("$('#upload_progress').removeClass('show_progress')", 500)
            }).on("fileuploaddone", function (e, i) {
                $.each(i.result.files, function (e, o) {
                    o.url ? $(i.context.children()[e]).find(".upload_img_actions").append('<div class="alert alert-success">Upload success <br/><input type="hidden" name="form[' + a.data("name") + ']" value="' + o.name + '" > </div>') : o.error && $(i.context.children()[e]).find(".upload_img_actions").append($('<div class="alert alert-danger"/>').text(o.error))
                })
            }).on("fileuploadfail", function (e, a) {
                $("#upload_progress").addClass("show_progress"), $.each(a.files, function (e, i) {
                    $(a.context.children()[e]).find(".upload_img_actions").append($('<div class="alert alert-danger"/>').text("File upload failed."))
                }), setTimeout("$('#upload_progress').removeClass('show_progress')", 500)
            }).prop("disabled", !$.support.fileInput).parent().addClass($.support.fileInput ? void 0 : "disabled")
        }
    }
    $(".button-menu-mobile").click();
</script>

<!-- extra js end -->
<?php $this->view('includes/footer_end.php') ?>

<!doctype html>
<html lang="en">

<head>
   <?php $this->view('inc/header_tag'); ?>
   <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
   <style>
      .tabs-header li a:hover {
         color: #ffffff !important;
         text-decoration: none !important;
         background-color: black;
      }

      .telephone::-webkit-outer-spin-button,
      .telephone::-webkit-inner-spin-button {
         -webkit-appearance: none;
         margin: 0;
      }

      /* Firefox */
      .telephone[type=number] {
         -moz-appearance: textfield;
      }

      .alert {
         position: inherit;
         padding: inherit;
         margin-bottom: inherit;
         border: inherit;
         border-radius: inherit;
      }

      table.basic-table td {
         padding: 15px 5px !important;
      }

      table.basic-table th {
         padding: 15px 5px !important;
         font-size: 15px;

      }

      th {
         text-transform: uppercase;
      }

      .modal h5 button,
      .modal-body .col-xl-12 button,
      .submit-field h5,
      .modal-title {
         text-transform: uppercase;
      }

      @media only screen and (max-width: 600px) {
         table.basic-table td {
            text-align: left !important;
         }

         .tab h3 {
            font-size: 16px !important;
         }

         .tab h4 {
            font-size: 14px !important;
         }

         .tab h5 {
            font-size: 12px !important;
         }
      }
   </style>
</head>

<body>
   <div id="wrapper">
      <?php $this->view('inc/site_header'); ?>
      <div id="titlebar" class="gradient">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <h2>Create Your CV</h2>
                  <!-- Breadcrumbs -->
                  <nav id="breadcrumbs" class="dark">
                     <ul>
                        <li><a href="<?= base_url() ?>">Home</a></li>
                        <li>Create Your CV</li>
                     </ul>
                  </nav>
               </div>
            </div>
         </div>
      </div>
      <div class="container" style="padding-bottom: 3%;">
         <div class="row">
            <div class="col-lg-12">
               <?php
               $notification = $this->session->flashdata('notification');
               if (isset($notification)) { ?>
                  <div class="">
                     <div class="notification <?= $notification['alert'] ?> closeable">
                        <p> <?= $notification['text'] ?></p>
                        <a class="close"></a>
                     </div>
                  </div>
               <?php } ?>
               <!-- Tabs Container -->
               <div class="tabs">
                  <div class="tabs-header">
                     <ul style="font-size: 10px;font-weight: bold;width: 100%;">
                        <li class="active"><a href="#tab-1" data-tab-id="1">Personal Data</a></li>
                        <li><a href="#tab-9" data-tab-id="9">Family Info</a></li>
                        <li><a href="#tab-3" data-tab-id="3">Emergency Contact</a></li>
                        <li><a href="#tab-2" data-tab-id="2">Academic Qualification</a></li>
                        <li><a href="#tab-8" data-tab-id="8">Travel / Identity Documents</a></li>
                        <li><a href="#tab-5" data-tab-id="5">Certificates</a></li>
                        <!-- <li><a href="#tab-2" data-tab-id="2" style="display: <?= ($this->session->front_user_main->AccountType == 1) ? 'none' : ''; ?>"></a></li> -->
                        <li><a href="#tab-6" data-tab-id="6">Sea Service</a></li>
                        <li><a href="#tab-7" data-tab-id="7">References </a></li>
                     </ul>
                     <div class="tab-hover"></div>
                  </div>
                  <!-- Tab Content -->
                  <div class="tabs-content" style="height: auto !important;">
                     <div class="tab active" data-tab-id="1">
                        <form action="<?= base_url() ?>user/save_public_data" method="post" enctype="multipart/form-data">
                           <div class="container">
                              <div class="row ">
                                 <div style="margin-bottom: 20px;" class="col-xl-12">
                                    <h3>Personnel Details</h3>
                                 </div>
                                 <div class="col-xl-6">
                                    <div class="submit-field">
                                       <h5>Surname (As per the Passport)</h5>
                                       <input type="text" class="with-border" name="form[Surname]" value="<?= $personal_data->Surname ?>">
                                    </div>
                                 </div>
                                 <div class="col-xl-6">
                                    <div class="submit-field">
                                       <h5>Other Names (AS per the Passport)</h5>
                                       <input type="text" class="with-border" name="form[OtherNames]" value="<?= $personal_data->OtherNames ?>">
                                    </div>
                                 </div>
                              </div>
                              <div class="row">
                                 <div class="col-xl-12  mb-3">
                                    <h4>Permanent Address</h4>
                                 </div>
                                 <div class="col-xl-3">
                                    <div class="submit-field">
                                       <h5>Street</h5>
                                       <input type="text" class="with-border" value="<?= $personal_data->PStreet ?>" name="form[PStreet]">
                                    </div>
                                 </div>
                                 <div class="col-xl-3">
                                    <div class="submit-field">
                                       <h5>City</h5>
                                       <input type="text" class="with-border" value="<?= $personal_data->PCity ?>" name="form[PCity]">
                                    </div>
                                 </div>
                                 <div class="col-xl-3">
                                    <div class="submit-field">
                                       <h5>Country</h5>
                                       <input type="text" class="with-border" value="<?= $personal_data->PCountry ?>" name="form[PCountry]">
                                    </div>
                                 </div>
                                 <div class="col-xl-3">
                                    <div class="submit-field">
                                       <h5>Zip</h5>
                                       <input type="number" class="with-border telephone" value="<?= $personal_data->PZip ?>" name="form[PZip]">
                                    </div>
                                 </div>
                              </div>
                              <div class="row">
                                 <div class="col-xl-4">
                                    <div class="submit-field">
                                       <h5>Telephone Number</h5>
                                       <input type="number" class="with-border telephone" value="<?= $personal_data->PTelephone ?>" name="form[PTelephone]">
                                    </div>
                                 </div>
                                 <div class="col-xl-4">
                                    <div class="submit-field">
                                       <h5>Mobile Number</h5>
                                       <input type="number" class="with-border telephone" value="<?= $personal_data->PMobile ?>" name="form[PMobile]">
                                    </div>
                                 </div>
                                 <div class="col-xl-4">
                                    <div class="submit-field">
                                       <h5>Email Address</h5>
                                       <input type="email" class="with-border" value="<?= $personal_data->PEmail ?>" name="form[PEmail]">
                                    </div>
                                 </div>
                              </div>
                              <div class="row ">
                                 <div class="col-xl-4">
                                    <div class="submit-field">
                                       <h5>Nationality</h5>
                                       <input type="text" class="with-border" name="form[PNationality]" value="<?= $personal_data->PNationality ?>">
                                    </div>
                                 </div>
                                 <div class="col-xl-4">
                                    <div class="submit-field">
                                       <h5>Date of Birth</h5>
                                       <input type="text" class="with-border datepicker" name="form[PBirthDay]" value="<?= $personal_data->PBirthDay ?>">
                                    </div>
                                 </div>
                                 <div class="col-xl-4">
                                    <div class="submit-field">
                                       <h5>City / Place of Birth:</h5>
                                       <input type="text" class="with-border" name="form[PPlaceOfBirth]" value="<?= $personal_data->PPlaceOfBirth ?>">
                                    </div>
                                 </div>
                                 <div class="col-xl-3">
                                    <div class="submit-field">
                                       <h5>Age</h5>
                                       <input type="number" class="with-border telephone" value="<?= $personal_data->PAge ?>" name="form[PAge]">
                                    </div>
                                 </div>
                                 <div class="col-xl-3">
                                    <div class="submit-field">
                                       <h5>Gender</h5>
                                       <select class="with-border" name="form[PGender]">
                                          <option value="0" <?= ($personal_data->PGender == 0) ? 'selected' : ''; ?>>Male</option>
                                          <option value="1" <?= ($personal_data->PGender == 1) ? 'selected' : ''; ?>>Female</option>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-xl-3">
                                    <div class="submit-field">
                                       <h5>Blood Group</h5>
                                       <input type="text" class="with-border" value="<?= $personal_data->PBloodGroup ?>" name="form[PBloodGroup]">
                                    </div>
                                 </div>
                                 <div class="col-xl-3">
                                    <div class="submit-field">
                                       <h5>Weight</h5>
                                       <input type="text" class="with-border" value="<?= $personal_data->PWeight ?>" name="form[PWeight]">
                                    </div>
                                 </div>
                                 <div class="col-xl-3">
                                    <div class="submit-field">
                                       <h5>Height</h5>
                                       <input type="text" class="with-border" value="<?= $personal_data->PHeight ?>" name="form[PHeight]">
                                    </div>
                                 </div>
                                 <div class="col-xl-3">
                                    <div class="submit-field">
                                       <h5>Boiler Suits Size</h5>
                                       <input type="text" class="with-border" value="<?= $personal_data->OverallSize ?>" name="form[OverallSize]">
                                    </div>
                                 </div>
                                 <div class="col-xl-3">
                                    <div class="submit-field">
                                       <h5>Safety Shoe Size</h5>
                                       <input type="text" class="with-border" value="<?= $personal_data->SafetyShoeSize ?>" name="form[SafetyShoeSize]">
                                    </div>
                                 </div>
                                 <div class="col-xl-3">
                                    <div class="submit-field">
                                       <h5>User Image</h5>
                                       <?php if ($personal_data->Image) { ?>
                                          <img src="<?= base_url('media/uploads/') . $personal_data->Image ?>" />
                                       <?php } ?>
                                       <!--  <input type="file"  class="with-border"  name="file"> -->
                                       <label class="fileup">
                                          <input type="file" class="input-text with-border" name="file" id="password-register" placeholder="Password">
                                          Upload a File
                                          <!-- <label class="uploadButton-button ripple-effect" for="upload"></label> -->
                                       </label>
                                    </div>
                                 </div>

                                 <div class="offset-xl-8 col-xl-4">
                                    <input type="submit" value="Submit Personal Data" class="button full-width ripple-effect margin-top-10" />
                                 </div>
                              </div>
                           </div>
                        </form>
                     </div>

                     <div class="tab" data-tab-id="9">
                        <form method="post" action="<?= base_url('User/family_create_cv_insert') ?>">
                           <div class="container">
                              <div class="row">
                                 <div style="margin-bottom: 20px;" class="col-xl-12">
                                    <h3>Family Information</h3>
                                 </div>
                                 <div class="col-xl-4">
                                    <div class="submit-field">
                                       <h5>Marital Status</h5>
                                       <select class="with-border" name="form[MaritalStatus]">
                                          <option value="0" <?= ($family_data->MaritalStatus == 0) ? 'selected' : ''; ?>>Married</option>
                                          <option value="1" <?= ($family_data->MaritalStatus == 1) ? 'selected' : ''; ?>>Unmarried</option>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-xl-4">
                                    <div class="submit-field">
                                       <h5>Surname of Spouse</h5>
                                       <input type="text" class="with-border" name="form[SpouseSurname]" value="<?= $family_data->SpouseSurname; ?>">
                                    </div>
                                 </div>
                                 <div class="col-xl-4">
                                    <div class="submit-field">
                                       <h5>Other Names of Spouse</h5>
                                       <input type="text" class="with-border" name="form[NamesSpouse]" value="<?= $family_data->NamesSpouse; ?>">
                                    </div>
                                 </div>
                                 <div class="col-xl-4">
                                    <div class="submit-field">
                                       <h5>Date of Birth of Spouse</h5>
                                       <input type="text" class="with-border datepicker" name="form[DOFSpouse]" value="<?= $family_data->DOFSpouse; ?>">
                                    </div>
                                 </div>
                                 <div class="col-xl-4">
                                    <div class="submit-field">
                                       <h5>Place of Birth of Spouse</h5>
                                       <input type="text" class="with-border" name="form[POBSpouse]" value="<?= $family_data->POBSpouse; ?>">
                                    </div>
                                 </div>
                                 <div class="col-xl-4">
                                    <div class="submit-field">
                                       <h5>No. of Children</h5>
                                       <input type="text" class="with-border" name="form[NoOfChildren]" value="<?= $family_data->NoOfChildren; ?>">
                                    </div>
                                 </div>
                              </div>
                              <div class="row">
                                 <div class="col-xl-12 mb-3">
                                    <h4>Home Address of Spouse</h4>
                                 </div>
                                 <div class="col-xl-3">
                                    <div class="submit-field">
                                       <h5>Street</h5>
                                       <input type="text" class="with-border" value="<?= $family_data->SpouseStreet ?>" name="form[SpouseStreet]">
                                    </div>
                                 </div>
                                 <div class="col-xl-3">
                                    <div class="submit-field">
                                       <h5>City</h5>
                                       <input type="text" class="with-border" value="<?= $family_data->SpouseCity ?>" name="form[SpouseCity]">
                                    </div>
                                 </div>
                                 <div class="col-xl-3">
                                    <div class="submit-field">
                                       <h5>Country</h5>
                                       <input type="text" class="with-border" value="<?= $family_data->SpouseCountry ?>" name="form[SpouseCountry]">
                                    </div>
                                 </div>
                                 <div class="col-xl-3">
                                    <div class="submit-field">
                                       <h5>Zip</h5>
                                       <input type="text" class="with-border" value="<?= $family_data->SpouseZip ?>" name="form[SpouseZip]">
                                    </div>
                                 </div>
                                 <div class="col-xl-6">
                                    <div class="submit-field">
                                       <h5>Full Name of the Father</h5>
                                       <input type="text" style="width: 100%;" class="with-border" value="<?= $family_data->NameOfFather ?>" name="form[NameOfFather]">
                                    </div>
                                 </div>
                                 <div class="col-xl-6">
                                    <div class="submit-field">
                                       <h5>Full Name of the Mother</h5>
                                       <input type="text" class="with-border" value="<?= $family_data->NameOfMother ?>" name="form[NameOfMother]">
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="col-xl-8"></div>
                           <div class="offset-xl-8 col-xl-4">
                              <input type="submit" value="Submit Family Data" class="button full-width  margin-top-10" />
                           </div>
                        </form>
                     </div>

                     <div class="tab" data-tab-id="3">
                        <div class="container ">
                           <form method="post" action="<?= base_url('User/emergency_contact') ?>">
                              <div class="row">
                                 <div style="margin-bottom: 20px;" class="col-xl-12">
                                    <h3>Emergency Contact</h3>
                                 </div>
                                 <div class="col-xl-8">
                                    <div class="submit-field">
                                       <h5>Name of Next of Kin</h5>
                                       <input type="text" class="with-border" value="<?= $emergency_data->NameOfKin ?>" name="form[NameOfKin]">
                                    </div>
                                 </div>
                                 <div class="col-xl-4">
                                    <div class="submit-field">
                                       <h5>Relationship</h5>
                                       <input type="text" class="with-border" value="<?= $emergency_data->KinRelationship ?>" name="form[KinRelationship]">
                                    </div>
                                 </div>
                                 <div class="col-xl-12 mb-3">
                                    <h4>Address</h4>
                                 </div>
                                 <div class="col-xl-3">
                                    <div class="submit-field">
                                       <h5>Street</h5>
                                       <input type="text" class="with-border" value="<?= $emergency_data->KimStreet ?>" name="form[KimStreet]">
                                    </div>
                                 </div>
                                 <div class="col-xl-3">
                                    <div class="submit-field">
                                       <h5>City</h5>
                                       <input type="text" class="with-border" value="<?= $emergency_data->KimCity ?>" name="form[KimCity]">
                                    </div>
                                 </div>
                                 <div class="col-xl-3">
                                    <div class="submit-field">
                                       <h5>Country</h5>
                                       <input type="text" class="with-border" value="<?= $emergency_data->KimCountry ?>" name="form[KimCountry]">
                                    </div>
                                 </div>
                                 <div class="col-xl-3">
                                    <div class="submit-field">
                                       <h5>Zip</h5>
                                       <input type="text" class="with-border" value="<?= $emergency_data->KimZip ?>" name="form[KimZip]">
                                    </div>
                                 </div>
                                 <div class="col-xl-6">
                                    <div class="submit-field">
                                       <h5>Telephone</h5>
                                       <input type="text" class="with-border" value="<?= $emergency_data->KimTelephone ?>" name="form[KimTelephone]">
                                    </div>
                                 </div>
                                 <div class="col-xl-6">
                                    <div class="submit-field">
                                       <h5>Mobile</h5>
                                       <input type="text" class="with-border" value="<?= $emergency_data->KimMobile ?>" name="form[KimMobile]">
                                    </div>
                                 </div>
                                 <div class="col-xl-12">
                                    <div class="submit-field">
                                       <h5>E-Mail Address</h5>
                                       <input type="text" class="with-border" value="<?= $emergency_data->KimEmail ?>" name="form[KimEmail]">
                                    </div>
                                 </div>
                                 <div class="offset-xl-8 col-xl-4">
                                    <input type="submit" value="Submit Emergency Contact Data" class="button full-width  margin-top-40" />
                                 </div>

                              </div>
                           </form>
                        </div>
                     </div>

                     <div class="tab" data-tab-id="2">
                        <div class="container ">
                           <div class="row">
                              <div style="margin-bottom: 20px;" class="col-xl-12">
                                 <h3>Academic Qualification - Pre-Sea Training</h3>
                              </div>
                              <div class="col-xl-12">
                                 <div class="submit-field">
                                    <table class="basic-table">
                                       <tr>
                                          <th>Type of Degree</th>
                                          <th>Name of Institute / College</th>
                                          <th>From</th>
                                          <th>To</th>
                                          <th>Town/Place</th>
                                          <th>Remarks</th>
                                          <th>Action</th>
                                       </tr>
                                       <tbody id="academic_table">
                                          <!-- <tr>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td><button onclick="edit_academic();" class="btn btn-warning ">Edit</button>
                                                 <button onclick="delete_academic();" class="btn btn-danger ">Delete</button>
                                                </td>
                                                </tr> -->
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                              <div class="col-xl-8"></div>
                              <div class="col-xl-4">
                                 <button type="button" onclick="load_academic_modal();" class="button full-width margin-top-10" />Add Academic Qualification</button>
                              </div>
                              <!-- <div class="col-md-12 text-right mt-5">
                                 <button class="btn btn-primary" onclick="go_travel()">Submit and Continue</button>
                              </div> -->
                           </div>
                        </div>
                        <!-- The Modal Education-->
                        <div class="modal" id="education_modal">
                           <div class="modal-dialog">
                              <div class="modal-content">
                                 <!-- Modal Header -->
                                 <div class="modal-header">
                                    <h5 class="modal-title">Add Academic Qualification</h5>
                                    <button type="button" onclick="reset_academic_form();" class="close" data-dismiss="modal">&times;</button>
                                 </div>
                                 <!-- Modal body -->
                                 <div class="modal-body">
                                    <form id="education_form">
                                       <div class="row">
                                          <input type="text" style="display: none;" id="AcademicId" name="form[AcademicId]">
                                          <div class="col-xl-12">
                                             <div class="submit-field">
                                                <h5>Type of Degree</h5>
                                                <input type="text" id="DegreeType" class="with-border" value="" name="form[DegreeType]">
                                             </div>
                                          </div>
                                          <div class="col-xl-12">
                                             <div class="submit-field">
                                                <h5>Name of Institute / College</h5>
                                                <input type="text" id="Institute" class="with-border" value="" name="form[Institute]">
                                             </div>
                                          </div>
                                          <div class="col-xl-6">
                                             <div class="submit-field">
                                                <h5>From</h5>
                                                <input type="text" id="DegreeFrom" class="with-border datepicker" name="form[DegreeFrom]" value="">
                                             </div>
                                          </div>
                                          <div class="col-xl-6">
                                             <div class="submit-field">
                                                <h5>To</h5>
                                                <input type="text" id="DegreeTo" class="with-border datepicker" name="form[DegreeTo]" value="">
                                             </div>
                                          </div>
                                          <div class="col-xl-12">
                                             <div class="submit-field">
                                                <h5>Town/Place</h5>
                                                <input type="text" id="DegreePlace" class="with-border" value="" name="form[DegreePlace]">
                                             </div>
                                          </div>
                                          <div class="col-xl-12">
                                             <div class="submit-field">
                                                <h5>Remarks</h5>
                                                <input type="text" id="DegreeRemark" class="with-border" value="" name="form[DegreeRemark]">
                                             </div>
                                          </div>
                                          <div class="col-xl-12">
                                             <center>
                                                <button type="button" onclick="load_academic();" class="button full-width margin-top-10" />Submit Academic Qualification</button>
                                             </center>
                                          </div>
                                       </div>
                                    </form>
                                 </div>
                                 <!-- Modal footer -->
                                 <!-- <div class="modal-footer"> -->
                                 <!-- <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button> -->
                                 <!-- </div> -->
                              </div>
                           </div>
                        </div>
                     </div>

                     <div class="tab" data-tab-id="8">
                        <div class="container ">
                           <div class="row">
                              <div style="margin-bottom: 20px;" class="col-xl-12">
                                 <h3>Travel / Identity Documents</h3>
                              </div>
                              <div class="col-xl-12">
                                 <div class="submit-field">
                                    <table class="basic-table">
                                       <tr>
                                          <th>DOCUMENT</th>
                                          <th>ISSUED COUNTRY</th>
                                          <th>DOCUMENT NUMBER</th>
                                          <th>D.O.I</th>
                                          <th>D.O.E</th>
                                          <th>GRADE /CLASS</th>
                                          <th>
                                             Action
                                          </th>
                                       </tr>
                                       <tbody id="document_table">
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                              <div class="col-xl-8"></div>
                              <div class="col-xl-4">
                                 <button type="button" onclick="load_modal_travel_documets();" class="button full-width margin-top-10">Add Travel Data</button>
                              </div>
                           </div>
                        </div>
                        <!-- The Modal -->
                        <div class="modal" id="Modal_travel_data">
                           <div class="modal-dialog">
                              <div class="modal-content">
                                 <!-- Modal Header -->
                                 <div class="modal-header">
                                    <h5 class="modal-title">Add Travel Data</h5>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                 </div>
                                 <!-- Modal body -->
                                 <div class="modal-body">
                                    <form id="travel_form">
                                       <div class="row">
                                          <input type="text" style="display: none;" id="TravelId" name="form[TravelId]">
                                          <div class="col-xl-12">
                                             <div class="submit-field">
                                                <h5>DOCUMENT</h5>
                                                <select id="DocumentId" class="with-border" name="form[DocumentId]">
                                                   <!-- <option value="0" <?= ($personal_data->MaritalStatus == 0) ? 'selected' : ''; ?>>Married</option>
                                                         <option value="1" <?= ($personal_data->MaritalStatus == 0) ? 'selected' : ''; ?>>Unmarried</option> -->
                                                   <!-- <option value="" >Select Document</option>
                                                         <option value="1" >PASSPORT (All Country)</option>
                                                         <option value="2" >Seaman Book</option>
                                                         <option value="3" >Seaman Book Others - 1</option> -->
                                                </select>
                                             </div>
                                          </div>
                                          <div class="col-xl-12">
                                             <div class="submit-field">
                                                <h5>ISSUED COUNTRY</h5>
                                                <input type="text" id="IssuedCountry" class="with-border" value="" name="form[IssuedCountry]">
                                             </div>
                                          </div>
                                          <div class="col-xl-12">
                                             <div class="submit-field">
                                                <h5>Number</h5>
                                                <input type="text" id="DoumentNumber" class="with-border" value="" name="form[DoumentNumber]">
                                             </div>
                                          </div>
                                          <div class="col-xl-6">
                                             <div class="submit-field">
                                                <h5>D.O.I</h5>
                                                <input type="text" id="DocumentDOI" class="with-border datepicker" name="form[DocumentDOI]" value="">
                                             </div>
                                          </div>
                                          <div class="col-xl-6">
                                             <div class="submit-field">
                                                <h5>D.O.E</h5>
                                                <input type="text" id="DocumentDOE" class="with-border datepicker" name="form[DocumentDOE]" value="">
                                             </div>
                                          </div>
                                          <div class="col-xl-12">
                                             <div class="submit-field">
                                                <h5>GRADE / CLASS</h5>
                                                <input type="text" id="DocumentGrade" class="with-border" value="" name="form[DocumentGrade]">
                                             </div>
                                          </div>
                                          <div class="col-xl-12">
                                             <center>
                                                <button type="button" onclick="insert_travel_doc();" class="button full-width margin-top-10" />Submit Add Travel Data</button>
                                             </center>
                                          </div>
                                       </div>
                                 </div>
                                 </form>
                                 <!-- Modal footer -->
                                 <div class="modal-footer">
                                    <!-- <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button> -->
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>

                     <div class="tab" data-tab-id="5">
                        <div class="container">
                           <div class="row">
                              <div style="margin-bottom: 20px;" class="col-xl-12">
                                 <h3>Certificates</h3>
                              </div>
                              <div class="col-xl-12">
                                 <div class="submit-field">
                                    <table class="basic-table">
                                       <tr>
                                          <th style="    width: 20%;">CERTIFICATE / COURSE</th>
                                          <th>ISSUED BY (Institute) </th>
                                          <th>ISSUED PLACE</th>
                                          <th>Number</th>
                                          <th>D.O.I</th>
                                          <th>D.O.E</th>
                                          <th>GRADE / CLASS</th>
                                          <th>ACTION</th>
                                       </tr>
                                       <tbody id="certificate_table">
                                          <!-- <tr>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td>
                                                    <button onclick="edit_certificate()" class="btn btn-warning">Edit</button>
                                                    <button onclick="delete_certificate()" class="btn btn-danger">Delete</button>
                                                </td>
                                                </tr> -->
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                              <div class="col-xl-8"></div>
                              <div class="col-xl-4">
                                 <button type="button" onclick="load_sertifacate_modal();" class="button full-width  margin-top-10">Add Certificate Data</button>
                              </div>
                           </div>
                        </div>
                        <!-- The Modal -->
                        <div class="modal" id="modal_certificate">
                           <div class="modal-dialog">
                              <div class="modal-content">
                                 <!-- Modal Header -->
                                 <div class="modal-header">
                                    <h5 class="modal-title">Add Certificate Data</h5>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                 </div>
                                 <!-- Modal body -->
                                 <div class="modal-body">
                                    <form id="form_certificate">
                                       <input type="Text" style="display: none;" id="CertificateTypeId" name="form[CertificateTypeId]">
                                       <div class="row">
                                          <div class="col-xl-12">
                                             <div class="submit-field">
                                                <h5>CERTIFICATE / COURSE</h5>
                                                <select id="CertificateId" class="with-border" name="form[CertificateId]">
                                                </select>
                                             </div>
                                          </div>
                                          <div class="col-xl-12">
                                             <div class="submit-field">
                                                <h5>ISSUED BY (Institute)</h5>
                                                <input type="text" id="CertificateInstitute" class="with-border" value="" name="form[CertificateInstitute]">
                                             </div>
                                          </div>
                                          <div class="col-xl-12">
                                             <div class="submit-field">
                                                <h5>ISSUED PLACE</h5>
                                                <input type="text" id="CertificateIssuedPlace" class="with-border" value="" name="form[CertificateIssuedPlace]">
                                             </div>
                                          </div>
                                          <div class="col-xl-12">
                                             <div class="submit-field">
                                                <h5>Number</h5>
                                                <input type="text" id="CertificateInsitituteNumber" class="with-border" value="" name="form[CertificateInsitituteNumber]">
                                             </div>
                                          </div>
                                          <div class="col-xl-6">
                                             <div class="submit-field">
                                                <h5>D.O.I</h5>
                                                <input type="text" id="CertificateDOI" class="with-border datepicker" name="form[CertificateDOI]" value="">
                                             </div>
                                          </div>
                                          <div class="col-xl-6">
                                             <div class="submit-field">
                                                <h5>D.O.E</h5>
                                                <input type="text" id="CertificateDOE" class="with-border datepicker" name="form[CertificateDOE]" value="">
                                             </div>
                                          </div>
                                          <div class="col-xl-12">
                                             <div class="submit-field">
                                                <h5>GRADE / CLASS</h5>
                                                <input type="text" id="CertificateGrade" class="with-border" value="" name="form[CertificateGrade]">
                                             </div>
                                          </div>
                                          <div class="col-xl-12">
                                             <center>
                                                <button type="button" onclick="save_certificate_details()" class="button full-width  margin-top-10" />Submit Certificate Data</button>
                                             </center>
                                          </div>
                                       </div>
                                    </form>
                                 </div>
                                 <!-- Modal footer -->
                                 <div class="modal-footer">
                                    <!-- <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button> -->
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>

                     <div class="tab" data-tab-id="7">
                        <div class="container">
                           <div class="row">
                              <form method="post" action="<?= base_url('User/insert_refference') ?>">
                                 <div style="margin-bottom: 30px;" class="col-xl-12">
                                    <h3>References </h3>
                                 </div>
                                 <div class="col-xl-12">
                                    <table class="basic-table">
                                       <tbody>
                                          <tr>
                                             <th>Name of Company</th>
                                             <th>Address</th>
                                             <th>Title</th>
                                             <th>Name of Person</th>
                                             <th>Phone Number</th>
                                          </tr>
                                          <tr>
                                             <td><input type="text" class="with-border" value="<?= $refference[1]->Company; ?>" name="form[1][Company]"></td>
                                             <td><input type="text" class="with-border " value="<?= $refference[1]->Address; ?>" name="form[1][Address]"></td>
                                             <td><input type="text" class="with-border" value="<?= $refference[1]->Title; ?>" name="form[1][Title]"></td>
                                             <td><input type="text" class="with-border" value="<?= $refference[1]->NameOfPerson; ?>" name="form[1][NameOfPerson]"></td>
                                             <td><input type="text" class="with-border" value="<?= $refference[1]->RefPhoneNumber; ?>" name="form[1][RefPhoneNumber]"></td>
                                          </tr>
                                          <tr>
                                             <td><input type="text" class="with-border" value="<?= $refference[2]->Company; ?>" name="form[2][Company]"></td>
                                             <td><input type="text" class="with-border" value="<?= $refference[2]->Address; ?>" name="form[2][Address]"></td>
                                             <td><input type="text" class="with-border" value="<?= $refference[2]->Title; ?>" name="form[2][Title]"></td>
                                             <td><input type="text" class="with-border" value="<?= $refference[2]->NameOfPerson; ?>" name="form[2][NameOfPerson]"></td>
                                             <td><input type="text" class="with-border" value="<?= $refference[2]->RefPhoneNumber; ?>" name="form[2][RefPhoneNumber]"></td>
                                          </tr>
                                          <tr>
                                             <td><input type="text" class="with-border" value="<?= $refference[3]->Company; ?>" name="form[3][Company]"></td>
                                             <td><input type="text" class="with-border " value="<?= $refference[3]->Address; ?>" name="form[3][Address]"></td>
                                             <td><input type="text" class="with-border" value="<?= $refference[3]->Title; ?>" name="form[3][Title]"></td>
                                             <td><input type="text" class="with-border" value="<?= $refference[3]->NameOfPerson; ?>" name="form[3][NameOfPerson]"></td>
                                             <td><input type="text" class="with-border" value="<?= $refference[3]->RefPhoneNumber; ?>" name="form[3][RefPhoneNumber]"></td>
                                          </tr>
                                       </tbody>
                                    </table>
                                 </div>
                                 <div class="col-xl-8"></div>
                                 <div class="offset-xl-8 col-xl-4">
                                    <input type="submit" value="Submit and Complete" class="button full-width margin-top-10" />
                                 </div>
                              </form>
                           </div>
                        </div>
                     </div>

                     <div class="tab" data-tab-id="4">
                        <form method="post" action="<?= base_url('User/education_create_cv') ?>">
                           <div class="col-xl-12">
                              <h3>G.C.E (O/L)</h3>
                              <div class="submit-field">
                                 <h5>School Attended</h5>
                                 <input type="text" class="with-border" value="<?= $education->OLSchool; ?>" name="form[OLSchool]">
                              </div>
                           </div>
                           <table class="basic-table">
                              <tbody>
                                 <tr>
                                    <th>Year</th>
                                    <th>Subject </th>
                                    <th>Grade</th>
                                 </tr>
                                 <tr>
                                    <td data-label="Column 1"><input type="text" placeholder="Year" name="form[OLYear1]" value="<?= $education->OLYear1; ?>"></td>
                                    <td data-label="Column 2"><input type="text" placeholder="Subject" name="form[OLSubject1]" value="<?= $education->OLSubject1; ?>"></td>
                                    <td data-label="Column 3"><input type="text" placeholder="Grade" name="form[OLGrade1]" value="<?= $education->OLGrade1; ?>"></td>
                                 </tr>
                                 <tr>
                                    <td data-label="Column 1"><input type="text" placeholder="Year" name="form[OLYear2]" value="<?= $education->OLYear2; ?>"></td>
                                    <td data-label="Column 2"><input type="text" placeholder="Subject" name="form[OLSubject2]" value="<?= $education->OLSubject2; ?>"></td>
                                    <td data-label="Column 3"><input type="text" placeholder="Grade" name="form[OLGrade2]" value="<?= $education->OLGrade2; ?>"></td>
                                 </tr>
                                 <tr>
                                    <td data-label="Column 1"><input type="text" placeholder="Year" name="form[OLYear3]" value="<?= $education->OLYear3; ?>"></td>
                                    <td data-label="Column 2"><input type="text" placeholder="Subject" name="form[OLSubject3]" value="<?= $education->OLSubject3; ?>"></td>
                                    <td data-label="Column 3"><input type="text" placeholder="Grade" name="form[OLGrade3]" value="<?= $education->OLGrade3; ?>"></td>
                                 </tr>
                                 <tr>
                                    <td data-label="Column 1"><input type="text" placeholder="Year" name="form[OLYear4]" value="<?= $education->OLYear4; ?>"></td>
                                    <td data-label="Column 2"><input type="text" placeholder="Subject" name="form[OLSubject4]" value="<?= $education->OLSubject4; ?>"></td>
                                    <td data-label="Column 3"><input type="text" placeholder="Grade" name="form[OLGrade4]" value="<?= $education->OLGrade4; ?>"></td>
                                 </tr>
                                 <tr>
                                    <td data-label="Column 1"><input type="text" placeholder="Year" name="form[OLYear5]" value="<?= $education->OLYear5; ?>"></td>
                                    <td data-label="Column 2"><input type="text" placeholder="Subject" name="form[OLSubject5]" value="<?= $education->OLSubject5; ?>"></td>
                                    <td data-label="Column 3"><input type="text" placeholder="Grade" name="form[OLGrade5]" value="<?= $education->OLGrade5; ?>"></td>
                                 </tr>
                                 <tr>
                                    <td data-label="Column 1"><input type="text" placeholder="Year" name="form[OLYear6]" value="<?= $education->OLYear6; ?>"></td>
                                    <td data-label="Column 2"><input type="text" placeholder="Subject" name="form[OLSubject6]" value="<?= $education->OLSubject6; ?>"></td>
                                    <td data-label="Column 3"><input type="text" placeholder="Grade" name="form[OLGrade6]" value="<?= $education->OLGrade6; ?>"></td>
                                 </tr>
                                 <tr>
                                    <td data-label="Column 1"><input type="text" placeholder="Year" name="form[OLYear7]" value="<?= $education->OLYear7; ?>"></td>
                                    <td data-label="Column 2"><input type="text" placeholder="Subject" name="form[OLSubject7]" value="<?= $education->OLSubject7; ?>"></td>
                                    <td data-label="Column 3"><input type="text" placeholder="Grade" name="form[OLGrade7]" value="<?= $education->OLGrade7; ?>"></td>
                                 </tr>
                                 <tr>
                                    <td data-label="Column 1"><input type="text" placeholder="Year" name="form[OLYear8]" value="<?= $education->OLYear8; ?>"></td>
                                    <td data-label="Column 2"><input type="text" placeholder="Subject" name="form[OLSubject8]" value="<?= $education->OLSubject8; ?>"></td>
                                    <td data-label="Column 3"><input type="text" placeholder="Grade" name="form[OLGrade8]" value="<?= $education->OLGrade8; ?>"></td>
                                 </tr>
                                 <tr>
                                    <td data-label="Column 1"><input type="text" placeholder="Year" name="form[OLYear9]" value="<?= $education->OLYear9; ?>"></td>
                                    <td data-label="Column 2"><input type="text" placeholder="Subject" name="form[OLSubject9]" value="<?= $education->OLSubject9; ?>"></td>
                                    <td data-label="Column 3"><input type="text" placeholder="Grade" name="form[OLGrade9]" value="<?= $education->OLGrade9; ?>"></td>
                                 </tr>
                                 <tr>
                                    <td data-label="Column 1"><input type="text" placeholder="Year" name="form[OLYear10]" value="<?= $education->OLYear10; ?>"></td>
                                    <td data-label="Column 2"><input type="text" placeholder="Subject" name="form[OLSubject10]" value="<?= $education->OLSubject10; ?>"></td>
                                    <td data-label="Column 3"><input type="text" placeholder="Grade" name="form[OLGrade10]" value="<?= $education->OLGrade10; ?>"></td>
                                 </tr>
                              </tbody>
                           </table>
                           <div class="col-xl-12">
                              <h3>G.C.E (A/L)</h3>
                              <div class="submit-field">
                                 <h5>School Attended</h5>
                                 <input type="text" class="with-border" value="<?= $education->ALSchool; ?>" name="form[ALSchool]">
                              </div>
                           </div>
                           <table class="basic-table">
                              <tbody>
                                 <tr>
                                    <th>Year</th>
                                    <th>Subject </th>
                                    <th>Grade</th>
                                 </tr>
                                 <tr>
                                    <td data-label="Column 1"><input type="text" placeholder="Year" name="form[ALYear1]" value="<?= $education->ALYear1; ?>"> </td>
                                    <td data-label="Column 2"><input type="text" placeholder="Subject" name="form[ALSubject1]" value="<?= $education->ALSubject1; ?>"></td>
                                    <td data-label="Column 3"><input type="text" placeholder="Grade" name="form[ALGrade1]" value="<?= $education->ALGrade1; ?>"></td>
                                 </tr>
                                 <tr>
                                    <td data-label="Column 1"><input type="text" placeholder="Year" name="form[ALYear2]" value="<?= $education->ALYear2; ?>"></td>
                                    <td data-label="Column 2"><input type="text" placeholder="Subject" name="form[ALSubject2]" value="<?= $education->ALSubject2; ?>"></td>
                                    <td data-label="Column 3"><input type="text" placeholder="Grade" name="form[ALGrade2]" value="<?= $education->ALGrade2; ?>"></td>
                                 </tr>
                                 <tr>
                                    <td data-label="Column 1"><input type="text" placeholder="Year" name="form[ALYear3]" value="<?= $education->ALYear3; ?>"></td>
                                    <td data-label="Column 2"><input type="text" placeholder="Subject" name="form[ALSubject3]" value="<?= $education->ALSubject3; ?>"></td>
                                    <td data-label="Column 3"><input type="text" placeholder="Grade" name="form[ALGrade3]" value="<?= $education->ALGrade3; ?>"></td>
                                 </tr>
                                 <tr>
                                    <td data-label="Column 1"><input type="text" placeholder="Year" name="form[ALYear4]" value="<?= $education->ALYear4; ?>"></td>
                                    <td data-label="Column 2"><input type="text" placeholder="Subject" name="form[ALSubject4]" value="<?= $education->ALSubject4; ?>"></td>
                                    <td data-label="Column 3"><input type="text" placeholder="Grade" name="form[ALGrade4]" value="<?= $education->ALGrade4; ?>"></td>
                                 </tr>
                              </tbody>
                           </table>
                           <div class="col-xl-4">
                              <input type="submit" value="Submit Education Data" class="button full-width  margin-top-10" />
                           </div>
                        </form>
                     </div>

                     <div class="tab" data-tab-id="6">
                        <div class="container">
                           <div class="row">
                              <div style="margin-bottom: 20px;" class="col-xl-12">
                                 <h3>Previous Sea Service</h3>
                              </div>

                              <div class="col-xl-12">
                                 <div class="submit-field">
                                    <table class="basic-table">
                                       <tr>
                                          <th>Vessel Name / IMO No</th>
                                          <th>Flag</th>
                                          <th>Year of Built</th>
                                          <th>Vessel Type*</th>
                                          <th>Engine Type</th>
                                          <th>GRT / kW</th>
                                          <!-- <th>Type of Crane (Deck)</th> -->
                                          <th>Rank</th>
                                          <th>From</th>
                                          <th>To</th>
                                          <th>Action</th>
                                       </tr>
                                       <tbody id="expriance_table">
                                       </tbody>
                                    </table>
                                 </div>
                              </div>

                                <div class="col-xl-8"></div>
                                <div style="margin-bottom: 30px;" class="col-xl-4">
                                 <button type="button" onclick="load_expriance_modal();" class="button full-width margin-top-10" />Add Previous Sea Service</button>
                              </div>

                                <div class="col-xl-12">
                                    <form method="post" action="<?= base_url() ?>User/insert_expriance_description">
                                        <div class="form-group">
                                           <label for="exampleFormControlTextarea1">Note</label>
                                           <textarea class="form-control" name="form[Note]" rows="3"><?= $note->Note ?></textarea>
                                        </div>
                                        <input type="submit" value="Submit Experience Data" class="button full-width margin-top-10" />
                                    </form>
                                </div>

                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- The Modal -->
                  <div class="modal" id="modal_pre_sea_services">
                     <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                           <!-- Modal Header -->
                           <div class="modal-header">
                              <h5 class="modal-title">Add Previous Sea Service</h5>
                              <button type="button" class="close" data-dismiss="modal">&times;</button>
                           </div>
                           <!-- Modal body -->
                           <div class="modal-body">
                              <form id="form_expiriance">
                                 <input type="text" style="display: none;" id="ExperienceId" name="form[ExperienceId]">
                                 <div class="row">
                                    <div class="col-xl-6">
                                       <div class="submit-field">
                                          <h5>Vessel Name / IMO No.</h5>
                                          <input type="text" id="VesselName" class="with-border" value="" name="form[VesselName]">
                                       </div>
                                    </div>
                                    <div class="col-xl-6">
                                       <div class="submit-field">
                                          <h5>Flag</h5>
                                          <input type="text" class="with-border" id="Flag" value="" name="form[Flag]">
                                       </div>
                                    </div>
                                    <div class="col-xl-6">
                                       <div class="submit-field">
                                          <h5>Year of Built</h5>
                                          <input type="text" id="YearofBuilt" class="with-border datepicker" value="" name="form[YearofBuilt]">
                                       </div>
                                    </div>
                                    <div class="col-xl-6">
                                       <div class="submit-field">
                                          <h5>Vessel Type*</h5>
                                          <input type="text" class="with-border" id="VesselType" value="" name="form[VesselType]">
                                       </div>
                                    </div>
                                    <div class="col-xl-6">
                                       <div class="submit-field">
                                          <h5>Engine Type</h5>
                                          <input type="text" class="with-border" id="EngineType" value="" name="form[EngineType]">
                                       </div>
                                    </div>
                                    <div class="col-xl-6">
                                       <div class="submit-field">
                                          <h5>GRT / kW</h5>
                                          <input type="text" class="with-border" id="GRT" value="" name="form[GRT]">
                                       </div>
                                    </div>
                                    <div class="col-xl-6">
                                       <div class="submit-field">
                                          <h5>Type of Crane (Deck)</h5>
                                          <input type="text" class="with-border" id="TypeofCrane" value="" name="form[TypeofCrane]">
                                       </div>
                                    </div>
                                    <div class="col-xl-6">
                                       <div class="submit-field">
                                          <h5>Rank</h5>
                                          <input type="text" class="with-border" id="Rank" value="" name="form[Rank]">
                                       </div>
                                    </div>
                                    <div class="col-xl-6">
                                       <div class="submit-field">
                                          <h5>From</h5>
                                          <input type="text" id="ExperienceFrom" class="with-border datepicker" name="form[ExperienceFrom]" value="">
                                       </div>
                                    </div>
                                    <div class="col-xl-6">
                                       <div class="submit-field">
                                          <h5>To</h5>
                                          <input type="text" id="ExperienceTo" class="with-border datepicker" name="form[ExperienceTo]" value="<?= $personal_data->BirthDay ?>">
                                       </div>
                                    </div>
                                    <div class="col-xl-6">
                                       <div class="submit-field">
                                          <h5>Period on board</h5>
                                          <input type="text" class="with-border" id="Periodonboard" value="" name="form[Periodonboard]">
                                       </div>
                                    </div>
                                    <div class="col-xl-6">
                                       <div class="submit-field">
                                          <h5>Owner / Operator</h5>
                                          <input type="text" id="Owner" class="with-border" value="" name="form[Owner]">
                                       </div>
                                    </div>
                                    <div class="col-xl-6">
                                       <div class="submit-field">
                                          <h5>Reason of Discharge</h5>
                                          <input type="text" id="ReasonofDischarge" class="with-border" value="" name="form[ReasonofDischarge]">
                                       </div>
                                    </div>
                                    <div class="col-xl-12">
                                       <center>
                                          <button type="button" onclick="insert_expriance();" class="button full-width margin-top-10" />Submit Experience Data</button>
                                       </center>
                                    </div>
                                 </div>
                           </div>
                           <!-- Modal footer -->
                           <div class="modal-footer">
                              <!-- <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button> -->
                           </div>
                           </form>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <!-- Tabs Container / End -->
         </div>
      </div>
   </div>
   <!-- <script>
            function go_travel(){
                $('#travel').addClass('active');
                $('#academic').removeClass('active');
            
                $('.tab:nth-child(5)').css('display', 'block');
                $('.tab:nth-child(4)').css('display', 'none');
            }
         </script> -->
   <script type="text/javascript">
      $(document).ready(function() {
         load_academic_data();
         load_travel_documents();
         load_certificates_details();
         load_expriance();
      });

      function load_academic_data() {
         $.ajax({
            type: 'ajax',
            method: 'POST',
            url: "<?php echo base_url() ?>User/get_academic_details",
            // async:false,
            // data: formData,
            // processData: false,
            // contentType: false,
            dataType: 'json',
            success: function(data) {
               var html = '';
               for (var i = 0; i < data.length; i++) {
                  html += '<tr>' +
                     '<td>' + data[i].DegreeType + '</td>' +
                     '<td>' + data[i].Institute + '</td>' +
                     '<td>' + data[i].DegreeFrom + '</td>' +
                     '<td>' + data[i].DegreeTo + '</td>' +
                     '<td>' + data[i].DegreePlace + '</td>' +
                     '<td>' + data[i].DegreeRemark + '</td>' +
                     '<td><button onclick="edit_academic(' + data[i].AcademicId + ');" class="btn btn-warning ">Edit</button>&nbsp;' +
                     '<button onclick="delete_academic(' + data[i].AcademicId + ');" class="btn btn-danger ">Delete</button>' +
                     '</td>' +
                     '</tr>';
               }
               $('#academic_table').html(html);
            }

         });
      }

      function load_academic() {

         var formData = new FormData($("#education_form")[0]);
         var typeOfDegree = $('#DegreeType').val();
         var Institute = $('#Institute').val();
         var from = $('#DegreeFrom').val();
         var to = $('#DegreeTo').val();
         if (typeOfDegree == "") {
            Swal.fire('The Degree Type?',
               'Insert Degree Type',
               'question')
            return false;
         }
         if (Institute == "") {
            Swal.fire('The Institute?',
               'Insert Institute',
               'question')
            return false;
         }
         if (from == "") {
            Swal.fire('The From?',
               'Insert From',
               'question')
            return false;
         }
         if (to == "") {
            Swal.fire('The To?',
               'Insert To',
               'question')
            return false;
         }
         $.ajax({
            type: 'ajax',
            method: 'POST',
            url: "<?php echo base_url() ?>User/insert_academic",
            // async:false,
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(data) {
               if (data == 1) {
                  load_academic_data();
                  $("#education_form")[0].reset();
                  $('#education_modal').modal('hide');
                  animateTabHeight_custom();
                  Swal.fire({
                     // position: 'top-end',
                     icon: 'success',
                     title: 'Your work has been saved',
                     showConfirmButton: false,
                     timer: 1500
                  })
               } else {

               }
            }
         });
      }

      function edit_academic(acadeicId) {
         $.ajax({
            type: 'ajax',
            method: 'POST',
            url: "<?php echo base_url() ?>User/get_academic_data",
            // async:false,
            data: {
               acadeicId: acadeicId
            },
            // processData: false,
            // contentType: false,
            dataType: 'json',
            success: function(data) {
               $('#education_modal').modal('show');
               $('#AcademicId').val(data.AcademicId);
               $('#DegreeType').val(data.DegreeType);
               $('#Institute').val(data.Institute);
               $('#DegreeFrom').val(data.DegreeFrom);
               $('#DegreeTo').val(data.DegreeTo);
               $('#DegreePlace').val(data.DegreePlace);
               $('#DegreeRemark').val(data.DegreeRemark);
            }
         });
      }

      function delete_academic(acadeicId) {
         Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
         }).then((result) => {
            if (result.isConfirmed) {

               $.ajax({
                  type: 'ajax',
                  method: 'POST',
                  url: "<?php echo base_url() ?>User/delete_academic",
                  // async:false,
                  data: {
                     acadeicId: acadeicId
                  },
                  // processData: false,
                  // contentType: false,
                  dataType: 'json',
                  success: function(data) {
                     load_academic_data();
                     animateTabHeight_custom();
                     if (data == 1) {
                        Swal.fire(
                           'Deleted!',
                           'Your file has been deleted.',
                           'success'
                        )
                     }
                  }
               });
            }
         })
      }

      function reset_academic_form() {
         $("#education_form")[0].reset();
      }

      function load_academic_modal() {
         $("#education_form")[0].reset();
         $('#education_modal').modal('show');
      }

      function load_modal_travel_documets() {
         $("#travel_form")[0].reset();
         $('#Modal_travel_data').modal('show');
         $.ajax({
            type: 'ajax',
            method: 'POST',
            url: "<?php echo base_url() ?>User/get_documets_types",
            // async:false,
            // data: {acadeicId:acadeicId},
            // processData: false,
            // contentType: false,
            dataType: 'json',
            success: function(data) {
               var html = '<option value="" >Select Document</option>';
               for (var i = 0; i < data.length; i++) {
                  html += '<option value="' + data[i].DocumentCategoryId + '" >' + data[i].DocumentCategoryTitle + '</option>';
               }
               $('#DocumentId').html(html);
            }
         });
      }

      function insert_travel_doc() {
         var formData = new FormData($("#travel_form")[0]);
         var DocumentId = $('#DocumentId').val();
         var IssuedCountry = $('#IssuedCountry').val();
         var DoumentNumber = $('#DoumentNumber').val();
         var DocumentDOI = $('#DocumentDOI').val();
         var DocumentDOE = $('#DocumentDOE').val();
         var DocumentGrade = $('#DocumentGrade').val();
         if (DocumentId == "") {
            Swal.fire('The Document Type?',
               'Select Document Type',
               'question')
            return false;
         }
         if (IssuedCountry == "") {
            Swal.fire('The Issued Country?',
               'Enter Issued Country',
               'question')
            return false;
         }
         if (DoumentNumber == "") {
            Swal.fire('The Doument Number?',
               'Enter Doument Number',
               'question')
            return false;
         }
         if (DocumentDOI == "") {
            Swal.fire('The Document D.O.I?',
               'Enter Document D.O.I',
               'question')
            return false;
         }
         if (DocumentDOE == "") {
            Swal.fire('The Document D.OE?',
               'Enter Document D.OE',
               'question')
            return false;
         }
         if (DocumentGrade == "") {
            Swal.fire('The Document Grade?',
               'Enter Document Grade',
               'question')
            return false;
         }
         $.ajax({
            type: 'ajax',
            method: 'POST',
            url: "<?php echo base_url() ?>User/insert_travel_documets",
            // async:false,
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(data) {
               if (data == 1) {
                  $("#travel_form")[0].reset();
                  $('#Modal_travel_data').modal('hide');
                  load_travel_documents();
                  animateTabHeight_custom();
                  Swal.fire({
                     // position: 'top-end',
                     icon: 'success',
                     title: 'Your work has been saved',
                     showConfirmButton: false,
                     timer: 1500
                  })
               } else if (data == 3) {
                  Swal.fire({
                     icon: 'error',
                     title: 'Oops...',
                     text: 'Document Type Is already Entered!',
                     // footer: '<a href>Why do I have this issue?</a>'
                  })
               }
            }
         });

      }

      function load_travel_documents() {
         $.ajax({
            type: 'ajax',
            method: 'POST',
            url: "<?php echo base_url() ?>User/get_travel_documets",
            // async:false,
            // data: {acadeicId:acadeicId},
            // processData: false,
            // contentType: false,
            dataType: 'json',
            success: function(data) {
               var html = '';
               for (var i = 0; i < data.length; i++) {
                  html += '<tr>' +
                     '<td>' + data[i].DocumentCategoryTitle + '</td>' +
                     '<td>' + data[i].IssuedCountry + '</td>' +
                     '<td>' + data[i].IssuedCountry + '</td>' +
                     '<td>' + data[i].DoumentNumber + '</td>' +
                     '<td>' + data[i].DocumentDOE + '</td>' +
                     '<td>' + data[i].DocumentGrade + '</td>' +
                     '<td>' +
                     '<button onclick="edit_travel_doc(' + data[i].TravelId + ');" class="btn btn-warning">Edit</button>&nbsp;' +
                     '<button onclick="delete_travel_doc(' + data[i].TravelId + ');" class="btn btn-danger">Delete</button>' +
                     '</td>' +
                     '</tr>';
               }
               $('#document_table').html(html);
            }
         });
      }

      function edit_travel_doc(travel_id) {
         $("#travel_form")[0].reset();
         $('#Modal_travel_data').modal('show');
         $.ajax({
            type: 'ajax',
            method: 'POST',
            url: "<?php echo base_url() ?>User/get_travel_details_edit",
            // async:false,
            data: {
               travel_id: travel_id
            },
            // processData: false,
            // contentType: false,
            dataType: 'json',
            success: function(data) {

               var html = '<option value="" >Select Document</option>';
               for (var i = 0; i < data.documents.length; i++) {
                  if (data['documents'][i].DocumentCategoryId == data['details'].DocumentId) {

                     html += '<option selected value="' + data['documents'][i].DocumentCategoryId + '" >' + data['documents'][i].DocumentCategoryTitle + '</option>';
                  } else {

                     html += '<option value="' + data['documents'][i].DocumentCategoryId + '" >' + data['documents'][i].DocumentCategoryTitle + '</option>';
                  }

               }
               $('#DocumentId').html(html);

               $('#TravelId').val(data['details'].TravelId);
               $('#IssuedCountry').val(data['details'].IssuedCountry);
               $('#DoumentNumber').val(data['details'].DoumentNumber);
               $('#DocumentDOI').val(data['details'].DocumentDOI);
               $('#DocumentDOE').val(data['details'].DocumentDOE);
               $('#DocumentGrade').val(data['details'].DocumentGrade);
            }
         });
      }

      function delete_travel_doc(travel_id) {

         Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
         }).then((result) => {
            if (result.isConfirmed) {
               $.ajax({
                  type: 'ajax',
                  method: 'POST',
                  url: "<?php echo base_url() ?>User/delete_travel_documets",
                  // async:false,
                  data: {
                     travel_id: travel_id
                  },
                  // processData: false,
                  // contentType: false,
                  dataType: 'json',
                  success: function(data) {
                     if (data == 1) {
                        load_travel_documents();
                        animateTabHeight_custom();
                        Swal.fire(
                           'Deleted!',
                           'Your file has been deleted.',
                           'success'
                        )
                     }
                  }
               });
            }
         })



      }

      function load_sertifacate_modal() {
         $("#form_certificate")[0].reset();
         $('#modal_certificate').modal('show');
         $.ajax({
            type: 'ajax',
            method: 'POST',
            url: "<?php echo base_url() ?>User/get_certificate_details",
            // async:false,
            // data: {acadeicId:acadeicId},
            // processData: false,
            // contentType: false,
            dataType: 'json',
            success: function(data) {
               var html = '<option value="" >Select Document</option>';
               for (var i = 0; i < data.length; i++) {
                  html += '<option value="' + data[i].DocumentCategoryId + '" >' + data[i].DocumentCategoryTitle + '</option>';
               }
               $('#CertificateId').html(html);
            }
         });
      }

      function save_certificate_details() {
         var formData = new FormData($("#form_certificate")[0]);
         $.ajax({
            type: 'ajax',
            method: 'POST',
            url: "<?php echo base_url() ?>User/insert_sertificate_details",
            // async:false,
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(data) {
               if (data == 1) {
                  $("#form_certificate")[0].reset();
                  $('#modal_certificate').modal('hide');
                  load_certificates_details();
                  animateTabHeight_custom();
                  Swal.fire({
                     // position: 'top-end',
                     icon: 'success',
                     title: 'Your work has been saved',
                     showConfirmButton: false,
                     timer: 1500
                  })
               }
            }
         });
      }

      function load_certificates_details() {
         $.ajax({
            type: 'ajax',
            method: 'POST',
            url: "<?php echo base_url() ?>User/get_certificates",
            // async:false,
            // data: {acadeicId:acadeicId},
            // processData: false,
            // contentType: false,
            dataType: 'json',
            success: function(data) {
               var html = ''
               for (var i = 0; i < data.length; i++) {
                  html += '<tr>' +
                     '<td>' + data[i].DocumentCategoryTitle + '</td>' +
                     '<td>' + data[i].CertificateInstitute + '</td>' +
                     '<td>' + data[i].CertificateIssuedPlace + '</td>' +
                     '<td>' + data[i].CertificateInsitituteNumber + '</td>' +
                     '<td>' + data[i].CertificateDOI + '</td>' +
                     '<td>' + data[i].CertificateDOE + '</td>' +
                     '<td>' + data[i].CertificateGrade + '</td>' +
                     '<td>' +
                     '<button type="button" onclick="edit_certificate(' + data[i].CertificateTypeId + ')" class="btn btn-warning">Edit</button>' + '&nbsp;' +
                     '<button type="button" onclick="delete_certificate(' + data[i].CertificateTypeId + ')" class="btn btn-danger">Delete</button>' +
                     '</td>' +
                     '</tr>';
               }

               $('#certificate_table').html(html);
            }

         });
      }

      function edit_certificate(certificate_type_id) {
         $("#form_certificate")[0].reset();
         $('#modal_certificate').modal('show');
         $.ajax({
            type: 'ajax',
            method: 'POST',
            url: "<?php echo base_url() ?>User/edit_certificate",
            // async:false,
            data: {
               certificate_type_id: certificate_type_id
            },
            // processData: false,
            // contentType: false,
            dataType: 'json',
            success: function(data) {
               var html = '<option value="" >Select Document</option>';
               for (var i = 0; i < data.certificate.length; i++) {
                  if (data['certificate'][i].DocumentCategoryId == data['details'].CertificateId) {
                     html += '<option selected value="' + data['certificate'][i].DocumentCategoryId + '" >' + data['certificate'][i].DocumentCategoryTitle + '</option>';
                  } else {
                     html += '<option value="' + data['certificate'][i].DocumentCategoryId + '" >' + data['certificate'][i].DocumentCategoryTitle + '</option>';
                  }
               }
               $('#CertificateTypeId').val(data['details'].CertificateTypeId);
               $('#CertificateInstitute').val(data['details'].CertificateInstitute);
               $('#CertificateIssuedPlace').val(data['details'].CertificateIssuedPlace);
               $('#CertificateInsitituteNumber').val(data['details'].CertificateInsitituteNumber);
               $('#CertificateDOI').val(data['details'].CertificateDOI);
               $('#CertificateDOE').val(data['details'].CertificateDOE);
               $('#CertificateGrade').val(data['details'].CertificateGrade);
               $('#CertificateId').html(html);
            }
         });
      }

      function delete_certificate(certificate_type_id) {
         Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
         }).then((result) => {
            if (result.isConfirmed) {
               $.ajax({
                  type: 'ajax',
                  method: 'POST',
                  url: "<?php echo base_url() ?>User/delete_certificate",
                  // async:false,
                  data: {
                     certificate_type_id: certificate_type_id
                  },
                  // processData: false,
                  // contentType: false,
                  dataType: 'json',
                  success: function(data) {
                     load_certificates_details();
                     animateTabHeight_custom();
                     if (data == 1) {
                        Swal.fire(
                           'Deleted!',
                           'Your file has been deleted.',
                           'success'
                        )
                     }
                  }
               });
            }
         })

      }

      function insert_expriance() {
         var formData = new FormData($("#form_expiriance")[0]);
         $.ajax({
            type: 'ajax',
            method: 'POST',
            url: "<?php echo base_url() ?>User/insert_expraince_details",
            // async:false,
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(data) {
               if (data == 1) {
                  $("#form_expiriance")[0].reset();
                  $('#modal_pre_sea_services').modal('hide');

                  load_expriance();
                  Swal.fire({
                     // position: 'top-end',
                     icon: 'success',
                     title: 'Your work has been saved',
                     showConfirmButton: false,
                     timer: 1500
                  })
               }
            }
         });

      }

      function load_expriance() {
         $.ajax({
            type: 'ajax',
            method: 'POST',
            url: "<?php echo base_url() ?>User/load_expriance",
            // async:false,
            // data: {acadeicId:acadeicId},
            // processData: false,
            // contentType: false,
            dataType: 'json',
            success: function(data) {
               var html = '';
               for (var i = 0; i < data.length; i++) {

                  html += '<tr>' +
                     '<td>' + data[i].VesselName + '</td>' +
                     '<td>' + data[i].Flag + '</td>' +
                     '<td>' + data[i].YearofBuilt + '</td>' +
                     '<td>' + data[i].VesselType + '</td>' +
                     '<td>' + data[i].EngineType + '</td>' +
                     '<td>' + data[i].GRT + '</td>' +
                     // '<td>'+data[i].TypeofCrane +'</td>'+
                     '<td>' + data[i].Rank + '</td>' +
                     '<td>' + data[i].ExperienceFrom + '</td>' +
                     '<td>' + data[i].ExperienceTo + '</td>' +

                     '<td>' +
                     '<button type="button" onclick="edit_expriance(' + data[i].ExperienceId + ');" class="btn btn-warning" name="">Edit</button>' + '&nbsp;' +
                     '<button type="button" onclick="delete_expriance(' + data[i].ExperienceId + ');" class="btn btn-danger" name="">Delete</button>' +
                     '</td>' +
                     '<td></td>' +
                     '</tr>';

               }
               $('#expriance_table').html(html);


            }
         });
      }

      function load_expriance_modal() {
         $("#form_expiriance")[0].reset();
         $('#modal_pre_sea_services').modal('show');
      }

      function edit_expriance(ExperienceId) {
         $("#form_expiriance")[0].reset();
         $('#modal_pre_sea_services').modal('show');
         $.ajax({
            type: 'ajax',
            method: 'POST',
            url: "<?php echo base_url() ?>User/edit_expriance",
            // async:false,
            data: {
               ExperienceId: ExperienceId
            },
            // processData: false,
            // contentType: false,
            dataType: 'json',
            success: function(data) {
               $('#ExperienceId').val(data.ExperienceId);
               $('#VesselName').val(data.VesselName);
               $('#Flag').val(data.Flag);
               $('#YearofBuilt ').val(data.YearofBuilt);
               $('#VesselType').val(data.VesselType);
               $('#EngineType ').val(data.EngineType);
               $('#GRT').val(data.GRT);
               $('#TypeofCrane').val(data.TypeofCrane);
               $('#Rank').val(data.Rank);
               $('#ExperienceFrom').val(data.ExperienceFrom);
               $('#ExperienceTo').val(data.ExperienceTo);
               $('#Periodonboard').val(data.Periodonboard);
               $('#Owner').val(data.Owner);
               $('#ReasonofDischarge').val(data.ReasonofDischarge);
            }
         });
      }

      function delete_expriance(expriance_id) {
         Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
         }).then((result) => {
            if (result.isConfirmed) {
               $.ajax({
                  type: 'ajax',
                  method: 'POST',
                  url: "<?php echo base_url() ?>User/delete_expriance",
                  // async:false,
                  data: {
                     expriance_id: expriance_id
                  },
                  // processData: false,
                  // contentType: false,
                  dataType: 'json',
                  success: function(data) {
                     load_expriance();
                     animateTabHeight_custom();
                     if (data == 1) {
                        Swal.fire(
                           'Deleted!',
                           'Your file has been deleted.',
                           'success'
                        )
                     }
                  }
               });
            }
         })
      }

      function animateTabHeight_custom() {
         if ($(".tabs")[0]) {
            $('.tabs').each(function() {

               var thisTab = $(this);

               var activePos = thisTab.find('.tabs-header .active').position();


               function changePos() {
                  activePos = thisTab.find('.tabs-header .active').position();
                  thisTab.find('.tab-hover').stop().css({
                     left: activePos.left,
                     width: thisTab.find('.tabs-header .active').width()
                  });
               }
               changePos();
               var tabHeight = thisTab.find('.tab.active').outerHeight();

               function animateTabHeight() {
                  // activePos = thisTab.find('.tabs-header .active').position();
                  tabHeight = thisTab.find('.tab.active').outerHeight();
                  thisTab.find('.tabs-content').stop().css({
                     height: 'auto'
                  });
                  // alert(thisTab.find('.tabs-header .active').position());
                  // $('.tabs-content').css('display ', 'inline')
               }
               animateTabHeight();

               function changeTab() {
                  var getTabId = thisTab.find('.tabs-header .active a').attr('data-tab-id');
                  thisTab.find('.tab').stop().fadeOut(300, function() {
                     $(this).removeClass('active');
                  }).hide();
                  thisTab.find('.tab[data-tab-id=' + getTabId + ']').stop().fadeIn(300, function() {
                     $(this).addClass('active');
                     // animateTabHeight();
                  });
               }
               thisTab.find('.tabs-header a').on('click', function(e) {
                  e.preventDefault();
                  var tabId = $(this).attr('data-tab-id');
                  thisTab.find('.tabs-header a').stop().parent().removeClass('active');
                  $(this).stop().parent().addClass('active');
                  changePos();
                  tabCurrentItem = tabItems.filter('.active');
                  thisTab.find('.tab').stop().fadeOut(300, function() {
                     $(this).removeClass('active');
                  }).hide();
                  thisTab.find('.tab[data-tab-id="' + tabId + '"]').stop().fadeIn(300, function() {
                     $(this).addClass('active');
                     // animateTabHeight();
                  });
               });
               var tabItems = thisTab.find('.tabs-header ul li');
               var tabCurrentItem = tabItems.filter('.active');
               thisTab.find('.tab-next').on('click', function(e) {
                  e.preventDefault();
                  var nextItem = tabCurrentItem.next();
                  tabCurrentItem.removeClass('active');
                  if (nextItem.length) {
                     tabCurrentItem = nextItem.addClass('active');
                  } else {
                     tabCurrentItem = tabItems.first().addClass('active');
                  }
                  changePos();
                  changeTab();
               });
               thisTab.find('.tab-prev').on('click', function(e) {
                  e.preventDefault();
                  var prevItem = tabCurrentItem.prev();
                  tabCurrentItem.removeClass('active');
                  if (prevItem.length) {
                     tabCurrentItem = prevItem.addClass('active');
                  } else {
                     tabCurrentItem = tabItems.last().addClass('active');
                  }
                  changePos();
                  changeTab();
               });
            });
         }

      }
   </script>
   <?php $this->view('inc/site_footer'); ?>
   </div>
   <!-- <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script> -->
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
   <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
   <?php $this->view('inc/footer_js'); ?>
</body>

</html>
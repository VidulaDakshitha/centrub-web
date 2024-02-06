<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>

	<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous"> -->

<style>
	body{
		font-size: 10px !important;
	}
	.cv-start{
		padding: 50px 0px;
	}
	.download-btn{
		padding: 50px 0px 0px 0px; 
		text-align: center;
	}
	.table{
		width: 100% !important;
		border-collapse: collapse;
	}
	table,th, td {
	   border: 2px solid black !important;
	  padding-left: 5px !important;
	  padding-right: 5px !important;


	}
@media print {
   
	td {
	    border: 1px solid black !important;
	}
}
	@page :right {
	margin: 1cm;
	}
	@page :left {
	margin: 1cm;
	}

</style>
</head>
<body>
	<div class="container">
		<!-- <div class="col-md-12 download-btn">
				<button class="btn btn-primary" onclick="window.print()">Download the CV as PDF Document</button>
				<button class="btn btn-primary">Download the CV as Word File</button>
			</div> -->
	</div>
	<div class="container cv-start">
		<div class="row">
			
			<div class="col-md-12">
				<table class="table table-bordered text-center">
  					  
					  <tbody>
					  	<tr>
					  	  <td rowspan="2" style="width: 30%;">
					  	  	<center>
					  	  	<img  width="100" height="100" src="<?=base_url()?>media/uploads/<?=$personal_data->Image?>">
					  	  	</center>
					  	  </td>
					      <td class=" fw-bolder">CURRICULUM VITAE</td>
					  		
					  	</tr>
					    <tr>
					      <td  class="fw-bold" style="color: #20225b ;">CENTRUM MARINE CONSULTANCY - EMPLOYMENT APPLICATION FORM</td>
					    </tr>
					
					  </tbody>
				</table>
			</div>

			<div class="col-md-12"><br> <br>
				<p class="text-center fw-bold">Personnel Details</p>
			</div>

			<div class="col-md-12">
				<table class="table table-bordered">
  					  
					  <tbody>
					  	<tr>
					  	  <td>Date Available : </td>
					  	  <td>Date Applied : </td>
					  	  <td>Position Applied : </td>
					  		
					  	</tr>
					    <tr>
					    	<td colspan="2">Surname (As per Passport): <?=$personal_data->Surname?></td>
					    	<td>Other Names   (As per Passport): <?=$personal_data->OtherNames?></td>
					    </tr>
						
						<tr>
					    	<td colspan="3">Permanent Address (With ZIP/ Postal Code): <?=$personal_data->PStreet?>, <?=$personal_data->PCity?>, <?=$personal_data->PCountry ?>, <?=$personal_data->PZip ?>  </td>
					    	
					    </tr>
					    <tr>
					    	<td>Home No : <?=$personal_data->PTelephone?>
						   	<td colspan="2">Mobile No : <?=$personal_data->Mobile?></td>
						    			
						    
					    </tr>
					    <tr>
					    	<td colspan="3">E- Mail : <?=$personal_data->PEmail?> </td>
					    </tr>
					    <tr>
					    	<td>Nationality : <?=$personal_data->PNationality?> </td>
					    	<td>Date of Birth : <?=date('d-M-Y', strtotime($personal_data->PBirthDay));?> </td>
					    	<td>City/Place of Birth : <?=$personal_data->PPlaceOfBirth?></td>
					    </tr>
					    <tr>
					    	<td>Blood Group : <?=$personal_data->PAge?></td>
					    	<td>Weight : <?=$personal_data->PWeight?></td>
					    	<td>
					    		<div class="row">
					    			<div class="col-md-6">
					    				Height (cm) : <?=$personal_data->PHeight?>  
					    			</div>
					    			<div class="col-md-6">
					    				Age : <?=$personal_data->PHeight?>
					    			</div>
					    		</div>
					    	</td>
					    	<!-- <td>Age : </td> -->
					    </tr>
					    <tr>
					    	<td>Boiler Suits Size : <?=$personal_data->OverallSize?> </td>
					    	<td>Safety Shoes Size : <?=$personal_data->SafetyShoeSize?> </td>
					    	<td>
					    		<div class="row">
					    			<div class="col-md-6">
					    				   
					    			</div>
					    			<div class="col-md-6">
					    				
					    			</div>
					    		</div>
					    	</td>
					    	<!-- <td>Age : </td> -->
					    </tr>
					  </tbody>
				</table>
			</div>
			<div class="col-md-12 mt-5"><br> <br>
				<p class="text-center fw-bold">Family Details</p>
			</div>

			<div class="col-md-12">
				<table class="table table-bordered">
  					  
					  <tbody>
					  	<tr>
					  	  <td>Marital Status:  ( Y /N): <?php 
					  	  	if ($family_info->MaritalStatus==0) {
					  	  		echo "N";
					  	  	}else{
					  	  		echo "Y";
					  	  	}
					  	  ?> </td>
					  	  <td>Surname of Spouse: <?=$family_info->SpouseSurname?></td>
					  	  <td>Other Names of Spouse: <?=$family_info->NamesSpouse?></td>
					  		
					  	</tr>

					  	<tr>
					  	  <td>Date of Birth of Spouse : DD/MM/YYYY <?=date('d-M-Y', strtotime($family_info->DOFSpouse));?></td>
					  	  <td>Place of Birth of Spouse : <?=$family_info->POBSpouse?></td>
					  	  <td>No. of Children : <?=$family_info->NoOfChildren?></td>
					  		
					  	</tr>
					  	<tr>
					  		<td colspan="3">Home Address of Spouse (If different from the permanent Address): <?=$family_info->SpouseStreet?>, <?=$family_info->SpouseCity?>, <?=$family_info->SpouseCountry ?>, <?=$family_info->SpouseZip ?></td>
					  	</tr>

					  	<tr>
					  		<td colspan="3">Full Name of the Father: <?=$family_info->NameOfFather ?></td>
					  	</tr>

					  	<tr>
					  		<td colspan="3">Full Name of the Mother: <?=$family_info->NameOfMother ?></td>
					  	</tr>
					  </tbody>
				</table>
			</div>

			<div class="col-md-12"><br> <br>
				<p class="text-center fw-bold">Emergency Contact</p>
			</div>

			<div class="col-md-12">
				<table class="table table-bordered">
  					  
					  <tbody>
					  	<tr>
					  	  <td colspan="2">Name of Next of Kin: <?=$emergancey->NameOfKin?>  </td>
					  		
					  	</tr>

					  	<tr>
					  	  <td>Relationship : <?=$emergancey->KinRelationship?></td>
					  	  <td >Address : <?=$emergancey->KimStreet?>, <?=$emergancey->KimCity?>, <?=$emergancey->KimCountry ?>, <?=$emergancey->KimZip ?></td>
					  		
					  	</tr>
					  	<tr>
					  		<td>Home No: <?=$emergancey->KimTelephone?></td>
						  	<td>Mobile No: <?=$emergancey->KimMobile?></td>
						  	
					  	</tr>

					  	<tr>
					  		<td colspan="2">E- Mail : <?=$emergancey->KimEmail?></td>
					  	</tr>

					  	
					  </tbody>
				</table>
			</div>

			<div class="col-md-12"><br> <br>
				<p class="text-center fw-bold">ACADEMIC QUALIFICATION—PRE-SEA TRAINING</p>
			</div>

			<div class="col-md-12">
				<table class="table table-bordered">
  					  
					  <tbody>
					  	<tr>
					  	  <td>Type of Degree</td>
					  	  <td>Name of Institute/College</td>
					  	  <td>From DD/MM/YYYY</td>
					  	  <td>To DD/MM/YYYY</td>
					  	  <td>Remarks	Town/Place</td>
					  	  <td>Remarks</td>
					  	</tr>
					  	<?php foreach ($academic as $row) {
					  		
					  	 ?>
					  	<tr>
					  		<td><?=$row->DegreeType?></td>
					  		<td><?=$row->Institute?></td>
					  		<td><?=date('d-M-Y', strtotime($row->DegreeFrom));?></td>
					  		<td><?=date('d-M-Y', strtotime($row->DegreeTo));?></td>
					  		<td><?=$row->DegreePlace?></td>
					  		<td><?=$row->DegreeRemark?></td>
					  	</tr>
					  	<?php }  ?>
					  	<!-- <tr>
					  		<td> &nbsp;</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr> -->
					  	
					  </tbody>
				</table>
			</div>
			<div class="col-md-12"><br> <br>
				<p class="text-center fw-bold">TRAVEL/IDENTITY DOCUMENTS</p>
			</div>

			<div class="col-md-12">
				<table class="table table-bordered">
  					  
					  <tbody>
					  	<tr>
					  	  <td>DOCUMENT</td>
					  	  <td>ISSUED COUNTRY</td>
					  	  <td>Number</td>
					  	  <td>D.O.I DD/MM/YYYY</td>
					  	  <td>D.OE DD/MM/YYYY</td>
					  	  <td>GRADE /CLASS</td>
					  	</tr>
					  	<?php foreach ($document as $key => $row) {
					  		
					  	 ?>
					  		<tr>
					  		<td><?=$row->DocumentCategoryTitle?></td>
					  		<td><?=$row->IssuedCountry?></td>
					  		<td><?=$row->DoumentNumber?></td>
					  		<td><?=date('d-M-Y', strtotime($row->DocumentDOI));?></td>
					  		<td><?=date('d-M-Y', strtotime($row->DocumentDOE));?></td>
					  		<td><?=$row->DocumentGrade?></td>
					  	</tr>
					  	<?php } ?>

					  	<!-- <tr>
					  		<td>PASSPORT (All Country)</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>Seaman Book</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>Seaman Book Others - 1</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>Seaman Book Others - 2</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>Yellow Fever Vaccination</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>Chicken Pox Vaccination / Test</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>US visa (Valid)</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>Schengen Visa (Valid)</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>Maritime Crew Visa (MCV)</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>OTHERS VISAS( Valid)</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr> -->
					 
					  </tbody>
				</table>
			</div>
			<div class="col-md-12"><br> <br>
				<p class="text-center fw-bold">CERTIFICATION (STCW & VALUE ADDED)</p>
			</div>

			<div class="col-md-12">
				<table class="table table-bordered">
  					  
					  <tbody>
					  	<tr>
					  	  <td>CERTIFICATE/COURSE  </td>
					  	  <td>ISSUED BY (Institute) </td>
					  	  <td>ISSUED PLACE</td>
					  	  <td>NUMBER</td>
					  	  <td>D.O.I DD/MM/YY</td>
					  	  <td>D.O.E DD/MM/YY</td>
					  	  <td>GRADE / CLASS</td>
					  	</tr>
					  	<?php foreach ($certificates as $row) {
					  		
					  	 ?>
					  	<tr>
					  		<td><?=$row->DocumentCategoryTitle?></td>
					  		<td><?=$row->CertificateInstitute?></td>
					  		<td><?=$row->CertificateIssuedPlace?></td>
					  		<td><?=$row->CertificateInsitituteNumber?></td>
					  		<td><?=date('d-M-Y', strtotime($row->CertificateDOI));?></td>
					  		<td><?=date('d-M-Y', strtotime($row->CertificateDOE));?></td>
					  		<td><?=$row->CertificateGrade?></td>
					  	</tr>
					  <?php } ?>
					  	<!-- <tr>
					  		<td>GMDSS Certificate </td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>COP Able Seafarer Deck/ Able Seafarer Engine</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>COP Basic Training Certificate </td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>National / Engine Room Watch Keeping Certificate</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>CERTIFICATE/COURSE   </td>
					  		<td>ISSUED BY (Institute) </td>
					  		<td>ISSUED PLACE</td>
					  		<td>Number</td>
					  		<td>D.O.I DD/MM/YYYY</td>
					  		<td>D.O.E DD/MM/YYYY</td>
					  		<td>GRADE /CLASS</td>
					  	</tr>
					  	<tr>
					  		<td>Proficiency in Elementary First Aid</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>(EFA)</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>Proficiency in Personal Survival Techniques. (PST) </td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>Proficiency in Personal Safety & Social Responsibility. (PSSR) </td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>Proficiency in Fire Prevention & Fighting (FPFF) </td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>Proficiency in Medical First Aid (MFA) </td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>Proficiency in Advanced Fire Fighting (AFF) </td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>Proficiency in Survival Craft and Rescue Boat (PSC & RB)</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>Proficiency in Medical Care (MC) </td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>

					  	<tr>
					  		<td>Proficiency in Ship Security Officer (SSO) </td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>Proficiency in Ship Security Training for Seafarers with Designated Security Duties (SDSD) </td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>Proficiency in Ship Security Awareness (SSA) </td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>Navigation Watch Keeping Simulator </td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>Radar Simulator </td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>Bridge /Engine Room Resources Management -
Management Level</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>Automatic Radar Plotting Aids.</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>

					  	<tr>
					  		<td>Electronic Navigation System.</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>

					  	<tr>
					  		<td>Radar Observation & Plotting.</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>Ship Handling & Maneuvering
Management Level</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>ECDIS Generic</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>ECDIS Type Specific (Please specify the types)</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>MLC Cook Certificate </td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>Other Documents</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr> -->
					  	
					  </tbody>
				</table>
			</div>

			<div class="col-md-12"><br> <br>
				<p class="text-center fw-bold">PREVIOUS SEA SERVICES : </p>
				<p>(Data Commencing from Last Vessel Served and up to Five Years back)</p>
			</div>

			<div class="col-md-12">
				<div class="col-md-12">
					<table class="table table-bordered">
  					  
					  <tbody>
					  	<tr>
					  	  <td>Vessel Name/ IMO No.</td>
					  	  <td>Flag</td>
					  	  <td>Year of Built</td>
					  	  <td>Vessel Type*</td>
					  	  <td>Engine Type</td>
					  	  <td>GRT/ kW</td>
					  	  <td>Type of Crane (Deck)</td>
					  	  <td>Rank</td>
					  	  <td>From dd/mm/yy</td>
					  	  <td>To dd/mm/yy</td>
					  	  <td>Period on board</td>
					  	  <td>Owner/ Operator</td>
					  	  <td>Reason of Discharge*</td>
					  	  
					  		
					  	</tr>
					  	<?php foreach ($experiance as $row) {
					  		
					  	?>
					  	<tr>
					  		<td><?=$row->VesselName?></td>
					  		<td><?=$row->Flag?></td>
					  		<td><?=$row->YearofBuilt?></td>
					  		<td><?=$row->VesselType?></td>
					  		<td><?=$row->EngineType?></td>
					  		<td><?=$row->GRT?></td>
					  		<td><?=$row->TypeofCrane?></td>
					  		<td><?=$row->Rank?></td>
					  		<td><?=date('d-M-Y', strtotime($row->ExperienceFrom));?></td>
					  		<td><?=date('d-M-Y', strtotime($row->ExperienceTo));?></td>
					  		<td><?=$row->Periodonboard?></td>
					  		<td><?=$row->Owner?></td>
					  		<td><?=$row->ReasonofDischarge?></td>
					  	</tr>
					  <?php } ?>
					  	<!-- <tr>
					  		<td>&nbsp;</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>&nbsp;</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>&nbsp;</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>&nbsp;</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>&nbsp;</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>&nbsp;</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>&nbsp;</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr>
					  	<tr>
					  		<td>&nbsp;</td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  		<td></td>
					  	</tr> -->
					  </tbody>

					</table><br> 
					<p>*Vessel Type - Bulk Carrier – BC / Multi-Purpose – MLP / Container – CON / TUG / General Cargo – GC / Passenger – PAS / RORO Carrier – ROR / Tanker -TAN Other – Please specify</p>

					<p>*Reason for Discharge - Contract Completed - CC / Medical Grounds – MG /   Vessel Sold – VS / Other Reasons - OR (Please Specify in the remarks) </p>

					<p>Remark : </p>

					<p><?=$note->Note?></p>
					<!-- <textarea name="" id="" cols="30" rows="5" style="width: 100%;"><?=$note->Note?></textarea> -->
				</div>


			</div>
			<div class="col-md-12"><br> <br>
				<p class="text-center fw-bold">REFERENCES : </p>
				
			</div>
			<div class="col-md-12">
				<table class="table table-bordered">
  					  
					  <tbody>
					  	<tr>
					  	  <td>Name of Company </td>
					      <td>Address</td>
					      <td>Name of Person</td>
					      <td>Title</td>
					      <td>Phone No.</td>
					  		
					  	</tr>
					  	<?php foreach ($reference as $row) {
					  	 ?>
					    <tr>
					      <td><?=$row->Company?></td>
					      <td><?=$row->Address?></td>
					      <td><?=$row->NameOfPerson?></td>
					      <td><?=$row->Title?></td>
					      <td><?=$row->RefPhoneNumber?></td>
					    </tr>
					    <?php } ?>
					    <!-- <tr>
					      <td>&nbsp;</td>
					      <td></td>
					      <td></td>
					      <td></td>
					    </tr>
					    <tr>
					      <td>&nbsp;</td>
					      <td></td>
					      <td></td>
					      <td> --></td>
					    </tr>

					
					  </tbody>
				</table>
			</div>
			<div class="col-md-12"><br> <br>
				<p class="text-center fw-bold">Data Protection Declaration of Consent</p>
				
				<p>I (Full Name <?=$personal_data->OtherNames?> <?=$personal_data->Surname?>) holder of National Seaman book number - <?=$seaman_book->CertificateInsitituteNumber?> here by confirm that I have provided my curriculum vitae to obtain the Service from Centrum Marine Consultancy And give my consent for the processing of my personnel data.</p>

				<p>I do here by certify that the above particulars are true and accurate to the best of my knowledge.</p>
				<br> <br>
				<div class="row pt-5">
					<div class="col-md-6" >Name & Signature of Applicant.   
					</div>
					<div class="col-md-6">
						Date:
					</div>
				</div>
			</div>
		</div>
	</div>



	<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js" integrity="sha384-q2kxQ16AaE6UbzuKqyBE9/u/KzioAlnx2maXQHiDX9d4/zp8Ok3f+M7DPm+Ib6IU" crossorigin="anonymous"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.min.js" integrity="sha384-pQQkAEnwaBkjpqZ8RU1fF1AKtTcHJwFl3pblpTlHXybJjHpMYo79HY3hIi4NKxyj" crossorigin="anonymous"></script>
</body>
</html>
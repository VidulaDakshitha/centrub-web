<?php
/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 11/1/2018
 * Time: 11:14 AM
 */
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title><?= TITLE ?></title>

    <style>
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            /*border: 1px solid #eee;*/
            /*box-shadow: 0 0 10px rgba(0, 0, 0, .15);*/
            font-size: 16px;
            line-height: 24px;
            font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
            color: #555;
        }

        .invoice-box table {
            width: 100%;
            line-height: inherit;
            text-align: left;
        }

        .invoice-box table td {
            padding: 5px;
            vertical-align: top;
        }

        .invoice-box table tr td:nth-child(2) {
            text-align: right;
        }

        .invoice-box table tr.top table td {
            padding-bottom: 20px;
        }

        .invoice-box table tr.top table td.title {
            font-size: 26px;
            line-height: 6px;
            color: #333;
            text-align: center;
        }

        .invoice-box table tr.information table td {
            padding-bottom: 40px;
        }

        .invoice-box table tr.heading td {
            background: #eee;
            border-bottom: 1px solid #ddd;
            font-weight: bold;
        }

        .invoice-box table tr.details td {
            padding-bottom: 20px;
        }

        .invoice-box table tr.item td{
            border-bottom: 1px solid #eee;
        }

        .invoice-box table tr.item.last td {
            border-bottom: none;
        }

        .invoice-box table tr.total td:nth-child(2) {
            border-top: 2px solid #eee;
            font-weight: bold;
        }
        .p-tb-10{
            padding: 10px 0 10px!important;
        }

        @media only screen and (max-width: 600px) {
            .invoice-box table tr.top table td {
                width: 100%;
                display: block;
                text-align: center;
            }

            .invoice-box table tr.information table td {
                width: 100%;
                display: block;
                text-align: center;
            }
        }

        /** RTL **/
        .rtl {
            direction: rtl;
            font-family: Tahoma, 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
        }

        .rtl table {
            text-align: right;
        }

        .rtl table tr td:nth-child(2) {
            text-align: left;
        }
    </style>
</head>

<body>
<div class="invoice-box">




    <table cellpadding="0" cellspacing="0" style="border-collapse: collapse;">
        <tr class="top">
            <td colspan="2">
                <table  style="border-collapse: collapse;">
                    <tr>
                        <td class="title" colspan="6" style="line-height: -45px;text-align: left;padding: 0; ">
                            <h3>Centrum Marine</h3>

                        </td>

                       
                    </tr>
                    <tr>
            <td style="font-size: 11px;
    letter-spacing: 2px;text-align: left;padding: 0; padding-top: 10px; " colspan="6"><h4>Consultancy</h4></td>
        </tr>
        <tr>
        <td colspan="6" style="text-align: center;">
            <!-- MERCANTILE<br/>
                MARINE MANAGEMENT LTD.<br/>
                APPLICATION FORM -->
            </td>
            <td  style="border: 1px solid #000; width: 120px; height: 160px;" rowspan="4">
                <img src="<?= base_url('media/uploads/').$personal_data->Image ?>"/>
            </td>
        </tr>
        <tr style="border: 1px solid #000;background: #ccc;" >
                        <td style="padding: 10px 0;"colspan="6" >&nbsp;&nbsp;&nbsp;Rank Applied</td>
                        
                    </tr>
                     <tr style="border: 1px solid #000;background: #ccc;" >
                        <td style="padding: 10px 0;" colspan="6">&nbsp;&nbsp;&nbsp;Rank Employed</td>
                        
                    </tr>
                    <tr style="border: 1px solid #000;background: #ccc;" >
                        <td style="padding: 10px 0; text-align: left; border-right: 1px solid #000;" colspan="3" >
                            <sup>&nbsp;&nbsp;&nbsp;Date of Application</sup>
                        </td>
                         <td style="padding: 10px 0; text-align: left;" colspan="3">
                             <sup>&nbsp;&nbsp;&nbsp;Earliest Date Available</sup>
                         </td>
                    </tr>

        
                </table>
            </td>
        </tr>
        <tr>
             <td style="padding: 10px 0; text-align: center;" colspan="6">1. TO BE COMPLETED IN BLOCK LETTERS</td>
        </tr>
        <tr style="border: 1px solid #000;background: #ccc;" >
                        <td style="padding: 10px 0; border-right: 1px solid; background: #ccc;" >&nbsp;&nbsp;&nbsp;Last Name</td>
                        <td  style="border-right: 1px solid;"><?= $personal_data->LastName ?></td>
                        
                    </tr>
                    <tr style="border: 1px solid #000; padding: 16px 0;background: #ccc;" >
                        <td style="padding: 10px 0;border-right: 1px solid;" >&nbsp;&nbsp;&nbsp;First Name</td>
                        <td style="border-right: 1px solid;"><?= $personal_data->FirstName ?></td>
                    </tr>
                    <tr style="border: 1px solid #000; padding: 16px 0;background: #ccc;" >
                        <td style="padding: 10px 0;border-right: 1px solid;" >&nbsp;&nbsp;&nbsp;Middle Name</td>
                        <td  style="border-right: 1px solid;"><?= $personal_data->MiddleName ?></td>
                    </tr>
                    <tr>
                       <td colspan="4">
                            <table style="border-collapse: collapse;">
                                <tr style="border: 1px solid #000;width: 200px;">
                    <td style="border-right: 1px solid #000;width: 200px;padding: 12px 0;" colspan="">NIC No <?= $personal_data->Nic ?></td>
                    <td style="border-right: 1px solid #000;width: 200px; padding: 12px 0;" colspan="2">Date of Birth <?= $personal_data->BirthDay ?></td>
                    <td style="border-right: 1px solid #000;width: 200px; " colspan="4" rowspan="2">Place of Birth<br/>
                        City&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?= $personal_data->BirthCity ?><br/>
                        Province&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?= $personal_data->BirthProvince ?><br/>
                        Country <?= $personal_data->Country ?><br/>
                    </td>
                </tr>
                <tr style="border: 1px solid #000;width: 200px;">
                    <td style="border-right: 1px solid #000;width: 200px; text-align: left;" colspan="">Nationality <?= $personal_data->Nationality ?></td>
                    <td style="border-right: 1px solid #000;width: 200px;text-align: left;" colspan="2">Gender<br/>
                        <?= ($personal_data->Gender==0)?'Male':''; ?>
                        <?= ($personal_data->Gender==1)?'Female':''; ?>

                    </td>
                </tr >
                <tr style="border: 1px solid #000;width: 200px;">
                    <td style="border-right: 1px solid #000;width: 200px;border:1px solid;" colspan="" class="p-tb-10">&nbsp;Race <?= $personal_data->Race ?></td>
                    <td style="border-right: 1px solid #000;width: 200px;border:1px solid; text-align: left;">&nbsp;Religion <?= $personal_data->Religion ?></td>
                    <td style="border-right: 1px solid #000;width: 200px;border:1px solid;">&nbsp;Eye Color <?= $personal_data->EyeColor ?></td>
                    <td style="border-right: 1px solid #000;width: 200px;border:1px solid;">&nbsp;Weight <?= $personal_data->Weight ?></td>
                    <td style="border-right: 1px solid #000;width: 200px;border:1px solid;" colspan="2" >&nbsp;Overall Size <?= $personal_data->OverallSize ?></td>

                </tr>
                <tr>
                    <td style="border: 1px solid #000;width: 200px;" colspan="2">Marital Status
                        <br/>
                        <?= ($personal_data->MaritalStatus==0)?'Married':''; ?>
                        <?= ($personal_data->MaritalStatus==1)?'Unmarried':''; ?>
                    </td>
                    </td>
                    <td style="border-right: 1px solid #000;width: 200px;text-align: left;">Preferref Air Port <?= $personal_data->PreferredAirPort ?></td>
                    <td style="border-right: 1px solid #000;width: 200px; border:1px solid;">Blood Group <?= $personal_data->BloodGroup ?></td>
                    <td style="border-right: 1px solid #000;width: 200px; border:1px solid;">Height <?= $personal_data->Height ?></td>
                    <td style="border-right: 1px solid #000;width: 200px; border:1px solid;" >Safety Shoe Size <?= $personal_data->SafetyShoeSize ?></td>
                    
                </tr>
                <tr style="border: 1px solid #000;width: 200px;">
                    <td colspan="3" style="border-right: 1px solid #000;">Contact Address </td>
                    <td colspan="3" style="border-right: 1px solid #000; text-align: left;">Permanent Address</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td colspan="2" >Street</td>
                    <td style="border-right: 1px solid #000;" ><?= $personal_data->CStreet ?></td>
                    <td colspan="2">Street</td>
                    <td style="border-right: 1px solid #000;" colspan="" ><?= $personal_data->PStreet ?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td colspan="2" >City</td>
                    <td style="border-right: 1px solid #000;" ><?= $personal_data->CCity ?></td>
                    <td colspan="2">City</td>
                    <td style="border-right: 1px solid #000;" ><?= $personal_data->PCity ?></td>
                </tr>
                 <tr style="border: 1px solid #000;">
                    
                    <td colspan="2" >Country</td>
                    <td style="border-right: 1px solid #000;" ><?= $personal_data->CCountry ?></td>
                    <td colspan="2">Country</td>
                    <td style="border-right: 1px solid #000;"  ><?= $personal_data->PCountry ?></td>
                </tr>
                 <tr style="border: 1px solid #000;">
                    
                    <td colspan="2" >Zip</td>
                    <td style="border-right: 1px solid #000;" ><?= $personal_data->CZip ?></td>
                    <td colspan="2">Zip</td>
                    <td style="border-right: 1px solid #000;" ><?= $personal_data->PZip ?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td colspan="2" >Telephone</td>
                    <td style="border-right: 1px solid #000;" ><?= $personal_data->Telephone ?></td>
                    <td colspan="2">Mobile</td>
                    <td style="border-right: 1px solid #000;" ><?= $personal_data->Mobile ?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td colspan="2" >Email</td>
                    <td style="border-right: 1px solid #000;" ><?= $personal_data->Email ?></td>
                    <td colspan="2">Skype</td>
                    <td style="border-right: 1px solid #000;" colspan="2" ><?= $personal_data->Skype ?></td>
                </tr>


                
               
                <tr style="border:1px solid #000;">
                    <td colspan="7" style="border-right: 1px solid #000;">
                        Full Name of Next of Kin
                        <?= $personal_data->KinFullName ?>
                    </td>
                </tr>
                <tr style="border:1px solid #000;">
                    <td colspan="2" style="border-right: 1px solid #000;">
                        Relationship
                        <?= $personal_data->KinRelationship ?>
                    </td>
                    <td colspan="2" style="border-right: 1px solid #000;text-align: left">
                        Telephone
                        <?= $personal_data->KinTelephone ?>
                    </td>
                    <td colspan="" style="border-right: 1px solid #000;text-align: left">
                        Mobile
                        <?= $personal_data->KinMobile ?>
                    </td>
                    <td colspan="2" style="border-right: 1px solid #000;text-align: left">
                        Email
                        <?= $personal_data->KinEmail ?>
                    </td>
                </tr>
                <tr style="border:1px solid #000;">
                    <td colspan="7" style="border-right: 1px solid #000;">
                        Address of Next of Kin
                        <?= $personal_data->KinAddress ?>
                    </td>
                </tr>
                <tr style="border:1px solid #000;">
                    <td colspan="3" style="border-right: 1px solid #000;">
                        Passport no
                        <?= $personal_data->PassportNo ?>
                    </td>
                    <td colspan="1" style="border-right: 1px solid #000;text-align: left">
                        Issued at
                        <?= $personal_data->PassportIssuedAt ?>
                    </td>
                    <td colspan="1" style="border-right: 1px solid #000;">
                        Issue Date
                        <?= $personal_data->PassportIssuedDate ?>
                    </td>
                    <td colspan="2" style="border-right: 1px solid #000;">
                        Expiry Date
                        <?= $personal_data->PassportExpiryDate ?>
                    </td>
                </tr>
                <tr style="border:1px solid #000;">
                    <td colspan="3" style="border-right: 1px solid #000;">
                        Seaman Book no
                        <?= $personal_data->SeamanBookNo ?>
                    </td>
                    <td colspan="1" style="border-right: 1px solid #000;text-align: left">
                        Issued at
                        <?= $personal_data->SeamanBookIssuedAt ?>
                    </td>
                    <td colspan="1" style="border-right: 1px solid #000;">
                        Issue Date
                        <?= $personal_data->SeamanBookIssuedDate ?>
                    </td>
                    <td colspan="2" style="border-right: 1px solid #000;">
                        Expiry Date
                        <?= $personal_data->SeamanBookExpiryDate ?>
                    </td>
                </tr>
                <tr style="border:1px solid #000;">
                    <td colspan="4" style="border-right: 1px solid #000;">
                        Cart./Licence<sup>(type)</sup>
                        <?= $personal_data->License ?>
                    </td>
                    <td colspan="3" style="border-right: 1px solid #000;">
                        Cart./Licence No
                        <?= $personal_data->LicenseNo ?>
                    </td>
                    
                </tr>
                <tr style="border:1px solid #000;">
                    <td colspan="3" style="border-right: 1px solid #000;">
                        Issued Country
                        <?= $personal_data->LicenseIssuedCountry ?>
                    </td>
                    <td colspan="1" style="border-right: 1px solid #000;">
                        Issued at
                        <?= $personal_data->LicenseIssuedAt ?>
                    </td>
                    <td colspan="1" style="border-right: 1px solid #000;">
                        Issue Date
                        <?= $personal_data->LicenseIssuedDate ?>
                    </td>
                    <td colspan="2" style="border-right: 1px solid #000;">
                        Expiry Date
                        <?= $personal_data->LicenseExpiryDate ?>
                    </td>
                </tr>
                            </table>
                       </td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align: left;">
                            <h3>3. PRE SEA TRAINING</h3>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <table style="border-collapse: collapse;">
                                <tr style="border: 1px solid #000;">
                    <td colspan="3" style="border-right: 1px solid #000;">Name of Institute <?= $sea_training->NameInstitute; ?></td>
                    <td style="border-right: 1px solid #000;text-align: left;">From <?= $sea_training->NameInstituteFrom; ?></td>
                    <td style="border-right: 1px solid #000;">To <?= $sea_training->NameInstituteTo; ?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td colspan="3" style="border-right: 1px solid #000;">Certification No <?= $sea_training->NameInstituteCertificateNo; ?></td>
                    <td colspan="2" style="border-right: 1px solid #000;text-align: left;">Issued Date <?= $sea_training->NameInstituteCertificateIssuedDate; ?></td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                	
                    <td  style="border-right: 1px solid #000;">Professional Education</td>
                    <td style="border-right: 1px solid #000;" colspan="2"></td>
                    <td style="border-right: 1px solid #000;">Name of School</td>
                    <td style="border-right: 1px solid #000;">Graduated in(year)</td>
                </tr>
                
                <tr style="border: 1px solid #000;">
<td style="border-right: 1px solid #000;"></td>
                    <td style="border-right: 1px solid #000;"  colspan="2">Junior Officer Licence</td>
                    <td style="border-right: 1px solid #000;"><?= $sea_training->ProfessionalJOLSchool; ?></td>
                    <td style="border-right: 1px solid #000;"><?= $sea_training->ProfessionalJOLGraduatedYear; ?></td>
                </tr>
                <tr style="border: 1px solid #000;">
<td style="border-right: 1px solid #000;"></td>
                    <td style="border-right: 1px solid #000;"  colspan="2">Chief Officer /2nd Engineer Licence</td>
                    <td style="border-right: 1px solid #000;"><?= $sea_training->ProfessionalCOSchool; ?></td>
                    <td style="border-right: 1px solid #000;"><?= $sea_training->ProfessionalCOGraduatedYear; ?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                	<td style="border-right: 1px solid #000;"></td>
                    <td style="border-right: 1px solid #000;"  colspan="2">Master / chef Engineer Licence</td>
                    <td style="border-right: 1px solid #000;"><?= $sea_training->ProfessionalMasterSchool; ?></td>
                    <td style="border-right: 1px solid #000;"><?= $sea_training->ProfessionalMasterGraduatedYear; ?></td>
                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align: left;"><h3>3. LANGUAGE SKILLS</h3></td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <table style="border-collapse: collapse;">
                                <tr style="border:1px solid #000;">
                    <td  style="border-right: 1px solid #000; ">
                        English
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        Excellent
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        Good
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        Satisfactory
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        Basic
                    </td>
                </tr>
                                <tr style="border:1px solid #000;">
                                    <td  style="border-right: 1px solid #000; ">
                                        Reading
                                    </td>
                                    <td  style="border-right: 1px solid #000; text-align: center;">
                                        <?= ($language->EReading==3)?'Excellent':''; ?>
                                    </td>
                                    <td  style="border-right: 1px solid #000; text-align: center;">
                                        <?= ($language->EReading==2)?'Good':''; ?>
                                    </td>
                                    <td  style="border-right: 1px solid #000; text-align: center;">
                                        <?= ($language->EReading==1)?'Satisfactory':''; ?>
                                    </td>
                                    <td  style="border-right: 1px solid #000; text-align: center;">
                                        <?= ($language->EReading==0)?'Basic':''; ?>
                                    </td>
                                </tr>
                                <tr style="border:1px solid #000;">
                                    <td  style="border-right: 1px solid #000; ">
                                        Writing
                                    </td>
                                    <td  style="border-right: 1px solid #000; text-align: center;">
                                        <?= ($language->EWriting==3)?'Excellent':''; ?>
                                    </td>
                                    <td  style="border-right: 1px solid #000; text-align: center;">
                                        <?= ($language->EWriting==2)?'Good':''; ?>
                                    </td>
                                    <td  style="border-right: 1px solid #000; text-align: center;">
                                        <?= ($language->EWriting==1)?'Satisfactory':''; ?>
                                    </td>
                                    <td  style="border-right: 1px solid #000; text-align: center;">
                                        <?= ($language->EWriting==0)?'Basic':''; ?>
                                    </td>
                                </tr>
                <tr style="border:1px solid #000;">
                    <td  style="border-right: 1px solid #000; ">
                        Speaking
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <?= ($language->ESpeaking==3)?'Excellent':''; ?>
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <?= ($language->ESpeaking==2)?'Good':''; ?>
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <?= ($language->ESpeaking==1)?'Satisfactory':''; ?>
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <?= ($language->ESpeaking==0)?'Basic':''; ?>
                    </td>
                </tr>

                <tr style="border:1px solid #000;">
                    <td  style="border-right: 1px solid #000; ">
                        Other
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        Excellent 
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        Good
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        Satisfactory
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        Basic
                    </td>
                </tr>
                <tr style="border:1px solid #000;">
                    <td  style="border-right: 1px solid #000; ">
                        Reading
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <?= ($language->OLReading==3)?'Excellent':''; ?>
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <?= ($language->OLReading==2)?'Good':''; ?>
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <?= ($language->OLReading==1)?'Satisfactory':''; ?>
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <?= ($language->OLReading==0)?'Basic':''; ?>
                    </td>
                </tr>
                <tr style="border:1px solid #000;">
                    <td  style="border-right: 1px solid #000; ">
                        Writing
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <?= ($language->OLWriting==3)?'Excellent':''; ?>
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <?= ($language->OLWriting==2)?'Good':''; ?>
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <?= ($language->OLWriting==1)?'Satisfactory':''; ?>
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <?= ($language->OLWriting==0)?'Basic':''; ?>
                    </td>
                </tr>
                                <tr style="border:1px solid #000;">
                                    <td  style="border-right: 1px solid #000; ">
                                        Speaking
                                    </td>
                                    <td  style="border-right: 1px solid #000; text-align: center;">
                                        <?= ($language->OLSpeaking==3)?'Excellent':''; ?>
                                    </td>
                                    <td  style="border-right: 1px solid #000; text-align: center;">
                                        <?= ($language->OLSpeaking==2)?'Good':''; ?>
                                    </td>
                                    <td  style="border-right: 1px solid #000; text-align: center;">
                                        <?= ($language->OLSpeaking==1)?'Satisfactory':''; ?>
                                    </td>
                                    <td  style="border-right: 1px solid #000; text-align: center;">
                                        <?= ($language->OLSpeaking==0)?'Basic':''; ?>
                                    </td>
                                </tr>
                <tr style="border:1px solid #000;">
                    <td  style="border-right: 1px solid #000; ">
                        Computer Skills
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <?= ($language->ComputerSkills==3)?'Excellent':''; ?>
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <?= ($language->ComputerSkills==2)?'Good':''; ?>
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <?= ($language->ComputerSkills==1)?'Satisfactory':''; ?>
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <?= ($language->ComputerSkills==0)?'Basic':''; ?>
                    </td>
                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <h3>4 <br/>
                    4.1 ADDITIONAL INFROMATION</h3>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <table style="border-collapse: collapse;">
                                <tr style="border: 1px solid #000;">
                    <td colspan="6" style="border-right: 1px solid #000;font-weight: 800;">G.C.E O/L</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td colspan="6" style="border-right: 1px solid #000;font-weight: bold;">School Attended <?= $education->OLSchool; ?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; text-align: center;font-weight: bold;" colspan="2">Year</td>
                    <td style="border-right: 1px solid #000; text-align: center;font-weight: bold;" colspan="3">Subject </td>
                    <td style="border-right: 1px solid #000; text-align: center;font-weight: bold;">Grade</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><?= $education->OLYear1; ?></td>
                    <td style="border: 1px solid #000;" colspan="3"><?= $education->OLSubject1; ?></td>
                    <td style="border: 1px solid #000;"><?= $education->OLGrade1; ?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><?= $education->OLYear2; ?></td>
                    <td style="border: 1px solid #000;" colspan="3"><?= $education->OLSubject2; ?></td>
                    <td style="border: 1px solid #000;"><?= $education->OLGrade2; ?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><?= $education->OLYear3; ?></td>
                    <td style="border: 1px solid #000;" colspan="3"><?= $education->OLSubject3; ?></td>
                    <td style="border: 1px solid #000;"><?= $education->OLGrade3; ?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><?= $education->OLYear4; ?></td>
                    <td style="border: 1px solid #000;" colspan="3"><?= $education->OLSubject4; ?></td>
                    <td style="border: 1px solid #000;"><?= $education->OLGrade4; ?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><?= $education->OLYear5; ?></td>
                    <td style="border: 1px solid #000;" colspan="3"><?= $education->OLSubject5; ?></td>
                    <td style="border: 1px solid #000;"><?= $education->OLGrade5; ?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><?= $education->OLYear6; ?></td>
                    <td style="border: 1px solid #000;" colspan="3"><?= $education->OLSubject6; ?></td>
                    <td style="border: 1px solid #000;"><?= $education->OLGrade6; ?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><?= $education->OLYear7; ?></td>
                    <td style="border: 1px solid #000;" colspan="3"><?= $education->OLSubject7; ?></td>
                    <td style="border: 1px solid #000;"><?= $education->OLGrade7; ?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><?= $education->OLYear8; ?></td>
                    <td style="border: 1px solid #000;" colspan="3"><?= $education->OLSubject8; ?></td>
                    <td style="border: 1px solid #000;"><?= $education->OLGrade8; ?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><?= $education->OLYear9; ?></td>
                    <td style="border: 1px solid #000;" colspan="3"><?= $education->OLSubject9; ?></td>
                    <td style="border: 1px solid #000;"><?= $education->OLGrade9; ?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><?= $education->OLYear10; ?></td>
                    <td style="border: 1px solid #000;" colspan="3"><?= $education->OLSubject10; ?></td>
                    <td style="border: 1px solid #000;"><?= $education->OLGrade10; ?></td>
                </tr>
                <tr><td>&nbsp;</td></tr>
                <tr><td>&nbsp;</td></tr>
                <tr style="border: 1px solid #000;">
                    <td colspan="6" style="border-right: 1px solid #000;font-weight: 800;">G.C.E A/L</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td colspan="6" style="border-right: 1px solid #000;font-weight: bold;">School Attended <?= $education->ALSchool; ?></td>
                </tr>
                                <tr style="border: 1px solid #000;">
                                    <td style="border-right: 1px solid #000; text-align: center;font-weight: bold;" colspan="2">Year</td>
                                    <td style="border-right: 1px solid #000; text-align: center;font-weight: bold;" colspan="3">Subject </td>
                                    <td style="border-right: 1px solid #000; text-align: center;font-weight: bold;">Grade</td>
                                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><?= $education->ALYear1; ?></td>
                    <td style="border: 1px solid #000;" colspan="3"><?= $education->ALSubject1; ?></td>
                    <td style="border: 1px solid #000;"><?= $education->ALGrade1; ?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><?= $education->ALYear2; ?></td>
                    <td style="border: 1px solid #000;" colspan="3"><?= $education->ALSubject2; ?></td>
                    <td style="border: 1px solid #000;"><?= $education->ALGrade2; ?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><?= $education->ALYear3; ?></td>
                    <td style="border: 1px solid #000;" colspan="3"><?= $education->ALSubject3; ?></td>
                    <td style="border: 1px solid #000;"><?= $education->ALGrade3; ?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><?= $education->ALYear4; ?></td>
                    <td style="border: 1px solid #000;" colspan="3"><?= $education->ALSubject4; ?></td>
                    <td style="border: 1px solid #000;"><?= $education->ALGrade4; ?></td>
                </tr>

                            </table>
                        </td>
                    </tr>


                    <tr>
                        <td colspan="2">5. LICENCE AND CERTIFICATION INFORMATION</td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <table style="border-collapse: collapse;">
                                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" >Certificate</td>
                    <td style="border: 1px solid #000;" >Number</td>
                    <td style="border: 1px solid #000;">Issued at</td>
                    <td style="border: 1px solid #000;">Issued Date</td>
                    <td style="border: 1px solid #000; width: 200px" >Expired Date</td>
                </tr>
                                <?php foreach ($certificates_category as  $certi_category):  ?>
                                    <?php if($certificates){ ?>
                                        <?php foreach ($certificates as  $certificate):  ?>
                                            <?php  if($certificate->DocumentCategoryId==$certi_category->DocumentCategoryId){   ?>
                                                <tr style="border: 1px solid #000;">
                                                    <td style="border: 1px solid #000;" ><?= $certi_category->DocumentCategoryTitle ?> </td>
                                                    <td style="border: 1px solid #000;" ><?= $certificate->No ?></td>
                                                    <td style="border: 1px solid #000;"><?= $certificate->Place ?></td>
                                                    <td style="border: 1px solid #000;"><?= $certificate->IssueDate ?></td>
                                                    <td style="border: 1px solid #000;"><?= $certificate->ExDate ?></td>
                                                </tr>
                                            <?php } ?>
                                        <?php endforeach; ?>
                                    <?php } ?>
                                <?php endforeach; ?>
                
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <table style="border-collapse: collapse;">
                                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" >STCW Certificate</td>
                    <td style="border: 1px solid #000;" >Number</td>
                    <td style="border: 1px solid #000;">Issued at</td>
                    <td style="border: 1px solid #000;">Issued Date</td>
                    <td style="border: 1px solid #000;">Expired Date</td>
                </tr>
                                <?php foreach ($stcw_category as  $stcw_cate):  ?>
                                <?php if($certificates_stcw){ ?>
                                <?php foreach ($certificates_stcw as  $certificate_stcw):  ?>
                                <?php if($certificate_stcw->DocumentCategoryId==$stcw_cate->DocumentCategoryId){  ?>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" ><?= $stcw_cate->DocumentCategoryTitle ?> </td>
                    <td style="border: 1px solid #000;" ><?= $certificate_stcw->No ?></td>
                    <td style="border: 1px solid #000;"><?= $certificate_stcw->Place ?></td>
                    <td style="border: 1px solid #000;"><?= $certificate_stcw->IssueDate ?></td>
                    <td style="border: 1px solid #000;"><?= $certificate_stcw->ExDate ?></td>
                </tr>
                                            <?php } ?>
                                        <?php endforeach; ?>
                                    <?php }?>
                                <?php endforeach; ?>
                            </table>
                        </td>
                    </tr>
                     <tr>
                        <td colspan="2">
                            <table style="border-collapse: collapse;">
                                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" >Other Certificate</td>
                    <td style="border: 1px solid #000;" >Number</td>
                    <td style="border: 1px solid #000;">Issued at</td>
                    <td style="border: 1px solid #000;">Issued Date</td>
                    <td style="border: 1px solid #000;">Expired Date</td>
                </tr>
                                <?php foreach ($other_category as  $other_cate):  ?>
                                <?php if($certificates_other){?>
                                <?php foreach ($certificates_other as  $certificate_other):  ?>
                                <?php if($certificate_other->DocumentCategoryId==$other_cate->DocumentCategoryId){  ?>
                                                <tr style="border: 1px solid #000;">
                                                    <td style="border: 1px solid #000;" ><?= $other_cate->DocumentCategoryTitle ?> </td>
                                                    <td style="border: 1px solid #000;" ><?= $certificate_other->No ?></td>
                                                    <td style="border: 1px solid #000;"><?= $certificate_other->Place ?></td>
                                                    <td style="border: 1px solid #000;"><?= $certificate_other->IssueDate ?></td>
                                                    <td style="border: 1px solid #000;"><?= $certificate_other->ExDate ?></td>
                                                </tr>
                                            <?php } ?>
                                        <?php endforeach; ?>
                                    <?php }?>
                                <?php endforeach; ?>
                    <tr><td>&nbsp;</td></tr>
                <tr><td>&nbsp;</td></tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2">
                            <h3>7. SEA EXPERINCE   </h3>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <table style="border-collapse: collapse;">
                                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2">Vessel Name</td>
                    <td style="border: 1px solid #000;">Company</td>
                    <td style="border: 1px solid #000;">Rank</td>
                    <td style="border: 1px solid #000;">Sign on Date</td>
                    <td style="border: 1px solid #000;">Sign off Date</td>
                    <td style="border: 1px solid #000;width: 230px;">Reason of Sign off</td>
                </tr>
                                <?php  foreach ($ship_exs as $ksex => $ship_ex): ?>
                                <?php  if($ship_ex->Name!=null){ ?>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><?= $ship_ex->Name ?></td>
                    <td style="border: 1px solid #000;"><?= $ship_ex->Company ?></td>
                    <td style="border: 1px solid #000;"><?= $ship_ex->Rank ?></td>
                    <td style="border: 1px solid #000;"><?= $ship_ex->DateOn ?></td>
                    <td style="border: 1px solid #000;"><?= $ship_ex->DateOff ?></td>
                    <td style="border: 1px solid #000;"><?= $ship_ex->SingOff ?></td>
                </tr>
                                <?php  } ?>
                                <?php endforeach; ?>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <h3>8. TOTAL TIME FOR EACH RANK</h3>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <table style="border-collapse: collapse;">
                                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" >Rank</td>
                    <td style="border: 1px solid #000;">Total Time<br/>(Months)</td>

                </tr>
                                <?php foreach ($rank_categories as  $rank):  ?>
                                <?php if($rank_ex_months){ ?>
                                <?php  foreach ($rank_ex_months as  $rank_ex_month): ?>
                                <?php if($rank_ex_month->RankId==$rank->RankId){  ?>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" ><?= $rank->RankTitle ?></td>

                    <td style="border: 1px solid #000;"><?=$rank_ex_month->Month ?></td>

                </tr>
                                        <?php } ?>
                                    <?php endforeach; ?>
                                <?php } ?>
                                <?php endforeach; ?>

                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <h3>9. SAILING EXPERINCE </h3>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <table style="border-collapse: collapse;">
                                <tr><td colspan="6" style="font-weight: bold;">&nbsp;&nbsp;9.1. Past Rank Experince on each type of vessel(in month)</td></tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" >container</td>
                    <td style="border: 1px solid #000;text-align: left;">Bulk</td>
                    <td style="border: 1px solid #000;">Multi-Purpose</td>
                    <td style="border: 1px solid #000;">Tanker</td>
                    <td style="border: 1px solid #000;">Others</td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" ><?= $ship_ex->Container ?></td>
                    <td style="border: 1px solid #000;"><?= $ship_ex->Bulk ?></td>
                    <td style="border: 1px solid #000;"><?= $ship_ex->MultiPurpose ?></td>
                    <td style="border: 1px solid #000;"><?= $ship_ex->Tanker ?></td>
                    <td style="border: 1px solid #000;"><?= $ship_ex->Other ?></td>
                    
                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr><td colspan="2">
                    &nbsp;&nbsp;9.2. Deck Officers only</td></tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" >Cargo Carried</td>
                    
                    <td style="border: 1px solid #000;" ><?= $ship_ex->Cargo ?></td>
                    
                    
                </tr>
                 <tr>
                    <td colspan="2">
                        <h3>8.3. Engineers Only</h3>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <table style="border-collapse: collapse;">
                            <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" >Generators</td>
                    <td style="border: 1px solid #000;" colspan="2"><?= $ship_ex->Generators ?></td>
                </tr>
                    <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" >Purifiers and Bolirs</td>
                    <td style="border: 1px solid #000;" ><?= $ship_ex->Boilers ?></td>
                </tr>
                    <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" >Type of Cranes / No. of Reefer Containers</td>
                    <td style="border: 1px solid #000;" ><?= $ship_ex->Reefer ?></td>
                </tr>
                            
                        </table>
                    </td>
                </tr>

                 <tr>
                    <td colspan="2">
                        <h3>10. MEDICAL HISTORY </h3>
                    </td>
                </tr>
                 <tr>
                    <td colspan="2">
                        <table style="border-collapse: collapse;">
                            <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;"> Last Medical was done on</td>
                    <td style="border: 1px solid #000;" colspan="2"><?=$medical->LastMedical;?></td>
                    <td style="border: 1px solid #000;" > Last Medical expies on</td>
                    <td style="border: 1px solid #000;" colspan="2"><?=$medical->LastMedicalExpires;?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" > Result of Last Medical</td>
                    <td style="border: 1px solid #000;" colspan="2"><?=$medical->LastMedicalResult;?></td>
                    <td style="border: 1px solid #000;" >Eye Sight</td>
                    <td style="border: 1px solid #000;" colspan="2"><?=$medical->EyeSight;?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="6"> 
                        Any Physical Disability/ Nervous Trouble / Adverse Medical Conditions? If yes, please furnish details.<br/>
                        <?=$medical->AnyPhysical;?>
                    </td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="6"> 
                        Has the application has ever signed of  from the vessel on medical grounds. If yes, please furnish details..<br/>

                    </td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="font-weight: bolder; border-right: 1px solid #000;">Name of Vessel</td>
                    <td style="font-weight: bolder; border-right: 1px solid #000;">Date Signed off</td>
                    <td style="font-weight: bolder;border-right: 1px solid #000;" colspan="3">Reason / Bref Description of Illness / Injury/ Accident</td>
                </tr>
                <tr>
                    <td style="border-right: 1px solid #000;"><?=$medical->Vessel1;?></td>
                    <td style="border-right: 1px solid #000;"><?=$medical->SignedOff1;?></td>
                    <td style="border-right: 1px solid #000;" colspan="3"><?=$medical->Accident1;?></td>
                </tr>
                            <tr>
                    <td style="border-right: 1px solid #000;"><?=$medical->Vessel2;?></td>
                    <td style="border-right: 1px solid #000;"><?=$medical->SignedOff2;?></td>
                    <td style="border-right: 1px solid #000;" colspan="3"><?=$medical->Accident2;?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="6"> 
                        Have you vist the doctors in last 12 months for any surgery / Illness, If yes, Please finish details<br/>

                    </td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000;">Date of Illness/ Surgery</td>
                    <td style="border-right: 1px solid #000;" colspan="5">Details of Illness and Treatment  received</td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000;"><?=$medical->Surgery1Date;?></td>
                    <td style="border-right: 1px solid #000;" colspan="5"><?=$medical->Surgery1Details;?></td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000;"><?=$medical->Surgery2Date;?></td>
                    <td style="border-right: 1px solid #000;" colspan="5"><?=$medical->Surgery2Details;?></td>

                </tr>
                        </table>
                    </td>
                </tr>
                <tr >
                    
                    <td style="border-right: 1px solid #000;font-weight: bold;" colspan="2">11.2 VALID VISAS</td>
                    
                </tr>
                <tr >
                    <td colspan="2">
                        <table style="border-collapse: collapse;">
                            <tr style="border: 1px solid #000; text-align: center;">
                    <td style="border-right: 1px solid #000;">Visa Type</td>
                    <td style="border-right: 1px solid #000;" >Issue Date</td>
                    <td style="border-right: 1px solid #000;" >Expiry Date</td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000;">Schengen Countries*</td>
                    <td style="border-right: 1px solid #000;" ><?= $visa->SchengenIssued ?></td>
                    <td style="border-right: 1px solid #000;" ><?= $visa->SchengenExpire ?></td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000;">Australia</td>
                    <td style="border-right: 1px solid #000;" ><?= $visa->AustraliaIssued ?></td>
                    <td style="border-right: 1px solid #000;" ><?= $visa->AustraliaExpire ?></td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000;">United Kingdom</td>
                    <td style="border-right: 1px solid #000;" ><?= $visa->UKIssued ?></td>
                    <td style="border-right: 1px solid #000;" ><?= $visa->UKExpire ?></td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000;">USA</td>
                    <td style="border-right: 1px solid #000;" ><?= $visa->USAIssued ?></td>
                    <td style="border-right: 1px solid #000;" ><?= $visa->USAExpire ?></td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000;">Japan</td>
                    <td style="border-right: 1px solid #000;" ><?= $visa->JapanIssued ?></td>
                    <td style="border-right: 1px solid #000;" ><?= $visa->JapanExpire ?></td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000;font-weight: normal;font-size: 12px" colspan="6"><b>*Schengen countires</b><br/>
                        (France/Protugal/Spain/Germany/Australia/Latvia/Italy/Greece/Malta/Netherlan/Belgium/Swedan/Luxembourg/Norway/Denmark/Iceland/Finland/Switzerlan/Poland)
                    </td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000;font-weight: bold;" colspan="6">11.3 If you ever been to any of the above countries please fill the below table.</td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;">Country</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;">When</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="4">Reason</td>
                </tr>
                            <?php foreach ($visa_others as  $visa_other){  ?>
                            <?php if($visa_other->Country!=null){  ?>
                                <tr style="border: 1px solid #000;">
                                    <td style="border-right: 1px solid #000; font-weight: bold;"><?= $visa_other->Country ?></td>
                                    <td style="border-right: 1px solid #000; font-weight: bold;"><?= $visa_other->When ?></td>
                                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="4"><?= $visa_other->Reason ?></td>
                                </tr>
                                <?php } ?>
                            <?php }?>

                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000;font-weight: bold;" colspan="6">11.4 Have you been to any of other country apart from the above countries as tourist / Student etc., (not on a vessel)

                    </td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;">Country</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;">When</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="4">Reason</td>
                </tr>

                            <?php foreach ($visa_tours as  $visa_tour){  ?>
                                <?php if($visa_tour->Country!=null){  ?>
                                    <tr style="border: 1px solid #000;">
                                        <td style="border-right: 1px solid #000; font-weight: bold;"><?= $visa_tour->Country ?></td>
                                        <td style="border-right: 1px solid #000; font-weight: bold;"><?= $visa_tour->When ?></td>
                                        <td style="border-right: 1px solid #000; font-weight: bold;" colspan="4"><?= $visa_tour->Reason ?></td>
                                    </tr>
                                <?php } ?>
                            <?php }?>

                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000;font-weight: bold;" colspan="6">11.5. Have you ever been refues a visa for any country? &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

                    </td>
                    
                </tr>
                            <?php foreach ($visa_refuses as  $visa_refuse){  ?>
                                <?php if($visa_refuse->Country!=null){  ?>
                                    <tr style="border: 1px solid #000;">
                                        <td style="border-right: 1px solid #000; font-weight: bold;"><?= $visa_refuse->Country ?></td>
                                        <td style="border-right: 1px solid #000; font-weight: bold;"><?= $visa_refuse->When ?></td>
                                        <td style="border-right: 1px solid #000; font-weight: bold;" colspan="4"><?= $visa_refuse->Reason ?></td>
                                    </tr>
                                <?php } ?>
                            <?php }?>

                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000;font-weight: bold;" colspan="6">11.5. Have you been deported from another country? &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

                    </td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;">Country</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;">When</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="4">Reason</td>
                </tr>
                            <?php foreach ($visa_deports as  $visa_deport){  ?>
                                <?php if($visa_deport->Country!=null){  ?>
                                    <tr style="border: 1px solid #000;">
                                        <td style="border-right: 1px solid #000; font-weight: bold;"><?= $visa_deport->Country ?></td>
                                        <td style="border-right: 1px solid #000; font-weight: bold;"><?= $visa_deport->When ?></td>
                                        <td style="border-right: 1px solid #000; font-weight: bold;" colspan="4"><?= $visa_deport->Reason ?></td>
                                    </tr>
                                <?php } ?>
                            <?php }?>
                        </table>
                    </td>
                </tr>
                <tr >
                    
                    <td style=" font-weight: bold;" colspan="2">12.FAMILY INFORMATION</td>
                </tr>
                 <tr >
                    
                    <td style="" colspan="2">
                        <table style="border-collapse: collapse;">
                            <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2">Father's Name<br/><?= $family_data->FatherName; ?></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2">Date of Birth<br/><?= $family_data->FatherBirth; ?></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2">Profession<br/><?= $family_data->FatherProfession; ?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="3">Local Contact Details<br/><?= $family_data->FatherLocal; ?></td>
                    
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="3">Forign Contact Details<br/><?= $family_data->FatherForeign; ?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2">Mother's Name<br/><?= $family_data->MotherName; ?></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2">Date of Birth<br/><?= $family_data->MotherBirth; ?></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2">Profession<br/><?= $family_data->MotherProfession; ?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="3">Local Contact Details<br/><?= $family_data->MotherLocal; ?></td>
                    
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="3">Forign Contact Details<br/><?= $family_data->MotherForeign; ?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2">Wife's/ Husband Name<br/><?= $family_data->HusbandsName; ?></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2">Date of Birth<br/><?= $family_data->HusbandsBirth; ?></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2">Profession<br/><?= $family_data->HusbandsProfession; ?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="3">Local Contact Details<br/><?= $family_data->HusbandsLocal; ?></td>
                    
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="3">Forign Contact Details<br/><?= $family_data->HusbandsForeign; ?></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="6"></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" >No of Children</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="4">Name</td>
                    
                    <td style="border-right: 1px solid #000; font-weight: bold;" >Date of Birth<br/></td>
                </tr>
                            <?php foreach ($data_childs as $c=>  $data_child):  ?>
                            <?php if($data_child->Name!=null){  ?>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" >Child </td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="4"><?= $data_child->Name ?></td>
                    
                    <td style="border-right: 1px solid #000; font-weight: bold;" ><?= $data_child->Birth ?></td>
                </tr>
                                <?php } ?>
                            <?php endforeach; ?>

                            <tr style="border: 1px solid #000;">
                                <td style="border-right: 1px solid #000; font-weight: bold;" >Siblings</td>
                                <td style="border-right: 1px solid #000; font-weight: bold;" >Name</td>
                                <td style="border-right: 1px solid #000; font-weight: bold;" >Local Contact Details</td>
                                <td style="border-right: 1px solid #000; font-weight: bold;" >Profession</td>
                            </tr>
                            <?php foreach ($data_brothers as  $data_brother):  ?>
                            <?php if($data_brother->Name!=null){  ?>
                                <tr style="border: 1px solid #000;">
                                    <td style="border-right: 1px solid #000; font-weight: bold;" >Siblings</td>
                                    <td style="border-right: 1px solid #000; font-weight: bold;" ><?= $data_brother->Name ?></td>
                                    <td style="border-right: 1px solid #000; font-weight: bold;" ><?= $data_brother->Contact ?></td>
                                    <td style="border-right: 1px solid #000; font-weight: bold;" ><?= $data_brother->Profession ?></td>
                                </tr>
                                <?php } ?>
                            <?php endforeach; ?>


                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" >Relationship</td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;"></td>
                    
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2">Name</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" >Local Contact Details</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" >Profession</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" rowspan="2">Relatives</td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;">1</td>
                    
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2"><?=$data_relatives->NameRel1?></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ><?=$data_relatives->ContactRel1?></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ><?=$data_relatives->ProfessionRel1?></td>

                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;">2</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2"><?=$data_relatives->NameRel2?></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ><?=$data_relatives->ContactRel2?></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ><?=$data_relatives->ProfessionRel2?></td>
                    
                </tr>
                
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" rowspan="2">Friends</td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;">1</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2"><?=$data_relatives->NameFri1?></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ><?=$data_relatives->ContactFri1?></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ><?=$data_relatives->ProfessionFri1?></td>

                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;">2</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2"><?=$data_relatives->NameFri2?></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ><?=$data_relatives->ContactFri2?></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ><?=$data_relatives->ProfessionFri2?></td>
                    
                </tr>
                

 <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="6" rowspan="1">
                        12.1  Do you have any family member/s in shipping trade?<br/>

                    </td>
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" >
                        Name
                    </td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="2">
                        Relationship
                    </td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="3">
                        Information
                    </td>
                </tr>
                            <?php foreach ($data_shipping_trades as  $data_shipping_trade):  ?>
                            <?php if($data_shipping_trade->Name!=null){  ?>
                            <tr style="border: 1px solid #000;">

                                <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" >
                                    <?= $data_shipping_trade->Name; ?>
                                </td>
                                <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="2">
                                    <?= $data_shipping_trade->Relationship; ?>
                                </td>
                                <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="3">
                                    <?= $data_shipping_trade->Information; ?>
                                </td>
                            </tr>
                                <?php } ?>
                            <?php endforeach; ?>


                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="6" rowspan="1">
                        12.2  Do you have any family member/s or friends Abroad?<br/>

                    </td>
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="2">
                        Name
                    </td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" >
                        Relationship
                    </td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="2">
                        Contact
                    </td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" >
                        Country
                    </td>
                </tr>
                            <?php foreach ($data_abroads as  $data_abroad):  ?>
                                <?php if($data_abroad->Name!=null){  ?>
                                    <tr style="border: 1px solid #000;">

                                        <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" >
                                            <?= $data_abroad->Name; ?>
                                        </td>
                                        <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="2">
                                            <?= $data_abroad->Relationship; ?>
                                        </td>
                                        <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="3">
                                            <?= $data_abroad->Information; ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                            <?php endforeach; ?>
                        </table>
                
                    </td>
                </tr>
                <tr >
                    
                    <td style="font-weight: bold; width: 20px;" colspan="6" >
                        13.ADDDITIONAL QUESTIONES<br/>
                        Are you willing to sail on one rank lower?<label>Yes <input type="checkbox" name=""></label>
                        <label>No <input type="checkbox" name=""></label>
                    </td>
                </tr>
                <tr>
                    <td  colspan="2" >
                        <table style="border-collapse: collapse;">
                            <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 160px;" colspan="3">
                        Reason for leaving your previous employment?
                    </td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 160px;" colspan="3"></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 160px;" colspan="3">
                        If you have not sailed in the last six months prioe application, please advise WHY?
                    </td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 160px;" colspan="3"></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 160px;" colspan="3">
                        have you ever been convicted for any offence?
                    </td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 160px;" colspan="3"></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 160px;" colspan="3">
                        Have any CoC's or Licence issued to you ever been invalided, revoked or suspended?
                    </td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 160px;" colspan="3"></td>
                </tr>
                        </table>
                    </td>
                </tr>
                <tr >
                <td colspan="2">
                	<table style="border-collapse: collapse;">
                    <tr>
                    <td style=" font-weight: bold; width: 20px;border: 1px solid #000;" colspan="6" >
                        14.REFERENCES<br/>
                        Have you ever prevously applied to this company for employment? If yes, please furnish details.<br/>
                        <label>Yes <input type="checkbox" name=""></label>
                        <label>No <input type="checkbox" name=""></label>
                    </td>
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="6" >
                        
                        Do you know any of our employees or associates whom we may approch for refference?, If yes, please furnish details.
                        <label>Yes <input type="checkbox" name=""></label>
                        <label>No <input type="checkbox" name=""></label>
                    </td>
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="6" >
                        May we approach your past or present employer for a reference?<br/>
                        <label>Yes <input type="checkbox" name=""></label>
                        <label>No <input type="checkbox" name=""></label>
                    </td>
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bolder; width: 20px;" colspan="6" >
                        Please furnish details of your current/immediate past employer below
                    </td>
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="2" >
                    Name of company
                    </td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="2" >
                1
                    </td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="2">2
                    </td>
                </tr>
                    <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="2" >
                Name of person to contact
                    </td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="2">
                
                    </td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="2">
                    </td>
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="2"  >
                Address
                    </td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="2">
                
                    </td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="2">
                    </td>
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="2">
                Phone
                    </td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="2">
                
                    </td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="2">
                    </td>
                </tr>
                <tr>
                    <td colspan="6">
                        15. DECLARATION TO BE SIGNED BY THE APPLICANT<br/>
                        I hereby certify that the information contained in this form is correct and I understand that the company may terminate my service at any time if any of the above information is found to be false.<br/>
                        I understand that a medical examination is condition precedent to selection for appoinment and I express my willingness to be so examined(if required) and to furnish the company Doctor with full details of my previous medical history.
                        I here by certify that all Certificates & Documents(passport, CoC, Medical, Yellow fiver etc.) submitted by me now and in the future are Authentic & have been checked by me to ensure that my name, date of birth etc. are correct. Any cost (fines, Penalties, Repatriation etc.) arising out of any inaccurancy, inauthenticity of the above Certificates/ Documents will be borne by me.
                    </td>
                </tr>
                <tr>
                    <td colspan="3">
                        Date : ............................
                    </td>
                    <td colspan="3">
                        Signature of Applicant: ....................
                    </td>
                </tr>

            <tr>
                    <td colspan="6">
                        16. FOR OFFICIAL USE ONLY
                    </td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td colspan="6" style="border-right: 1px solid #000;">Remarks</td>

                </tr>
                <tr style="border: 1px solid #000;">
                    <td colspan="6" style="border-right: 1px solid #000;">&nbsp;</td>

                </tr>
                <tr style="border: 1px solid #000;">
                    <td colspan="6" style="border-right: 1px solid #000;">&nbsp;</td>

                </tr>
                <tr style="border: 1px solid #000;">
                    <td colspan="6" style="border-right: 1px solid #000;">&nbsp;</td>

                </tr>
                <tr style="border: 1px solid #000;">
                    <td colspan="2" style="border-right: 1px solid #000;">Received Date</td>
                    <td colspan="" style="border-right: 1px solid #000;">Checked Date</td>
                    <td colspan="" style="border-right: 1px solid #000;">Received Date</td>
                    <td colspan="" style="border-right: 1px solid #000;">Interview Date</td>
                    <td colspan="" style="border-right: 1px solid #000;">Interview By</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td colspan="2" style="border-right: 1px solid #000;">&nbsp;</td>
                    <td colspan="" style="border-right: 1px solid #000;">&nbsp;</td>
                    <td colspan="" style="border-right: 1px solid #000;">&nbsp;</td>
                    <td colspan="" style="border-right: 1px solid #000;">&nbsp;</td>
                    <td colspan="" style="border-right: 1px solid #000;">&nbsp;</td>
                </tr>

            </table>
                </td>
                </tr>

                    
                


    </table>



  
</div>
</body>
</html>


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
                            Centrum Marine
                        </td>

                       
                    </tr>
                    <tr>
            <td style="font-size: 11px;
    letter-spacing: 2px;text-align: left;padding: 0; " colspan="6">Consultancy</td>
        </tr>
        <!-- <tr>
        <td colspan="6" style="text-align: center;">MERCANTILE<br>
                MARINE MANAGEMENT LTD.<br>
                APPLICATION FORM
            </td>
            <td  style="border: 1px solid #000; width: 120px; height: 160px;" rowspan="4">
                
            </td>
        </tr> -->
        <tr style="border: 1px solid #000;background: #ccc;" >
                        <td style="padding: 10px 0;" colspan="5">&nbsp;&nbsp;&nbsp;Rank Applied</td>
                        
                    </tr>
                     <tr style="border: 1px solid #000;background: #ccc;" >
                        <td style="padding: 10px 0;" colspan="5">&nbsp;&nbsp;&nbsp;Rank Employed</td>
                        
                    </tr>
                    <tr style="border: 1px solid #000;background: #ccc;" >
                        <td style="padding: 10px 0; text-align: left; border-right: 1px solid #000;" colspan="3">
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
                        <td colspan="2" style="border-right: 1px solid;"></td>
                        
                    </tr>
                    <tr style="border: 1px solid #000; padding: 16px 0;background: #ccc;" >
                        <td style="padding: 10px 0;border-right: 1px solid;" >&nbsp;&nbsp;&nbsp;First Name</td>
                        <td colspan="2" style="border-right: 1px solid;"></td>
                    </tr>
                    <tr style="border: 1px solid #000; padding: 16px 0;background: #ccc;" >
                        <td style="padding: 10px 0;border-right: 1px solid;" >&nbsp;&nbsp;&nbsp;Middle Name</td>
                        <td colspan="2" style="border-right: 1px solid;"></td>
                    </tr>
                    <tr>
                       <td colspan="4">
                            <table style="border-collapse: collapse;">
                                <tr style="border: 1px solid #000;width: 200px;">
                    <td style="border-right: 1px solid #000;width: 200px;padding: 12px 0;" colspan="">NIC No</td>
                    <td style="border-right: 1px solid #000;width: 200px; padding: 12px 0;" colspan="2">Date of Birth</td>
                    <td style="border-right: 1px solid #000;width: 200px; " colspan="4" rowspan="2">Place of Birth<br>
                        City&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        Provice&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        Country
                    </td>
                </tr>
                <tr style="border: 1px solid #000;width: 200px;">
                    <td style="border-right: 1px solid #000;width: 200px; text-align: left;" colspan="">Nationality</td>
                    <td style="border-right: 1px solid #000;width: 200px;text-align: left;" colspan="2">Gender<br>
                        <label><input type="checkbox" >Male</label>
                        <label><input type="checkbox" >Female</label>
                    </td>
                </tr style="border: 1px solid #000;width: 200px;">
                <tr>
                    <td style="border-right: 1px solid #000;width: 200px;border:1px solid;" colspan="" class="p-tb-10">&nbsp;Race</td>
                    <td style="border-right: 1px solid #000;width: 200px;border:1px solid; text-align: left;">&nbsp;Religion</td>
                    <td style="border-right: 1px solid #000;width: 200px;border:1px solid;">&nbsp;Eye Color</td>
                    <td style="border-right: 1px solid #000;width: 200px;border:1px solid;">&nbsp;Weight</td>
                    <td style="border-right: 1px solid #000;width: 200px;border:1px solid;" colspan="2" >&nbsp;Overall Size</td>

                </tr>
                <tr>
                    <td style="border: 1px solid #000;width: 200px;" colspan="2">Marital Status
                        <br>
                        <label><input type="checkbox" >Married</label>
                        <label><input type="checkbox" >Un Married</label>
                    </td>
                    </td>
                    <td style="border-right: 1px solid #000;width: 200px;text-align: left;">Preferref Air Port</td>
                    <td style="border-right: 1px solid #000;width: 200px; border:1px solid;">Blood Group</td>
                    <td style="border-right: 1px solid #000;width: 200px; border:1px solid;">Height</td>
                    <td style="border-right: 1px solid #000;width: 200px; border:1px solid;" >Safety Shoe Size</td>
                    
                </tr>
                <tr style="border: 1px solid #000;width: 200px;">
                    <td colspan="3" style="border-right: 1px solid #000;">Contact Address</td>
                    <td colspan="3" style="border-right: 1px solid #000; text-align: left;">Permanent Address</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td colspan="2" >Street</td>
                    <td style="border-right: 1px solid #000;" ></td>
                    <td colspan="2">Street</td>
                    <td style="border-right: 1px solid #000;" colspan="" ></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td colspan="2" >City</td>
                    <td style="border-right: 1px solid #000;" ></td>
                    <td colspan="2">City</td>
                    <td style="border-right: 1px solid #000;" ></td>
                </tr>
                 <tr style="border: 1px solid #000;">
                    
                    <td colspan="2" >Country</td>
                    <td style="border-right: 1px solid #000;" ></td>
                    <td colspan="2">Country</td>
                    <td style="border-right: 1px solid #000;"  ></td>
                </tr>
                 <tr style="border: 1px solid #000;">
                    
                    <td colspan="2" >Zip</td>
                    <td style="border-right: 1px solid #000;" ></td>
                    <td colspan="2">Zip</td>
                    <td style="border-right: 1px solid #000;" ></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td colspan="2" >Telephone</td>
                    <td style="border-right: 1px solid #000;" ></td>
                    <td colspan="2">Telephone</td>
                    <td style="border-right: 1px solid #000;" ></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td colspan="3" >Email</td>
                    <td style="border-right: 1px solid #000;" ></td>
                    <td colspan="3">Email</td>
                    <td style="border-right: 1px solid #000;" colspan="2" ></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td colspan="3" >Skype</td>
                    <td style="border-right: 1px solid #000;" ></td>
                    <td colspan="3">Skype</td>
                    <td style="border-right: 1px solid #000;" colspan="2" ></td>
                </tr>

                
               
                <tr style="border:1px solid #000;">
                    <td colspan="7" style="border-right: 1px solid #000;">
                        Full Name of Next of Kin
                    </td>
                </tr>
                <tr style="border:1px solid #000;">
                    <td colspan="2" style="border-right: 1px solid #000;">
                        Relationship
                    </td>
                    <td colspan="2" style="border-right: 1px solid #000;text-align: left">
                        Telephone
                    </td>
                    <td colspan="" style="border-right: 1px solid #000;text-align: left">
                        Mobile
                    </td>
                    <td colspan="2" style="border-right: 1px solid #000;text-align: left">
                        Email
                    </td>
                </tr>
                <tr style="border:1px solid #000;">
                    <td colspan="7" style="border-right: 1px solid #000;">
                        Address of Next of Kin
                    </td>
                </tr>
                <tr style="border:1px solid #000;">
                    <td colspan="3" style="border-right: 1px solid #000;">
                        Passport no
                    </td>
                    <td colspan="1" style="border-right: 1px solid #000;text-align: left">
                        Issued at
                    </td>
                    <td colspan="1" style="border-right: 1px solid #000;">
                        Issue Date
                    </td>
                    <td colspan="2" style="border-right: 1px solid #000;">
                        Expiry Date
                    </td>
                </tr>
                <tr style="border:1px solid #000;">
                    <td colspan="3" style="border-right: 1px solid #000;">
                        Seaman Book no
                    </td>
                    <td colspan="1" style="border-right: 1px solid #000;text-align: left">
                        Issued at
                    </td>
                    <td colspan="1" style="border-right: 1px solid #000;">
                        Issue Date
                    </td>
                    <td colspan="2" style="border-right: 1px solid #000;">
                        Expiry Date
                    </td>
                </tr>
                <tr style="border:1px solid #000;">
                    <td colspan="4" style="border-right: 1px solid #000;">
                        Cart./Licence<sup>(type)</sup>
                    </td>
                    <td colspan="3" style="border-right: 1px solid #000;">
                        Cart./Licence No
                    </td>
                    
                </tr>
                <tr style="border:1px solid #000;">
                    <td colspan="3" style="border-right: 1px solid #000;">
                        Issued Country
                    </td>
                    <td colspan="1" style="border-right: 1px solid #000;">
                        Issued at
                    </td>
                    <td colspan="1" style="border-right: 1px solid #000;">
                        Issue Date
                    </td>
                    <td colspan="2" style="border-right: 1px solid #000;">
                        Expiry Date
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
                    <td colspan="3" style="border-right: 1px solid #000;">Name of Institute</td>
                    <td style="border-right: 1px solid #000;text-align: left;">From</td>
                    <td style="border-right: 1px solid #000;">To</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td colspan="3" style="border-right: 1px solid #000;">Certification No</td>
                    <td colspan="2" style="border-right: 1px solid #000;text-align: left;">Issued Date</td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td colspan="2" style="border-right: 1px solid #000;">Professional Education</td>
                    <td style="border-right: 1px solid #000;"></td>
                    <td style="border-right: 1px solid #000;">Name of School</td>
                    <td style="border-right: 1px solid #000;">Graduated in(year)</td>
                </tr>
                
                <tr style="border: 1px solid #000;">
                    <td colspan="2" style="border-right: 1px solid #000;"></td>
                    <td style="border-right: 1px solid #000;">Junior Officer Licence</td>
                    <td style="border-right: 1px solid #000;"></td>
                    <td style="border-right: 1px solid #000;"></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td colspan="2" style="border-right: 1px solid #000;"></td>
                    <td style="border-right: 1px solid #000;">Chief Officer /2nd Engineer Licence</td>
                    <td style="border-right: 1px solid #000;"></td>
                    <td style="border-right: 1px solid #000;"></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td colspan="2" style="border-right: 1px solid #000;"></td>
                    <td style="border-right: 1px solid #000;">Master / chef Engineer Licence</td>
                    <td style="border-right: 1px solid #000;"></td>
                    <td style="border-right: 1px solid #000;"></td>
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
                        Speaking
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <input type="checkbox" >
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <input type="checkbox" >
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <input type="checkbox" >
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <input type="checkbox" >
                    </td>
                </tr>
                <tr style="border:1px solid #000;">
                    <td  style="border-right: 1px solid #000; ">
                        Writing
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <input type="checkbox" >
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <input type="checkbox" >
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <input type="checkbox" >
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <input type="checkbox" >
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
                        Speaking
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <input type="checkbox" >
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <input type="checkbox" >
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <input type="checkbox" >
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <input type="checkbox" >
                    </td>
                </tr>
                <tr style="border:1px solid #000;">
                    <td  style="border-right: 1px solid #000; ">
                        Writing
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <input type="checkbox" >
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <input type="checkbox" >
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <input type="checkbox" >
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <input type="checkbox" >
                    </td>
                </tr>
                <tr style="border:1px solid #000;">
                    <td  style="border-right: 1px solid #000; ">
                        Computer Skills
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <input type="checkbox" >
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <input type="checkbox" >
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <input type="checkbox" >
                    </td>
                    <td  style="border-right: 1px solid #000; text-align: center;">
                        <input type="checkbox" >
                    </td>
                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <h3>4 <br>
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
                    <td colspan="6" style="border-right: 1px solid #000;font-weight: bold;">School Attended</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; text-align: center;font-weight: bold;" colspan="2">Year</td>
                    <td style="border-right: 1px solid #000; text-align: center;font-weight: bold;" colspan="3">Subejct </td>
                    <td style="border-right: 1px solid #000; text-align: center;font-weight: bold;">Grade</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><br></td>
                    <td style="border: 1px solid #000;" colspan="3"><br></td>
                    <td style="border: 1px solid #000;"><br></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><br></td>
                    <td style="border: 1px solid #000;" colspan="3"><br></td>
                    <td style="border: 1px solid #000;"><br></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><br></td>
                    <td style="border: 1px solid #000;" colspan="3"><br></td>
                    <td style="border: 1px solid #000;"><br></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><br></td>
                    <td style="border: 1px solid #000;" colspan="3"><br></td>
                    <td style="border: 1px solid #000;"><br></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><br></td>
                    <td style="border: 1px solid #000;" colspan="3"><br></td>
                    <td style="border: 1px solid #000;"><br></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><br></td>
                    <td style="border: 1px solid #000;" colspan="3"><br></td>
                    <td style="border: 1px solid #000;"><br></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><br></td>
                    <td style="border: 1px solid #000;" colspan="3"><br></td>
                    <td style="border: 1px solid #000;"><br></td>
                </tr>
                <tr><td>&nbsp;</td></tr>
                <tr><td>&nbsp;</td></tr>
                <tr style="border: 1px solid #000;">
                    <td colspan="6" style="border-right: 1px solid #000;font-weight: 800;">G.C.E A/L</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td colspan="6" style="border-right: 1px solid #000;font-weight: bold;">School Attended</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; text-align: center;font-weight: bold;" colspan="2">Year</td>
                    <td style="border-right: 1px solid #000; text-align: center;font-weight: bold;" colspan="3">Subejct </td>
                    <td style="border-right: 1px solid #000; text-align: center;font-weight: bold;">Grade</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><br></td>
                    <td style="border: 1px solid #000;" colspan="3"><br></td>
                    <td style="border: 1px solid #000;"><br></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><br></td>
                    <td style="border: 1px solid #000;" colspan="3"><br></td>
                    <td style="border: 1px solid #000;"><br></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><br></td>
                    <td style="border: 1px solid #000;" colspan="3"><br></td>
                    <td style="border: 1px solid #000;"><br></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2"><br></td>
                    <td style="border: 1px solid #000;" colspan="3"><br></td>
                    <td style="border: 1px solid #000;"><br></td>
                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2"><h3>4.2 OTHER EDUCATIONAL QUALIFICATION</h3></td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <table style="border-collapse: collapse;">
                                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2">Name of the Institute</td>
                    <td style="border: 1px solid #000;" colspan="2">Qualification</td>
                    <td style="border: 1px solid #000;">From</td>
                    <td style="border: 1px solid #000;">To</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2">&nbsp;</td>
                    <td style="border: 1px solid #000;" colspan="2">&nbsp;</td>
                    <td style="border: 1px solid #000;">&nbsp;</td>
                    <td style="border: 1px solid #000;">&nbsp;</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2">&nbsp;</td>
                    <td style="border: 1px solid #000;" colspan="2">&nbsp;</td>
                    <td style="border: 1px solid #000;">&nbsp;</td>
                    <td style="border: 1px solid #000;">&nbsp;</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2">&nbsp;</td>
                    <td style="border: 1px solid #000;" colspan="2">&nbsp;</td>
                    <td style="border: 1px solid #000;">&nbsp;</td>
                    <td style="border: 1px solid #000;">&nbsp;</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2">&nbsp;</td>
                    <td style="border: 1px solid #000;" colspan="2">&nbsp;</td>
                    <td style="border: 1px solid #000;">&nbsp;</td>
                    <td style="border: 1px solid #000;">&nbsp;</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2">&nbsp;</td>
                    <td style="border: 1px solid #000;" colspan="2">&nbsp;</td>
                    <td style="border: 1px solid #000;">&nbsp;</td>
                    <td style="border: 1px solid #000;">&nbsp;</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2">&nbsp;</td>
                    <td style="border: 1px solid #000;" colspan="2">&nbsp;</td>
                    <td style="border: 1px solid #000;">&nbsp;</td>
                    <td style="border: 1px solid #000;">&nbsp;</td>
                </tr>
                <tr><td>&nbsp;</td></tr>
                <tr><td>&nbsp;</td></tr>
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
                    <td style="border: 1px solid #000;" colspan="2">Certificate</td>
                    <td style="border: 1px solid #000;" >Number</td>
                    <td style="border: 1px solid #000;">Issued at</td>
                    <td style="border: 1px solid #000;">Issued Date</td>
                    <td style="border: 1px solid #000; width: 200px" >Expired Date</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2">Certificate of competency</td>
                    <td style="border: 1px solid #000;" ></td>
                    <td style="border: 1px solid #000;">&nbsp;</td>
                    <td style="border: 1px solid #000;">&nbsp;</td>
                    <td style="border: 1px solid #000;">&nbsp;</td>
                </tr>
                
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <table style="border-collapse: collapse;">
                                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2">STCW Certificate</td>
                    <td style="border: 1px solid #000;" >Number</td>
                    <td style="border: 1px solid #000;">Issued at</td>
                    <td style="border: 1px solid #000;">Issued Date</td>
                    <td style="border: 1px solid #000;">Expired Date</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2">&nbsp;</td>
                    <td style="border: 1px solid #000;" ></td>
                    <td style="border: 1px solid #000;">&nbsp;</td>
                    <td style="border: 1px solid #000;">&nbsp;</td>
                    <td style="border: 1px solid #000;">&nbsp;</td>
                </tr>
                  
                            </table>
                        </td>
                    </tr>
                     <tr>
                        <td colspan="2">
                            <table style="border-collapse: collapse;">
                                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2">Other Certificate</td>
                    <td style="border: 1px solid #000;" >Number</td>
                    <td style="border: 1px solid #000;">Issued at</td>
                    <td style="border: 1px solid #000;">Issued Date</td>
                    <td style="border: 1px solid #000;">Expired Date</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2">&nbsp;</td>
                    <td style="border: 1px solid #000;" ></td>
                    <td style="border: 1px solid #000;">&nbsp;</td>
                    <td style="border: 1px solid #000;">&nbsp;</td>
                    <td style="border: 1px solid #000;">&nbsp;</td>
                </tr>
                    <tr><td>&nbsp;</td></tr>
                <tr><td>&nbsp;</td></tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <table style="border-collapse: collapse;">
                                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2">Flag State Document</td>
                    <td style="border: 1px solid #000;" >Flag</td>
                    <td style="border: 1px solid #000;">Number</td>
                    <td style="border: 1px solid #000;">Issed at</td>
                    <td style="border: 1px solid #000;">Issued Date</td>
                    <td style="border: 1px solid #000;">Expired Date</td>
                </tr>
                    <tr><td>&nbsp;</td></tr>
                <tr><td>&nbsp;</td></tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2">Medical and Vaccinations</td>
                    
                    <td style="border: 1px solid #000;" colspan="2">Number</td>
                    <td style="border: 1px solid #000;">Issed at</td>
                    <td style="border: 1px solid #000;">Issued Date</td>
                    <td style="border: 1px solid #000;">Expiry Date</td>
                </tr>
                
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
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="2">&nbsp;</td>
                    
                    <td style="border: 1px solid #000;">&nbsp;</td>
                    <td style="border: 1px solid #000;">&nbsp;</td>
                    <td style="border: 1px solid #000;">&nbsp;</td>
                    <td style="border: 1px solid #000;">&nbsp;</td>
                    <td style="border: 1px solid #000;">&nbsp;</td>
                </tr>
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
                    
                    <td style="border: 1px solid #000;">Total Time<br>(Months)</td>
                    <td style="border: 1px solid #000;">Rank</td>
                    <td style="border: 1px solid #000;">Total Time<br>(Months)</td>
                    <td style="border: 1px solid #000;">Rank</td>
                    <td style="border: 1px solid #000;">Total Time<br>(Months)</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" >Master</td>
                    
                    <td style="border: 1px solid #000;"></td>
                    <td style="border: 1px solid #000;">C/E</td>
                    <td style="border: 1px solid #000;"></td>
                    <td style="border: 1px solid #000;">ETO</td>
                    <td style="border: 1px solid #000;"></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" >C/O</td>
                    
                    <td style="border: 1px solid #000;"></td>
                    <td style="border: 1px solid #000;">2/E</td>
                    <td style="border: 1px solid #000;"></td>
                    <td style="border: 1px solid #000;">2ETO</td>
                    <td style="border: 1px solid #000;"></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" >2/O</td>
                    
                    <td style="border: 1px solid #000;"></td>
                    <td style="border: 1px solid #000;">3/E</td>
                    <td style="border: 1px solid #000;"></td>
                    <td style="border: 1px solid #000;">T/O</td>
                    <td style="border: 1px solid #000;"></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" >3/O</td>
                    
                    <td style="border: 1px solid #000;"></td>
                    <td style="border: 1px solid #000;">4/E</td>
                    <td style="border: 1px solid #000;"></td>
                    <td style="border: 1px solid #000;">EL/CDT</td>
                    <td style="border: 1px solid #000;"></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" >4/O</td>
                    
                    <td style="border: 1px solid #000;"></td>
                    <td style="border: 1px solid #000;">5/E</td>
                    <td style="border: 1px solid #000;"></td>
                    <td style="border: 1px solid #000;"></td>
                    <td style="border: 1px solid #000;"></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" >D/CDT</td>
                    
                    <td style="border: 1px solid #000;"></td>
                    <td style="border: 1px solid #000;">E/CDT</td>
                    <td style="border: 1px solid #000;"></td>
                    <td style="border: 1px solid #000;"></td>
                    <td style="border: 1px solid #000;"></td>
                </tr>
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
                    <td style="border: 1px solid #000;" >&nbsp;</td>
                    
                    <td style="border: 1px solid #000;"></td>
                    <td style="border: 1px solid #000;"></td>
                    <td style="border: 1px solid #000;"></td>
                    <td style="border: 1px solid #000;"></td>
                    
                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr><td colspan="2">
                    &nbsp;&nbsp;9.2. Deck Officers only</td></tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" >Cargo Carried</td>
                    
                    <td style="border: 1px solid #000;" ></td>
                    
                    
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
                    
                    <td style="border: 1px solid #000;" colspan="2"></td>
                </tr>
                    <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" >Purifiers and Bolirs</td>
                    
                    <td style="border: 1px solid #000;" ></td>
                </tr>
                    <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" >Type of Cranes / No. of Reefer Containers</td>
                    
                    <td style="border: 1px solid #000;" ></td>
                </tr>
                            
                        </table>
                    </td>
                </tr>
                 <tr>
                    <td colspan="2">
                        <h3>10. SPECIAL QUALIFICATION</h3>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <table style="border-collapse: collapse;">
                            <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" >   Dry Docing</td>
                    <td style="border: 1px solid #000;" colspan="5"></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" >Piracy</td>
                    <td style="border: 1px solid #000;" colspan="5"></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" >Others</td>
                    <td style="border: 1px solid #000;" colspan="5"></td>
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
                    <td style="border: 1px solid #000;" colspan="2">&nbsp;</td>
                    <td style="border: 1px solid #000;" > Last Medical expies on</td>
                    <td style="border: 1px solid #000;" colspan="2">&nbsp;</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" > Result of Last Medical</td>
                    <td style="border: 1px solid #000;" colspan="2"></td>
                    <td style="border: 1px solid #000;" >Eye Sight</td>
                    <td style="border: 1px solid #000;" colspan="2"></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="6"> 
                        Any Physical Disability/ Nervous Trouble / Adverse Medical Conditions? If yes, please furnish details.<br>
                        <label>Yes <input type="checkbox" name=""></label>
                        <label>No <input type="checkbox" name=""></label>
                    </td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="6"> 
                        Has the application has ever signed of  from the vessel on medical grounds. If yes, please furnish details..<br>
                        <label>Yes <input type="checkbox" name=""></label>
                        <label>No <input type="checkbox" name=""></label>
                    </td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="font-weight: bolder; border-right: 1px solid #000;">Name of Vessel</td>
                    <td style="font-weight: bolder; border-right: 1px solid #000;">Date Signed off</td>
                    <td style="font-weight: bolder;border-right: 1px solid #000;" colspan="3">Reason / Bref Description of Illness / Injury/ Accident</td>
                </tr>
                <tr>
                    <td style="border-right: 1px solid #000;">&nbsp;</td>
                    <td style="border-right: 1px solid #000;">&nbsp;</td>
                    <td style="border-right: 1px solid #000;" colspan="3">&nbsp;</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000;" colspan="6"> 
                        Have you vist the doctors in last 12 months for any surgery / Illness, If yes, Please finish details<br>
                        <label>Yes <input type="checkbox" name=""></label>
                        <label>No <input type="checkbox" name=""></label>
                    </td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000;">Date of Illness/ Surgery</td>
                    <td style="border-right: 1px solid #000;" colspan="5">Details of Illness and Treatment  received</td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000;">&nbsp;</td>
                    <td style="border-right: 1px solid #000;" colspan="5">&nbsp;</td>
                    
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
                    <td style="border-right: 1px solid #000;" ></td>
                    <td style="border-right: 1px solid #000;" ></td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000;">Australia</td>
                    <td style="border-right: 1px solid #000;" ></td>
                    <td style="border-right: 1px solid #000;" ></td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000;">United Kingdom</td>
                    <td style="border-right: 1px solid #000;" ></td>
                    <td style="border-right: 1px solid #000;" ></td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000;">USA</td>
                    <td style="border-right: 1px solid #000;" ></td>
                    <td style="border-right: 1px solid #000;" ></td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000;">Japan</td>
                    <td style="border-right: 1px solid #000;" ></td>
                    <td style="border-right: 1px solid #000;" ></td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000;font-weight: normal;font-size: 12px" colspan="6"><b>*Schengen countires</b><br>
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
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;">&nbsp;</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;">&nbsp;</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="4">&nbsp;</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;">&nbsp;</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;">&nbsp;</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="4">&nbsp;</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000;font-weight: bold;" colspan="6">11.4 Have you been to any of other country apart from the above countries as tourist / Student etc., (not on a vessel) &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <label>Yes <input type="checkbox" name=""></label><label>No <input type="checkbox" name=""></label>
                    </td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;">Country</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;">When</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="4">Reason</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;">&nbsp;</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;">&nbsp;</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="4">&nbsp;</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;">&nbsp;</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;">&nbsp;</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="4">&nbsp;</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000;font-weight: bold;" colspan="6">11.5. Have you ever been refues a visa for any country? &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <label>Yes <input type="checkbox" name=""></label><label>No <input type="checkbox" name=""></label>
                    </td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;">Country</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;">When</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="4">Reason</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;">&nbsp;</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;">&nbsp;</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="4">&nbsp;</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;">&nbsp;</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;">&nbsp;</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="4">&nbsp;</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000;font-weight: bold;" colspan="6">11.5. Have you been deported from another country? &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <label>Yes <input type="checkbox" name=""></label><label>No <input type="checkbox" name=""></label>
                    </td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;">Country</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;">When</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="4">Reason</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;">&nbsp;</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;">&nbsp;</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="4">&nbsp;</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;">&nbsp;</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;">&nbsp;</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="4">&nbsp;</td>
                </tr>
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
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2">Father's Name<br></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2">Date of Birth<br></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2">Profession<br></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="3">Local Contact Details<br></td>
                    
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="3">Forign Contact Details<br></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2">Mother's Name<br></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2">Date of Birth<br></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2">Profession<br></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="3">Local Contact Details<br></td>
                    
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="3">Forign Contact Details<br></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2">Wife's/ Husband Name<br></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2">Date of Birth<br></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2">Profession<br></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="3">Local Contact Details<br></td>
                    
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="3">Forign Contact Details<br></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="6"></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" >No of Children</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="4">Name</td>
                    
                    <td style="border-right: 1px solid #000; font-weight: bold;" >Date of Birth<br></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" >Child 1</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="4"></td>
                    
                    <td style="border-right: 1px solid #000; font-weight: bold;" ><br></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" >Child 2</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="4"></td>
                    
                    <td style="border-right: 1px solid #000; font-weight: bold;" ><br></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" >Child 3</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="4"></td>
                    
                    <td style="border-right: 1px solid #000; font-weight: bold;" ><br></td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" >Sibilings</td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;"></td>
                    
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2">Name</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" >Local Contact Details</td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" >Profession</td>
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" rowspan="3">Brothers</td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;text-align: left;">1</td>
                    
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2"></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ></td>

                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;">2</td>
                    
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2"></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ></td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;">3</td>
                    
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2"></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ></td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" rowspan="3">Sisters</td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;">1</td>
                    
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2"></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ></td>

                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;">2</td>
                    
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2"></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ></td>
                    
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;">3</td>
                    
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2"></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ></td>
                    
                </tr>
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
                    
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2"></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ></td>

                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;">2</td>
                    
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2"></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ></td>
                    
                </tr>
                
                <tr style="border: 1px solid #000;">
                    <td style="border-right: 1px solid #000; font-weight: bold;" rowspan="2">Friends</td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;">1</td>
                    
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2"></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ></td>

                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;">2</td>
                    
                    <td style="border-right: 1px solid #000; font-weight: bold;" colspan="2"></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ></td>
                    <td style="border-right: 1px solid #000; font-weight: bold;" ></td>
                    
                </tr>
                

 <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="6" rowspan="1">
                        12.1  Do you have any family member/s in shipping trade?<br>
                        <label>Yes <input type="checkbox" name=""></label>
                        <label>No <input type="checkbox" name=""></label>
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
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="6" rowspan="1">
                        12.2  Do you have any family member/s or friends Abroad?<br>
                        <label>Yes <input type="checkbox" name=""></label>
                        <label>No <input type="checkbox" name=""></label>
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
                        </table>
                
                    </td>
                </tr>
                <tr >
                    
                    <td style="font-weight: bold; width: 20px;" colspan="6" >
                        13.ADDDITIONAL QUESTIONES<br>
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
                    
                    <td style=" font-weight: bold; width: 20px;" colspan="6" >
                        14.REFERENCES<br>
                        Have you ever prevously applied to this company for employment? If yes, please furnish details.<br>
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
                        May we approach your past or present employer for a reference?<br>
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
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="3" >
                    Name of company
                    </td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="2" >
                1
                    </td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;">2
                    </td>
                </tr>
                    <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="3" >
                Name of person to contact
                    </td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="2">
                
                    </td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;">
                    </td>
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="3"  >
                Address
                    </td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="2">
                
                    </td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" >
                    </td>
                </tr>
                <tr style="border: 1px solid #000;">
                    
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="3" >
                Phone
                    </td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" colspan="2">
                
                    </td>
                    <td style="border-right: 1px solid #000; font-weight: bold; width: 20px;" >
                    </td>
                </tr>
                <tr>
                    <td colspan="6">
                        15. DECLARATION TO BE SIGNED BY THE APPLICANT<BR>
                        I hereby certify that the information contained in this form is correct and I understand that the company may terminate my service at any time if any of the above information is found to be false.<br>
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



  
</div>
</body>
</html>


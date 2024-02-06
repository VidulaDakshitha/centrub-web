<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 10/17/2016
 * Time: 10:47 AM
 */
class Applications_certificate_model extends MY_Model
{
    var $_table = "applications_certificate",
        $primary_key = "CertificateId";

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];







}
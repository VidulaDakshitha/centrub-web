<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 10/17/2016
 * Time: 10:47 AM
 */
class Applications_ship_model extends MY_Model
{
    var $_table = "applications_ship_ex",
        $primary_key = "ShipId";

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];







}
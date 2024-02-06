<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 10/17/2016
 * Time: 10:47 AM
 */
class Free_Ship_model extends MY_Model
{
    var $_table = "freeship",
        $primary_key = "FreeShipId";
//        $soft_delete_key = 'country.IsDeleted';

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];
    
    var $has_one = [
        'province' => ['ProvinceId', 'ProvinceId']
    ];
}
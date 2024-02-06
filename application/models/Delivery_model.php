<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 10/17/2016
 * Time: 10:47 AM
 */
class Delivery_model extends MY_Model
{
    var $_table = "deliveryprice",
        $primary_key = "DeliveryId";

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];

    var $has_one = [
        'mediacom' => ['MediaComId', 'MediaComId'],
        'country' => ['CountryId', 'CountryId'],
        'province' => ['ProvinceId', 'ProvinceId']
    ];

    function get_all_rows_by_province($_id, $_mid)
    {
        $where = 'MediaComId=' . $_mid . ' AND ProvinceId =' . $_id . ' AND IsDeleted = 0';
        $this->db->select('*');
        $this->db->from('deliveryprice');
        $this->db->where($where);
        $data = $this->db->get();
        return $data->result();
    }

    function delete_province($_id, $_mid)
    {
        $where = 'MediaComId=' . $_mid . ' AND ProvinceId =' . $_id . '';
        $post['IsDeleted'] = 1;
        $this->db->where($where);
        $this->db->update('deliveryprice', $post);
    }
}

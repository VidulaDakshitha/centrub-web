<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 10/17/2016
 * Time: 10:47 AM
 */
class Subcategory_model extends MY_Model
{
    var $_table = "sub_category",
        $primary_key = "SubCategoryId";

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];

    var $has_one = [
        'category' => ['CategoryId', 'CategoryId'],
        'brand' => ['BrandId', 'BrandId']
    ];

    public function get_all_subcat(){
        $where = 'category.IsDeleted = 0 AND sub_category.IsDeleted = 0';
        $this->db->select('*');
        $this->db->from('sub_category');
        $this->db->join('category', 'category.CategoryId = sub_category.CategoryId');
        $this->db->where($where);
        $this->db->order_by('SubCategoryId', 'ASC');
        return $this->db->get()->result();
    }
}
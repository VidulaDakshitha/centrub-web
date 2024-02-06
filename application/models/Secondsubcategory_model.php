<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 10/17/2016
 * Time: 10:47 AM
 */
class Secondsubcategory_model extends MY_Model
{
    var $_table = "second_sub_category",
        $primary_key = "SecondSubCategoryId";

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];

    var $has_one = [
        'category' => ['CategoryId', 'CategoryId'],
        'sub_category' => ['SubCategoryId', 'SubCategoryId']
    ];

      public $belongs_to = array(
        'category' => array( 'model' => 'Category_model', 'primary_key' => 'CategoryId' ),
        'sub_category' => array( 'model' => 'Subcategory_model', 'primary_key' => 'SubCategoryId' )
    );

    public function get_all_subcat(){
        $where = 'category.IsDeleted = 0 AND sub_category.IsDeleted = 0 AND second_sub_category.IsDeleted = 0';
        $this->db->select('*');
        $this->db->from('second_sub_category');
        $this->db->join('category', 'category.CategoryId = second_sub_category.CategoryId');
        $this->db->join('sub_category', 'sub_category.SubCategoryId = second_sub_category.SubCategoryId');
        $this->db->where($where);
        $this->db->order_by('second_sub_category.Order', 'ASC');
        return $this->db->get()->result();
    }
}
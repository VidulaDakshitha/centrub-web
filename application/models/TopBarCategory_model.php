<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 03/08/2018
 * Time: 10:23 AM
 */
class TopBarCategory_model extends MY_Model
{
    var $_table = "top_bar_category",
        $primary_key = "TopBarCategoryId";

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];



    public function get_all_TopBarCategory(){
        $this->db->select('category.*');
        $this->db->from('top_bar_category');
        $this->db->join('category', 'top_bar_category.CategoryId = category.CategoryId');
        $this->db->where('top_bar_category.IsDeleted', 0);
        $this->db->group_by('top_bar_category.CategoryId');
        $this->db->limit(5);
        $mainCategories = $this->db->get()->result();

        foreach ($mainCategories as $mainCategory) {
            $this->db->select('*');
            $this->db->where('IsDeleted', 0);
            $this->db->where('CategoryId', $mainCategory->CategoryId);
            $this->db->from('sub_category');
            $this->db->order_by('Order', 'ASC');
            $subCategories = $this->db->get()->result();

            foreach ($subCategories as $subCategory) {
                $this->db->select('*');
                $this->db->where('IsDeleted', 0);
                $this->db->where('SubCategoryId', $subCategory->SubCategoryId);
                $this->db->from('second_sub_category');
                $this->db->order_by('Order', 'ASC');
                $secondSubCategories = $this->db->get()->result();
                $subCategory->secondSubCategories = $secondSubCategories;
            }
            $mainCategory->subCategories = $subCategories;
        }
        return $mainCategories;
    }


    function  delete_all(){
        $this->db->empty_table("top_bar_category");
    }
}
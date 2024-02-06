<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 10/17/2016
 * Time: 10:47 AM
 */
class Category_model extends MY_Model
{
    var $_table = "category",
        $primary_key = "CategoryId";

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];

    var $_public_fields = [ "CategoryId" , "CategoryTitle","Image","Url",'ShortDescription',"Description"] ;

    var $has_many = [
        'sub' => ['model' => 'Subcategory_model', 'primary_key' => 'CategoryId'],
        'product' => ['model' => 'Product_model', 'primary_key' => 'CategoryId']
    ];



    public function get_category_list()
    {
        $this->db->select('*');
        $this->db->where('IsDeleted', 0);
        $this->db->from('category');
        $this->db->order_by('Order', 'ASC');
        $mainCategories = $this->db->get()->result();

        // foreach ($mainCategories as $mainCategory) {
        //     $this->db->select('*');
        //     $this->db->where('IsDeleted', 0);
        //     $this->db->where('CategoryId', $mainCategory->CategoryId);
        //     $this->db->from('sub_category');
        //     $this->db->order_by('Order', 'ASC');
        //     $subCategories = $this->db->get()->result();

        //     foreach ($subCategories as $subCategory) {
        //         $this->db->select('*');
        //         $this->db->where('IsDeleted', 0);
        //         $this->db->where('SubCategoryId', $subCategory->SubCategoryId);
        //         $this->db->from('second_sub_category');
        //         $this->db->order_by('Order', 'ASC');
        //         $secondSubCategories = $this->db->get()->result();
        //         $subCategory->secondSubCategories = $secondSubCategories;
        //     }
        //     $mainCategory->subCategories = $subCategories;
        // }
        return $mainCategories;
    }


}

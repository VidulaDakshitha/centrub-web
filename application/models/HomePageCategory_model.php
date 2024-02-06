<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 03/08/2018
 * Time: 10:23 AM
 */
class HomePageCategory_model extends MY_Model
{
    var $_table = "home_page_category",
        $primary_key = "HomeCategoryId";

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];


    var $has_one = [
        'category' => ['CategoryId', 'CategoryId'],
    ];



    // public function get_all_HomePageCategory($limit = 0)
    // {
    //     $selectedCategories = array();
    //     $this->db->select('*');
    //     $this->db->from('home_page_category');
    //     $this->db->where('IsDeleted', 0);
    //     $this->db->order_by("Order", "ASC");
    //     if ($limit > 0) {
    //         $this->db->limit($limit);
    //     }
    //     $records = $this->db->get()->result();

    //     foreach ($records as $record) {
    //         $this->db->select('*');
    //         $this->db->from('category');
    //         $this->db->where('categoryId', $record->CategoryId);
    //         $this->db->where('IsDeleted', 0);
    //         $query = $this->db->get();
    //         $category = $query->row();
    //         $temp_CategoryId = 'c-' . $record->CategoryId;
    //         $where_id_pro = "" . '"' . $temp_CategoryId . '"';
    //         $where = 'product_category.CategoryId=' . $where_id_pro . ' AND product_option.Qty > 0';
    //         $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount');
    //         $this->db->from('product_category');
    //         $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
    //         $this->db->join('product', 'product.ProductId = product_category.ProductId');
    //         $this->db->join('option', 'option.OptionId = product_option.OptionId');
    //         $this->db->where($where);
    //         $this->db->group_by('product.ProductId');
    //         $this->db->order_by('product.Order', 'ASC');
    //         $this->db->limit(8);
    //         $query = $this->db->get();
    //         $products = $query->result();

    //         $selectedCategories[] = ['category' => $category, 'products' => $products];
    //     }
    //     $selectedCategories = (object)$selectedCategories;
    //     return $selectedCategories;
    // }


    function  delete_all()
    {
        $this->db->empty_table("home_page_category");
    }

    public function get_category_product_list()
    {
        $this->db->select('category.*');
        $this->db->from('home_page_category');
        $this->db->join('category', 'home_page_category.CategoryId = category.CategoryId');
        $this->db->where('home_page_category.IsDeleted', 0);
        $this->db->limit(3);
        $mainCategories = $this->db->get()->result();

        foreach ($mainCategories as $mainCategory) {
            $this->db->select('*');
            $this->db->where('IsDeleted', 0);
            $this->db->where('CategoryId', $mainCategory->CategoryId);
            $this->db->from('sub_category');
            $this->db->order_by('Order', 'ASC');
            $this->db->limit(12);
            $subCategories = $this->db->get()->result();

            $CategoryId = 'c-' . $mainCategory->CategoryId;
            $where_id_pro = '"' . $CategoryId . '"';
            $where = 'product_category.CategoryId=' . $where_id_pro . ' AND product.IsDeleted = 0 AND product.Visible = 0 AND product_option.OptionId = 1';
            $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount,brand.BrandTitle');
            $this->db->from('product_category');
            $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
            $this->db->join('product', 'product.ProductId = product_category.ProductId');
            $this->db->join('option', 'option.OptionId = product_option.OptionId');
            $this->db->join('brand', 'brand.BrandId = product.BrandId');
            $this->db->where($where)->order_by('product_category.CategoryOrder', 'ASC')->limit(8)->group_by('product.ProductId');
            $products = $this->db->get()->result();

            $mainCategory->subCategories = $subCategories;
            $mainCategory->products = $products;
        }
        return $mainCategories;
    }
}

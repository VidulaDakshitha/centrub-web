<?php


class CustomTopRatedAccessories_model extends MY_Model
{
    var $_table = "toprated_accessories",
        $primary_key = "ThisProductId";

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];


    var $has_one = [
        'product' => ['ProductId', 'ProductId'],
    ];

    function  delete_all(){
        $this->db->empty_table("toprated_accessories");
    }

    function get_products($limit=0){
        $where='product.IsDeleted = 0  AND product.Visible = 0 AND product_option.OptionId = 1';
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount,brand.BrandTitle');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->join('toprated_accessories tp','product.ProductId = tp.ProductId');
        $this->db->join('brand', 'brand.BrandId = product.BrandId');
        $this->db->where($where); 
        $this->db->group_by('tp.ProductId');
        $this->db->order_by('tp.Order', 'ASC');
        if($limit > 0){
            $this->db->limit($limit);
        }
        return $this->db->get()->result();
    }
}
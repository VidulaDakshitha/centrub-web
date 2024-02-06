<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 10/17/2016
 * Time: 10:47 AM
 */
class Colour_model extends MY_Model
{
    var $_table = "colour",
        $primary_key = "ColourId";

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];

    public function  get_product_list($per_page,$page,$ColourId){
        $where="product_option.Qty > 0 AND product_option.Colour=$ColourId";
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount,brand.BrandTitle');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->join('brand', 'brand.BrandId = product.BrandId');
        $this->db->where($where);
        $this->db->order_by('product.ProductId', 'DESC');
        $this->db->limit($per_page,$page);
        $this->db->group_by('product.ProductId');
        return $this->db->get()->result();
    }

}
<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 10/17/2016
 * Time: 10:47 AM
 */
class Brand_model extends MY_Model
{
    var $_table = "brand",
        $primary_key = "BrandId";

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];


    public function  get_product_list($per_page = 0, $page = 0, $BrandId, $sort = 0)
    {
        $where = 'product.BrandId = ' . $BrandId . ' AND product.IsDeleted = 0  AND product.Visible = 0 AND product_option.OptionId = 1';
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount,brand.BrandTitle,product_brand.BrandOrder');
        $this->db->from('product_brand');
        $this->db->join('product_option', 'product_option.ProductId = product_brand.ProductId');
        $this->db->join('product', 'product.ProductId = product_brand.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->join('brand', 'brand.BrandId = product.BrandId');
        $this->db->where($where);
        if($sort == 0){
            $this->db->order_by('product_brand.BrandOrder', 'ASC');
        }elseif($sort == 1){
            $this->db->order_by('product_option.Price', 'ASC');
        }elseif($sort == 2){
            $this->db->order_by('product_option.Price', 'DESC');
        }else{
            $this->db->order_by('product_brand.BrandOrder', 'ASC');
        }
        $this->db->limit($per_page, ($page - 1) * 20);
        $this->db->group_by('product.ProductId');
        return $this->db->get()->result();
    }
}

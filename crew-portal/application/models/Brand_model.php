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


    public function  get_product_list($per_page=0,$page=0,$BrandId){

        $where=" product.BrandId=$BrandId";
        $this->db->select('product.*,');
        $this->db->from('product_category');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->where($where);
        $this->db->group_by('product.ProductId');
        $this->db->order_by('product.ProductId', 'DESC');
        if($per_page!=0 && $page!=0 ){
            $this->db->limit($per_page,($page-1)*$per_page);
        }
        return $this->db->get()->result();

    }
}
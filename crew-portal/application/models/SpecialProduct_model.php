<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 03/08/2018
 * Time: 10:23 AM
 */
class SpecialProduct_model extends MY_Model
{
    var $_table = "special_product",
        $primary_key = "SpecialProductId";

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];


    var $has_one = [
        'product' => ['ProductId', 'ProductId'],
    ];



    public function get_all_SpecialProducts($limit=0){

//        $this->db->select('*,p.ProductId as pProductId, p.Order as pOrder,special_product.Order as tOrder');
//        $this->db->join('product as p','p.ProductId=special_product.ProductId');
//        $this->db->where('p.IsDeleted', 0);
//        $this->db->group_by('special_product.ProductId');
//        $this->db->order_by('special_product.Order', 'ASC');

        $where='product_option.Qty > 0';
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->join('special_product sp','product.ProductId=sp.ProductId');
        $this->db->where($where);
        $this->db->group_by('sp.ProductId');
        $this->db->order_by('sp.Order', 'ASC');
        if($limit > 0){
            $this->db->limit($limit);

        }
        $special_product=$this->get_all();
        //echo  $this->db->last_query();
        return $special_product;
    }


    function  delete_all(){
        $this->db->empty_table("special_product");

    }
}
<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 03/08/2018
 * Time: 10:23 AM
 */
class TopSellers_model extends MY_Model
{
    var $_table = "top_sellers_product",
        $primary_key = "TopProductId";

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];


    var $has_one = [
        'product' => ['ProductId', 'ProductId'],
    ];



    public function get_all_TopSellers($limit=0){

//        $this->db->select('*,p.ProductId as pProductId, p.Order as pOrder,top_sellers_product.Order as tOrder');
//        $this->db->join('product as p','p.ProductId=top_sellers_product.ProductId');
//        $this->db->where('p.IsDeleted', 0);
//        $this->db->group_by('top_sellers_product.ProductId');
//        $this->db->order_by('top_sellers_product.Order', 'ASC');

        $where='product_option.Qty > 0';
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->join('top_sellers_product to','product.ProductId=to.ProductId');
        $this->db->where($where);
        $this->db->group_by('to.ProductId');
        $this->db->order_by('to.Order', 'ASC');
        if($limit > 0){
            $this->db->limit($limit);

        }
        $top_sellers=$this->get_all();
        //echo  $this->db->last_query();
        return $top_sellers;
    }


    function  delete_all(){
        $this->db->empty_table("top_sellers_product");

    }
}
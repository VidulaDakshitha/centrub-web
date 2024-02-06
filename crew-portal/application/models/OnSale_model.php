<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 03/08/2018
 * Time: 10:23 AM
 */
class OnSale_model extends MY_Model
{
    var $_table = "on_sale_product",
        $primary_key = "OnSaleProductId";

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];


    var $has_one = [
        'product' => ['ProductId', 'ProductId'],
    ];



    public function get_all_OnSale($limit=0){

//        $this->db->select('*,p.ProductId as pProductId, p.Order as pOrder,on_sale_product.Order as tOrder');
//        $this->db->join('product as p','p.ProductId=on_sale_product.ProductId');
//        $this->db->where('p.IsDeleted', 0);
//        $this->db->group_by('on_sale_product.ProductId');
//        $this->db->order_by('on_sale_product.Order', 'ASC');


        $where='product_option.Qty > 0';
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->join('on_sale_product on','product.ProductId=on.ProductId');
        $this->db->where($where);
        $this->db->group_by('on.ProductId');
        $this->db->order_by('on.Order', 'ASC');
        if($limit > 0){
            $this->db->limit($limit);

        }
        $OnSale_sellers=$this->get_all();
        //echo  $this->db->last_query();
        return $OnSale_sellers;
    }


    function  delete_all(){
        $this->db->empty_table("on_sale_product");

    }
}
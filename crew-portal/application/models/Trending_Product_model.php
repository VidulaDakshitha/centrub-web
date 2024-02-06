<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 10/17/2016
 * Time: 10:47 AM
 */
class Trending_Product_model extends MY_Model
{
    var $_table = "trending_product",
        $primary_key = "TrendingProductId";

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];


    var $has_one = [
        'product' => ['ProductId', 'ProductId'],
    ];


    public function get_all_trending_products($limit=0){

//        $this->db->select('*,p.ProductId as pProductId, p.Order as pOrder,trending_product.Order as tOrder');
//        $this->db->join('product as p','p.ProductId=trending_product.ProductId');
//        $this->db->where('p.IsDeleted', 0);
//        $this->db->group_by('trending_product.ProductId');
//        $this->db->order_by('trending_product.Order', 'ASC');
//        $where='product_option.Qty > 0';
        $this->db->select('product.*');
        $this->db->from('product');
//        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
//        $this->db->join('product', 'product.ProductId = product_category.ProductId');
//        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->join('trending_product tp','product.ProductId=tp.ProductId');
//        $this->db->where($where);
        $this->db->group_by('tp.ProductId');
        $this->db->order_by('tp.Order', 'ASC');

        if($limit > 0){
            $this->db->limit($limit);

        }
        $trending_products=$this->get_all();
//        return array_chunk($trending_products, 2, true);
        return $trending_products;
    }



     public function get_all_trending_products2($limit=0){

//        $this->db->select('*,p.ProductId as pProductId, p.Order as pOrder,trending_product.Order as tOrder');
//        $this->db->join('product as p','p.ProductId=trending_product.ProductId');
//        $this->db->where('p.IsDeleted', 0);
//        $this->db->group_by('trending_product.ProductId');
//        $this->db->order_by('trending_product.Order', 'ASC');
        $where='product_option.Qty > 0';
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->join('trending_product tp','product.ProductId=tp.ProductId');
        $this->db->where($where);
        $this->db->group_by('tp.ProductId');
        $this->db->order_by('tp.Order', 'ASC');

        if($limit > 0){
            $this->db->limit($limit);

        }
      return  $trending_products=$this->get_all();
         //array_chunk($trending_products, 2, true);
    }

function  delete_all(){
    $this->db->empty_table("trending_product");

}
}
<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 03/08/2018
 * Time: 10:23 AM
 */
class Assign_applications_model extends MY_Model
{
    var $_table = "assign_applications",
        $primary_key = "AApplicationsId";

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];


    var $has_one = [
        'product' => ['ProductId', 'ProductId'],
    ];



    public function get_all_BestSellers($limit=0){

//        $this->db->select('*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount,p.ProductId as pProductId, p.Order as pOrder,best_sellers_product.Order as tOrder');
//        $this->db->join('product as p','p.ProductId=best_sellers_product.ProductId');
//        $this->db->where('p.IsDeleted', 0);
//        $this->db->group_by('best_sellers_product.ProductId');
//        $this->db->order_by('best_sellers_product.Order', 'ASC');

        $where='product_option.Qty > 0';
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->join('best_sellers_product bs','product.ProductId=bs.ProductId');
        $this->db->where($where);
        $this->db->group_by('bs.ProductId');
        $this->db->order_by('bs.Order', 'ASC');

        if($limit > 0){
            $this->db->limit($limit);

        }
        $best_sellers=$this->get_all();
        //echo  $this->db->last_query();
        return $best_sellers;
    }


    function  delete_all(){
        $this->db->empty_table("best_sellers_product");

    }


}
<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 10/17/2016
 * Time: 10:47 AM
 */
class WishList_model extends MY_Model
{
    var $_table = "wish_list",
        $primary_key = "WishListId";

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];

    public function get_all_wish_list($per_page=0,$page=0){
        $Customer_Id=$this->session->front_user_main->CustomerId;
        $where="wh.CustomerId=$Customer_Id";
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount');
        $this->db->from('wish_list wh');
        $this->db->join('product_option', 'product_option.ProductOptionId = wh.OptionId');
        $this->db->join('product', 'product.ProductId = wh.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->where($where);
        $this->db->group_by('wh.WishListId');
        //$this->db->order_by('on.Order', 'ASC');
        if($per_page!=0 && $page!=0 ){
            $this->db->limit($per_page,($page-1)*$per_page);
        }
        $OnSale_sellers=$this->get_all();
       // echo  $this->db->last_query();
      // exit;
        return $OnSale_sellers;
    }
}
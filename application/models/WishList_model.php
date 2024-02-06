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

    public function get_all_wish_list($Customer_Id){

        $where="product_option.Qty > 0 AND product.IsDeleted = 0 AND wish_list.CustomerId=$Customer_Id";
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->join('wish_list', 'wish_list.ProductId = product.ProductId');
        $this->db->where($where);
        $this->db->order_by('product.ProductId', 'DESC');
        $this->db->group_by('product.ProductId');
        return $this->db->get()->result();
    }
}
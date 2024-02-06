<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 10/17/2016
 * Time: 10:47 AM
 */
class Customer_model extends MY_Model
{

    var $_table = "customer",
        $primary_key = "CustomerId";
//        $soft_delete_key = 'vacancy.IsDeleted';

//    var $before_create = ['prop_data_before_create'];
//    var $before_update = ['prop_data_before_update'];


    function customer_data_insert($post){
        $this->db->insert('customer', $post);
    }

    function customer_data_update($post,$id){
        $this->db->where($id);
        $this->db->update('customer',$post);
    }

    function update_customer_cart($data,$id){
//        return $this->db->update('customer',$data) ? TRUE : FALSE;
        $this->db->where($id);
        $this->db->update('customer',$data);

    }


}
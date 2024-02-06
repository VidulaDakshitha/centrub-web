<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 03/08/2018
 * Time: 10:23 AM
 */
class NewArrivals_model extends MY_Model
{
    var $_table = "new_arrivals",
        $primary_key = "NewArrivalsId";

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];


    var $has_one = [
        'product' => ['ProductId', 'ProductId'],
        'category' => ['CategoryId', 'CategoryId'],
    ];



    public function get_all_NewArrivals($limit=0){
//        $where='product_option.Qty > 0';
        $this->db->select('product.*');
        $this->db->from('product');
        $this->db->join('new_arrivals tp','product.ProductId=tp.ProductId');
//        $this->db->where($where);
        $this->db->group_by('tp.ProductId');
        $this->db->order_by('tp.Order', 'ASC');

        if($limit > 0){
            $this->db->limit($limit);

        }
        $trending_products=$this->get_all();
//        return array_chunk($trending_products, 2, true);
        return $trending_products;

//        $selectedCategories=array();
//        $this->db->select('*');
//        $this->db->from('new_arrivals');
//        $this->db->where('IsDeleted',0);
//        $this->db->order_by("Order", "ASC");
//        if($limit > 0){
//            $this->db->limit($limit);
//
//        }
//        $records=$this->db->get()->result();
//        echo  $this->db->last_query();
//
//        foreach($records as $record){
//            $this->db->select('*');
//            $this->db->from('category');
//            $this->db->where('categoryId',$record->CategoryId);
//            $this->db->where('IsDeleted',0);
//            $query = $this->db->get();
//            $category = $query->row();
//
//
////            $this->db->select('*,pc.ProductId as pcProductId');
////            $this->db->from('product as p');
////            $this->db->join('product_category as pc','pc.ProductId=p.ProductId');
////            $this->db->where('pc.CategoryId',"c-".$record->CategoryId);
////            $this->db->where('p.IsDeleted',0);
////            $this->db->order_by('p.Order', 'ASC');
//            $temp_CategoryId='c-'.$record->CategoryId;
//
//            $where_id_pro="".'"'.$temp_CategoryId.'"';
//            $where='product_category.CategoryId='.$where_id_pro.' AND product_option.Qty > 0';
//            $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount');
//            $this->db->from('product_category');
//            $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
//            $this->db->join('product', 'product.ProductId = product_category.ProductId');
//            $this->db->join('option', 'option.OptionId = product_option.OptionId');
//            $this->db->where($where);
//            $this->db->group_by('product.ProductId');
//            $this->db->order_by('product.Order', 'ASC');
//
//            $this->db->limit(8);
//            $query = $this->db->get();
//            $products = $query->result();
//
//            $selectedCategories[]=['category'=>$category,'products'=>$products];
//        }
//
//
//        // p($selectedCategories);
//        // exit;(object)
//        $selectedCategories=(object)$selectedCategories;
//        return $selectedCategories;
    }


    function  delete_all(){
        $this->db->empty_table("new_arrivals");

    }
}
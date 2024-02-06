<?php


class CustomNewArrival_model extends MY_Model
{
    var $_table = "new_arrival",
        $primary_key = "ThisProductId";

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];


    var $has_one = [
        'product' => ['ProductId', 'ProductId'],
    ];

    function  delete_all(){
        $this->db->empty_table("new_arrival");
    }

    function get_products($limit=0){
        $where='product.IsDeleted = 0  AND product.Visible = 0 AND product_option.OptionId = 1';
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount,brand.BrandTitle');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->join('new_arrival tp','product.ProductId = tp.ProductId');
        $this->db->join('brand', 'brand.BrandId = product.BrandId');
        $this->db->where($where); 
        $this->db->group_by('tp.ProductId');
        $this->db->order_by('tp.Order', 'ASC');
        if($limit > 0){
            $this->db->limit($limit);
        }
        return $this->db->get()->result();
    }

    public function  get_product_list($per_page,$page){
        $where='product_option.OptionId = 1';
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->join('new_arrival tp','product.ProductId = tp.ProductId');
        $this->db->where($where); 
        $this->db->group_by('tp.ProductId');
        $this->db->order_by('tp.Order', 'ASC');
        $this->db->order_by('product_option.OptionId', 'ASC');
        $this->db->limit($per_page,$page);
        return $this->db->get()->result();
    }
}
<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 10/17/2016
 * Time: 10:47 AM
 */
class Product_model extends MY_Model
{
    var $_table = "product",
        $primary_key = "ProductId";

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];

    var $has_one = [
        'category' => ['CategoryId', 'CategoryId'],
        'sub_category' => ['SubCategoryId', 'SubCategoryId','LEFT'],
        'brand' => ['BrandId', 'BrandId']
    ];


    public function get_new_product_list($limit){
        $where='product_option.Qty > 0 AND product.IsDeleted=0';
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->limit($limit);
        $this->db->where($where)->order_by('product_category.CategoryOrder','ASC')->group_by('product.ProductId');
        return $this->db->get()->result();
    }


    public function get_related_products($ProductId,$limit){
        $CategoryIds=array();
        $this->db->select('*');
        $this->db->from('product_category');
        $this->db->where("ProductId",$ProductId);
        $categories=$this->db->get()->result();


        foreach($categories as $category){
            $where_id_pro="".'"'.$category->CategoryId.'"';
            $CategoryIds[]=$where_id_pro;
        }
        $CategoryIds=implode(',',$CategoryIds);
//       echo  $where='product_category.CategoryId IN('.$CategoryIds.') AND product_option.Qty > 0 AND product.IsDeleted=0';


        $where='product_category.CategoryId IN('.$CategoryIds.') AND product_option.Qty > 0 AND product.IsDeleted=0';
        //$where='product_option.Qty > 0 AND product.IsDeleted=0';
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->limit($limit);
        $this->db->where($where)->order_by('product_category.CategoryOrder','ASC')->group_by('product.ProductId');
        return $this->db->get()->result();
//        $d['related_products']= $this->db->get()->result();
//        p($this->db->last_query());
//          p($d['related_products']);
//        exit;
    }


    public function  get_new_arrivals($per_page=0,$page=0){

        $where='product_option.Qty > 0';
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->where($where);
        $this->db->group_by('product.ProductId');
        $this->db->order_by('product.ProductId', 'DESC');
        if($per_page!=0 && $page!=0 ){
        $this->db->limit($per_page,($page-1)*$per_page);
        }
        return $this->db->get()->result();
    }


    public function  get_deals($per_page=0,$page=0){
        $deal=PRODUCT_STATUS_DEAL;
        $where="product_option.Qty > 0 AND product.Type='$deal'";
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->where($where);
        $this->db->group_by('product.ProductId');
        $this->db->order_by('product.Order', 'ASC');
        if($per_page!=0 && $page!=0 ){
        $this->db->limit($per_page,($page-1)*$per_page);
        }
        return $this->db->get()->result();
    }

    public function  get_special_offers($per_page=0,$page=0){
        $special=PRODUCT_STATUS_SPECIAL;
        $where="product_option.Qty > 0 AND product.Type='$special'";
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->where($where);
        $this->db->group_by('product.ProductId');
        $this->db->order_by('product.Order', 'ASC');
        if($per_page!=0 && $page!=0 ){
        $this->db->limit($per_page,($page-1)*$per_page);
        }
        return $this->db->get()->result();
    }

    public function  get_gift_vouchers($per_page=0,$page=0){
        $gift_vouchers=PRODUCT_STATUS_GIFT_VOUCHERS;
        $where="product_option.Qty > 0 AND product.Type='$gift_vouchers'";
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->where($where);
        $this->db->group_by('product.ProductId');
        $this->db->order_by('product.Order', 'ASC');
        if($per_page!=0 && $page!=0 ){
        $this->db->limit($per_page,($page-1)*$per_page);
        }
        return $this->db->get()->result();
    }


    public function  get_all_products($per_page=0,$page=0){
//        $where="product_option.Qty > 0";
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
//        $this->db->where($where);
        $this->db->group_by('product.ProductId');
        $this->db->order_by('product.Order', 'ASC');
        if($per_page!=0 && $page!=0 ){
        $this->db->limit($per_page,($page-1)*$per_page);
        }
        return $this->db->get()->result();
    }



    public function  product_search($keyword,$per_page=0,$page=0){

        $where="product_option.Qty > 0";
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->where($where);
        $this->db->like('product.ProductTitle', $keyword, 'both');
        $this->db->or_like('product.ShortDescription', $keyword, 'both');
        $this->db->or_like('product.Description', $keyword, 'both');
        $this->db->group_by('product.ProductId');
        $this->db->order_by('product.Order', 'ASC');
        if($per_page!=0 && $page!=0 ){
        $this->db->limit($per_page,($page-1)*$per_page);
        }
        return $this->db->get()->result();
    }
}
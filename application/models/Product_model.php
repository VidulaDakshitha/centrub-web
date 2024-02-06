<?php
class Product_model extends MY_Model
{
    var $_table = "product",
        $primary_key = "ProductId";

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];

    var $has_one = [
        'category' => ['CategoryId', 'CategoryId'],
        'sub_category' => ['SubCategoryId', 'SubCategoryId', 'LEFT'],
        'brand' => ['BrandId', 'BrandId']
    ];



    public function get_related_prod($CategoryId,$ProductId)
    {
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount,brand.BrandTitle');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->join('brand', 'brand.BrandId = product.BrandId');
        $this->db->where('product.IsDeleted', 0);
        $this->db->where('product.Visible', 0);
        $this->db->where('product_category.CategoryId', $CategoryId);
        $this->db->where('product.ProductId !=', $ProductId);
        $this->db->where('product_option.OptionId', 1);
        $this->db->group_by('product.ProductId');
        $this->db->limit(5);
        $data = $this->db->get();
        return $data->result();
    }

    // =====================================================================================================================================
    // =====================================================================================================================================
    // =====================================================================================================================================
    // =====================================================================================================================================


    // PRODUCT DETAILS

    // Get Sizes for colour
    public function get_sizes_for_colour($ProductId, $ColourId)
    {
        $this->db->select('*');
        $this->db->from('product_option');
        $this->db->where('size.IsDeleted', 0);
        $this->db->where('product_option.ProductId', $ProductId);
        $this->db->where('product_option.Colour', $ColourId);
        $this->db->where('product_option.Qty>', 0);
        $this->db->join('size', 'product_option.Size = size.SizeId');
        $data = $this->db->get();
        return $data->result();
    }

    // Get Prices for Colour
    public function get_prices_for_colour($ProductId, $ColourId)
    {
        $this->db->select('*');
        $this->db->from('product_option');
        $this->db->where('product_option.ProductId', $ProductId);
        $this->db->where('product_option.Colour', $ColourId);
        $data = $this->db->get();
        return $data->result();
    }


    // Get Prices for size
    public function get_prices_for_size($ProductId, $SizeId, $ColourId)
    {
        $this->db->select('*');
        $this->db->from('product_option');
        $this->db->where('product_option.ProductId', $ProductId);
        $this->db->where('product_option.Size', $SizeId);
        $this->db->where('product_option.Colour', $ColourId);
        $data = $this->db->get();
        return $data->result();
    }

    public function get_products_colours($ProductId)
    {
        $this->db->select('*');
        $this->db->from('product_option');
        $this->db->where('product_option.ProductId', $ProductId);
        $this->db->where('product_option.Qty>', 0);
        $this->db->join('colour', 'product_option.Colour = colour.ColourId');
        $this->db->group_by("product_option.Colour");
        $this->db->order_by('product_option.OptionId', 'ASC');
        $data = $this->db->get();
        return $data->result();
    }

    public function get_product_sizes($ProductId)
    {
        $this->db->select('*');
        $this->db->from('product_option');
        $this->db->where('product_option.ProductId', $ProductId);
        $this->db->where('product_option.Qty>', 0);
        $this->db->join('size', 'product_option.Size = size.SizeId');
        $this->db->group_by("product_option.Size");
        $this->db->order_by('product_option.OptionId', 'ASC');
        $data = $this->db->get();
        return $data->result();
    }

    public function get_product_sizes_color($ProductId, $color)
    {
        $this->db->select('*');
        $this->db->from('product_option');
        $this->db->where('product_option.ProductId', $ProductId);
        $this->db->where('product_option.Colour', $color);
        $this->db->where('product_option.Qty>', 0);
        $this->db->join('size', 'product_option.Size = size.SizeId');
        $this->db->group_by("product_option.Size");
        $this->db->order_by('product_option.OptionId', 'ASC');
        $data = $this->db->get();
        return $data->result();
    }

    // =====================================================================================================================================
    // =====================================================================================================================================
    // =====================================================================================================================================
    // =====================================================================================================================================

    /* All Products*/
    public function  get_all_products($per_page = 0, $page = 0)
    {
        $where = "product.IsDeleted = 0 AND product.Visible = 0 AND product_option.OptionId = 1";
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount,brand.BrandTitle');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->join('brand', 'brand.BrandId = product.BrandId');
        $this->db->where($where);
        $this->db->group_by('product.ProductId');
        $this->db->order_by('product_category.CategoryOrder', 'ASC');
        $this->db->limit($per_page, $page);
        return $this->db->get()->result();
    }

    function get_products($limit = 0)
    {
        $where = "product.IsDeleted = 0 AND product.Visible = 0 AND product_option.OptionId = 1";
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount,brand.BrandTitle');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->join('brand', 'brand.BrandId = product.BrandId');
        $this->db->where($where);
        $this->db->group_by('product.ProductId');
        $this->db->order_by('product_category.CategoryOrder', 'ASC');
        if ($limit > 0) {
            $this->db->limit($limit);
        }
        return $this->db->get()->result();
    }

    /* Products Search*/
    public function  get_search_products($per_page = 0, $page = 0, $key, $sort = 0)
    {
        $where = "product.IsDeleted = 0 AND product.Visible = 0 AND product_option.OptionId = 1";
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount,brand.BrandTitle');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->join('brand', 'brand.BrandId = product.BrandId');
        // $this->db->join('product_keyword', 'product_keyword.ProductId = product_category.ProductId');
        $this->db->where($where);
        $this->db->like('product.ProductTitle', $key);
        // $this->db->or_like('product.Description', $key);
        $this->db->limit($per_page, ($page - 1) * 6);
        $this->db->group_by('product.ProductId');
        if($sort == 0){
            $this->db->order_by('product_category.CategoryOrder', 'ASC');
        }elseif($sort == 1){
            $this->db->order_by('product_option.Price', 'ASC');
        }elseif($sort == 2){
            $this->db->order_by('product_option.Price', 'DESC');
        }else{
            $this->db->order_by('product_category.CategoryOrder', 'ASC');
        }
        return $this->db->get()->result();
    }

    /* Products Category*/
    public function  get_category_products($per_page = 0, $page = 0, $categoryid, $sort = 0)
    {
        $where = 'product_category.CategoryId=' . $categoryid . '   AND product.IsDeleted = 0 AND product.Visible = 0 AND product_option.OptionId = 1';
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount,brand.BrandTitle');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->join('brand', 'brand.BrandId = product.BrandId');
        $this->db->where($where);
        $this->db->limit($per_page, ($page - 1) * 6);
        $this->db->group_by('product.ProductId');
        if($sort == 0){
            $this->db->order_by('product_category.CategoryOrder', 'ASC');
        }elseif($sort == 1){
            $this->db->order_by('product_option.Price', 'ASC');
        }elseif($sort == 2){
            $this->db->order_by('product_option.Price', 'DESC');
        }else{
            $this->db->order_by('product_category.CategoryOrder', 'ASC');
        }
        return $this->db->get()->result();
    }

    public function  get_subcategory_products($per_page = 0, $page = 0, $categoryid, $sort = 0)
    {
        $where = 'product_category.CategoryId=' . $categoryid . '   AND product.IsDeleted = 0 AND product.Visible = 0 AND product_option.OptionId = 1';
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount,brand.BrandTitle');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->join('brand', 'brand.BrandId = product.BrandId');
        $this->db->where($where);
        $this->db->limit($per_page, ($page - 1) * 6);
        $this->db->group_by('product.ProductId');
        if($sort == 0){
            $this->db->order_by('product_category.SubCategoryOrder', 'ASC');
        }elseif($sort == 1){
            $this->db->order_by('product_option.Price', 'ASC');
        }elseif($sort == 2){
            $this->db->order_by('product_option.Price', 'DESC');
        }else{
            $this->db->order_by('product_category.SubCategoryOrder', 'ASC');
        }
        return $this->db->get()->result();
    }

    public function  get_second_subcategory_products($per_page = 0, $page = 0, $categoryid, $sort = 0)
    {
        $where = 'product_category.CategoryId=' . $categoryid . '   AND product.IsDeleted = 0 AND product.Visible = 0 AND product_option.OptionId = 1';
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount,brand.BrandTitle');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->join('brand', 'brand.BrandId = product.BrandId');
        $this->db->where($where);
        $this->db->limit($per_page, ($page - 1) * 6);
        $this->db->group_by('product.ProductId');
        if($sort == 0){
            $this->db->order_by('product_category.SecondSubCategoryOrder', 'ASC');
        }elseif($sort == 1){
            $this->db->order_by('product_option.Price', 'ASC');
        }elseif($sort == 2){
            $this->db->order_by('product_option.Price', 'DESC');
        }else{
            $this->db->order_by('product_category.SecondSubCategoryOrder', 'ASC');
        }
        return $this->db->get()->result();
    }

    public function get_products_color_image($product_id, $color_id)
    {
        $this->db->select('ProductOptionId, ColorImage');
        $this->db->where('ProductId', $product_id);
        $this->db->where('Colour', $color_id);
        $this->db->limit(1);
        $data = $this->db->get('product_option');
        return $data->row();
    }

    public function get_default_product_image($ProductId)
    {
        $this->db->select('Image, MoreImage');
        $this->db->where('ProductId', $ProductId);
        $data = $this->db->get('product');
        return $data->row();
    }

    public function get_other_products($option_id, $product_id)
    {
        $this->db->where('ProductId', $product_id);
        $this->db->select('ColorImage');
        $this->db->where('ProductOptionId!=', $option_id);
        $data = $this->db->get('product_option');
        return $data->result();
    }

    public function get_products_filter($brand, $low, $high)
    {
        $this->db->cache_on();
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount,brand.BrandTitle');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->join('brand', 'brand.BrandId = product.BrandId');
        $this->db->where('product_option.Price<=', $high);
        $this->db->where('product_option.Price>=', $low);
        $this->db->where_in('product.BrandId', $brand);
        $this->db->where('product_option.OptionId', 1);
        $this->db->group_by('product.ProductId');
        $this->db->order_by('product_category.CategoryOrder', 'ASC');
        return $this->db->get()->result();
    }

    public function get_products_filter_limit($brand, $low, $high, $per_page = 0, $page = 0, $sort = 0)
    {
        $this->db->cache_on();
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount,brand.BrandTitle');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->join('brand', 'brand.BrandId = product.BrandId');
        $this->db->where('product_option.Price<=', $high);
        $this->db->where('product_option.Price>=', $low);
        $this->db->where_in('product.BrandId', $brand);
        $this->db->where('product_option.OptionId', 1);
        $this->db->group_by('product.ProductId');
        if($sort == 0){
            $this->db->order_by('product_category.CategoryOrder', 'ASC');
        }elseif($sort == 1){
            $this->db->order_by('product_option.Price', 'ASC');
        }elseif($sort == 2){
            $this->db->order_by('product_option.Price', 'DESC');
        }else{
            $this->db->order_by('product_category.CategoryOrder', 'ASC');
        }
        $this->db->limit($per_page, ($page - 1) * 6);
        return $this->db->get()->result();
    }

    public function get_products_details($product_id)
    {
        $this->db->select('brand.BrandTitle, product.ProductTitle, product.Image, product.ShortDescription, product.Description, product_option.*');
        $this->db->from('product');
        $this->db->join('brand', 'brand.BrandId=product.BrandId');
        $this->db->join('product_option', 'product_option.ProductId=product.ProductId');
        $this->db->where('product.ProductId', $product_id);
        $this->db->where('product_option.OptionId', 1);
        $this->db->group_by('product.ProductId');
        // $this->db->order_by('product_category.CategoryOrder', 'ASC');
        $data = $this->db->get();
        return $data->row();
    }

    public function get_all_products_com()
    {
        $this->db->where('IsDeleted', 0);
        $this->db->order_by("Order", "ASC");
        $data = $this->db->get('product');
        return $data->result();
    }

    public function get_color_items($product_id)
    {
        $this->db->select('colour.ColourTitle');
        $this->db->from('product_option');
        $this->db->join('colour', 'colour.ColourId=product_option.Colour');
        $this->db->where('product_option.ProductId', $product_id);
        $this->db->group_by('product_option.Colour');
        $data = $this->db->get();
        return $data->result();
    }

    function updateVisibility($post, $id)
    {
        $this->db->where($id);
        return $this->db->update('product', $post);
    }
    
    function updateNew($post, $id)
    {
        $this->db->where($id);
        return $this->db->update('product', $post);
    }
    
    function updateOutDefault($post, $ProductId)
    {
        $where = 'product_option.ProductId=' . $ProductId . ' AND product_option.OptionId = 1';
        $this->db->where($where);
        return $this->db->update('product_option', $post);
    }

    function updateDefault($post, $id)
    {
        $this->db->where($id);
        return $this->db->update('product_option', $post);
    }
}

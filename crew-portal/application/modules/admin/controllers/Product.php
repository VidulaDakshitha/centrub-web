<?php

include_once APPPATH . "core/MY_Controller.php";

class Product extends MY_Controller
{
    var $page = "product";
    var $img_width = 255;
    var $img_height = 373;

    function __construct()
    {
        parent::__construct();
        $this->load->model('Product_model', 'model');
        $this->load->model('Category_model', 'category');
        $this->load->model('Brand_model', 'brand');
        $this->load->model('Subcategory_model', 'sub_cate');
        $this->load->model('Secondsubcategory_model', 'second_sub_cate');
        $this->load->model('Option_model', 'option');
        $this->controller = get_class();
    }

    function create()
    {
        $this->obj = $this->model->get_all_fields();
        $d = [
            'page' => "$this->page/form",
            'obj' => $this->obj
        ];
        $this->_form($d);
    }

    function alpha_dash_space($str)
    {
//        return ( ! preg_match("/^([-a-z0-9_ ])+$/i", $str)) ?  FALSE : TRUE;
        if(! preg_match("/^([-a-z0-9_ ])+$/i", $str)){
            $this->form_validation->set_message('alpha_dash_space', 'The {field} field may only contain alpha-numeric characters,dash and spaces.');
            return FALSE;
        }else{
            return TRUE;
        }
    }

    function _form(&$d, $_id = 0)
    {

//        $this->form_validation->set_rules("form[MainSiteId]","Main Site Category","required");
//        $this->form_validation->set_rules("form[CategoryId]", "Category Name", "required");
//        $this->form_validation->set_rules("form[ProductTitle]", "Product Title", "required|callback_alpha_dash_space");
//        $this->form_validation->set_rules("form[Type]", "Product Type", "required");
//        $this->form_validation->set_rules("form[Weight]", "Product Weight", "required|decimal");

        $this->form_validation->set_rules("form[ProductTitle]", "Product Title", "required");
        $this->form_validation->set_rules("form[ShortDescription]","Short Description","required");
        $this->form_validation->set_rules("form[Description]","Description","required");
        $this->form_validation->set_rules("form[BrandId]", "Brand Name", "required");
        $this->form_validation->set_rules("formcat[category]", "Product Category", "required");
        $this->form_validation->set_rules("form[Image]", "Product Image", "required");

//        if($this->input->post('form[PriceRangeFrom]')){
//            $this->form_validation->set_rules("form[PriceRangeTo]", "Price", "required|decimal");
//            $this->form_validation->set_rules("form[PriceRangeFrom]", "Discount Price", "required|decimal|less_than[".$this->input->post('form[PriceRangeTo]')."]");
//        }


        if ($this->form_validation->run()) {

            $post = $this->input->post('form');
            $post['MoreImage'] = json_encode($this->input->post('image'));
            $this->db->trans_begin();
            if ($_id) {

                if($this->input->post('formcat[category]')){

                    $this->delete_product_category($_id);   //before save data delete all data where ProductId

                    // add multiple category
                    $category_list=$this->input->post('formcat[category]');
                    foreach($category_list as $k=> $catList){
                        $catdata[] = [
                            'ProductId' => $_id,
                            'CategoryId' => $catList
                        ];
                    }

                    $this->db->insert_batch('product_category', $catdata);
                }
                $this->model->update($_id, $post);

            } else {

                $this->model->insert($post);
                $insert_id = $this->model->insert_id();

                // add multiple category
                $category_list=$this->input->post('formcat[category]');
                foreach($category_list as $k=> $catList){
                    $catdata[] = [
                        'ProductId' => $insert_id,
                        'CategoryId' => $catList
                    ];
                }

                $this->db->insert_batch('product_category', $catdata);
            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' . (!$_id ? "Creation." : "Update.") . ' Failure !!! </strong>']);
            } else {
                $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Product Successfully ' . (!$_id ? "Created." : "Updated.") . '</strong>']);
                $this->db->trans_commit();
            }

            redirect(current_url());
        }

        $d['categories'] = $this->category->order_by('Order','ASC')->get_all();
        $d['subcategories'] = $this->sub_cate->get_all();
        $d['secondsubcategories'] = $this->second_sub_cate->get_all();
        $d['brands'] = $this->brand->get_all();


        $this->view($d);
    }



    function edit($_id = 0)
    {
        if ($_id) {

            // get multiple category product wise
            $result = $this->getCategoryData($_id);
            foreach($result as $k=> $row ){
                $catdata[] = [
                    'CategoryId' => $row->CategoryId
                ];
            }

            $d = [
                'page' => "$this->page/form",
                'obj' => $this->model->get($_id),
                'catdata' => $catdata,
            ];

//            p($catdata);
//            p($d['catdata']);exit;

            $this->_form($d, $_id);
        } else {
            $this->index();
        }
    }

    function index()
    {
        $d = [
            'page' => "$this->page/index",
//            'records' => $this->model->join('category')->join('sub_category')
//                ->fields("{$this->model->table()}.* , CategoryTitle,{$this->sub_cate->table()}.SubCategoryTitle ")
//                ->get_all()
        'records' => $this->model->join('brand')
                ->fields("{$this->model->table()}.* , BrandTitle")
                ->get_all()
//            'records' => $this->model->limit(18)->get_all()
        ];
//        p($this->db->last_query());exit;
        $this->view($d);
    }

    function delete($_id = 0)
    {
        $this->model->delete($_id);
        $this->db->delete('product_option', array('ProductId'=>$_id));
        redirect(base_url("admin/$this->controller"));
    }

    function getCategoryData($id){
        $where='ProductId='.$id;
        $result = $this->db->get_where('product_category', $where)->result();
        return $result;
    }

    function delete_product_category($_id){
        $this->db->trans_begin();
        $this->db
            ->where_in('ProductId', $_id)
            ->delete('product_category');

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
     } else {
            $this->db->trans_commit();
        }

    }

    function search_product_option($_id){
        $where='ProductId='.$_id;
//        $result = $this->db->get_where('product_option', $where)->result();

        $this->db->select('product_option.*,OptionTitle');
        $this->db->from('product_option');
        $this->db->join('option', 'product_option.OptionId = option.OptionId');
        $this->db->where($where);
        $result = $this->db->get()->result();

//        p($result);
//        p($this->db->last_query());exit;

        return $result;

    }

    function search_one_product_option($_id){
        $where='ProductOptionId='.$_id;
        $result = $this->db->get_where('product_option', $where)->row();
        return $result;
    }

    function option($_id){
        //DiscountType = 1 => Percentage
        //DiscountType = 2 => Float


        if($this->input->post('form')){


               $productId=$this->input->post('form[ProductId]');
               $product=$this->model->get($productId);
//            p($result);
//            p($this->db->last_query());
//            exit;

            $this->form_validation->set_rules("form[OptionId]", "Option Title", "required");
            $this->form_validation->set_rules("form[ReorderLevel]", "Re-order Level", "required|numeric");
            $this->form_validation->set_rules("form[Price]","Price","required|decimal");
            $this->form_validation->set_rules("form[Qty]","Qty","required|numeric");
            if($product->Type!=PRODUCT_STATUS_GIFT_VOUCHERS){
            $this->form_validation->set_rules("form[DiscountValue]", "Discount Value", "required|decimal");

            if($this->input->post('form[DiscountValue]')){
                $this->form_validation->set_rules("form[DsiscountStartDate]", "Discount Start Date", "required");
                $this->form_validation->set_rules("form[DsiscountExpireDate]", "Discount Expire Date", "required");
            }
            }


            if ($this->form_validation->run()) {

                $where='OptionId='.$this->input->post('form[OptionId]').' AND ProductId='.$this->input->post('form[ProductId]');
                $result = $this->db->get_where('product_option', $where)->row();

                if(isset($result)){
                    $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> This product has selected option </strong>']);

                }else {

                    $post = $this->input->post('form');

                    $product_price = $this->input->post('form[Price]');
                    $discount_type = $this->input->post('form[DiscountType]');
                    $discount_value = $this->input->post('form[DiscountValue]');

                    if (($discount_type == 1 AND $discount_value >= 100.00) || ($discount_type == 2 AND $discount_value > $product_price)) {
                        $this->session->set_flashdata('notification', ["alert" => "warning", "text" => '<strong> Check Discount Data Section </strong>']);
                    } else {
                        $this->db->trans_begin();

                        $this->db->insert('product_option', $post);

                        if ($this->db->trans_status() === FALSE) {
                            $this->db->trans_rollback();
                            $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' . (!$_id ? "Creation." : "Update.") . ' Failure !!! </strong>']);
                        } else {
                            $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Product Option Successfully Created </strong>']);
                            $this->db->trans_commit();
                            redirect(base_url("admin/$this->controller/option/" . $_id));
                        }
                    }

                }


            }


        }
        $d = [
            'page' => "$this->page/optionform",
            'obj' => $this->obj,
            'records' => $this->model->get($_id),
            'avaOption'=>$this->search_product_option($_id)
        ];

        $d['options'] = $this->option->get_all();


//        p($d);exit;
        $this->view($d);
    }

    function option_edit($_id){
//        p($this->input->post('form[DiscountValue]'));exit;
//        p($_id);
        $option_id=$this->uri->segment(5);
//        exit;

        if($this->input->post('form')){

//            $this->form_validation->set_rules("form[OptionId]", "Option Title", "required|is_unique[product_option.OptionId]");
            $this->form_validation->set_rules("form[ReorderLevel]", "Re-order Level", "required|numeric");
            $this->form_validation->set_rules("form[Price]","Price","required|decimal");
            $this->form_validation->set_rules("form[Qty]","Qty","required|numeric");
            $this->form_validation->set_rules("form[DiscountValue]", "Discount Value", "required|decimal");

            if($this->input->post('form[DiscountValue]')){
                $this->form_validation->set_rules("form[DsiscountStartDate]", "Discount Start Date", "required");
                $this->form_validation->set_rules("form[DsiscountExpireDate]", "Discount Expire Date", "required");
            }

            if ($this->form_validation->run()) {
                $post = $this->input->post('form');

                $product_price=$this->input->post('form[Price]');
                $discount_type=$this->input->post('form[DiscountType]');
                $discount_value=$this->input->post('form[DiscountValue]');

                if(($discount_type==1 AND $discount_value>=100.00) || ($discount_type==2 AND $discount_value > $product_price)){
                    $this->session->set_flashdata('notification', ["alert" => "warning", "text" => '<strong> Check Discount Data Section </strong>']);
                }else {
                    $this->db->trans_begin();

//                $this->db->update('product_option', $post);
                    $this->db->update('product_option', $post, "ProductOptionId =" . $option_id);

                    if ($this->db->trans_status() === FALSE) {
                        $this->db->trans_rollback();
                        $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' . (!$_id ? "Creation." : "Update.") . ' Failure !!! </strong>']);
                    } else {
                        $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Product Option Successfully Updated </strong>']);
                        $this->db->trans_commit();
                        redirect(base_url("admin/$this->controller/option/" . $_id));
                    }
                }

            }
        }

        $d = [
            'page' => "$this->page/optionform",
            'obj' => $this->search_one_product_option($option_id),
            'records' => $this->model->get($_id),
            'avaOption'=>$this->search_product_option($_id)
        ];

//        p($d);exit;
        $d['options'] = $this->option->get_all();

        $this->view($d);

    }

    function option_delete($id){
        $option_id=$this->uri->segment(5);
        $this->db->delete('product_option', array('ProductOptionId' => $option_id,'ProductId'=>$id));
//        p($this->db->last_query());exit;
//        redirect(base_url("admin/$this->controller"));
        redirect(base_url("admin/$this->controller/option/".$id));
    }

    function getCategory(){
        $d = [
            'records' =>$this->db->from('category')->where('MainSiteId = '.$this->input->post('id').'')->get()->result_array()
        ];

        echo json_encode($d['records']);
    }

    function getSubCategory(){


        $d = [
            'records' =>$this->db->from('sub_category')->where('CategoryId = '.$this->input->post('id').'')->get()->result_array()
        ];

//        p($this->db->last_query());


        echo json_encode($d['records']);
    }

    function rearrange()
    {

        $d = [
            'page' => "$this->page/rearrange",
//            'records' => $this->model->join('category')->join('sub_category')
//                ->fields("{$this->model->table()}.* , CategoryTitle,{$this->sub_cate->table()}.SubCategoryTitle")->order_by("Order", "ASC")
//                ->get_all()
        'records' => $this->model->join('brand')
                ->fields("{$this->model->table()}.* , BrandTitle")->order_by("Order", "ASC")
                ->get_all()
//            'records' => $this->model->limit(18)->get_all()
        ];
//        $d = [
//            'page' => "$this->page/rearrange",
//            'record' => $this->model->order_by("Order", "ASC")->get_all()
//        ];
//        p($this->db->last_query());
        $this->_form($d);

    }

    function categoryRearrange(){

        $d = [
            'page' => "$this->page/categoryrearrange",
        ];

        if($this->input->post('form')){

            $this->form_validation->set_rules("form[CategoryId]", "Select Category Name", "required");

            if ($this->form_validation->run()) {

                $CategoryId=$this->input->post('form[CategoryId]');

                $d['today']=date('Y-m-d');
                $temp_CategoryId='c-'.$CategoryId;
                $where="CategoryId=".'"'.$temp_CategoryId.'"';

                $where_id_pro="".'"'.$temp_CategoryId.'"';

                $where='product_category.CategoryId='.$where_id_pro.'';
                $this->db->select('product.*,product_option.*,product_category.*,OptionTitle');
                $this->db->from('product_category');
                $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
                $this->db->join('product', 'product.ProductId = product_category.ProductId');
                $this->db->join('option', 'option.OptionId = product_option.OptionId');
                $this->db->where($where)->order_by('product_category.CategoryOrder','ASC')->group_by('product.ProductId');
                $d['records'] = $this->db->get()->result();

                $d['cat_id']=$temp_CategoryId;


            }

        }

        $this->_form($d);

    }


}
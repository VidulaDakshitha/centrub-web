<?php

include_once APPPATH . "core/MY_Controller.php";

class BestSellers extends MY_Controller
{
    var $page = "best_seller_product";
    var $img_width = 870;
    var $img_height = 304;

    function __construct()
    {
        parent::__construct();
        $this->load->model('BestSellers_model', 'model');
        $this->load->model('Product_model', 'product');
//        $this->load->model('Brand_model', 'brand');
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

    function _form(&$d, $_id = 0)
    {


        $this->form_validation->set_rules("BestSellers[]", "Best Sellers Products", "required");
      //  $this->form_validation->set_rules("form[Url]", "Category Url", "required");


        if ($this->form_validation->run()) {

            $post = $this->input->post('BestSellers');

            $this->db->trans_begin();
            if ($_id) {

                $this->model->update($_id, $post);

            } else {
                 // p( $post);exit;
                $this->model->delete_all();
                foreach($post as $key => $value){
                    $intdata=['ProductId'=>$value];
                    $this->model->insert($intdata);
                }


            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' . (!$_id ? "Creation." : "Update.") . ' Failure !!! </strong>']);
            } else {
                $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Best Sellers Products Successfully ' . (!$_id ? "Updated." : "Updated.") . '</strong>']);
                $this->db->trans_commit();
            }
            redirect(current_url());
        }


        $this->view($d);
    }

    function edit($_id = 0)
    {
        if ($_id) {
            $d = [
                'page' => "$this->page/form",
                'obj' => $this->model->get($_id)
            ];
            $this->_form($d, $_id);
        } else {
            $this->index();
        }
    }

    function index()
    {
        $selectedProducts=array();
        $records=$this->model->order_by("Order", "ASC")->get_all();
        foreach($records as $record){
            $selectedProducts[]=$record->ProductId;
        }
        //$this->db->select('*,a.CategoryTitle as aCategoryTitle');
        //$this->db->join('category as a', 'category.ParentId=a.CategoryID','left');
        $d = [
            'page' => "$this->page/form",
            'selectedProducts' =>$selectedProducts,
            'Products' =>$this->product->order_by("Order", "ASC")->get_all(),
        ];
        $this->_form($d);
    }

    function delete($_id = 0)
    {
        $dependencies=$this->model->check_dependencies($_id);
        if($dependencies){
            $this->session->set_flashdata('deletemsg', "Sorry !! Cannot delete  a parent Category!");
            redirect(base_url("admin/$this->controller"));
        }else{
            $this->model->delete($_id);
            redirect(base_url("admin/$this->controller"));
        }
    }

    function rearrange()
    {
        $this->db->select('*,p.ProductId as pProductId, p.Order as pOrder,best_sellers_product.Order as tOrder');
        $this->db->join('product as p','p.ProductId=best_sellers_product.ProductId');
        $d = [
            'page' => "$this->page/rearrange",
            'records' => $this->model->order_by("best_sellers_product.Order", "ASC")->get_all()
        ];
       // p($this->db->last_query());
       // p($d['record']);
      //  exit;
        $this->_form($d);

    }



}
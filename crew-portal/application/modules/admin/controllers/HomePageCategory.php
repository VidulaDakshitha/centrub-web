<?php

include_once APPPATH . "core/MY_Controller.php";

class HomePageCategory extends MY_Controller
{
    var $page = "home_page_category";
    var $img_width = 870;
    var $img_height = 304;

    function __construct()
    {
        parent::__construct();
        $this->load->model('HomePageCategory_model', 'model');
        $this->load->model('Product_model', 'product');
        $this->load->model('Category_model', 'category');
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


        $this->form_validation->set_rules("NewArrivals[]", "New Arrivals Category", "required");
      //  $this->form_validation->set_rules("form[Url]", "Category Url", "required");


        if ($this->form_validation->run()) {

            $post = $this->input->post('NewArrivals');

            $this->db->trans_begin();
            if ($_id) {

                $this->model->update($_id, $post);

            } else {
                 // p( $post);exit;
                //$this->model->delete_all();

                    $intdata=['CategoryId'=>$post];
                    $this->model->insert($intdata);



            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' . (!$_id ? "Creation." : "Update.") . ' Failure !!! </strong>']);
            } else {
                $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Category Successfully ' . (!$_id ? "Updated." : "Updated.") . '</strong>']);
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
        $selectedCategories=array();
        $records=$this->model->order_by("Order", "ASC")->get_all();
        foreach($records as $record){
            $selectedProducts[]=$record->ProductId;
            $selectedCategories[]=$record->CategoryId;
        }

        $this->db->select('*,c.CategoryId as cCategoryId, c.Order as cOrder');
        $this->db->join('category as c','c.CategoryId=home_page_category.CategoryId');
        $records=$this->model->order_by("home_page_category.Order", "ASC")->get_all();
//         p($this->db->last_query());
//         p($records);
//          exit;
        //$this->db->select('*,a.CategoryTitle as aCategoryTitle');
        //$this->db->join('category as a', 'category.ParentId=a.CategoryID','left');
        $d = [
            'page' => "$this->page/form",
            'selectedProducts' =>$selectedProducts,
            'selectedCategories' =>$selectedCategories,
            'records' => $records,
            'Products' =>$this->product->order_by("Order", "ASC")->get_all(),
            'Categories' =>$this->category->order_by("Order", "ASC")->get_all(),
        ];
        $this->_form($d);
    }

    function delete($_id = 0)
    {

            $this->model->delete($_id);
            redirect(base_url("admin/$this->controller"));

    }

    function rearrange()
    {
        $this->db->select('*,c.CategoryId as cCategoryId, c.Order as cOrder,new_arrivals.Order as tOrder');
        $this->db->join('category as c','c.CategoryId=new_arrivals.CategoryId');
        $d = [
            'page' => "$this->page/rearrange",
            'records' => $this->model->order_by("new_arrivals.Order", "ASC")->get_all()
        ];
       // p($this->db->last_query());
       // p($d['record']);
      //  exit;
        $this->_form($d);

    }



}
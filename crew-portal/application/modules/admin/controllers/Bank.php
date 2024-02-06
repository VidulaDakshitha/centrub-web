<?php

include_once APPPATH . "core/MY_Controller.php";

class Bank extends MY_Controller
{
    var $page = "bank";
    var $img_width = 150;
    var $img_height = 100;

    function __construct()
    {
        parent::__construct();
        $this->load->model('Bank_model', 'model');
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



        $this->form_validation->set_rules("form[BankName]", "Bank Name", "required");
        $this->form_validation->set_rules("form[ConvenienceRate]", "Convenience Rate", "required|decimal");
        $this->form_validation->set_rules("form[CProRate]", "Credit Card Promotion Rate", "decimal");

        if($this->input->post('form[CProRate]')){
            $this->form_validation->set_rules("form[CProStartDate]", "Credit Card Promotion Start Date", "required");
            $this->form_validation->set_rules("form[CProExpireDate]", "Credit Card Promotion Expire Date", "required");
        }


        $this->form_validation->set_rules("form[DProRate]", "Debit Card Promotion Rate", "decimal");

        if($this->input->post('form[DProRate]')){
            $this->form_validation->set_rules("form[DProStartDate]", "Debit Card Promotion Start Date", "required");
            $this->form_validation->set_rules("form[DProExpireDate]", "Debit Card Promotion Expire Date", "required");
        }

//

        if ($this->form_validation->run()) {

            $post = $this->input->post('form');
            $post['MoreImage'] = json_encode($this->input->post('image'));
            $this->db->trans_begin();
            if ($_id) {

                $this->model->update($_id, $post);

            } else {
                //  p( $post);exit;
                $this->model->insert($post);

            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' . (!$_id ? "Creation." : "Update.") . ' Failure !!! </strong>']);
            } else {
                $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Successfully ' . (!$_id ? "Created." : "Updated.") . '</strong>']);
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



//            p($d);exit;
            $this->_form($d, $_id);
        } else {
            $this->index();
        }
    }

    function index()
    {
        $d = [
            'page' => "$this->page/index",
//            'records' => $this->model->join('mediacom')->join('country')->join('city')
//                ->fields("{$this->model->table()}.* , MediaComTitle,CountryTitle ,CityTitle  ")->order_by("Order", "ASC")
//                ->get_all()
            'records' => $this->model->get_all()
        ];

//        p($this->db->last_query());
//        exit;
        $this->view($d);
    }

    function delete($_id = 0)
    {
        $this->model->delete($_id);
        redirect(base_url("admin/$this->controller"));
    }

    function rearrange()
    {

        $d = [
            'page' => "$this->page/rearrange",
            'records' => $this->model->join('mediacom')->join('country')->join('city')
                ->fields("{$this->model->table()}.* , MediaComTitle,CountryTitle ,CityTitle  ")->order_by("Order", "ASC")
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
    function getCity(){
        $d = [
            'records' =>$this->db->from('city')->where('CountryId = '.$this->input->post('id').'')->get()->result_array()
        ];

        echo json_encode($d['records']);
    }

}
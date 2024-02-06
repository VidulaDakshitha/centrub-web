<?php

include_once APPPATH . "core/MY_Controller.php";

class Delivery extends MY_Controller
{
    var $page = "delivery";
    var $img_width = 150;
    var $img_height = 100;

    function __construct()
    {
        parent::__construct();
        $this->load->model('Delivery_model', 'model');
        $this->load->model('Media_company_model', 'company');
        $this->load->model('Country_model', 'country');
        $this->load->model('City_model', 'city');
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



        $this->form_validation->set_rules("form[MediaComId]", "Delivery Company", "required");
        $this->form_validation->set_rules("form[CountryId]", "Country", "required");
        $this->form_validation->set_rules("form[CityId]", "City", "required");
        $this->form_validation->set_rules("form[DeliveryPrice]", "Price", "required|decimal");
        $this->form_validation->set_rules("form[FromWeight]", "From Weight", "required|numeric");
        $this->form_validation->set_rules("form[ToWeight]", "To Weight", "required|numeric");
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

        $d['companies'] = $this->company->get_all();
        $d['countries'] = $this->country->get_all();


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
            'records' => $this->model->join('mediacom')->join('country')->join('city')
                ->fields("{$this->model->table()}.* , MediaComTitle,CountryTitle ,CityTitle  ")->order_by("Order", "ASC")
                ->get_all()
//            'records' => $this->model->limit(18)->get_all()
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
<?php

include_once APPPATH . "core/MY_Controller.php";

class City extends MY_Controller
{
    var $page = "city";
    var $img_width = 400;
    var $img_height = 400;

    function __construct()
    {
        parent::__construct();
        $this->load->model('City_model', 'model');
        $this->load->model('Country_model', 'country');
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



        $this->form_validation->set_rules("form[CountryId]", "Country", "required");
        $this->form_validation->set_rules("form[CityTitle]", "City Title", "required");
//        $this->form_validation->set_rules("form[MainSiteId]", "Main Site Category", "required");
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
                $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> City Successfully ' . (!$_id ? "Created." : "Updated.") . '</strong>']);
                $this->db->trans_commit();
            }

            redirect(current_url());
        }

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
            'records' => $this->model->join('country')
                ->fields("{$this->model->table()}.* , CountryTitle   ")
                ->get_all()
//            'records' => $this->model->limit(18)->get_all()
        ];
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
            'records' => $this->model->join('country')
                ->fields("{$this->model->table()}.* , CountryTitle   ")->order_by("Order", "ASC")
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
    function getCategory(){
        $d = [
            'records' =>$this->db->from('category')->where('MainSiteId = '.$this->input->post('id').'')->get()->result_array()
        ];

        echo json_encode($d['records']);
    }

}
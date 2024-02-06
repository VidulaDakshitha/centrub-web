<?php

include_once APPPATH . "modules/admin/core/MY_Controller.php";

class Language extends MY_Controller
{
    var $page = "language";
    var $img_width = 150;
    var $img_height = 100;

    function __construct()
    {
        parent::__construct();
        $this->load->model('Language_model', 'model');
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


        $this->form_validation->set_rules("form[LanguageTitle]", "Language Title", "required");
       // $this->form_validation->set_rules("form[Image]","Country Image","required");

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
//            p($this->db->last_query());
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

//        header("Content-type: application/vnd.ms-word");
//        header("Content-Disposition: attachment;Filename=document_name.doc");
//        echo "<html>";
//        echo "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=Windows-1252\">";
//        echo "<body>";
//        echo "<b>My first document</b>";
//        echo "</body>";
//        echo "</html>";
//        exit;

        $d = [
            'page' => "$this->page/index",
            'records' => $this->model->get_all()
        ];
//        p($this->db->last_query());
        $this->_form($d);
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
            'record' => $this->model->order_by("Order", "ASC")->get_all()
        ];
        $this->_form($d);

    }


}
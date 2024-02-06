<?php

include_once APPPATH . "modules/admin/core/MY_Controller.php";

class Foreign extends MY_Controller
{
    var $page = "foreign";
    var $img_width = 450;
    var $img_height = 450;
    var $thumb_width = 120;
    var $thumb_height = 120;

    function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('Foreign_model', 'model');
        $this->load->model('User_model', 'userf');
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

//        p($this->input->post('form[Type]'));exit;

        $this->form_validation->set_rules("form[Name]", "Name", "required");
//        $this->form_validation->set_rules("form[Image]","Foreign Principal Image","required");
        if ($_id) {
            $this->form_validation->set_rules('form[Email]', 'Email', "trim|required|is_unique_update[foreign.Email.ForeignId.$_id]",
                array('is_unique_update' => 'Already have an account,Contact Admin')
            );
        }else{
            $this->form_validation->set_rules('form[Email]', 'Email', 'trim|required|valid_email|is_unique[foreign.Email]',
                array('is_unique' => 'Already have an account,Contact Admin')
            );
        }
        $this->form_validation->set_rules("form[Password]","Password","trim|required|min_length[6]|max_length[12]");
        $this->form_validation->set_rules("form[MatchPassword]","Re-type Password","trim|required|matches[form[Password]]");

        if ($this->form_validation->run()) {

            $post = $this->input->post('form');
            unset($post['MatchPassword']);
//            $post['MoreImage'] = json_encode($this->input->post('image'));
            $this->db->trans_begin();
            if ($_id) {

                $foreign_data=$this->model->get($_id);

                $foreign_data_user=$this->userf->get_many_by(['Username'=>$foreign_data->Email]);
//                p($foreign_data->Email);

                $data = array(
                    'Name' => $this->input->post('form[Name]'),
                    'Username' => $this->input->post('form[Email]'),
                    'Password' => sha1($this->input->post('form[Password]'))
                );

                $this->db->where('Type', 999);
                $this->db->where('Name', $foreign_data_user[0]->Name);
                $this->db->where('Username', $foreign_data_user[0]->Username);
                $this->db->update('user_tab', $data);

//                p($foreign_data);
//                p($this->db->last_query());exit;

                $this->model->update($_id, $post);

            } else {
                //  p( $post);exit;
                $data = array(
                    'Type' => 999,
                    'Name' => $this->input->post('form[Name]'),
                    'Username' => $this->input->post('form[Email]'),
                    'Password' => sha1($this->input->post('form[Password]'))
                );

                $this->db->insert('user_tab', $data);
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
            $this->_form($d, $_id);
        } else {
            $this->index();
        }
    }

    function index()
    {
        $d = [
            'page' => "$this->page/index",
            'records' => $this->model->get_all()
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
        $d = [
            'page' => "$this->page/rearrange",
            'record' => $this->model->order_by("Order", "ASC")->get_all()
        ];
        $this->_form($d);

    }

    function custom_upload(){
        $this->img_width = 20;
        $this->img_height = 20;
        $this->thumb_width = 20;
        $this->thumb_height = 20;
        $this->do_upload();
    }

}
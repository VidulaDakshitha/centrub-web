<?php

include_once APPPATH . "core/MY_Controller.php";

class Transaction extends MY_Controller
{
    var $page = "transaction";


    function __construct()
    {
        parent::__construct();
        $this->load->model('Transaction_model', 'model');
        $this->load->model('City_model','city');
        $this->load->model('Country_model','country');
        $this->load->model('Delivery_model','delivery');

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


        $this->form_validation->set_rules("form[BlogTitle]", "Blog Title", "required");
        $this->form_validation->set_rules("form[Image]", "Blog Image", "required");
        $this->form_validation->set_rules("form[Description]", "Description", "required");
        $this->form_validation->set_rules("form[ShortDescription]", "Short Description", "required");

        if ($this->form_validation->run()) {

            $post = $this->input->post('form');
            $post['MoreImage'] = json_encode($this->input->post('image'));
            $this->db->trans_begin();
            if ($_id) {
                $this->model->update($_id, $post);
            } else {
                $this->model->insert($post);
            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' . (!$_id ? "Creation." : "Update.") . ' Failure !!! </strong>']);
            } else {
                $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Event Successfully ' . (!$_id ? "Created." : "Updated.") . '</strong>']);
                $this->db->trans_commit();
            }
            redirect(current_url());
        } else {
            if ($this->input->post()) {
                $d['obj'] = (object)$this->input->post('form');
                $d['obj']->MoreImage = json_encode($this->input->post('image'));
            }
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
            'records' => $this->model->order_by("OrderId", "DESC")->get_all()
        ];
//        p($this->db->last_query());
        $this->_form($d);
    }

    function dispatch($order_id){

        $d = [
            'page' => "$this->page/view_order",
            'obj' => $this->obj,
            'records' => $this->model->get($order_id)
        ];
        $d['one_customer_city']=$this->city->get($d['records']->CityId);
        $d['one_customer_country']=$this->country->get($d['records']->CountryId);

        $d['delivery']=$this->delivery->join('mediacom')->join('country')->join('city')
            ->fields("{$this->delivery->table()}.* , MediaComTitle,CountryTitle ,CityTitle  ")->order_by("Order", "ASC")
            ->get($d['records']->DeliveryId);



        if($this->input->post('form')){

            $this->form_validation->set_rules("form[Comment]", "Comment", "required");
                if ($this->form_validation->run()) {

                    $this->db->trans_begin();


                    $data = array(
                        'Comment' => $this->input->post('form[Comment]'),
                        'Dispatch' => 1,
                    );

                    $this->db->where('OrderId', $order_id);
                    $this->db->update('order', $data);



                    if ($this->db->trans_status() === FALSE) {
                        $this->db->trans_rollback();
                        $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong>  Failure !!! </strong>']);
                    } else {
                        $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Product Dispatch Successfully ..! </strong>']);
                        $this->db->trans_commit();
                        redirect(base_url("admin/$this->controller"));
                    }
                }
        }


        $this->view($d);

//        p($order_id);
    }

    function cancel($order_id){

        $d = [
            'page' => "$this->page/cancel_order",
            'obj' => $this->obj,
            'records' => $this->model->get($order_id)
        ];
        $d['one_customer_city']=$this->city->get($d['records']->CityId);
        $d['one_customer_country']=$this->country->get($d['records']->CountryId);

        $d['delivery']=$this->delivery->join('mediacom')->join('country')->join('city')
            ->fields("{$this->delivery->table()}.* , MediaComTitle,CountryTitle ,CityTitle  ")->order_by("Order", "ASC")
            ->get($d['records']->DeliveryId);



        if($this->input->post('form')){

            $this->form_validation->set_rules("form[CommentCancel]", "Reverse Comment", "required");
            if ($this->form_validation->run()) {

                $this->db->trans_begin();


                $data = array(
                    'CommentCancel' => $this->input->post('form[CommentCancel]'),
                    'Cancel' => 1,
                );


                $cart=json_decode($d['records']->Cart);

                foreach ($cart as $items):
                    $this->db->set('Qty', 'Qty+'.$items->qty, FALSE);
                    $this->db->where('ProductOptionId', $items->product_option_id);
                    $this->db->update('product_option');
                endforeach;

//                p($this->db->last_query());

                $this->db->where('OrderId', $order_id);
                $this->db->update('order', $data);



                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong>  Failure !!! </strong>']);
                } else {
                    $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Product Reverse Successfully ..! </strong>']);
                    $this->db->trans_commit();
                    redirect(base_url("admin/$this->controller"));
                }
            }
        }


        $this->view($d);

//        p($order_id);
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

//    function do_upload_more_image(){
//        $this->img_width = 800;
//        $this->img_height = 960;
//        parent::do_upload();
//    }

}
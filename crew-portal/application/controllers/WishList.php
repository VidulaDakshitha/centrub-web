<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 10/18/2016
 * Time: 10:49 AM
 */
class WishList extends Front_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Product_model', 'product');
//        $this->load->model('Category_model', 'category');
//        $this->load->model('Subcategory_model', 'subcategory');

        $this->load->model('WishList_model', 'WishList');

        $this->load->helper("url");
        $this->load->library('pagination');

        $this->load->helper('download');
        $this->load->model('Bank_model', 'bank');

    }


    function index()
    {
        $Customer_Id=$this->session->front_user_main->CustomerId;
        if(empty($Customer_Id))  {
            redirect(base_url("User/Sing-In"));
        }
            $WishList=$this->WishList->get_all_wish_list();
        $d['today']=date('Y-m-d');
        $d['total_count'] = count($WishList);
        $config["base_url"] = base_url() . "Wish-Lists";
        $config["total_rows"] = count($WishList);
        $config["per_page"] = 12;
        $config["uri_segment"] = 2;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] = round($choice);
        $config["use_page_numbers"] = TRUE;
        $config['cur_tag_open'] = '<li class="active"><a>';
        $config['cur_tag_close'] = '</a></li>';
        $config["num_tag_open"] ='<li>';
        $config["num_tag_close"] ='</li>';
        $config["next_tag_open"] ='<li>';
        $config["next_tag_close"] ='</li>';
        $config["prev_tag_open"] ='<li>';
        $config["prev_tag_close"] ='</li>';
        $this->pagination->initialize($config);
        $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 1;
        $d['wishLists']=$this->WishList->get_all_wish_list($config["per_page"],$page);
        $d['pages']=round($choice);
        $d["links"] = $this->pagination->create_links();
        $d['bank']= $this->bank->order_by("BankId", "ASC")->limit(1)->get_all();
        $this->view('wish_lists', $d);

    }



    function add_to_wish_list(){

        $Customer_Id=$this->session->front_user_main->CustomerId;
        $product_id=$this->input->post('product_id');
        $po_id=$this->input->post('po_id');
        $currentwh=$this->WishList->get_by(["CustomerId"=>$Customer_Id,"ProductId"=>$product_id,"OptionId"=>$po_id]);
        if(count($currentwh)>0){
            echo json_encode(["status"=>'',"msg"=>"This Product is Already In Your Wish List ","Customer_Id"=>$Customer_Id,"product_id"=>$product_id,"po_id"=>$po_id]);
        }else{
            $data=["CustomerId"=>$Customer_Id,"ProductId"=>$product_id,"OptionId"=>$po_id];
            $this->db->trans_begin();
            $this->db->insert('wish_list', $data);
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                echo json_encode(["status"=>'',"msg"=>"Insert Failed","Customer_Id"=>$Customer_Id,"product_id"=>$product_id,"po_id"=>$po_id]);
            } else {
                echo json_encode(["status"=>'done',"msg"=>"done","Customer_Id"=>$Customer_Id,"product_id"=>$product_id,"po_id"=>$po_id]);
                $this->db->trans_commit();
            }
        }


    }

 function remove_wish_list(){

        $Customer_Id=$this->session->front_user_main->CustomerId;
        $product_id=$this->input->post('product_id');
        $po_id=$this->input->post('po_id');
        $currentwh=$this->WishList->get_by(["CustomerId"=>$Customer_Id,"ProductId"=>$product_id,"OptionId"=>$po_id]);
        if(count($currentwh)>0){
            $data=["CustomerId"=>$Customer_Id,"ProductId"=>$product_id,"OptionId"=>$po_id];
            $this->db->trans_begin();
            $this -> db -> where($data);
            $this -> db -> delete('wish_list');
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                echo json_encode(["status"=>'',"msg"=>"Insert Failed","Customer_Id"=>$Customer_Id,"product_id"=>$product_id,"po_id"=>$po_id]);
            } else {
                echo json_encode(["status"=>'done',"msg"=>"done","Customer_Id"=>$Customer_Id,"product_id"=>$product_id,"po_id"=>$po_id]);
                $this->db->trans_commit();
            }
         }else{
            echo json_encode(["status"=>'',"msg"=>"","Customer_Id"=>$Customer_Id,"product_id"=>$product_id,"po_id"=>$po_id]);

        }


    }





}
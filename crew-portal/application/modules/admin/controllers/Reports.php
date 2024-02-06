<?php


include_once APPPATH . "core/MY_Controller.php";

class Reports extends MY_Controller {

    var $page = "reports";


    function __construct()
    {
        parent::__construct();
        $this->load->model('Category_model', 'model');
        $this->load->model('Customer_model', 'customer');
        $this->load->model('City_model','city');
        $this->load->model('Country_model','country');
        $this->controller = get_class();
    }

    function pending_orders(){

        $where=' Dispatch != 1 AND Cancel !=1';
        $this->db->select('order.*,customer.*');
        $this->db->from('order');
        $this->db->join('customer', 'order.CustomerId = customer.CustomerId');
        $this->db->where($where);
//        $this->db->order_by("OptionId", "ASC");

        $d = [
            'page' => "$this->page/pending_order",
            'records' => $this->db->get()->result_object()
        ];
//        $d['records'] = $this->db->get()->result();

//        p($this->db->last_query());

//        p($d['records']);



        $this->view($d);

    }


    function delivered_orders(){
        $where=' Dispatch != 0';
        $this->db->select('order.*,customer.*');
        $this->db->from('order');
        $this->db->join('customer', 'order.CustomerId = customer.CustomerId');
        $this->db->where($where);
//        $this->db->order_by("OptionId", "ASC");

        $d = [
            'page' => "$this->page/delivered_order",
            'records' => $this->db->get()->result_object()
        ];
//        $d['records'] = $this->db->get()->result();

//        p($this->db->last_query());

//        p($d['records']);



        $this->view($d);
    }

    function reorder_products(){

        $where=' Qty <= ReorderLevel';
        $this->db->select('product_option.*,product.*,option.*');
        $this->db->from('product_option');
        $this->db->join('product', 'product_option.ProductId = product.ProductId');
        $this->db->join('option', 'product_option.OptionId = option.OptionId');
        $this->db->where($where);
//        $d['all']=$this->db->get()->result_object();

//        p($this->db->last_query());

//        p($d['all']);
//        $this->db->order_by("OptionId", "ASC");

        $d = [
            'page' => "$this->page/re_order_products",
            'records' => $this->db->get()->result_object()
        ];




        $this->view($d);

    }

    function out_of_stock(){
        $where=' Qty = ReorderLevel';
        $this->db->select('product_option.*,product.*,option.*');
        $this->db->from('product_option');
        $this->db->join('product', 'product_option.ProductId = product.ProductId');
        $this->db->join('option', 'product_option.OptionId = option.OptionId');
        $this->db->where($where);
//        $d['all']=$this->db->get()->result_object();

//        p($this->db->last_query());

//        p($d['all']);
//        $this->db->order_by("OptionId", "ASC");

        $d = [
            'page' => "$this->page/re_order_products",
            'records' => $this->db->get()->result_object()
        ];




        $this->view($d);
    }

    function current_stock(){
//        $where=' Qty = ReorderLevel';
        $this->db->select('product_option.*,product.*,option.*');
        $this->db->from('product_option');
        $this->db->join('product', 'product_option.ProductId = product.ProductId');
        $this->db->join('option', 'product_option.OptionId = option.OptionId');
//        $this->db->where($where);
//        $d['all']=$this->db->get()->result_object();

//        p($this->db->last_query());

//        p($d['all']);
//        $this->db->order_by("OptionId", "ASC");

        $d = [
            'page' => "$this->page/current_stock",
            'records' => $this->db->get()->result_object()
        ];

        $this->view($d);
    }

    function current_sales(){


//        $d['all']=$this->db->get()->result_object();
//        p($this->db->last_query());
//        p($d['all']);
//        exit;

        if($this->input->post('start') != null AND $this->input->post('end') !=null){
            $start=date("Y-m-d", strtotime($this->input->post('start')));
            $end=date("Y-m-d", strtotime($this->input->post('end')));

            $where='(o.OrderDate BETWEEN "'.$start.'" AND "'.$end.'" AND Cancel !=1)';






            $this->db->select(' SUM(CartTotal) AS amount', FALSE);
            $this->db->where('OrderDate >=', $start);
            $this->db->where('OrderDate <=', $end .' 23:59:59');
			$this->db->where('Cancel !=1');
            $d = $this->db->get('order');
//            $d = $this->db->query("SELECT  SUM(CartTotal) AS amount,COUNT(OrderId) FROM `order` WHERE `OrderDate` >= '$start' AND `OrderDate` <= '$end'");

//            p($this->db->last_query());
//            exit;
            $this->db->select('o.*,o.Cart as cartIn,customer.*');
            $this->db->from('order as o');
            $this->db->join('customer', 'o.CustomerId = customer.CustomerId');
            $this->db->where($where);


//            $d['start']=$start;
//            $d['end']=$end;
//            $records =$this->db->get()->result_object();
//            p($records);
//            exit;

        }else{
			 $where='Cancel !=1';
            $this->db->select(' SUM(CartTotal) AS amount', FALSE);
			$this->db->where($where);
            $d = $this->db->get('order');

            $this->db->select('order.*,order.Cart as cartIn,customer.*');
            $this->db->from('order');
            $this->db->join('customer', 'order.CustomerId = customer.CustomerId');
			$this->db->where($where);
        }

        $d = [
            'page' => "$this->page/current_sales",
            'records' => $this->db->get()->result_object(),
            'records_total' => $d->result_object(),
            'start' => $start,
            'end' => $end,
        ];

        $this->view($d);

    }

    function customer_details(){


        $this->db->select('customer.*,country.CountryTitle,city.CityTitle');
        $this->db->from('customer');
        $this->db->join('country', 'customer.CountryId = country.CountryId');
        $this->db->join('city', 'customer.CityId = city.CityId');


        $d = [
            'page' => "$this->page/customer_details",
            'records' => $this->db->get()->result_object()
        ];

//        $d['one_customer_city']=$this->city->get($d['records']->CityId);
//        $d['one_customer_country']=$this->country->get($d['records']->CountryId);

        $this->view($d);
    }
    function news_letter_email(){
        $this->db->select('newslatter.*');
        $this->db->from('newslatter');



        $d = [
            'page' => "$this->page/email_list",
            'records' => $this->db->get()->result_object()
        ];

//        $d['one_customer_city']=$this->city->get($d['records']->CityId);
//        $d['one_customer_country']=$this->country->get($d['records']->CountryId);

        $this->view($d);
    }

}
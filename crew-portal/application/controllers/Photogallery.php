<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 11/7/2016
 * Time: 11:09 AM
 */
class Photogallery extends Front_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Gallery_model', 'gallery');

        $this->load->model('Product_model', 'product');
        $this->load->model('Category_model', 'category');
        $this->load->model('Subcategory_model', 'subcategory');

        $this->load->helper("url");
        $this->load->library('pagination');


    }

    function index()
    {
        $d['count'] = $this->gallery->count_by([]);
//        p($this->db->last_query());
//        $d['one_category'] = $this->category->get($CategoryId);->get_many_by(['Color'=>'2'])
        $d['photos'] = $this->gallery->order_by("Order", "ASC")->get_all();

//    p($this->db->last_query());

//  ============================================================================
        $config["base_url"] = base_url() . "Gallery";
        $config["total_rows"] = $this->gallery->count_by([]);
//        p($this->db->last_query());
        $config["per_page"] = 8;
        $config["uri_segment"] = 2;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] = round($choice);

        $config["use_page_numbers"] = TRUE;
        $config['cur_tag_open'] = '<li class="active" > <a href="#" >';
        $config['cur_tag_close'] = '</a></li>';
        $config["num_tag_open"] = '<li>';
        $config["num_tag_close"] = '</li>';
        $config["next_tag_open"] = '<li>';
        $config["next_tag_close"] = '</li>';

        $config["prev_tag_open"] = '<li>';
        $config["prev_tag_close"] = '</li>';

        $config['next_link'] = '<i class="fa fa-angle-right" aria-hidden="true"></i>';
        $config['prev_link'] = '<i class="fa fa-angle-left" aria-hidden="true"></i>';


        $this->pagination->initialize($config);
        $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 1;


//        $d['photos'] = $this->gallery->order_by("Order", "ASC")->limit($config["per_page"], ($page - 1) * 5)->get_all();
//        $d['projects'] = $this->news->order_by("Order", "ASC")->limit($config["per_page"],($page-1)*8)->get_many_by(['Color'=>'2']);

//        $d["products"] = $this->product->order_by("Order", "ASC")->limit($config["per_page"],($page-1)*16)->get_many_by(['CategoryId'=>$CategoryId]);
        $d["links"] = $this->pagination->create_links();


        $d['link'] = "";
//        p($this->db->last_query());
//        p($d['count']);

        $this->view('galleryphoto', $d);

//        $this->load->view('on_project');

    }

    function details($id)
    {
        $d['side_menu'] = $this->category->get_all();
        foreach($d['side_menu'] as &$cat  ) {
            $cat->sub = $this->subcategory->get_many_by('CategoryId',$cat->CategoryId);
            foreach($cat->sub as &$scat  ) {
                $scat->product_count = $this->product->count_by(array('CategoryId ' => $cat->CategoryId, "SubCategoryId" => $scat->SubCategoryId));
            }
        }

//        $d['project'] = $this->category->get($d['details']->CategoryId);
        $d['one_gallery'] = $this->gallery->get($id);
//        p($this->db->last_query());

//            echo $id;
        $this->view('galleryphoto_details', $d);
    }

}
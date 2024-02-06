<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 11/7/2016
 * Time: 11:09 AM
 */
class Blog extends Front_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Blog_model', 'blog');
        $this->load->model('Category_model', 'category');
        $this->load->model('Subcategory_model', 'subcategory');

        $this->load->helper("url");
        $this->load->library('pagination');


    }

    function index()
    {
        $d['count'] = $this->blog->count_by([]);

        $d['side_menu'] = $this->category->get_all();
        foreach($d['side_menu'] as &$cat  ) {
            $cat->sub = $this->subcategory->get_many_by(array('CategoryId ' => $cat->CategoryId));
//            $cat->product_count = $this->product->count_by(array('CategoryId ' => $cat->CategoryId));
            $where='CategoryId="c-'.$cat->CategoryId;
            $cat->product_count = $this->db->get_where('product_category', $where.'"')->num_rows();
        }
//    p($this->db->last_query());

//        ============================================================================
        $config["base_url"] = base_url() . "Blog/";
        $config["total_rows"] = $this->blog->count_by([]);
//        p($this->db->last_query());
        $config["per_page"] = 4;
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


        $d['blogs'] = $this->blog->order_by("Order", "ASC")->limit($config["per_page"], ($page - 1) * 4)->get_all();
//        $d['projects'] = $this->news->order_by("Order", "ASC")->limit($config["per_page"],($page-1)*8)->get_many_by(['Color'=>'2']);

//        $d["products"] = $this->product->order_by("Order", "ASC")->limit($config["per_page"],($page-1)*16)->get_many_by(['CategoryId'=>$CategoryId]);
        $d["links"] = $this->pagination->create_links();


        $d['link'] = "";
//        p($this->db->last_query());
//        p($d['count']);

        $this->view('blog', $d);

//        $this->load->view('on_project');

    }

    function details($id)
    {
//        $d['project'] = $this->category->get($d['details']->CategoryId);
        $d['side_menu'] = $this->category->get_all();
        foreach($d['side_menu'] as &$cat  ) {
            $cat->sub = $this->subcategory->get_many_by(array('CategoryId ' => $cat->CategoryId));
//            $cat->product_count = $this->product->count_by(array('CategoryId ' => $cat->CategoryId));
            $where='CategoryId="c-'.$cat->CategoryId;
            $cat->product_count = $this->db->get_where('product_category', $where.'"')->num_rows();
        }
        $d['details'] = $this->blog->get($id);
//        p($this->db->last_query());

//            echo $id;
        $this->view('blog-detail', $d);
    }

}
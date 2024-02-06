<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 11/7/2016
 * Time: 11:09 AM
 */
class Project extends Front_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Project_model', 'project');

        $this->load->helper("url");
        $this->load->library('pagination');


    }

    function index($projectCategory)
    {
//        date_default_timezone_set('Asia/Colombo');

        $d['today']=date('Y-m-d');
        $d['total_count'] =  $this->project->count_by([]);;

        $config["base_url"] = base_url() . "Projects";
        $config["total_rows"] = $this->project->count_by([]);;
        $config["per_page"] = 4;
        $config["uri_segment"] = 2;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] = round($choice);
        $config["use_page_numbers"] = TRUE;
        $config['cur_tag_open'] = '<li class="active"><span>';
        $config['cur_tag_close'] = '</span></li>';
        $config["num_tag_open"] ='<li>';
        $config["num_tag_close"] ='</li>';
        $config["next_tag_open"] ='<li>';
        $config["next_tag_close"] ='</li>';
        $config["prev_tag_open"] ='<li>';
        $config["prev_tag_close"] ='</li>';

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 1;
        $d["projects"] = $this->project->order_by("Order", "ASC")->limit($config["per_page"],($page-1)*4)->get_all();
        $d['pages']=round($choice);
        $d["links"] = $this->pagination->create_links();

        $this->view('project', $d);

//        $this->load->view('on_project');

    }

    function details($id)
    {
//        $d['project'] = $this->category->get($d['details']->CategoryId);
        $d['recode'] = $this->project->order_by('rand()')->limit(7)->get_all();
        $d['project'] = $this->project->order_by("Order", "ASC")->limit(4)->get_all();
        $d['details'] = $this->project->get($id);
//        p($this->db->last_query());

//            echo $id;
        $this->view('project_detail', $d);
    }

}
<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 11/7/2016
 * Time: 11:09 AM
 */
class Vacancies extends Front_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Vacancy_model', 'vacancy');
        $this->load->model('Foreign_model', 'foreign');

        $this->load->helper("url");
        $this->load->helper("form");
        $this->load->library('pagination');

//      $this->load->helper("form");


    }

    function index1()
    {

//        $CategoryId_for_count='"'.$temp_CategoryId.'"';
//        $where=' vacancy_question.Qty > 0';
        $this->db->select('vacancy.*,vacancy_question.*,');
        $this->db->from('vacancy');
        $this->db->join('vacancy_question', 'vacancy.VacancyId = vacancy_question.VacancyId');
//        $this->db->join('product', 'product.ProductId = product_category.ProductId');
//        $this->db->join('option', 'option.OptionId = product_option.OptionId');
//        $this->db->where($where);
        $product_count = $this->db->get()->num_rows();

        p($this->db->last_query());exit;

        $this->view('vacancy_list');



    }

    function index()
    {

//        $d['vacancies'] = $this->vacancy->order_by("Order", "ASC")->get_all();
//        $d['vacancies'] = $this->vacancy->join('country')
//            ->fields("{$this->vacancy->table()}.* , country.CountryId,CountryTitle,Image ")->order_by("Order", "ASC")
//            ->get_all();

//    p($this->db->last_query());

//        ============================================================================
        $config["base_url"] = base_url() . "Jobs/";
        $config["total_rows"] = $this->vacancy->count_by([]);
//        p($this->db->last_query());exit;
        $config["per_page"] = 18;
        $config["uri_segment"] = 2;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] = round($choice);

        $config["use_page_numbers"] = TRUE;
        // $config['cur_tag_open'] = '<li class="active" > <a href="#" >';
        // $config['cur_tag_close'] = '</a></li>';
        // $config["num_tag_open"] = '<li>';
        // $config["num_tag_close"] = '</li>';
        // $config["next_tag_open"] = '<li>';
        // $config["next_tag_close"] = '</li>';

        // $config["prev_tag_open"] = '<li>';
        // $config["prev_tag_close"] = '</li>';

        // $config['next_link'] = '<i class="fa fa-angle-right" aria-hidden="true"></i>';
        // $config['prev_link'] = '<i class="fa fa-angle-left" aria-hidden="true"></i>';

        $config["full_tag_open"] = '<ul class="pagination">';
        $config["full_tag_close"] = '</ul>';
        $config['next_link'] = 'Next <span><i aria-hidden="true" class="fa fa-angle-double-right"></i></span>';
        $config['next_tag_open'] = '<li class="action action-next">';
        $config['next_tag_close'] = '<li>';
        $config['prev_link'] = '<span><i aria-hidden="true" class="fa fa-angle-double-left"></i></span> Previous';
        $config['prev_tag_open'] = '<li class="action action-previous">';
        $config['prev_tag_close'] = '<li>';
        $config['first_link'] = '<span><i aria-hidden="true" class="fa fa-angle-double-left"></i></span>';
        $config['first_tag_open'] = '<li class="action action-previous">';
        $config['first_tag_close'] = '</li>';
        $config['last_link'] = '<span><i aria-hidden="true" class="fa fa-angle-double-right"></i></span>';
        $config['last_tag_open'] = '<li class="action action-next">';
        $config['last_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="active"><a href="#">';
        $config['cur_tag_close'] = '</a></li>';
        $config['num_tag_open'] = '<li>';
        $config['num_tag_close'] = '</li>';


        $this->pagination->initialize($config);
        $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 1;


        $d['jobs'] = $this->vacancy->join('category') ->fields("{$this->vacancy->table()}.* , category.CategoryId,CategoryTitle ")->order_by("VacancyId", "DESC")->limit($config["per_page"], ($page - 1) * 18)->get_all();
        $d['foreign'] = $this->foreign->get_all();
//        $d['projects'] = $this->news->order_by("Order", "ASC")->limit($config["per_page"],($page-1)*8)->get_many_by(['Color'=>'2']);

//        $d["products"] = $this->product->order_by("Order", "ASC")->limit($config["per_page"],($page-1)*16)->get_many_by(['CategoryId'=>$CategoryId]);
        $d["links"] = $this->pagination->create_links();


        $d['link'] = "";
//        p($this->db->last_query());exit;
//        p($d['count']);


        $this->view('vacancy_list', $d);

//        $this->load->view('on_project');

    }

    function details($id){
//        p($id);

        $d['one_vacancy'] = $this->vacancy->join('category')
            ->fields("{$this->vacancy->table()}.* , category.CategoryId,CategoryTitle")->get($id);

//        p($this->db->last_query());exit;

        $this->view('detail',$d);
    }

    function apply($id){
//        p($id);
        $done_vacancy = $this->vacancy->join('category')
            ->fields("{$this->vacancy->table()}.* , category.CategoryId,CategoryTitle")->get($id);

        if ($this->session->has_userdata("front_user_main")){

            $this->db->trans_begin();
            $data_vacancy_apply = array(
                'CustomerId' => $this->session->front_user_main->CustomerId,
                'VacancyId' => $id,
                'CreatedDate' => date('Y-m-d H:i:s')
            );
            $this->db->insert('vacancy_apply', $data_vacancy_apply);


            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' .' Failure !!! </strong>']);
            } else {
                $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Data Saved Successfully '. '</strong>']);
                $this->db->trans_commit();
            }

//            p(base_url('Job-Details/').url_title($done_vacancy->VacancyTitle).'/'.$id);
            redirect(base_url('Job-Details/').url_title($done_vacancy->VacancyTitle).'/'.$id);

        }else{
            redirect(base_url('User/Register'));
        }

    }

    function search(){
        date_default_timezone_set('Asia/Colombo');
        $d['today']=date('Y-m-d');


//        $d['total_count'] = $this->product->count_by([]);
//        $d['count'] = $this->product->count_by([]);
//        $d['category_list'] = $this->category->order_by("Order", "ASC")->get_all();

//        ============================================================================
        $config["base_url"] = base_url() . "Search?key=".$this->input->get('key');

        $this->db->select("vacancy.*");
        $this->db->like('vacancy.VacancyTitle', $this->input->get('key'));
        $this->db->like('vacancy.ShortDescription', $this->input->get('key'));
        $this->db->like('vacancy.Description', $this->input->get('key'));
        $d['products_count'] = $this->vacancy->order_by("Order", "ASC")->get_all();




        $config["total_rows"] = count($d['products_count']);


        $config["per_page"] = 16;
        $config["uri_segment"] = 2;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] =  round($choice);;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';

        $config["use_page_numbers"] = TRUE;
        $config['cur_tag_open'] = '<li class="active"><a>';
        $config['cur_tag_close'] = '</a></li>';
        $config["num_tag_open"] ='<li>';
        $config["num_tag_close"] ='</li>';
        $config["next_tag_open"] ='<li>';
        $config["next_tag_close"] ='</li>';
        $config["prev_tag_open"] ='<li>';
        $config["prev_tag_close"] ='</li>';

        $config["first_link"] = "&laquo;";
        $config["first_tag_open"] = '<li  class="list-inline-item button-gray"> ';
        $config["first_tag_close"] = '</li>';

        $config["last_link"] = "&raquo;";
        $config["last_tag_open"] = '<li  class="list-inline-item button-gray">';
        $config["last_tag_close"] = '</li>';


        $this->pagination->initialize($config);
        if($this->input->get('page')){
            $page = $this->input->get('page') ;
        }
        else{
            $page = 1;
        }

        $d['pages']=round($choice);

        $this->db->select("vacancy.*");
        $this->db->like('vacancy.VacancyTitle', $this->input->get('key'));
        $this->db->like('vacancy.ShortDescription', $this->input->get('key'));
        $this->db->like('vacancy.Description', $this->input->get('key'));

        $d['jobs'] = $this->vacancy->order_by("Order", "ASC")->limit($config["per_page"],($page-1)*16)->get_all();



        $d["links"] = $this->pagination->create_links();


        $d['link'] = "";

        $this->view('search_vacancy_list',$d);

    }



}
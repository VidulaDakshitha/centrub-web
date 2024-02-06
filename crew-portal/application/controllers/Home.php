<?php

class Home extends Front_Controller
{

    function __construct(){
        parent::__construct();
  $this->load->model('Vacancy_model', 'vacancy');
  $this->load->model('Foreign_model', 'foreign');
//        $this->load->model('Country_model', 'country');
//        $this->load->model('Data_bank_model', 'data');

//        $this->load->model('slider_model', 'slider');

//        $this->load->model('Project_model', 'project');
//        $this->load->model('Sri_lanka_News_model', 'slnews');
//        $this->load->model('News_model', 'news');
//        $this->load->model('Blog_model', 'blog');
//        $this->load->model('Category_model', 'category');
//        $this->load->model('Product_model', 'product');
//        $this->load->model('Subcategory_model', 'subcategory');
//        $this->load->model('Media_company_model', 'media');

//        $this->load->model('Testimonials_model', 'testimonial');
//        $this->load->model('Advertisement_model', 'addz');
//        $this->load->helper('xml');
//        $this->load->model('BestSellers_model', 'BestSellers');
//        $this->load->model('OnSale_model', 'OnSale');
//        $this->load->model('TopSellers_model', 'TopSellers');
//        $this->load->model('SpecialProduct_model', 'SpecialProducts');
//        $this->load->model('NewArrivals_model', 'NewArrivals');
//        $this->load->model('HomePageCategory_model', 'HomePageCategory');
//        $this->load->model('Trending_Product_model','TrendingProducts');
//        $this->load->model('Brand_model', 'brand');
//        $this->load->model('Bank_model', 'bank');
//        $this->load->model('SpecialOfferSlider_model', 'sos');

    }

    function index() {





        $d['today']=date('Y-m-d');

        $d['jobs'] = $this->vacancy->join('category')->fields("{$this->vacancy->table()}.* , category.CategoryId,CategoryTitle ")->order_by("Order", "ASC")->limit(10)->get_all();

        // $d['jobs2'] = $this->vacancy->join('category')->fields("{$this->vacancy->table()}.* , category.CategoryId,CategoryTitle ")->order_by("Order", "ASC")->limit(5,5)->get_all();
        
        $d['foreign'] = $this->foreign->get_all();

        $this->view('index', $d);



    }
    

    public function resumes()
    {

        if($this->input->post('form')){
                $post = $this->input->post('form');
                $config['upload_path']          =  FCPATH.'media/doc/';
                $config['allowed_types']        = 'pdf|docx';
                $config['max_size']             = 2048;
                $config['file_name']            = time();

                $this->load->library('upload', $config);
                if ( ! $this->upload->do_upload('userfile')){
//                    $error = array('error' => $this->upload->display_errors());
//                    $error = array('error' => $this->upload->display_errors());
                    $this->session->set_flashdata('notification', ["alert" => "error", "text" => '<strong> Failure !!! Resume File type Not Supprted </strong>']);
                }else{
//                    $data = array('upload_data' => $this->upload->data());
                    $up_data = $this->upload->data()['file_name'];
                    $post['Doc'] = $up_data;
                    $this->db->trans_begin();
                    $this->db->insert('cv', $post);
                    if ($this->db->trans_status() === FALSE) {
                        $this->db->trans_rollback();
                        $this->session->set_flashdata('notification', ["alert" => "error", "text" => '<strong> Failure !!! Your Resume Could Not be Sent, Please Try Again </strong>']);
                    } else {
                        $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Your Resume has been sent Successfully </strong>']);
                        $this->db->trans_commit();
                    }
                }
            redirect(base_url('Upload-Your-CV'));
        }
        $this->view('resumes');
    }








    public function about_us()
    {


        $this->view('about-us');
    }
    public function testimonials()
    {


        $this->view('testimonials');
    }
     public function faq()
    {


        $this->view('faq');
    }
     public function privacy()
    {


        $this->view('privacy');
    }
     public function terms()
    {


        $this->view('terms');
    }
    
    
    public function e_404()
    {
        redirect(PREDOMAIN.'/404_override', 'refresh');
    }

   




    public function contact_us()
    {
        $d['name'] = "";
        $d['email'] = "";
        $d['subject'] = "";
        $d['phone'] = "";
        $d['comment'] = "";

        if ($this->input->post()) {
// Call the function CheckCaptcha



            $this->form_validation->set_rules('name', 'Name', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('message', 'Message', 'required');
//            $this->form_validation->set_rules('form_phone', 'Phone', 'numeric');
            if ($this->form_validation->run()) {
//                p('02');
                $this->load->library('email');
                $config['mailtype'] = 'html';
                $this->email->initialize($config);
                $this->email->to(email);
                $this->email->from($this->input->post('email'), $this->input->post('name'));
                $this->email->subject(TITLE . " - Contact Us Form");
                $msg = '<html><body>';
                $msg .= '<img src="' . base_url() . 'media/images/logo.jpg" alt="' . TITLE . '" />';
                $msg .= '<table rules="all" style="border-color: #666;" cellpadding="10">';
                $msg .= "<tr style='background: #eee;'><td><strong>Name:</strong> </td><td>" . strip_tags($this->input->post('name')) . "</td></tr>";
                $msg .= "<tr><td><strong>Email:</strong> </td><td>" . strip_tags($this->input->post('email')) . "</td></tr>";
                $msg .= "<tr><td><strong>Phone:</strong> </td><td>" . strip_tags($this->input->post('phone')) . "</td></tr>";
                $msg .= "<tr><td><strong>Subject:</strong> </td><td>" . strip_tags($this->input->post('subject')) . "</td></tr>";

                $msg .= "<tr><td><strong>Message:</strong> </td><td>" . strip_tags($this->input->post('message')) . "</td></tr>";
                $msg .= "</table>";
                $msg .= "</body></html>";

                $this->email->message($msg);
                $this->email->send();
                $d['message'] = "<div class='alert alert-success' style='color: green'>Your message was sent successfully. Thanks.</div>";

                $this->view('contact_us', $d);
            } else {
                $d['name'] = $this->input->post('name');
                $d['email'] = $this->input->post('email');
                $d['subject'] = $this->input->post('subject');
                $d['phone'] = $this->input->post('phone');
                $d['comment'] = $this->input->post('comment');

                $d['message'] = "<div class='alert alert-danger' style='color: green'>Validation errors occurred....!<br/> Please confirm the fields and submit again.</div>";
                $this->view('contact_us', $d);
            }

        } else {

            $this->view('contact_us', $d);
//            $this->load->view('contacts');
        }

//        $this->view('contact_us');
    }

     public function subscribe()
    {
 
                $this->load->library('email');
                $config['mailtype'] = 'html';
                $this->email->initialize($config);
                $this->email->to(email);
                $this->email->from($this->input->post('email'));
                $this->email->subject(TITLE . " - subscribe Request");
                $msg = '<html><body>';
                $msg .= '<img src="' . base_url() . 'media/images/logo.jpg" alt="' . TITLE . '" />';
                $msg .= '<table rules="all" style="border-color: #666;" cellpadding="10">';
               
                $msg .= "<tr><td><strong>Email:</strong> </td><td>" . strip_tags($this->input->post('email')) . "</td></tr>";
                
                $msg .= "</table>";
                $msg .= "</body></html>";

                $this->email->message($msg);
                $this->email->send();
                $alert = 'Your message was sent successfully, Thanks.';

                echo json_encode($alert);

    }



}
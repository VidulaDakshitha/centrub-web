<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 8/3/2017
 * Time: 10:19 AM
 */
class User extends Front_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('cart');
        $this->load->model('Customer_model','customer');
        $this->load->model('Document_Category_model', 'document_category');
        $this->load->model('Rank_Category_model','rank_category');
//        $this->load->model('Delivery_model','delivery');
    }

    function index(){



        if ($this->session->has_userdata("front_user_main")){
            redirect(base_url('User/My-Account'));
        }else{
            $d['today']=date('Y-m-d');

            $this->form_validation->set_rules("form[Email]","Email","trim|required|valid_email");
            $this->form_validation->set_rules("form[Password]","Password","trim|required|min_length[6]|max_length[12]");

            if ($this->form_validation->run()) {

                $cus_data=$this->customer->get_by(['Email'=>$this->input->post('form[Email]'),'Password'=>$this->input->post('form[Password]')]);

                if(is_object($cus_data)) {

                    $this->session->set_userdata("front_user_main", $cus_data );
//                    echo json_encode('1');
                    redirect(base_url('User/My-Account'));

                }else{
                    $d['message'] = "<div class='alert alert-danger' style='color: red'>Validation errors occurred....!<br/> Please confirm the fields and submit again.</div>";
                }
            }
            $this->view('sign_in',$d);
        }




    }

    function register(){
        if ($this->session->has_userdata("front_user_main")){
            redirect(base_url('User/My-Account'));
        }else{
            $d['today']=date('Y-m-d');
//            $d['country']=$this->country->order_by('CountryTitle', 'ASC')->get_all();



            $this->form_validation->set_rules("form[AccountType]", "Account Type", "required");
            $this->form_validation->set_rules("form[Name]", "Name", "required");
            $this->form_validation->set_rules("form[MobileNumber]","Mobile Number","required");
            $this->form_validation->set_rules('form[Email]', 'Email', 'trim|required|valid_email|is_unique[customer.Email]',
                array('is_unique' => 'Already have an account,Recover account')
            );
            $this->form_validation->set_rules("form[Password]","Password","trim|required|min_length[6]|max_length[12]");
            $this->form_validation->set_rules("form[MatchPassword]","Re-type Password","trim|required|matches[form[Password]]");



            if ($this->form_validation->run()) {

                $post = $this->input->post('form');
                $post['CreatedDate']=date('Y-m-d H:i:s');

                unset($post['MatchPassword']);


                $this->customer->customer_data_insert($post);

                $this->db->trans_begin();

                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong>  Failure !!! </strong>']);
                }else{
                    $this->db->trans_commit();
                    $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Successfully Create Account</strong>']);
                }

                redirect(base_url('User/Sign-In'));
            }
            $this->view('register',$d);
        }

    }

    function login(){

        $user_name=$this->input->post('user_name');
        $password=$this->input->post('password');

        $cus_data=$this->customer->get_by(['Email'=>$user_name,'Password'=>$password]);

        if(is_object($cus_data)) {
            $this->session->set_userdata("front_user_main", $cus_data );


            foreach(json_decode($this->session->userdata('front_user_main')->Cart) as $session_cart){
                $this->cart->insert(
                    array(
                        'id'      => $session_cart->id   ,
                        'product_option_id'  => $session_cart->product_option_id  ,
                        'price'   => $session_cart->price,
                        'qty'     => $session_cart->qty ,
                        'image'   => $session_cart->image,
                        'name'    => $session_cart->name   ,
                        'url_name'=> $session_cart->url_name   ,
                        'options' => $session_cart->options

                    )
                );
            }


            echo json_encode('1');
        }else{
            echo json_encode('2');
        }

    }

    function logout(){

        $field='Cart';
        $cus = $this->session->userdata('front_user_main');
//        $this->customer->update_customer_cart(array($field => null ) , "CustomerId=".$cus->CustomerId);

        $this->session->sess_destroy();
        redirect(base_url()."User/Sign-In");
    }

    function check_user_data($CustomerId){

        $data= $this->db->get_where('applications', 'CustomerId='.$CustomerId )->result();
//        p($this->db->last_query());exit;
        if($data){
            return true;
        }else{
            return false;
        }

    }

    function feedback(){
        if ($this->session->has_userdata("front_user_main")){

            $user_id=$this->session->front_user_main->CustomerId;



            if($this->input->post('form')){

                $this->db->trans_begin();

                $data_chat_user_admin = array(
                    'CustomerId' => $user_id,
                    'Massage' => $this->input->post('form[Massage]'),
                    'Type' => 555,
                );
//            p($data_chat_user_admin);exit;
                $this->db->insert('send_msg_admin_user_admin', $data_chat_user_admin);

                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' .' Failure !!! </strong>']);
                } else {
//                $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Data Saved Successfully '. '</strong>']);
                    $this->db->trans_commit();
                }
            }

            $where_new="`send_msg_admin_user_admin`.CustomerId =$user_id  order by 'send_msg_admin_user_admin.DateTime' ASC";
            $this->db->select('send_msg_admin_user_admin.*');
            $this->db->from('send_msg_admin_user_admin');
//        $this->db->join('applications', 'send_msg_fp_admin.ApplicationsId = applications.ApplicationsId');
            $this->db->where($where_new);
            $d['records']=$this->db->get()->result();
//            p($this->db->last_query());exit;
            $this->view('messages',$d);

        }else{
            redirect(base_url('User/Register'));
        }
    }

    function create_cv(){
        if ($this->session->has_userdata("front_user_main")){

            date_default_timezone_set('Asia/Colombo');
            $today=date('Y-m-d H:i:s');
//            $today=date('Y-m-d');
//            2019-04-18 09:59:26

//            p($this->session->front_user_main->CustomerId);exit;

//            p($this->session->front_user_main->CustomerId);
//            p($this->input->post('form'));exit;

            // $check_data= $this->check_user_data($this->session->front_user_main->CustomerId);

            if($this->input->post('form')){

                $udata=$this->db->get_where('applications', 'CustomerId='.$this->session->front_user_main->CustomerId )->row();

                $post = $this->input->post('form');
                $post['CustomerId'] = $this->session->front_user_main->CustomerId;
                $post['CreatedDate'] = date('Y-m-d H:i:s');

                $config['upload_path']          =  FCPATH.'media/uploads/';
                $config['allowed_types']        = 'gif|jpg|png';
                $config['max_size']             = 1024;
                $config['file_name']            = time();

                $this->load->library('upload', $config);

                if ( ! $this->upload->do_upload('file')){
//                    $error = array('error' => $this->upload->display_errors());
//                    p($error);
                }else {
//                    $data = array('upload_data' => $this->upload->data());
//                    $up_data = array('file_name' => $this->upload->data()['file_name']);
//                    p($data);
                    $post['Image']=$this->upload->data()['file_name'];
//                    p($post['Image']);
                }
//                p($udata);
//                exit;

                    $this->db->trans_begin();

                if($check_data){

                    $post['Image']=($post['Image']==null)? $udata->Image : $post['Image'];
                    $this->db->where('CustomerId', $this->session->front_user_main->CustomerId);
                    $this->db->delete('applications');

                    $this->db->insert('applications', $post);

                }else{
                    $this->db->insert('applications', $post);
                }


                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' .' Failure !!! </strong>']);
                } else {
                    $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Data Saved Successfully '. '</strong>']);
                    $this->db->trans_commit();
                }

                redirect(current_url());
//                p($post);exit;
            }


            // $d['certificates_category'] = $this->document_category->order_by('Order','ASC')->get_many_by(['Type'=>'Certificate']);
            // $d['stcw_category'] = $this->document_category->order_by('Order','ASC')->get_many_by(['Type'=>'STCW']);
            // $d['other_category'] = $this->document_category->order_by('Order','ASC')->get_many_by(['Type'=>'Other']);

            // $d['rank_categories'] = $this->rank_category->order_by('Order','ASC')->get_all();


            $d['personal_data']= $this->customer->get_personal_details($this->session->front_user_main->CustomerId);
            $d['family_data'] = $this->customer->get_family_details($this->session->front_user_main->CustomerId);
            $d['emergency_data'] = $this->customer->get_emergency_data($this->session->front_user_main->CustomerId);
            $refference = $this->customer->get_refference($this->session->front_user_main->CustomerId);
            foreach ($refference as $row) {
                $d['refference'][$row->SubId] = $row;
            }
            $d['note'] = $this->customer->get_expriance_note($this->session->front_user_main->CustomerId);
            // $d['sea_training']=$this->db->get_where('applications_sea_training', 'CustomerId='. $this->session->front_user_main->CustomerId )->row();
            // $d['language']=$this->db->get_where('applications_language', 'CustomerId='. $this->session->front_user_main->CustomerId )->row();
            // $d['education']=$this->db->get_where('applications_education', 'CustomerId='. $this->session->front_user_main->CustomerId )->row();

            // $d['certificates']=$this->db->get_where('applications_certificate', 'CustomerId='. $this->session->front_user_main->CustomerId )->result_object();
            // $d['certificates_stcw']=$this->db->get_where('applications_certificate_stcw', 'CustomerId='. $this->session->front_user_main->CustomerId )->result_object();
            // $d['certificates_other']=$this->db->get_where('applications_certificate_other', 'CustomerId='. $this->session->front_user_main->CustomerId )->result_object();

            // $d['ship_exs']=$this->db->get_where('applications_ship_ex', 'CustomerId='. $this->session->front_user_main->CustomerId )->result_object();
            // $d['rank_ex_months']=$this->db->get_where('applications_rank_ex_month', 'CustomerId='. $this->session->front_user_main->CustomerId )->result_object();

            // $d['medical']=$this->db->get_where('applications_medical', 'CustomerId='. $this->session->front_user_main->CustomerId )->row();

            // $d['visa']=$this->db->get_where('applications_visa', 'CustomerId='. $this->session->front_user_main->CustomerId )->row();
            // $d['visa_others']=$this->db->get_where('applications_visa_other', 'CustomerId='. $this->session->front_user_main->CustomerId )->result_object();
            // $d['visa_tours']=$this->db->get_where('applications_visa_tour', 'CustomerId='. $this->session->front_user_main->CustomerId )->result_object();
            // $d['visa_refuses']=$this->db->get_where('applications_visa_refuse', 'CustomerId='. $this->session->front_user_main->CustomerId )->result_object();
            // $d['visa_deports']=$this->db->get_where('applications_visa_deport', 'CustomerId='. $this->session->front_user_main->CustomerId )->result_object();

            // $d['family_data']=$this->db->get_where('applications_family_data', 'CustomerId='. $this->session->front_user_main->CustomerId )->row();
            // $d['data_childs']=$this->db->get_where('applications_family_data_child', 'CustomerId='. $this->session->front_user_main->CustomerId )->result_object();
            // $d['data_brothers']=$this->db->get_where('applications_family_data_brother', 'CustomerId='. $this->session->front_user_main->CustomerId )->result_object();
            // $d['data_relatives']=$this->db->get_where('applications_family_data_relatives', 'CustomerId='. $this->session->front_user_main->CustomerId )->row();

            // $d['data_shipping_trades']=$this->db->get_where('applications_family_data_shipping_trade', 'CustomerId='. $this->session->front_user_main->CustomerId )->result_object();
            // $d['data_abroads']=$this->db->get_where('applications_family_data_abroad', 'CustomerId='. $this->session->front_user_main->CustomerId )->result_object();
//            p($d['data_abroads']);exit;

            $this->view('create_cv',$d);
            // print_r($d['note']);
        }else{
            redirect(base_url('User/Register'));
        }
    }

    function sea_training_create_cv(){

        if ($this->session->has_userdata("front_user_main")){
            $check_data= $this->check_user_data($this->session->front_user_main->CustomerId);

            if($this->input->post('form')){


                 $post = $this->input->post('form');
                $post['CustomerId'] = $this->session->front_user_main->CustomerId;
                $post['CreatedDate'] = date('Y-m-d H:i:s');

                $this->db->trans_begin();
                if($check_data) {

                    $this->db->where('CustomerId', $this->session->front_user_main->CustomerId);
                    $this->db->delete('applications_sea_training');

                    $this->db->insert('applications_sea_training', $post);
                }else{
                    $this->db->insert('applications_sea_training', $post);
                }



                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' .' Failure !!! </strong>']);
                } else {
                    $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Data Saved Successfully '. '</strong>']);
                    $this->db->trans_commit();
                }

                redirect(base_url('User/Create-Your-CV'));

            }

        }else{
            redirect(base_url('User/Register'));
        }

    }

    function language_create_cv(){

        if ($this->session->has_userdata("front_user_main")){
            $check_data= $this->check_user_data($this->session->front_user_main->CustomerId);
            if($this->input->post('form')){


                 $post = $this->input->post('form');
                $post['CustomerId'] = $this->session->front_user_main->CustomerId;
                $post['CreatedDate'] = date('Y-m-d H:i:s');

                $this->db->trans_begin();
                if($check_data) {

                    $this->db->where('CustomerId', $this->session->front_user_main->CustomerId);
                    $this->db->delete('applications_language');
                    $this->db->insert('applications_language', $post);
                }else{
                    $this->db->insert('applications_language', $post);
                }




                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' .' Failure !!! </strong>']);
                } else {
                    $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Data Saved Successfully '. '</strong>']);
                    $this->db->trans_commit();
                }

                redirect(base_url('User/Create-Your-CV'));

            }

        }else{
            redirect(base_url('User/Register'));
        }

    }

    function education_create_cv(){

        if ($this->session->has_userdata("front_user_main")){
            $check_data= $this->check_user_data($this->session->front_user_main->CustomerId);
            if($this->input->post('form')){


                 $post = $this->input->post('form');
                $post['CustomerId'] = $this->session->front_user_main->CustomerId;
                $post['CreatedDate'] = date('Y-m-d H:i:s');

                $this->db->trans_begin();
                if($check_data) {

                    $this->db->where('CustomerId', $this->session->front_user_main->CustomerId);
                    $this->db->delete('applications_education');
                    $this->db->insert('applications_education', $post);
                }else{
                    $this->db->insert('applications_education', $post);
                }



                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' .' Failure !!! </strong>']);
                } else {
                    $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Data Saved Successfully '. '</strong>']);
                    $this->db->trans_commit();
                }

                redirect(base_url('User/Create-Your-CV'));

            }

        }else{
            redirect(base_url('User/Register'));
        }

    }

    function certificate_create_cv(){

        if ($this->session->has_userdata("front_user_main")){
            $check_data= $this->check_user_data($this->session->front_user_main->CustomerId);
            if($this->input->post()){


                $certificate = $this->input->post('certificate');
                $certificate_stcw= $this->input->post('certificate_stcw');
                $certificate_other= $this->input->post('certificate_other');
                $post['CustomerId'] = $this->session->front_user_main->CustomerId;
                $post['CreatedDate'] = date('Y-m-d H:i:s');

//                p($certificate);


                $this->db->trans_begin();

                if($check_data) {

                    $this->db->where('CustomerId', $this->session->front_user_main->CustomerId);
                    $this->db->delete('applications_certificate');

                    $this->db->where('CustomerId', $this->session->front_user_main->CustomerId);
                    $this->db->delete('applications_certificate_stcw');

                    $this->db->where('CustomerId', $this->session->front_user_main->CustomerId);
                    $this->db->delete('applications_certificate_other');

                    foreach($certificate as $k=> $certi){
                        $data_certificate = array(
                            'CustomerId' => $this->session->front_user_main->CustomerId,
                            'DocumentCategoryId' => $certi['DocumentCategoryId'],
                            'No' => $certi['No'],
                            'Place' => $certi['Place'],
                            'IssueDate' => $certi['IssueDate'],
                            'ExDate' => $certi['ExDate'],
                            'CreatedDate' => date('Y-m-d H:i:s')
                        );
                        $this->db->insert('applications_certificate', $data_certificate);
                    }

                    foreach($certificate_stcw as $k=> $certi_stcw){
                        $data_certificate_stcw = array(
                            'CustomerId' => $this->session->front_user_main->CustomerId,
                            'DocumentCategoryId' => $certi_stcw['DocumentCategoryId'],
                            'No' => $certi_stcw['No'],
                            'Place' => $certi_stcw['Place'],
                            'IssueDate' => $certi_stcw['IssueDate'],
                            'ExDate' => $certi_stcw['ExDate'],
                            'CreatedDate' => date('Y-m-d H:i:s')
                        );
                        $this->db->insert('applications_certificate_stcw', $data_certificate_stcw);
                    }

                    foreach($certificate_other as $k=> $certi_other){
                        $data_certificate_other = array(
                            'CustomerId' => $this->session->front_user_main->CustomerId,
                            'DocumentCategoryId' => $certi_other['DocumentCategoryId'],
                            'No' => $certi_other['No'],
                            'Place' => $certi_other['Place'],
                            'IssueDate' => $certi_other['IssueDate'],
                            'ExDate' => $certi_other['ExDate'],
                            'CreatedDate' => date('Y-m-d H:i:s')
                        );
                        $this->db->insert('applications_certificate_other', $data_certificate_other);
                    }

                }else{

                    foreach($certificate as $k=> $certi){
                        $data_certificate = array(
                            'CustomerId' => $this->session->front_user_main->CustomerId,
                            'DocumentCategoryId' => $certi['DocumentCategoryId'],
                            'No' => $certi['No'],
                            'Place' => $certi['Place'],
                            'IssueDate' => $certi['IssueDate'],
                            'ExDate' => $certi['ExDate'],
                            'CreatedDate' => date('Y-m-d H:i:s')
                        );
                        $this->db->insert('applications_certificate', $data_certificate);
                    }

                    foreach($certificate_stcw as $k=> $certi_stcw){
                        $data_certificate_stcw = array(
                            'CustomerId' => $this->session->front_user_main->CustomerId,
                            'DocumentCategoryId' => $certi_stcw['DocumentCategoryId'],
                            'No' => $certi_stcw['No'],
                            'Place' => $certi_stcw['Place'],
                            'IssueDate' => $certi_stcw['IssueDate'],
                            'ExDate' => $certi_stcw['ExDate'],
                            'CreatedDate' => date('Y-m-d H:i:s')
                        );
                        $this->db->insert('applications_certificate_stcw', $data_certificate_stcw);
                    }

                    foreach($certificate_other as $k=> $certi_other){
                        $data_certificate_other = array(
                            'CustomerId' => $this->session->front_user_main->CustomerId,
                            'DocumentCategoryId' => $certi_other['DocumentCategoryId'],
                            'No' => $certi_other['No'],
                            'Place' => $certi_other['Place'],
                            'IssueDate' => $certi_other['IssueDate'],
                            'ExDate' => $certi_other['ExDate'],
                            'CreatedDate' => date('Y-m-d H:i:s')
                        );
                        $this->db->insert('applications_certificate_other', $data_certificate_other);
                    }

                }



                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' .' Failure !!! </strong>']);
                } else {
                    $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Data Saved Successfully '. '</strong>']);
                    $this->db->trans_commit();
                }

                redirect(base_url('User/Create-Your-CV'));

            }

        }else{
            redirect(base_url('User/Register'));
        }

    }

    function experience_create_cv(){

        if ($this->session->has_userdata("front_user_main")){
            $check_data= $this->check_user_data($this->session->front_user_main->CustomerId);
            if($this->input->post('ship')){


                $ships = $this->input->post('ship');
                $rank_exp = $this->input->post('rank_ex');
                $post['CustomerId'] = $this->session->front_user_main->CustomerId;
                $post['CreatedDate'] = date('Y-m-d H:i:s');

//                p($certificate);


                $this->db->trans_begin();

                if($check_data) {

                    $this->db->where('CustomerId', $this->session->front_user_main->CustomerId);
                    $this->db->delete('applications_ship_ex');

                    $this->db->where('CustomerId', $this->session->front_user_main->CustomerId);
                    $this->db->delete('applications_rank_ex_month');

                    foreach($ships as $k=> $ship){
                        $data_certificate = array(

                            'CustomerId' =>$this->session->front_user_main->CustomerId,
                            'RowID' => $ship['RowID'],
                            'Name' => $ship['Name'],
                            'Company' => $ship['Company'],
                            'Rank' => $ship['Rank'],
                            'DateOn' => $ship['DateOn'],
                            'DateOff' => $ship['DateOff'],
                            'SingOff' => $ship['SingOff'],
                            'CreatedDate' => date('Y-m-d H:i:s'),
                            'Note' => $this->input->post('form[Note]'),
                            'Container' => $this->input->post('form[Container]'),
                            'Bulk' => $this->input->post('form[Bulk]'),
                            'MultiPurpose' => $this->input->post('form[MultiPurpose]'),
                            'Tanker' => $this->input->post('form[Tanker]'),
                            'Other' => $this->input->post('form[Other]'),
                            'Cargo' => $this->input->post('form[Cargo]'),
                            'Generators' => $this->input->post('form[Generators]'),
                            'Boilers' => $this->input->post('form[Boilers]'),
                            'Reefer' => $this->input->post('form[Reefer]'),
                        );
                        $this->db->insert('applications_ship_ex', $data_certificate);
                    }


                    foreach($rank_exp as $k=> $rank_ex){
                        $data_rank_exp = array(

                            'CustomerId' =>$this->session->front_user_main->CustomerId,
                            'RankId' => $rank_ex['RankId'],
                            'Month' => $rank_ex['Month'],
                            'CreatedDate' => date('Y-m-d H:i:s'),

                        );
                        $this->db->insert('applications_rank_ex_month', $data_rank_exp);
                    }


                }else{
                    foreach($ships as $k=> $ship){
                        $data_certificate = array(

                            'CustomerId' =>$this->session->front_user_main->CustomerId,
                            'RowID' => $ship['RowID'],
                            'Name' => $ship['Name'],
                            'Company' => $ship['Company'],
                            'Rank' => $ship['Rank'],
                            'DateOn' => $ship['DateOn'],
                            'DateOff' => $ship['DateOff'],
                            'SingOff' => $ship['SingOff'],
                            'CreatedDate' => date('Y-m-d H:i:s'),
                            'Note' => $this->input->post('form[Note]'),
                            'Container' => $this->input->post('form[Container]'),
                            'Bulk' => $this->input->post('form[Bulk]'),
                            'MultiPurpose' => $this->input->post('form[MultiPurpose]'),
                            'Tanker' => $this->input->post('form[Tanker]'),
                            'Other' => $this->input->post('form[Other]'),
                            'Cargo' => $this->input->post('form[Cargo]'),
                            'Generators' => $this->input->post('form[Generators]'),
                            'Boilers' => $this->input->post('form[Boilers]'),
                            'Reefer' => $this->input->post('form[Reefer]'),
                        );
                        $this->db->insert('applications_ship_ex', $data_certificate);
                    }


                    foreach($rank_exp as $k=> $rank_ex){
                        $data_rank_exp = array(

                            'CustomerId' =>$this->session->front_user_main->CustomerId,
                            'RankId' => $rank_ex['RankId'],
                            'Month' => $rank_ex['Month'],
                            'CreatedDate' => date('Y-m-d H:i:s'),

                        );
                        $this->db->insert('applications_rank_ex_month', $data_rank_exp);
                    }
                }




                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' .' Failure !!! </strong>']);
                } else {
                    $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Data Saved Successfully '. '</strong>']);
                    $this->db->trans_commit();
                }

                redirect(base_url('User/Create-Your-CV'));

            }

        }else{
            redirect(base_url('User/Register'));
        }

    }


    function medical_create_cv(){

        if ($this->session->has_userdata("front_user_main")){
            $check_data= $this->check_user_data($this->session->front_user_main->CustomerId);
            if($this->input->post('form')){


                $post = $this->input->post('form');
                $post['CustomerId'] = $this->session->front_user_main->CustomerId;
                $post['CreatedDate'] = date('Y-m-d H:i:s');

                $this->db->trans_begin();

                if($check_data) {

                    $this->db->where('CustomerId', $this->session->front_user_main->CustomerId);
                    $this->db->delete('applications_medical');

                    $this->db->insert('applications_medical', $post);
                }else{
                    $this->db->insert('applications_medical', $post);
                }



                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' .' Failure !!! </strong>']);
                } else {
                    $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Data Saved Successfully '. '</strong>']);
                    $this->db->trans_commit();
                }

                redirect(base_url('User/Create-Your-CV'));

            }

        }else{
            redirect(base_url('User/Register'));
        }

    }

    function travel_create_cv(){

        if ($this->session->has_userdata("front_user_main")){
            $check_data= $this->check_user_data($this->session->front_user_main->CustomerId);
            if($this->input->post('form')){

                $post = $this->input->post('form');

                $visas = $this->input->post('visa');
                $visa_tours = $this->input->post('visa_tour');
                $visa_refuses = $this->input->post('visa_refuse');
                $visa_deports = $this->input->post('visa_deport');

                $post['CustomerId'] = $this->session->front_user_main->CustomerId;
                $post['CreatedDate'] = date('Y-m-d H:i:s');

                $this->db->trans_begin();

                if($check_data) {

                    $this->db->where('CustomerId', $this->session->front_user_main->CustomerId);
                    $this->db->delete('applications_visa');

                    $this->db->where('CustomerId', $this->session->front_user_main->CustomerId);
                    $this->db->delete('applications_visa_other');

                    $this->db->where('CustomerId', $this->session->front_user_main->CustomerId);
                    $this->db->delete('applications_visa_tour');

                    $this->db->where('CustomerId', $this->session->front_user_main->CustomerId);
                    $this->db->delete('applications_visa_refuse');

                    $this->db->where('CustomerId', $this->session->front_user_main->CustomerId);
                    $this->db->delete('applications_visa_deport');

                    $this->db->insert('applications_visa', $post);

                    foreach($visas as $v=> $visa){
                        $data_visa_other = array(

                            'CustomerId' =>$this->session->front_user_main->CustomerId,
                            'RowID' => $visa['RowID'],
                            'Country' => $visa['Country'],
                            'When' => $visa['When'],
                            'Reason' => $visa['Reason'],

                        );
                        $this->db->insert('applications_visa_other', $data_visa_other);
                    }

                    foreach($visa_tours as $t=> $visa_tour){
                        $data_visa_tour = array(

                            'CustomerId' =>$this->session->front_user_main->CustomerId,
                            'RowID' => $visa_tour['RowID'],
                            'Country' => $visa_tour['Country'],
                            'When' => $visa_tour['When'],
                            'Reason' => $visa_tour['Reason'],

                        );
                        $this->db->insert('applications_visa_tour', $data_visa_tour);
                    }

                    foreach($visa_refuses as $r=> $visa_refuse){
                        $data_visa_refuse = array(

                            'CustomerId' =>$this->session->front_user_main->CustomerId,
                            'RowID' => $visa_refuse['RowID'],
                            'Country' => $visa_refuse['Country'],
                            'When' => $visa_refuse['When'],
                            'Reason' => $visa_refuse['Reason'],

                        );
                        $this->db->insert('applications_visa_refuse', $data_visa_refuse);
                    }

                    foreach($visa_deports as $d=> $visa_deport){
                        $data_visa_deport = array(

                            'CustomerId' =>$this->session->front_user_main->CustomerId,
                            'RowID' => $visa_deport['RowID'],
                            'Country' => $visa_deport['Country'],
                            'When' => $visa_deport['When'],
                            'Reason' => $visa_deport['Reason'],

                        );
                        $this->db->insert('applications_visa_deport', $data_visa_deport);
                    }

                }else{
                    $this->db->insert('applications_visa', $post);

                    foreach($visas as $v=> $visa){
                        $data_visa_other = array(

                            'CustomerId' =>$this->session->front_user_main->CustomerId,
                            'RowID' => $visa['RowID'],
                            'Country' => $visa['Country'],
                            'When' => $visa['When'],
                            'Reason' => $visa['Reason'],

                        );
                        $this->db->insert('applications_visa_other', $data_visa_other);
                    }

                    foreach($visa_tours as $t=> $visa_tour){
                        $data_visa_tour = array(

                            'CustomerId' =>$this->session->front_user_main->CustomerId,
                            'RowID' => $visa_tour['RowID'],
                            'Country' => $visa_tour['Country'],
                            'When' => $visa_tour['When'],
                            'Reason' => $visa_tour['Reason'],

                        );
                        $this->db->insert('applications_visa_tour', $data_visa_tour);
                    }

                    foreach($visa_refuses as $r=> $visa_refuse){
                        $data_visa_refuse = array(

                            'CustomerId' =>$this->session->front_user_main->CustomerId,
                            'RowID' => $visa_refuse['RowID'],
                            'Country' => $visa_refuse['Country'],
                            'When' => $visa_refuse['When'],
                            'Reason' => $visa_refuse['Reason'],

                        );
                        $this->db->insert('applications_visa_refuse', $data_visa_refuse);
                    }

                    foreach($visa_deports as $d=> $visa_deport){
                        $data_visa_deport = array(

                            'CustomerId' =>$this->session->front_user_main->CustomerId,
                            'RowID' => $visa_deport['RowID'],
                            'Country' => $visa_deport['Country'],
                            'When' => $visa_deport['When'],
                            'Reason' => $visa_deport['Reason'],

                        );
                        $this->db->insert('applications_visa_deport', $data_visa_deport);
                    }
                }







                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' .' Failure !!! </strong>']);
                } else {
                    $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Data Saved Successfully '. '</strong>']);
                    $this->db->trans_commit();
                }

                redirect(base_url('User/Create-Your-CV'));

            }

        }else{
            redirect(base_url('User/Register'));
        }

    }

    function family_create_cv(){

        if ($this->session->has_userdata("front_user_main")){
            $check_data= $this->check_user_data($this->session->front_user_main->CustomerId);
            if($this->input->post('form')){

                $post = $this->input->post('form');
                $relatives = $this->input->post('relatives');
                $relatives['CustomerId'] = $this->session->front_user_main->CustomerId;


                $childs = $this->input->post('child');
                $bro_siss = $this->input->post('bro_sis');
                $shipping_trades = $this->input->post('shipping_trade');
                $abroads = $this->input->post('abroad');

                $post['CustomerId'] = $this->session->front_user_main->CustomerId;
                $post['CreatedDate'] = date('Y-m-d H:i:s');

                $this->db->trans_begin();

                if($check_data) {

                    $this->db->where('CustomerId', $this->session->front_user_main->CustomerId);
                    $this->db->delete('applications_family_data');

                    $this->db->where('CustomerId', $this->session->front_user_main->CustomerId);
                    $this->db->delete('applications_family_data_relatives');

                    $this->db->where('CustomerId', $this->session->front_user_main->CustomerId);
                    $this->db->delete('applications_family_data_child');

                    $this->db->where('CustomerId', $this->session->front_user_main->CustomerId);
                    $this->db->delete('applications_family_data_brother');

                    $this->db->where('CustomerId', $this->session->front_user_main->CustomerId);
                    $this->db->delete('applications_family_data_shipping_trade');

                    $this->db->where('CustomerId', $this->session->front_user_main->CustomerId);
                    $this->db->delete('applications_family_data_abroad');

                    $this->db->insert('applications_family_data', $post);
                    $this->db->insert('applications_family_data_relatives', $relatives);

                    foreach($childs as $c=> $child){
                        $data_child = array(

                            'CustomerId' =>$this->session->front_user_main->CustomerId,
                            'RowID' => $child['RowID'],
                            'Name' => $child['Name'],
                            'Birth' => $child['Birth'],
                            'CreatedDate' => date('Y-m-d H:i:s'),

                        );
                        $this->db->insert('applications_family_data_child', $data_child);
                    }

                    foreach($bro_siss as $bs=> $bro_sis){
                        $data_bro_sis = array(

                            'CustomerId' =>$this->session->front_user_main->CustomerId,
                            'RowID' => $bro_sis['RowID'],
                            'Name' => $bro_sis['Name'],
                            'Contact' => $bro_sis['Contact'],
                            'Profession' => $bro_sis['Profession'],
                            'CreatedDate' => date('Y-m-d H:i:s'),

                        );
                        $this->db->insert('applications_family_data_brother', $data_bro_sis);
                    }

                    foreach($shipping_trades as $s=> $shipping_trade){
                        $data_shipping = array(

                            'CustomerId' =>$this->session->front_user_main->CustomerId,
                            'RowID' => $shipping_trade['RowID'],
                            'Name' => $shipping_trade['Name'],
                            'Relationship' => $shipping_trade['Relationship'],
                            'Information' => $shipping_trade['Information'],
                            'CreatedDate' => date('Y-m-d H:i:s'),

                        );
                        $this->db->insert('applications_family_data_shipping_trade', $data_shipping);
                    }

                    foreach($abroads as $fa=> $abroad){
                        $data_abroad = array(

                            'CustomerId' =>$this->session->front_user_main->CustomerId,
                            'RowID' => $abroad['RowID'],
                            'Name' => $abroad['Name'],
                            'Relationship' => $abroad['Relationship'],
                            'Information' => $abroad['Information'],
                            'CreatedDate' => date('Y-m-d H:i:s'),

                        );
                        $this->db->insert('applications_family_data_abroad', $data_abroad);
                    }
                }else{
                    $this->db->insert('applications_family_data', $post);
                    $this->db->insert('applications_family_data_relatives', $relatives);

                    foreach($childs as $c=> $child){
                        $data_child = array(

                            'CustomerId' =>$this->session->front_user_main->CustomerId,
                            'RowID' => $child['RowID'],
                            'Name' => $child['Name'],
                            'Birth' => $child['Birth'],
                            'CreatedDate' => date('Y-m-d H:i:s'),

                        );
                        $this->db->insert('applications_family_data_child', $data_child);
                    }

                    foreach($bro_siss as $bs=> $bro_sis){
                        $data_bro_sis = array(

                            'CustomerId' =>$this->session->front_user_main->CustomerId,
                            'RowID' => $child['RowID'],
                            'Name' => $child['Name'],
                            'Birth' => $child['Birth'],
                            'CreatedDate' => date('Y-m-d H:i:s'),

                        );
                        $this->db->insert('applications_family_data_brother', $data_bro_sis);
                    }

                    foreach($shipping_trades as $s=> $shipping_trade){
                        $data_shipping = array(

                            'CustomerId' =>$this->session->front_user_main->CustomerId,
                            'RowID' => $shipping_trade['RowID'],
                            'Name' => $shipping_trade['Name'],
                            'Relationship' => $shipping_trade['Relationship'],
                            'Information' => $shipping_trade['Information'],
                            'CreatedDate' => date('Y-m-d H:i:s'),

                        );
                        $this->db->insert('applications_family_data_shipping_trade', $data_shipping);
                    }

                    foreach($abroads as $fa=> $abroad){
                        $data_abroad = array(

                            'CustomerId' =>$this->session->front_user_main->CustomerId,
                            'RowID' => $abroad['RowID'],
                            'Name' => $abroad['Name'],
                            'Relationship' => $abroad['Relationship'],
                            'Information' => $abroad['Information'],
                            'CreatedDate' => date('Y-m-d H:i:s'),

                        );
                        $this->db->insert('applications_family_data_abroad', $data_abroad);
                    }
                }







                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' .' Failure !!! </strong>']);
                } else {
                    $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Data Saved Successfully '. '</strong>']);
                    $this->db->trans_commit();
                }

                redirect(base_url('User/Create-Your-CV'));

            }

        }else{
            redirect(base_url('User/Register'));
        }

    }




    function forgot_password(){

        $this->view('forgot_password');
    }

    function account_recover(){
        $user_name=$this->input->post('user_name');

        $d['cus_data']=$this->customer->get_by(['Email'=>$user_name]);
        if(is_object($d['cus_data'])) {


            ob_start();
            $this->load->view('email/password-rest-template',$d);
            $mge = ob_get_contents();
            ob_clean();

            $to = $d['cus_data']->Email;
            $subject = 'User Account Recover ';

            $headers = "From: ".Oder_Email." \r\n";
            $headers .= "Reply-To: ".Oder_Email." \r\n";
            $headers .= "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";
//
            mail($to,$subject,$mge,$headers);
//
//            p($cus_data);
//            p($to);
//            $this->load->view('email/password-rest-template',$d);

            echo json_encode('1');
        }else{
            echo json_encode('2');
        }
    }

    function my_account(){

        if ($this->session->has_userdata("front_user_main")){
            $this->view('user_account');
        }else{
            redirect(base_url()."User/Sing-In");
        }
   }

    function my_account_edit(){
        if ($this->session->has_userdata("front_user_main")){

            $d['today']=date('Y-m-d');
            $d['country']=$this->country->order_by('CountryTitle', 'ASC')->get_all();
            $d['one_customer']=$this->customer->get($this->session->front_user_main->CustomerId);


            $this->form_validation->set_rules("form[FirstName]", "First Name", "required");
            $this->form_validation->set_rules("form[LastName]", "Last Name", "required");
//            $this->form_validation->set_rules("form[Email]","Email","trim|required|valid_email");
            $this->form_validation->set_rules("form[Password]","Password","trim|required|min_length[6]|max_length[12]");
            $this->form_validation->set_rules("form[MatchPassword]","Re-type Password","trim|required|matches[form[Password]]");
            $this->form_validation->set_rules("form[Address1]","Address","required");
            $this->form_validation->set_rules("form[CountryId]","Country","required");
            $this->form_validation->set_rules("form[CityId]","City","required");


            if ($this->form_validation->run()) {


                $post = $this->input->post('form');
                $post['CreatedDate']=date('Y-m-d H:i:s');

                unset($post['MatchPassword']);


                $this->customer->customer_data_update($post,"CustomerId=".$this->session->front_user_main->CustomerId);

                $this->db->trans_begin();

                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong>  Failure !!! </strong>']);
                }else{
                    $this->db->trans_commit();
                    $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Successfully Update User Data</strong>']);


                    $this->session->front_user_main->FirstName = $this->input->post('form[FirstName]');
                    $this->session->front_user_main->LastName = $this->input->post('form[LastName]');
                    $this->session->front_user_main->MobileNumber = $this->input->post('form[MobileNumber]');
                    $this->session->front_user_main->LandPhoneNumber = $this->input->post('form[LandPhoneNumber]');
                    $this->session->front_user_main->Password = $this->input->post('form[Password]');
                    $this->session->front_user_main->Address1 = $this->input->post('form[Address1]');
                    $this->session->front_user_main->Address2 = $this->input->post('form[Address2]');
                    $this->session->front_user_main->CountryId = $this->input->post('form[CountryId]');
                    $this->session->front_user_main->CityId = $this->input->post('form[CityId]');

                }
//                redirect(current_url());
            }
//            p($this->db->last_query());

//            p($d['one_customer']);




            $this->view('user_account_edit',$d);

        }else{
            redirect(base_url()."User/Sing-In");
        }

    }

    function getCity(){
        $d = [
            'records' =>$this->db->from('city')->where('CountryId = '.$this->input->post('id').'')->get()->result_array()
        ];

        echo json_encode($d['records']);
    }

    function my_orders(){


        if ($this->session->has_userdata("front_user_main")){

            $where='CustomerId ="'.$this->session->front_user_main->CustomerId.'"';
            $this->db->select('*');
            $this->db->from('order');
            $this->db->where($where);
            $this->db->order_by("Dispatch", "DESC");
            $d['all_orders'] = $this->db->get()->result_object();

            $this->view('my_orders',$d);

        }else{
            redirect(base_url()."User/Sing-In");
        }
    }

    function order_history($ReceiptNo){

//        p($ReceiptNo);
       ;

        $where='ReceiptNo ="'.$ReceiptNo.'" AND IsDeleted=0';
        $this->db->select('*');
        $this->db->from('order');
        $this->db->where($where);
        $d['one_receipt'] = $this->db->get()->row();

        $d['one_customer_city']=$this->city->get($d['one_receipt']->CityId);
        $d['one_customer_country']=$this->country->get($d['one_receipt']->CountryId);

        $d['delivery']=$this->delivery->join('mediacom')->join('country')->join('city')
            ->fields("{$this->delivery->table()}.* , MediaComTitle,CountryTitle ,CityTitle  ")->order_by("Order", "ASC")
            ->get($d['one_receipt']->DeliveryId);

//        p($d['asd']);
//        exit;

        $this->view('order_history',$d);
    }
    public function applied_job(){
        $this->db->select('*');
        $this->db->from('vacancy');
        $this->db->join('category', 'category.CategoryId=vacancy.CategoryId');
        $this->db->join('vacancy_apply', 'vacancy_apply.VacancyId=vacancy.VacancyId');
        $this->db->where('vacancy_apply.CustomerId', $this->session->front_user_main->CustomerId);
        $data['records'] = $this->db->get()->result();
        
        // echo "fuck";
        $this->load->view('job_applied', $data);

    }
    public function save_public_data(){
        if ($this->input->post('form')) {
            $post = $this->input->post('form');
            $post['CustomerId'] = $this->session->front_user_main->CustomerId;
            

            $config['upload_path']          =  FCPATH.'media/uploads/';
                $config['allowed_types']        = 'gif|jpg|png';
                $config['max_size']             = 1024;
                $config['file_name']            = time();

                $this->load->library('upload', $config);

                if ( ! $this->upload->do_upload('file')){
//                    $error = array('error' => $this->upload->display_errors());
//                    p($error);
                }else {
//                    $data = array('upload_data' => $this->upload->data());
//                    $up_data = array('file_name' => $this->upload->data()['file_name']);
//                    p($data);
                    $post['Image']=$this->upload->data()['file_name'];
//                    p($post['Image']);
                }
            



            $check = $this->customer->get_personal_details($this->session->front_user_main->CustomerId);
            if ($check) {
                $res = $this->customer->update_personal_details($this->session->front_user_main->CustomerId, $post);
            }else{
                $post['CreatedDate'] = date('Y-m-d H:s:i');
                $res = $this->customer->insert_personal_details($post);
            }
            
            if ($res) {
                $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Data Saved Successfully '. '</strong>']);
            }else{
                $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' .' Failure !!! </strong>']);
            }




        }
        redirect(base_url().'User/Create-Your-CV');
    }

    public function family_create_cv_insert(){
        if ($this->input->post('form')) {
            $post = $this->input->post('form');
            $post['CustomerId'] = $this->session->front_user_main->CustomerId;

            $family_details = $this->customer->get_family_details($this->session->front_user_main->CustomerId);
            if ($family_details) {
            $res = $this->customer->update_family_details($this->session->front_user_main->CustomerId, $post);    
            }else{
            $post['CreatedDate'] = date('Y-m-d H:i:s');
            $res = $this->customer->insert_family_data($post);
            }

             if ($res) {
                $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Data Saved Successfully '. '</strong>']);
            }else{
                $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' .' Failure !!! </strong>']);
            }

        }
        redirect(base_url().'User/Create-Your-CV');
    }

    public function emergency_contact(){
        if($this->input->post('form')){
            $post = $this->input->post('form');
            $post['CustomerId'] = $this->session->front_user_main->CustomerId;

            $check = $this->customer->get_emergency_data($this->session->front_user_main->CustomerId);
            if ($check) {
               $res = $this->customer->update_emergency_details($this->session->front_user_main->CustomerId, $post);
            }else{
            $post['CreatedDate'] = date('Y-m-d H:i:s');
            $res = $this->customer->insert_emergency_details($post);
            // print_r($post);
            }
            if ($res) {
                $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Data Saved Successfully '. '</strong>']);
            }else{
                $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' .' Failure !!! </strong>']);
            }
        }
        redirect(base_url().'User/Create-Your-CV');
    }

    public function insert_refference(){
        if($this->input->post('form')){
           $post = $this->input->post('form');
           // print_r($post);
           for ($i=1; $i < 4; $i++) { 
              // echo $post[$i]['Company'];
                if ($post[$i]['Company']&&$post[$i]['NameOfPerson']&&$post[$i]['RefPhoneNumber']) {
                    $data = array('Company' => $post[$i]['Company'],
                                    'Address' => $post[$i]['Address'], 
                                    'Title' => $post[$i]['Title'],
                                    'NameOfPerson' => $post[$i]['NameOfPerson'],
                                    'RefPhoneNumber' => $post[$i]['RefPhoneNumber'],
                                    'SubId' => $i,
                                    'CustomerId' => $this->session->front_user_main->CustomerId );

                    $is_check = $this->customer->get_refference_details_check($this->session->front_user_main->CustomerId, $i);
                    if ($is_check) {
                    $res =  $this->customer->update_refference_details($this->session->front_user_main->CustomerId, $i, $data);
                    }else{
                    $data['CrearedDate'] = date('Y-m-d H:i:s');
                    $res = $this->customer->insert_refference($data);
                    }
                }
                
           }
           if ($res) {
                $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Data Saved Successfully '. '</strong>']);
            }else{
                $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' .' Failure !!! </strong>']);
            }

        }

        redirect(base_url().'User/Create-Your-CV');
    }
    public function insert_academic(){
        $post = $this->input->post('form');
        $post['CustomerId'] = $this->session->front_user_main->CustomerId;
        if ($post['AcademicId']) {
            $res = $this->customer->update_academic_data($post['AcademicId'], $post);
        }else{
            $post['CreatedDate'] = date('Y-m-d H:i:s');
            $res = $this->customer->insert_academic_details($post);
            
        }

        if ($res) {
            echo json_encode(1);
        }else{
            echo json_encode(2);
        }

    }
    public function get_academic_details(){
        $data = $this->customer->get_academic_details($this->session->front_user_main->CustomerId);
        echo json_encode($data);
    }
    public function get_academic_data(){
        $AcademicId = $this->input->post('acadeicId');
        $data = $this->customer->get_academeic_data($AcademicId);
        echo json_encode($data);
    }
    public function delete_academic(){
        $AcademicId = $this->input->post('acadeicId');
        $post = array('IsDeleted' => 1 );
        $res = $this->customer->update_academic_data($AcademicId, $post);
        if ($res) {
           echo json_encode(1);
        }else{
            echo json_encode(2);
        }
    }
    public function get_documets_types(){
        $data = $this->customer->get_documets_types();
        echo json_encode($data);
    }
    public function insert_travel_documets(){
        $post = $this->input->post('form');
        $post['CustomerId'] = $this->session->front_user_main->CustomerId;
        if ($post['TravelId']) {
        $check = $this->customer->check_documets_details_update($post['TravelId'], $post['DocumentId'], $this->session->front_user_main->CustomerId);
        if ($check) {
           echo json_encode(3);
        }else{
        $res = $this->customer->update_travel_doc($post['TravelId'], $post);

        if ($res) {
            echo json_encode(1);
        }else{
            echo json_encode(2);
        }
        }

            
        }else{
            $check = $this->customer->check_documents_details($post['DocumentId'], $this->session->front_user_main->CustomerId);
            if ($check) {
                echo json_encode(3);
            }else{
           $post['CreatedDate'] = date('Y-m-d H:i:s');
           $res = $this->customer->insert_travel_doc($post); 
            if ($res) {
            echo json_encode(1);
            }else{
            echo json_encode(2);
            }
            }

        }
        

    }
    public function get_travel_documets(){
        $data = $this->customer->get_travel_documets_list($this->session->front_user_main->CustomerId);
        echo json_encode($data);
    }
    public function get_travel_details_edit(){
        $travel_id = $this->input->post('travel_id');
        $data['documents'] = $this->customer->get_documets_types();
        $data['details'] = $this->customer->get_travel_documets_details($travel_id);
        echo json_encode($data);
    }
    public function delete_travel_documets(){
        $travel_id = $this->input->post('travel_id');
        $data = array('IsDeleted' => 1 );
        $res = $this->customer->update_travel_doc($travel_id, $data);
        if ($res) {
           echo json_encode(1);
        }else{
            echo json_encode(2);
        }
    }
    public function get_certificate_details(){
        $data = $this->customer->get_certificates();
        echo json_encode($data);
    }
    public function insert_sertificate_details(){
        $post = $this->input->post('form');
        $post['CustomerId'] = $this->session->front_user_main->CustomerId;

        if ($post['CertificateTypeId']) {
            $res = $this->customer->update_certificate_data($post['CertificateTypeId'], $post);
        }else{
            $post['CreatedDate'] = date('Y-m-d H:i:s');
            $res = $this->customer->insert_certificate($post);
        }
        if ($res) {
           echo json_encode(1);
        }else{
            echo json_encode(2);
        }
    }
    public function get_certificates(){
        $data = $this->customer->get_certificates_details();
        echo json_encode($data);
    }
    public function edit_certificate(){
        $certificate_type_id = $this->input->post('certificate_type_id');
        $data['certificate'] = $this->customer->get_certificates();
        $data['details'] = $this->customer->get_certificates_data($certificate_type_id);
        echo json_encode($data);
    }
    public function delete_certificate(){
        $certificate_type_id = $this->input->post('certificate_type_id');
        $data = array('IsDeleted' => 1 );
        $res = $this->customer->update_certificate_data($certificate_type_id, $data);
        if ($res) {
            echo json_encode(1);
        }
    }
    public function insert_expraince_details(){
        $post = $this->input->post('form');
        $post['CustomerId'] = $this->session->front_user_main->CustomerId;
        if($post['ExperienceId']){
            $res = $this->customer->update_expriance_details($post['ExperienceId'], $post);
        }else{
            $post['CreatedDate'] = date('Y-m-d H:i:s');
            $res = $this->customer->insert_expraince_details($post);
        }
        if ($res) {
           echo json_encode(1);
        }else{
            echo json_encode(2);
        }
    }
    public function load_expriance(){
        $data = $this->customer->load_expriance_details();
        echo json_encode($data);
    }
    public function edit_expriance(){
        $ExperienceId = $this->input->post('ExperienceId');
        $data = $this->customer->get_expriance_edit($ExperienceId);
        echo json_encode($data);

    }
    public function delete_expriance(){
        $expriance_id = $this->input->post('expriance_id');
        $data = array('IsDeleted' => 1 );
        $res = $this->customer->update_expriance_details($expriance_id, $data);
        if ($res) {
            echo json_encode(1);
        }else{
            echo json_encode(2);
        }
    }
    public function insert_expriance_description(){
        if ($this->input->post('form')) {
            $post = $this->input->post('form');
            $post['CustomerId'] = $this->session->front_user_main->CustomerId;
            $check = $this->customer->get_expriance_note($this->session->front_user_main->CustomerId);
            if ($check) {
                $res = $this->customer->update_customer_expriance_note($this->session->front_user_main->CustomerId, $post);
            }else{
                $post['CreatedDate'] = date('Y-m-d H:i:s');
                $res = $this->customer->insert_customer_expriance_note($post);
            }
            if ($res) {
                $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Your CV Successfully Submited '. '</strong>']);
            }else{
                $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' .' Failure !!! </strong>']);
            }
            redirect(base_url().'User/Create-Your-CV');
        }
    }




}
<?php

include_once APPPATH . "modules/admin/core/MY_Controller.php";

class Applications extends MY_Controller
{
    var $page = "applications";
//  var $img_width = 450;
// var $img_height = 450;
//   var $thumb_width = 120;
//  var $thumb_height = 120;

    function __construct()
    {
        parent::__construct();
        $this->load->model('Applications_model', 'model');
        $this->load->model('Applications_certificate_model', 'certificate');
        $this->load->model('Document_Category_model', 'document_category');
        $this->load->model('Rank_Category_model','rank_category');
//        $this->load->model('Category_model', 'category');
//        $this->load->model('Brand_model', 'brand');
//        $this->load->model('Applications_ship_model', 'ship');
//        $this->load->model('Applications_visa_model', 'visa');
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
        $this->form_validation->set_rules("form[Rank]", "Rank", "required");
        $this->form_validation->set_rules("form[Surname]", "Surname", "required");
        $this->form_validation->set_rules("form[GivenName]", "Given Name", "required");
        $this->form_validation->set_rules("form[ApplicationNo]","Application No","required");

        if ($this->form_validation->run()) {

            $post = $this->input->post('form');
            $certificate=$this->input->post('certificate');
            $this->db->trans_begin();
            if ($_id) {
                $this->model->update($_id, $post);
                $this->db->where('UserId',$_id);
                $this->db->where('UserId',$_id);
                $this->db->delete('applications_certificate');

                foreach($certificate as $certi){
                    $data_certificate = array(
                        'UserId' => $_id,
                        'CategoryId' => $certi['CategoryId'],
                        'No' => $certi['No'],
                        'Place' => $certi['Place'],
                        'IssueDate' => $certi['IssueDate'],
                        'ExDate' => $certi['ExDate']
                    );
                    $this->certificate->insert($data_certificate);
                }

            } else {
                $this->model->insert($post);
                $UserId=$this->model->insert_id();
                foreach($certificate as $certi){
                    $data_certificate = array(
                        'UserId' => $UserId,
                        'CategoryId' => $certi['CategoryId'],
                        'No' => $certi['No'],
                        'Place' => $certi['Place'],
                        'IssueDate' => $certi['IssueDate'],
                        'ExDate' => $certi['ExDate']
                    );
                    $this->certificate->insert($data_certificate);
                }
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
                'obj' => $this->model->get($_id),
                'certificates' => $this->certificate->get_many_by(['UserId'=>$_id]),
            ];
            $this->_form($d, $_id);
        } else {
            $this->index();
        }
    }

    function upload($_id = 0)
    {

        if ($_id) {
            if($this->input->post('form')){
                $this->form_validation->set_rules("form[CategoryId]", "Document Category", "required");
                $this->form_validation->set_rules("form[Document]", "Document", "required");

                if ($this->form_validation->run()) {
                    $where='ApplicationsId='.$_id.' AND CategoryId='.$this->input->post('form[CategoryId]');
                    $result = $this->db->get_where('applications_documents', $where)->row();

                    if(isset($result)){
                        $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> This applicant has selected document </strong>']);
                    }else{
                        $this->db->trans_begin();

                        $post = $this->input->post('form');
                        $post['ApplicationsId'] = $_id;
                        $this->db->insert('applications_documents', $post);

                        if ($this->db->trans_status() === FALSE) {
                            $this->db->trans_rollback();
                            $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' . (!$_id ? "Creation." : "Update.") . ' Failure !!! </strong>']);
                        } else {
                            $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Successfully Created </strong>']);
                            $this->db->trans_commit();
                            redirect(base_url("$this->controller/upload/" . $_id));
                        }
                    }
                }
            }
        }
        $d = [
            'page' => "$this->page/upload",
            'obj_data' => $this->model->get($_id),
            'obj' => $this->search_document($_id),
        ];
        $this->_form($d, $_id);
    }

    function search_document($_id){

    }

    function document_delete($aid,$id){
        $this->db->delete('applications_documents', array('ApplicationsId' => $aid,'CategoryId'=>$id));
        redirect(base_url("$this->controller/upload/".$aid));
    }

    function index()
    {
        $d = [
            'page' => "$this->page/index",
        ];
        $d['records'] = $this->db->get('application_personal')->result();
        $this->_form($d);
    }

    function download_resumes()
    {
        $d = [
            'page' => "$this->page/download_cv",
            'records' => $this->db->get('cv')->result()
        ];
        $this->_form($d);
    }
    
    
    function delete_resumes($_id = 0)
    {
        $this->model->delete_resumes($_id);
        redirect(base_url('admin/applications/download_resumes'));
    }
    


    function verify($id){
        $this->db->trans_begin();
        $data = array(
            'Verify' => 1,
        );

        $this->db->where('CustomerId', $id);
        $this->db->update('application_personal', $data);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' . (!$id ? "Creation." : "Update.") . ' Failure !!! </strong>']);
        } else {
            $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Application Verified Successfully </strong>']);
            $this->db->trans_commit();
        }
        redirect(base_url('admin/applications'));
    }

    function expired()
    {
        $d = [
            'page' => "$this->page/expired",
            'records' => $this->model->get_all()
        ];

        foreach($d['records'] as $record){
            $record->certificates = $this->certificate->get_many_by(['UserId'=>$record->ApplicationsId]);
        }
        $this->_form($d);
    }

    function delete($_id = 0)
    {
        $this->model->delete($_id);
        redirect(base_url("$this->controller"));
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

    function view_detail($_id){
        $d = [
            'page' => "$this->page/view",
            'obj' => $this->model->get($_id),
            'certificates' => $this->certificate->get_many_by(['UserId'=>$_id]),
        ];
        $this->view($d);
    }

    function view_detail_pdf_test($_id){
        $data = [
            'page' => "$this->page/print_pdf",
        ];
        $this->view($data);
    }

    function view_detail_pdf($_id){
        $obj = $this->model->get($_id);
        $CustomerId=$obj->CustomerId;

        $data['certificates_category'] = $this->document_category->order_by('Order','ASC')->get_many_by(['Type'=>'Certificate']);
        $data['stcw_category'] = $this->document_category->order_by('Order','ASC')->get_many_by(['Type'=>'STCW']);
        $data['other_category'] = $this->document_category->order_by('Order','ASC')->get_many_by(['Type'=>'Other']);

        $data['rank_categories'] = $this->rank_category->order_by('Order','ASC')->get_all();

        $data['personal_data']=$this->db->get_where('applications', 'CustomerId='. $CustomerId )->row();
        $data['sea_training']=$this->db->get_where('applications_sea_training', 'CustomerId='. $CustomerId )->row();
        $data['language']=$this->db->get_where('applications_language', 'CustomerId='. $CustomerId )->row();
        $data['education']=$this->db->get_where('applications_education', 'CustomerId='. $CustomerId )->row();

        $data['certificates']=$this->db->get_where('applications_certificate', 'CustomerId='. $CustomerId )->result_object();
        $data['certificates_stcw']=$this->db->get_where('applications_certificate_stcw', 'CustomerId='. $CustomerId )->result_object();
        $data['certificates_other']=$this->db->get_where('applications_certificate_other', 'CustomerId='. $CustomerId )->result_object();

        $data['ship_exs']=$this->db->get_where('applications_ship_ex', 'CustomerId='. $CustomerId )->result_object();
        $data['rank_ex_months']=$this->db->get_where('applications_rank_ex_month', 'CustomerId='. $CustomerId )->result_object();

        $data['medical']=$this->db->get_where('applications_medical', 'CustomerId='. $CustomerId )->row();

        $data['visa']=$this->db->get_where('applications_visa', 'CustomerId='. $CustomerId )->row();
        $data['visa_others']=$this->db->get_where('applications_visa_other', 'CustomerId='. $CustomerId )->result_object();
        $data['visa_tours']=$this->db->get_where('applications_visa_tour', 'CustomerId='. $CustomerId )->result_object();
        $data['visa_refuses']=$this->db->get_where('applications_visa_refuse', 'CustomerId='. $CustomerId )->result_object();
        $data['visa_deports']=$this->db->get_where('applications_visa_deport', 'CustomerId='. $CustomerId )->result_object();

        $data['family_data']=$this->db->get_where('applications_family_data', 'CustomerId='. $CustomerId )->row();
        $data['data_childs']=$this->db->get_where('applications_family_data_child', 'CustomerId='. $CustomerId )->result_object();
        $data['data_brothers']=$this->db->get_where('applications_family_data_brother', 'CustomerId='. $CustomerId )->result_object();
        $data['data_relatives']=$this->db->get_where('applications_family_data_relatives', 'CustomerId='. $CustomerId )->row();

        $data['data_shipping_trades']=$this->db->get_where('applications_family_data_shipping_trade', 'CustomerId='. $CustomerId )->result_object();
        $data['data_abroads']=$this->db->get_where('applications_family_data_abroad', 'CustomerId='. $CustomerId )->result_object();

        //this data will be passed on to the view
        $data['the_content']='PDF Content test';
        $html=$this->load->view("print/print_pdf", $data, true);

        //this the the PDF filename that user will get to download
        $pdfFilePath = time().'-'.url_title('test name')."-application.pdf";

        //load mPDF library
        $this->load->library('pdf');
        //actually, you can pass mPDF parameter on this load() function
        $pdf = $this->pdf->load();
        //generate the PDF!
        $pdf->WriteHTML($html);
        //offer it to user via browser download! (The PDF won't be saved on your server HDD)
        $pdf->Output($pdfFilePath, "I");
    }

    function view_detail_word($_id){
        $obj = $this->model->get($_id);
        $CustomerId=$obj->CustomerId;


        $data['certificates_category'] = $this->document_category->order_by('Order','ASC')->get_many_by(['Type'=>'Certificate']);
        $data['stcw_category'] = $this->document_category->order_by('Order','ASC')->get_many_by(['Type'=>'STCW']);
        $data['other_category'] = $this->document_category->order_by('Order','ASC')->get_many_by(['Type'=>'Other']);

        $data['rank_categories'] = $this->rank_category->order_by('Order','ASC')->get_all();


        $data['personal_data']=$this->db->get_where('applications', 'CustomerId='. $CustomerId )->row();
        $data['sea_training']=$this->db->get_where('applications_sea_training', 'CustomerId='. $CustomerId )->row();
        $data['language']=$this->db->get_where('applications_language', 'CustomerId='. $CustomerId )->row();
        $data['education']=$this->db->get_where('applications_education', 'CustomerId='. $CustomerId )->row();

        $data['certificates']=$this->db->get_where('applications_certificate', 'CustomerId='. $CustomerId )->result_object();
        $data['certificates_stcw']=$this->db->get_where('applications_certificate_stcw', 'CustomerId='. $CustomerId )->result_object();
        $data['certificates_other']=$this->db->get_where('applications_certificate_other', 'CustomerId='. $CustomerId )->result_object();

        $data['ship_exs']=$this->db->get_where('applications_ship_ex', 'CustomerId='. $CustomerId )->result_object();
        $data['rank_ex_months']=$this->db->get_where('applications_rank_ex_month', 'CustomerId='. $CustomerId )->result_object();

        $data['medical']=$this->db->get_where('applications_medical', 'CustomerId='. $CustomerId )->row();

        $data['visa']=$this->db->get_where('applications_visa', 'CustomerId='. $CustomerId )->row();
        $data['visa_others']=$this->db->get_where('applications_visa_other', 'CustomerId='. $CustomerId )->result_object();
        $data['visa_tours']=$this->db->get_where('applications_visa_tour', 'CustomerId='. $CustomerId )->result_object();
        $data['visa_refuses']=$this->db->get_where('applications_visa_refuse', 'CustomerId='. $CustomerId )->result_object();
        $data['visa_deports']=$this->db->get_where('applications_visa_deport', 'CustomerId='. $CustomerId )->result_object();

        $data['family_data']=$this->db->get_where('applications_family_data', 'CustomerId='. $CustomerId )->row();
        $data['data_childs']=$this->db->get_where('applications_family_data_child', 'CustomerId='. $CustomerId )->result_object();
        $data['data_brothers']=$this->db->get_where('applications_family_data_brother', 'CustomerId='. $CustomerId )->result_object();
        $data['data_relatives']=$this->db->get_where('applications_family_data_relatives', 'CustomerId='. $CustomerId )->row();

        $data['data_shipping_trades']=$this->db->get_where('applications_family_data_shipping_trade', 'CustomerId='. $CustomerId )->result_object();
        $data['data_abroads']=$this->db->get_where('applications_family_data_abroad', 'CustomerId='. $CustomerId )->result_object();

        //this data will be passed on to the view
        $data['the_content']='PDF Content test';
        header("Content-type: application/vnd.ms-word");
        header("Content-Disposition: attachment;Filename=".time()."-application.doc");
        $this->load->view("print/print_pdf", $data);
    }

    public function download_pdf($CustomerId){
        $data['personal_data'] = $this->model->get_porsonel_data($CustomerId);
        $data['family_info'] = $this->model->get_family_data($CustomerId);
        $data['emergancey'] = $this->model->get_emergancey_data($CustomerId);
        $data['academic'] = $this->model->get_academic_details($CustomerId);
        $data['document'] = $this->model->get_documents_details($CustomerId);
        $data['certificates'] = $this->model->get_certificate_details($CustomerId);
        $data['experiance'] = $this->model->get_experiance_details($CustomerId);
        $data['note'] = $this->model->get_experiance_details_note($CustomerId);
        $data['reference'] = $this->model->get_refference($CustomerId);
        $data['seaman_book'] = $this->model->get_seamon_book_details($CustomerId);
        $html=$this->load->view("print/print_pdf_new", $data, true);

//this the the PDF filename that user will get to download
        $pdfFilePath = time().'-'.url_title('test name')."-application.pdf";

//load mPDF library
        $this->load->library('pdf');
//actually, you can pass mPDF parameter on this load() function
        $pdf = $this->pdf->load();
//generate the PDF!
        $pdf->WriteHTML($html);
//offer it to user via browser download! (The PDF won't be saved on your server HDD)
        $pdf->Output($pdfFilePath, "I");

    }
    public function download_word($CustomerId){
        $data['personal_data'] = $this->model->get_porsonel_data($CustomerId);
        $data['family_info'] = $this->model->get_family_data($CustomerId);
        $data['emergancey'] = $this->model->get_emergancey_data($CustomerId);
        $data['academic'] = $this->model->get_academic_details($CustomerId);
        $data['document'] = $this->model->get_documents_details($CustomerId);
        $data['certificates'] = $this->model->get_certificate_details($CustomerId);
        $data['experiance'] = $this->model->get_experiance_details($CustomerId);
        $data['note'] = $this->model->get_experiance_details_note($CustomerId);
        $data['reference'] = $this->model->get_refference($CustomerId);
        $data['seaman_book'] = $this->model->get_seamon_book_details($CustomerId);
        
        header("Content-type: application/vnd.ms-word");
        header("Content-Disposition: attachment;Filename=".time()."-application.doc");
        $this->load->view("print/print_pdf_new", $data);
    }

}
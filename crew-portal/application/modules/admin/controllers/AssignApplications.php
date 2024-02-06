<?php

include_once APPPATH . "modules/admin/core/MY_Controller.php";

class AssignApplications extends MY_Controller
{
    var $page = "assign_applications";
    var $img_width = 870;
    var $img_height = 304;

    function __construct()
    {
        parent::__construct();
        $this->load->model('Assign_applications_model', 'model');
        $this->load->model('Applications_model', 'appli');
        $this->load->model('Foreign_model', 'foreign');
        $this->load->model('Applications_visa_model', 'visa');
        $this->load->model('Applications_certificate_model', 'certificate');
        $this->load->model('Applications_ship_model', 'ship');
        $this->load->model('Category_model', 'category');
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


//        $this->form_validation->set_rules("BestSellers[]", "Applications", "required");
        $this->form_validation->set_rules("form[ForeignId]", "Foreign Principal's Name", "required");


        if ($this->form_validation->run()) {

            $post = $this->input->post('BestSellers');

            $this->db->trans_begin();
            if ($_id) {


                $this->db->where('ForeignId',$_id);
                $this->db->delete('assign_applications');

                foreach($post as $key => $value){
                    $intdata=[
                        'ApplicationsId'=>$value,
                        'ForeignId'=>$this->input->post('form[ForeignId]'),
                    ];
                    $this->model->insert($intdata);
                }

//                $this->model->update($_id, $post);

            } else {
//                  p( $post);exit;

                foreach($post as $key => $value){
                    $intdata=[
                        'ApplicationsId'=>$value,
                        'ForeignId'=>$this->input->post('form[ForeignId]'),
                    ];
                    $this->model->insert($intdata);
                }


            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' . (!$_id ? "Creation." : "Update.") . ' Failure !!! </strong>']);
            } else {
                $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong>  Applications Assigned Successfully ' . (!$_id ? "Updated." : "Updated.") . '</strong>']);
                $this->db->trans_commit();
            }
            redirect(current_url());
        }

        $d['foreign'] = $this->foreign->order_by('Order','ASC')->get_all();
        $d['apps'] = $this->appli->order_by('FirstName','ASC')->get_all();

        $this->view($d);
    }

    function edit($_id = 0)
    {
        if ($_id) {

            $selectedApplications=array();
            $records=$this->model->order_by("Order", "ASC")->get_many_by(['ForeignId'=>$_id]);

            foreach($records as $record){
//                p($record);
                $selectedApplications[]=$record->ApplicationsId;
            }
//            p($selectedProducts);exit;


            $d = [
                'page' => "$this->page/form",
                'obj' => $this->model->get($_id),
                'selectedApplications' =>$selectedApplications,
                'for' => $this->foreign->get($_id)
            ];
            $this->_form($d, $_id);
        } else {
            $this->index();
        }
    }

    function index()
    {
//        $selectedProducts=array();
//        $records=$this->model->order_by("Order", "ASC")->get_all();
//        foreach($records as $record){
//            $selectedProducts[]=$record->ProductId;
//        }
        //$this->db->select('*,a.CategoryTitle as aCategoryTitle');
        //$this->db->join('category as a', 'category.ParentId=a.CategoryID','left');
        $d = [
//            'page' => "$this->page/form",
            'page' => "$this->page/index",
//            'selectedProducts' =>$selectedProducts,
            'records' =>$this->foreign->order_by("Order", "ASC")->get_all(),
        ];
        $this->_form($d);
    }

    function expired()
    {

        $Username=$this->session->userdata['user']->Username;
        $ForeignId=$this->foreign->get_by('Email',$Username)->ForeignId;

        $where_new="`assign_applications`.ForeignId =$ForeignId";
        $this->db->select('assign_applications.*,applications.*');
        $this->db->from('assign_applications');
        $this->db->join('applications', 'assign_applications.ApplicationsId = applications.ApplicationsId');
        $this->db->where($where_new);
        $d['records']=$this->db->get()->result();

        $d = [
            'page' => "$this->page/expired",
            'records' => $d['records']
        ];

        foreach($d['records'] as $record){
//            $d['obj'] =$this->model->get($record->ApplicationsId);
            $record->visa = $this->visa->get_by(['UserId'=>$record->ApplicationsId]);
            $record->certificates = $this->certificate->get_many_by(['UserId'=>$record->ApplicationsId]);
        }


        $this->_form($d);
    }

    function view_applications(){
        $Username=$this->session->userdata['user']->Username;
        $ForeignId=$this->foreign->get_by('Email',$Username)->ForeignId;

        $where_new="`assign_applications`.ForeignId =$ForeignId";
        $this->db->select('assign_applications.*,applications.*');
        $this->db->from('assign_applications');
        $this->db->join('applications', 'assign_applications.ApplicationsId = applications.ApplicationsId');
        $this->db->where($where_new);
        $d['records']=$this->db->get()->result();

        $d = [
            'page' => "$this->page/view_index",
//            'records' =>$this->model->get_many_by(['ForeignId'=>$ForeignId]),
            'records' =>$d['records'],
        ];
        $this->_form($d);

    }

    function view_app($_id){
//        p($_id);
        $d = [
            'page' => "$this->page/view_app_form",
            'obj' => $this->appli->get($_id),
            'visa' => $this->visa->get_by(['UserId'=>$_id]),
            'certificates' => $this->certificate->get_many_by(['UserId'=>$_id]),
            'ships' => $this->ship->get_many_by(['UserId'=>$_id])
        ];
        $d['categories'] = $this->category->order_by('Order','ASC')->get_many_by(['Type'=>'0']);
//            p($d['ships']);exit;
//        $this->_form($d, $_id);
        $this->view($d);
    }

    function delete($_id = 0)
    {
        $dependencies=$this->model->check_dependencies($_id);
        if($dependencies){
            $this->session->set_flashdata('deletemsg', "Sorry !! Cannot delete  a parent Category!");
            redirect(base_url("admin/$this->controller"));
        }else{
            $this->model->delete($_id);
            redirect(base_url("admin/$this->controller"));
        }
    }

    function rearrange()
    {
        $this->db->select('*,p.ProductId as pProductId, p.Order as pOrder,best_sellers_product.Order as tOrder');
        $this->db->join('product as p','p.ProductId=best_sellers_product.ProductId');
        $d = [
            'page' => "$this->page/rearrange",
            'records' => $this->model->order_by("best_sellers_product.Order", "ASC")->get_all()
        ];
       // p($this->db->last_query());
       // p($d['record']);
      //  exit;
        $this->_form($d);

    }

	//**********************Tharaniya 2018-09-11*************************//
    function view_doc($_id){
        $where_new="`applications_documents`.ApplicationsId =$_id";
        $this->db->select('applications_documents.*,category.CategoryTitle,category.CategoryId');
        $this->db->from('applications_documents');
        $this->db->join('category', 'applications_documents.CategoryId = category.CategoryId');
        $this->db->where($where_new);
       $records=$this->db->get()->result();
        $d = [
            'page' => "$this->page/view_doc",
            'records' => $records
              ];
//            p($d);exit;
//        $this->_form($d, $_id);
//        p($d);
        $this->view($d);
    }
//***********************************************************//


}
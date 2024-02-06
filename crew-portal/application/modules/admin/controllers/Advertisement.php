<?php

include_once APPPATH . "core/MY_Controller.php";

class Advertisement extends MY_Controller
{
    var $page = "advertisement";
//    var $img_width = 1000;
//    var $img_height = 1000;



    function __construct()
    {
        parent::__construct();
        $this->load->model('Advertisement_model', 'model');
        $this->load->model('Country_model', 'country');
//        $this->load->model('Brand_model', 'brand');
        $this->controller = get_class();

        $this->location = [
            ['index'=>'1', 'value'=> "Home Page Location 01"],
            ['index'=>'2', 'value'=> "Home Page Location 02"],
            ['index'=>'3', 'value'=> "Home Page Location 03"],
//            ['index'=>'4', 'value'=> "Home Page Location 04"],
//            ['index'=>'5', 'value'=> "Home Page Location 05"],
//            ['index'=>'6', 'value'=> "Home Page Location 06"],
//            ['index'=>'7', 'value'=> "Packages Page Advertisement"],
//            ['index'=>'8', 'value'=> "Package-Details page Advertisement"],
//            ['index'=>'9', 'value'=> "IP Tv page Advertisement"]
        ];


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


        $this->form_validation->set_rules("form[AddTitle]", "Advertisement Title", "required");
       // $this->form_validation->set_rules("form[LocationId]", "Advertisement Location", "required");
//        $this->form_validation->set_rules("form[Salary]", "Salary", "required");
//        $this->form_validation->set_rules("form[ShortDescription]","Short Description","required");
        $this->form_validation->set_rules("form[Image]","Advertisement Image","required");


        if ($this->form_validation->run()) {

            $post = $this->input->post('form');
//            $post['MoreImage'] = json_encode($this->input->post('image'));
            $this->db->trans_begin();
            if ($_id) {

                $this->model->update($_id, $post);

            } else {
                //  p( $post);exit;
                $this->model->insert($post);

            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong> ' . (!$_id ? "Creation." : "Update.") . ' Failure !!! </strong>']);
            } else {
                $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Advertisement Successfully ' . (!$_id ? "Created." : "Updated.") . '</strong>']);
                $this->db->trans_commit();
            }

            redirect(current_url());
        }
        $d['locations'] = $this->location;


        $this->view($d);

    }

    function edit($_id = 0)
    {
        if ($_id) {

            $imagesize=array();
            $imagesize[1]=['img_width'=>900,'img_height'=>800];
            $imagesize[2]=['img_width'=>450,'img_height'=>800];
            $imagesize[3]=['img_width'=>450,'img_height'=>800];
            $imagesize[4]=['img_width'=>350,'img_height'=>169];
            $imagesize[5]=['img_width'=>234,'img_height'=>447];
            $imagesize[6]=['img_width'=>226,'img_height'=>398];
            $imagesize[7]=['img_width'=>226,'img_height'=>398];
            $imagesize[8]=['img_width'=>580,'img_height'=>99];
            $imagesize[9]=['img_width'=>580,'img_height'=>99];
            $imagesize[10]=['img_width'=>226,'img_height'=>398];
            $imagesize[11]=['img_width'=>270,'img_height'=>345];
            $imagesize[12]=['img_width'=>871,'img_height'=>288];
            $imagesize[13]=['img_width'=>871,'img_height'=>288];
            $imagesize[14]=['img_width'=>871,'img_height'=>288];
            $imagesize[15]=['img_width'=>871,'img_height'=>288];
            $imagesize[16]=['img_width'=>871,'img_height'=>288];
            if($imagesize!=''){
                $this->img_width = $imagesize[$_id]['img_width'];
                $this->img_height = $imagesize[$_id]['img_height'];

            }
            $d = [
                'page' => "$this->page/form",
                'obj' => $this->model->get($_id),
                'imagesize' => $imagesize
            ];


            $this->_form($d, $_id);
        } else {
            $this->index();
        }
    }

    function index()
    {
        $d = [
            'page' => "$this->page/index",
//            'records' => $this->model->join('country')
//                ->fields("iptv.*,country.CountryId, CountryTitle   ")
//                ->get_all()
            'records' => $this->model->get_all()
        ];
     //   p($d['records']);
//        echo $this->db->last_query();
        $d['locations'] = $this->location;
        $this->view($d);
    }

    function delete($_id = 0)
    {
        $this->model->delete($_id);
        redirect(base_url("admin/$this->controller"));
    }

    function rearrange()
    {

        $d = [
            'page' => "$this->page/rearrange",
            'records' => $this->model->join('country')
                ->fields("{$this->model->table()}.* , country.CountryId, CountryTitle ")->order_by("Order", "ASC")
                ->get_all()
//            'records' => $this->model->limit(18)->get_all()
        ];
//        $d = [
//            'page' => "$this->page/rearrange",
//            'record' => $this->model->order_by("Order", "ASC")->get_all()
//        ];
//        p($this->db->last_query());
        $this->_form($d);

    }


    function crop($data){
        $config['image_library'] = 'gd2';
        $config['source_image'] = $data['full_path'];
        $config['x_axis'] = 0 ;
        $config['y_axis'] = 0 ;
        $config['maintain_ratio'] = FALSE;

        $source_ratio = $data['image_width'] / $data['image_height'];
        $new_ratio = $this->img_width / $this->img_height;
        if($source_ratio!=$new_ratio)  {
            if($new_ratio > $source_ratio || (($new_ratio == 1) && ($source_ratio < 1)))
            {
                $config['width'] = $data['image_width'];
                $config['height'] = round($data['image_width']/$new_ratio);
                $config['y_axis'] = round(($data['image_height'] - $config['height'])/2);
                $config['x_axis'] = 0;
            }
            else
            {
                $config['width'] = round($data['image_height'] * $new_ratio);
                $config['height'] = $data['image_height'];
                $size_config['x_axis'] = round(($data['image_width'] - $config['width'])/2);
                $size_config['y_axis'] = 0;
            }
        }
        $config['new_image'] =  $data['full_path'];
        $this->load->library('image_lib', $config);
        $this->image_lib->crop();
        $this->image_lib->clear();
    }

    function resize($data){
        $config = array();
        $config['image_library'] = 'gd2';
        $config['source_image'] = $data['full_path'];
        $config['create_thumb'] = FALSE;
        $config['new_image'] = FCPATH.'media/img/thumbs/'.$data['file_name'];
        $config['maintain_ratio'] = TRUE;
        $config['width'] = $this->img_width;
        $this->image_lib->initialize($config);
        $this->image_lib->resize();
        $this->image_lib->clear();
    }

    function my_do_upload($_id=0){

        $imagesize=array();
        $imagesize[1]=['img_width'=>900,'img_height'=>800];
        $imagesize[2]=['img_width'=>450,'img_height'=>800];
        $imagesize[3]=['img_width'=>450,'img_height'=>800];
        $imagesize[4]=['img_width'=>350,'img_height'=>169];
        $imagesize[5]=['img_width'=>234,'img_height'=>447];
        $imagesize[6]=['img_width'=>226,'img_height'=>398];
        $imagesize[7]=['img_width'=>226,'img_height'=>398];
        $imagesize[8]=['img_width'=>580,'img_height'=>99];
        $imagesize[9]=['img_width'=>580,'img_height'=>99];
        $imagesize[10]=['img_width'=>226,'img_height'=>398];
        $imagesize[11]=['img_width'=>270,'img_height'=>345];
        $imagesize[12]=['img_width'=>871,'img_height'=>288];
        $imagesize[13]=['img_width'=>871,'img_height'=>288];
        $imagesize[14]=['img_width'=>871,'img_height'=>288];
        $imagesize[15]=['img_width'=>871,'img_height'=>288];
        $imagesize[16]=['img_width'=>871,'img_height'=>288];

        if($imagesize!=''){
            $this->img_width = $imagesize[$_id]['img_width'];
            $this->img_height = $imagesize[$_id]['img_height'];

        }


        $this->load->helper(array('form', 'url', 'file'));
        $upload_path_url = base_url() . 'uploads/';

        $config['upload_path'] =  FCPATH.'media/img/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size'] = '30000';
        $config['file_name'] = time();

        $this->load->library('upload', $config);

        if ($this->upload->do_upload()) {
            $data = $this->upload->data();
            $this->crop($data);
            $this->resize($data);

            $info = new stdClass();
            $info->name = $data['file_name'];
            $info->url = $upload_path_url . $data['file_name'];
            // I set this to original file since I did not create thumbs.  change to thumbnail directory if you do = $upload_path_url .'/thumbs' .$data['file_name']

            $info->error = null;

            $files[] = $info;
            if ($this->input->is_ajax_request()) {
                echo json_encode(array("files" => $files));
            } else {
                $file_data['upload_data'] = $this->upload->data();
                echo json_encode($file_data);
            }
        }else{
            echo json_encode($this->upload->display_errors());
        }
    }


}
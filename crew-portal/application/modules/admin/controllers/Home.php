<?php
//include_once APPPATH . "core/MY_Controller.php";
class Home extends CI_Controller
//class Home extends MY_Controller
{
    function index()
    {
        if ($this->session->has_userdata('user') == FALSE) {
            $d['error'] = "";
            $this->form_validation->set_rules('username', '', 'required');
            $this->form_validation->set_rules('password', '', 'required|sha1');
            if ($this->form_validation->run()) {
                $this->load->model('user_model', 'user');

                $user = $this->user->get_by([
                    'Username' => $this->input->post('username'),
                    'Password' => $this->input->post('password')
                ]);

                if (is_object($user)) {
                    $this->session->set_userdata("user", $user);
                    if ($this->session->userdata('url'))
                        redirect($this->session->userdata('url'));
                    redirect(base_url('admin'));
                } else {
                    $d['error'] = "Invalid Username or Password";
                }
            }
            $this->load->view('login', $d);
        } else {
            if ($this->session->has_userdata('url'))
                redirect($this->session->userdata('url'));
            $this->controller = 'Home';

            $today=date('Y-m-d');
            $d['today']=$today;
//            BETWEEN '2011-03-18' AND '2011-09-18'
//            $where=" Dispatch != 1 AND `OrderDate` BETWEEN '".$today." 00:00:00' AND '".$today." 23:59:59'";
//            $this->db->select('order.*,customer.*');
//            $this->db->from('order');
//            $this->db->join('customer', 'order.CustomerId = customer.CustomerId');
//            $this->db->where($where);
//            $d ['new_order'] = $this->db->get()->num_rows();
//
//
//
//            $where=' Dispatch != 1 AND Cancel !=1';
//            $this->db->select('order.*,customer.*');
//            $this->db->from('order');
//            $this->db->join('customer', 'order.CustomerId = customer.CustomerId');
//            $this->db->where($where);
//            $d ['pending_order'] = $this->db->get()->num_rows();
//
//            $where=' Dispatch != 0';
//            $this->db->select('order.*,customer.*');
//            $this->db->from('order');
//            $this->db->join('customer', 'order.CustomerId = customer.CustomerId');
//            $this->db->where($where);

//            $where=' Qty = 0';
//            $this->db->select('product_option.*,product.*,option.*');
//            $this->db->from('product_option');
//            $this->db->join('product', 'product_option.ProductId = product.ProductId');
//            $this->db->join('option', 'product_option.OptionId = option.OptionId');
//            $this->db->where($where);

//            $d ['delivered_order'] = $this->db->get()->num_rows();
            $d['user']=$this->session->userdata('user');
//            $d ['page'] = "../dashboard";
//            p($d ['records']);

            $this->load->view('dashboard', $d);
//            $this->view('dashboard',$d);
//            $this->view($d);
        }
    }

    function logout()
    {
        $this->session->sess_destroy();
        echo json_encode(['logout' => true]);
    }

}
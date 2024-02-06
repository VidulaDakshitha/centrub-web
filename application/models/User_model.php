<?php


class User_model extends MY_Model
{
    var $_table = "user_tab",
        $primary_key = "UserId";
        
        
    function order_summary_insert(){
        $FirstName=$this->input->post('first_name');
        $LastName=$this->input->post('last_name');
        $Email=$this->input->post('user_name');
        $Password=$this->input->post('password');

        $data = array(
            'Token' => 'facebook',
            'FirstName'=>$FirstName,
            'LastName'=>$LastName,
            'Email'=>$Email,
            'Password'=>$Password
        );
        return $this->db->insert('customer',$data);
    }
    
}




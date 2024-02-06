<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 10/17/2016
 * Time: 10:47 AM
 */
class Blog_model extends MY_Model
{
    var $_table = "blog",
        $primary_key = "BlogId";

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];

public function get_home_blog(){
	$this->db->where('IsDeleted', 0);
	$this->db->limit(6);
	$this->db->order_by('BlogId', 'desc');
	$data = $this->db->get('blog');
	return $data->result();
}
public function get_blog_home($id){
	$this->db->where('BlogId', $id);
	$data = $this->db->get('blog');
	return $data->row();
}
}
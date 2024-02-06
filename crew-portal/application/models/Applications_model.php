<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 10/17/2016
 * Time: 10:47 AM
 */
class Applications_model extends CI_Model
{
    // var $_table = "applications",
    //     $primary_key = "ApplicationsId";

    // var $before_create = ['prop_data_before_create'];
    // var $before_update = ['prop_data_before_update'];

function __construct()
    {
        parent::__construct();
    }


public function get_porsonel_data($CustomerId){
	$this->db->where('CustomerId', $CustomerId);
	$data = $this->db->get('application_personal');
	return $data->row();
}

public function delete_porsonel_data($CustomerId){
	$this->db->where('CustomerId', $CustomerId);
	$data = $this->db->get('application_personal');
	return $data->row();
}

public function get_family_data($CustomerId){
	$this->db->where('CustomerId', $CustomerId);
	$data = $this->db->get('application_family');
	return $data->row();
}

public function get_emergancey_data($CustomerId){
	$this->db->where('CustomerId', $CustomerId);
	$data = $this->db->get('application_emergency');
	return $data->row();
}
public function get_academic_details($CustomerId){
	$this->db->where('CustomerId', $CustomerId);
	$this->db->where('IsDeleted', 0);
	$data = $this->db->get('application_academic');
	return $data->result();
}
public function get_documents_details($CustomerId){
	$this->db->select('document_category.DocumentCategoryTitle, application_travel.*');
        $this->db->from('application_travel');
        $this->db->join('document_category', 'document_category.DocumentCategoryId=application_travel.  DocumentId');
        $this->db->where('application_travel.CustomerID', $CustomerId);
        $this->db->where('application_travel.IsDeleted', 0);
        $data = $this->db->get();
        return $data->result();
}
public function get_certificate_details($CustomerId){
	$this->db->select('document_category.DocumentCategoryTitle, application_certificate.*');
        $this->db->from('application_certificate');
        $this->db->join('document_category', 'document_category.DocumentCategoryId=application_certificate.CertificateId');
        $this->db->where('application_certificate.IsDeleted', 0);
        $this->db->where('application_certificate.CustomerId', $CustomerId);
        $data = $this->db->get();
        return $data->result();
}
public function get_experiance_details($CustomerId){
	$this->db->where('CustomerId', $CustomerId);
        $this->db->where('IsDeleted', 0);
        $data = $this->db->get('application_experience');
        return $data->result();
}
public function get_experiance_details_note($CustomerId){
	$this->db->where('CustomerId', $CustomerId);
        $data = $this->db->get('application_expreriance_note');
        return $data->row();
}
public function get_refference($CustomerId){
	$this->db->where('CustomerId', $CustomerId);
    $data = $this->db->get('application_reffrences');
    return $data->result();
}
public function get_seamon_book_details($CustomerId){
	$this->db->where('CustomerId', $CustomerId);
	$this->db->where('CertificateId', 52);
	$data = $this->db->get('application_certificate');
	return $data->row();

	// 52
}

public function delete_resumes($CVId){
	$this->db->where('CVId', $CVId);
    return $this->db->delete('cv');
}

        




}
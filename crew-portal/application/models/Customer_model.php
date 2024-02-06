<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 10/17/2016
 * Time: 10:47 AM
 */
class Customer_model extends MY_Model
{

    var $_table = "customer",
        $primary_key = "CustomerId";
//        $soft_delete_key = 'vacancy.IsDeleted';

//    var $before_create = ['prop_data_before_create'];
//    var $before_update = ['prop_data_before_update'];


    function customer_data_insert($post){
        $this->db->insert('customer', $post);
    }

    function customer_data_update($post,$id){
        $this->db->where($id);
        $this->db->update('customer',$post);
    }

    function update_customer_cart($data,$id){
//        return $this->db->update('customer',$data) ? TRUE : FALSE;
        $this->db->where($id);
        $this->db->update('customer',$data);

    }
    public function insert_personal_details($post){
        return $this->db->insert('application_personal', $post);
    }
    public function get_personal_details($cus_id){
        $this->db->where('CustomerId', $cus_id);
        $data = $this->db->get('application_personal');
        return $data->row();
    }
    public function update_personal_details($cus_id, $post){
        $this->db->where('CustomerId', $cus_id);
        return $this->db->update('application_personal', $post);
    }
    public function insert_family_data($post){
        return $this->db->insert('application_family', $post);
    }
    public function get_family_details($user_id){
        $this->db->where('CustomerId', $user_id);
        $data = $this->db->get('application_family');
        return $data->row();
    }
    public function update_family_details($CustomerId, $post){
        $this->db->where('CustomerId', $CustomerId);
        return $this->db->update('application_family', $post);
    }
    public function insert_emergency_details($post){
        return $this->db->insert('application_emergency', $post);
    }
    public function get_emergency_data($CustomerId){
        $this->db->where('CustomerId', $CustomerId);
        $data = $this->db->get('application_emergency');
        return $data->row();
    }
    public function update_emergency_details($CustomerId, $post){
        $this->db->where('CustomerId', $CustomerId);
        return $this->db->update('application_emergency', $post);
    }
    public function insert_refference($data){
        return $this->db->insert('application_reffrences', $data);
    }
    public function get_refference($customer_id){
        $this->db->where('CustomerId', $customer_id);
        $data = $this->db->get('application_reffrences');
        return $data->result();
    }
    public function get_refference_details_check($CustomerId, $i){
        $this->db->where('CustomerId', $CustomerId);
        $this->db->where('SubId', $i );
        $data = $this->db->get('application_reffrences');
        return $data->result();
    }
    public function update_refference_details($CustomerId, $i, $data){
        $this->db->where('CustomerId', $CustomerId);
        $this->db->where('SubId', $i );
        return $this->db->update('application_reffrences', $data);
    }
    public function insert_academic_details($post){
        return $this->db->insert('application_academic', $post);
    }
    public function get_academic_details($customer_id){
        $this->db->where('CustomerId', $customer_id);
        $this->db->where('IsDeleted', 0);
        $data = $this->db->get('application_academic');
        return $data->result();
    }
    public function get_academeic_data($AcademicId){
        $this->db->where('AcademicId', $AcademicId);
        $data = $this->db->get('application_academic');
        return $data->row();
    }
    public function update_academic_data($AcademicId, $post){
        $this->db->where('AcademicId', $AcademicId);
        return $this->db->update('application_academic', $post);
    }
    public function get_documets_types(){
        $this->db->where('Type', 'Document');
        $this->db->where('IsDeleted', 0);
        $data = $this->db->get('document_category');
        return $data->result();
    }
    public function insert_travel_doc($post){
        return $this->db->insert('application_travel', $post);
    }
    public function check_documents_details($DocumentId, $customer_id){
        $this->db->where('CustomerID', $customer_id);
        $this->db->where('DocumentId', $DocumentId);
        $this->db->where('IsDeleted', 0);
        $data = $this->db->get('application_travel');
        return $data->result();
    }
    public function get_travel_documets_list($customer_id){
        // $this->db->where('CustomerID', $customer_id);
        // $this->db->where('IsDeleted', 0);
        // $data = $this->db->get('application_travel');
        // return $data->result();
        $this->db->select('document_category.DocumentCategoryTitle, application_travel.*');
        $this->db->from('application_travel');
        $this->db->join('document_category', 'document_category.DocumentCategoryId=application_travel.  DocumentId');
        $this->db->where('application_travel.CustomerID', $customer_id);
        $this->db->where('application_travel.IsDeleted', 0);
        $data = $this->db->get();
        return $data->result();
    }
    public function get_travel_documets_details($travel_id){
        $this->db->where('TravelId', $travel_id);
        $data = $this->db->get('application_travel');
        return $data->row();
    }
    public function update_travel_doc($TravelId, $post){
        $this->db->where('TravelId', $TravelId);
        return $this->db->update('application_travel', $post);
    }
    public function check_documets_details_update($travel_id, $documet_id, $customer_id){
        $this->db->where('CustomerID', $customer_id);
        $this->db->where('DocumentId', $documet_id);
        $this->db->where('TravelId!=', $travel_id);
        $this->db->where('IsDeleted', 0);
        $data = $this->db->get('application_travel');
        return $data->result();
    }
    public function get_certificates(){
        $this->db->where('Type', 'Certificate');
        $this->db->where('IsDeleted', 0);
        $data = $this->db->get('document_category');
        return $data->result();
    }
    public function insert_certificate($post){
        return $this->db->insert('application_certificate', $post);
    }
    public function get_certificates_details(){
        $this->db->select('document_category.DocumentCategoryTitle, application_certificate.*');
        $this->db->from('application_certificate');
        $this->db->join('document_category', 'document_category.DocumentCategoryId=application_certificate.CertificateId');
        $this->db->where('application_certificate.IsDeleted', 0);
        $this->db->where('application_certificate.CustomerId', $this->session->front_user_main->CustomerId);
        $data = $this->db->get();
        return $data->result();
    }
    public function get_certificates_data($certificate_type_id){
        $this->db->where('CertificateTypeId', $certificate_type_id);
        $data = $this->db->get('application_certificate');
        return $data->row();
    }
    public function update_certificate_data($CertificateTypeId, $post){
        $this->db->where('CertificateTypeId', $CertificateTypeId);
        return $this->db->update('application_certificate', $post);
    }
    public function insert_expraince_details($post){
        return $this->db->insert('application_experience', $post);
    }
    public function load_expriance_details(){
        $this->db->where('CustomerId', $this->session->front_user_main->CustomerId);
        $this->db->where('IsDeleted', 0);
        $data = $this->db->get('application_experience');
        return $data->result();

    }
    public function get_expriance_edit($ExperienceId){
        $this->db->where('ExperienceId', $ExperienceId);
        $data = $this->db->get('application_experience');
        return $data->row();
    }
    public function update_expriance_details($ExperienceId, $post){
        $this->db->where('ExperienceId', $ExperienceId);
        return $this->db->update('application_experience', $post);
    }
    public function insert_customer_expriance_note($post){
        return $this->db->insert('application_expreriance_note', $post);
    }
    public function get_expriance_note($cus_id){
        $this->db->where('CustomerId', $cus_id);
        $data = $this->db->get('application_expreriance_note');
        return $data->row();
    }
    public function update_customer_expriance_note($customer_id, $post){
        $this->db->where('CustomerId', $customer_id);
        return $this->db->update('application_expreriance_note', $post);
    }


}
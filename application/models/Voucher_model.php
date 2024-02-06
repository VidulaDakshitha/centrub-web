<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 10/17/2016
 * Time: 10:47 AM
 */
class Voucher_model extends MY_Model
{
    var $_table = "voucher",
        $primary_key = "VoucherId";

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];

    var $has_many = [
        'sub' => ['model'=>'Subcategory_model', 'primary_key'=>'CategoryId'],
        'product'=>['model'=> 'Product_model' , 'primary_key' => 'CategoryId' ]
    ];

	public function get_voucher_data($voucher_id){
		$this->db->where('IsDeleted', 0);
		$this->db->where('Order', 0);
		$this->db->where('VoucherNumber', $voucher_id);
        $this->db->where('VoucherExpireDate>=', date('Y-m-d'));
		$data = $this->db->get('voucher');	
		return $data->result();
	}
    public function update_voucher_status($voucher_data, $VoucherId){
        $this->db->where('VoucherId', $VoucherId);
        $this->db->update('voucher', $voucher_data);
    }
    public function change_voucher_status($voucher_data, $voucher_code){
        $this->db->where('VoucherCode', $voucher_code);
        return $this->db->update('voucher', $voucher_data);
    }

}


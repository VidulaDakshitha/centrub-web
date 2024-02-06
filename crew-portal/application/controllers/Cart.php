<?php

/**
 * Crea PhpStorm.
 * User: ITMart-6
 * Date: 7/4/2017
 * Time: 1:00 PM
 */
class Cart extends Front_Controller
{

    function __construct()
    {
        parent::__construct();
//        $this->load->helper("url");
        $this->load->library('cart');
        $this->load->model('Product_model', 'product');
        $this->load->model('Coupon_model','copon');
        $this->load->model('Voucher_model','voucher');
        $this->load->model('Customer_model','customer');

        $this->load->model('City_model','city');
        $this->load->model('Country_model','country');
        $this->load->model('Free_Ship_model','freeship');
        $this->load->model('Delivery_model','delivery');
        $this->load->model('Bank_model', 'bank');
        $this->load->library('Ipg');
    }


    function add(){


//        $this->cart->destroy();
        $ProductId=$this->input->post('id');
        $avl_qty=$this->input->post('avl_qty');
        $qty=$this->input->post('qty');
        $product_option_id=$this->input->post('product_option_id');


        $pro = $this->product->get($ProductId);

        $where='ProductOptionId='.$this->input->post('product_option_id');
//        $result = $this->db->get_where('product_option', $where)->row();

        $this->db->select('product_option.ProductOptionId,product_option.OptionId,product_option.ProductId,product_option.Price,product_option.Qty,product_option.DiscountType,product_option.DiscountValue,product_option.DsiscountExpireDate,product_option.DsiscountStartDate,OptionTitle');
        $this->db->from('product_option');
        $this->db->join('option', 'product_option.OptionId = option.OptionId');
        $this->db->where($where);
        $result = $this->db->get()->row();




        if(count($this->cart->contents()) > 0){

//            p($qty);
//            p($avl_qty);

            foreach($this->cart->contents() as $item):

                $cart_pro_id=$item['id'];
                $cart_pro_option_id=$item['product_option_id'];
                $cart_pro_qty=$item['qty'];

//                p($product_option_id);
//                p($cart_pro_option_id);
//                exit;


                if($cart_pro_id ==$ProductId && $cart_pro_option_id == $product_option_id) {
                    $temp_qty = $cart_pro_qty + $qty;

                    if ($avl_qty >= $temp_qty) {

                        $this->cart->insert(
                            array(
                                'id' => $ProductId,
                                'product_option_id' => $this->input->post('product_option_id'),
                                'price' => $this->input->post('price'),
                                'qty' => $this->input->post('qty'),
                                'image' => $pro->Image,
                                'name' => url_title("$pro->ProductTitle"),
                                'pro_ori_name' => $pro->ProductTitle,
                                'url_name' => url_title("$pro->ProductTitle"),
                                'Weight' => $pro->Weight,
                                'options' => $result

                            )
                        );
                        $this->updateDB();
//                        $message = 'Item added successfully';
                        $message = 'A new item has been added to your Shopping Cart';
                        echo json_encode($message);
                        exit;
                    } else {

                        $message = 'The quantity you entered exceeds the available quantity of permitted items for ' . $item['name'] . '. Please enter a number not exceeding ' . $avl_qty;
                        echo json_encode($message);
                        exit;
                    }

                }
                else{

                    $temp_qty = $cart_pro_qty + $qty;
                    if($avl_qty < $temp_qty){
                        $message = ' The quantity you entered exceeds the available quantity of permitted items for ' . $item['name'] . '. Please enter a number not exceeding ' . $avl_qty;
                        echo json_encode($message);
                        exit;

                    }else{
                        $this->cart->insert(
                            array(
                                'id' => $ProductId,
                                'product_option_id' => $this->input->post('product_option_id'),
                                'price' => $this->input->post('price'),
                                'qty' => $this->input->post('qty'),
                                'image' => $pro->Image,
                                'name' => url_title("$pro->ProductTitle"),
                                'pro_ori_name' => $pro->ProductTitle,
                                'url_name' => url_title("$pro->ProductTitle"),
                                'Weight' => $pro->Weight,
                                'options' => $result

                            )
                        );
                        $this->updateDB();
//                        $message = 'Item added successfully';
                        $message = 'A new item has been added to your Shopping Cart';
                        echo json_encode($message);
                        exit;
                    }

                }

            endforeach;

        }else{
            $this->cart->insert(
                array(
                    'id'      => $ProductId   ,
                    'product_option_id'  => $this->input->post('product_option_id')   ,
                    'price'   => $this->input->post('price'),
                    'qty'     => $this->input->post('qty') ,
                    'image'   => $pro->Image,
                    'name'    => url_title("$pro->ProductTitle")   ,
                    'pro_ori_name' => $pro->ProductTitle,
                    'url_name'=> url_title("$pro->ProductTitle")   ,
                    'Weight' => $pro->Weight,
                    'options' => $result

                )
            );
            $this->updateDB();
//            $message='Item added successfully';
            $message = 'A new item has been added to your Shopping Cart';
            echo json_encode($message);
        }







//





//        p($this->cart->contents());
//        $d['message'] = "<div class='alert alert-success' style='color: green'>Your message was sent successfully. Thanks.</div>";
//        $this->view('detail', $d);
//        echo '<script language="javascript">';
//        echo 'alert("message successfully added")';
//        echo '</script>';
//        redirect(base_url('Product-Details/').url_title($pro->ProductTitle).'/'.$pro->ProductId);
//        redirect($this->input->post('url'));
//p($pro->ProductTitle);


    }

    function update(){
        $ProductId=$this->input->post('id');
        $row_id=$this->input->post('row_id');
        $avl_qty=$this->input->post('avl_qty');
        $qty=$this->input->post('qty');
        $cart_qty=$this->input->post('cart_qty');
        $product_option_id=$this->input->post('product_option_id');

        $pro = $this->product->get($ProductId);

        $where='ProductOptionId='.$product_option_id;
//        $result = $this->db->get_where('product_option', $where)->row();

        $this->db->select('product_option.ProductOptionId,product_option.OptionId,product_option.ProductId,product_option.Price,product_option.Qty,product_option.DiscountType,product_option.DiscountValue,product_option.DsiscountExpireDate,OptionTitle');
        $this->db->from('product_option');
        $this->db->join('option', 'product_option.OptionId = option.OptionId');
        $this->db->where($where);
        $result = $this->db->get()->row();

        $temp_qty=$qty;

//        p("temp=".$temp_qty);
//        p("aval=".$avl_qty);
//        p("cartqty=".$cart_qty);
//        p("qty=".$qty);
//        p("row_id=".$row_id);

        if($avl_qty >= $temp_qty){
//            $this->cart->insert(
//                array(
//                    'id'      => $ProductId   ,
//                    'product_option_id'  => $this->input->post('product_option_id')   ,
//                    'price'   => $this->input->post('price'),
//                    'qty'     => $this->input->post('qty') ,
//                    'image'   => $pro->Image,
//                    'name'    => $pro->ProductTitle   ,
//                    'url_name'=> url_title("$pro->ProductTitle")   ,
//                    'options' => $result
//
//                )
//            );



            $this->cart->update(
                array(
                    'rowid' => $row_id,
                    'qty'   => $temp_qty
                )
            );
            $this->updateDB();

            $message='Cart updated, Successfully';
            echo json_encode($message);
        }else{
            $message = ' The quantity you entered exceeds the available quantity of permitted items for ' . $pro->ProductTitle . '. Please enter a number not exceeding ' . $avl_qty;
            echo json_encode($message);
        }
    }

    function updateDB($field='Cart'){
        if($this->session->has_userdata('front_user_main')) {
            $cus = $this->session->userdata('front_user_main');
            $this->customer->update_customer_cart(array($field => json_encode($this->cart->contents()) ) , "CustomerId=".$cus->CustomerId);
        }
    }

    function viewcart(){

//        p('awooooooooooooooooooo');
//        p(count($this->cart->contents()));
//        p($this->cart->contents());
//        exit;

        date_default_timezone_set('Asia/Colombo');
        $today=date('Y-m-d');
        $d['today']=$today;

//        $pro = $this->voucher->get_many_by(['BrandId'=>$today]);

        $where='VoucherExpireDate >="'.$today.'" AND Order=0 AND IsDeleted=0';
        $this->db->select('*');
        $this->db->from('voucher');
        $this->db->where($where);
        $d['voucher_data'] = $this->db->get()->result_object();


        $where='CouponExpireDate >="'.$today.'" AND IsDeleted=0';
        $this->db->select('*');
        $this->db->from('coupon');
        $this->db->where($where);
        $d['copon_data'] = $this->db->get()->result_object();
//        p($d['copon_data']);
//        p(count($d['voucher_data']));





        $this->view('shopping_cart',$d);



//        $this->view('cart',$d);
    }


    function auto_relay($email){


        $this->load->library('email');
        $config['mailtype'] = 'html';
        $this->email->initialize($config);
        $this->email->to($email);
        $this->email->from('noreply', TITLE);
        $this->email->subject(TITLE . " - Product Inquiry - Thank You");

        $msg = '<html><body>';
        $msg .= '<img src="' . base_url() . 'media/images/logo.png" alt="' . TITLE . '" />';
        $msg .= "<p>Thanks for the Inquiry, We will contact you soon..! ";
        $msg .= "</p>";
        $msg .= "</body></html>";

        $this->email->message($msg);
        $this->email->send();

    }


    function remove(){
        $data = array(
            'rowid' => $this->input->post_get('rowid'),
            'qty'   => 0
        );


        $this->cart->update($data);
        $this->updateDB();
        redirect(base_url('Shopping-Cart'));
    }

    function validate_coupon_code(){
        $today=date('Y-m-d');
        $coupon_code=$this->input->post('coupon_code');


        $where='CouponCode ="'.$coupon_code.'" AND IsDeleted=0 AND CouponExpireDate >="'.$today.'"';
        $this->db->select('*');
        $this->db->from('coupon');
        $this->db->where($where);
        $d['coupon_val'] = $this->db->get()->row();



        $cart_total=$this->cart->total();


        if($d['coupon_val']){

            $new_coupon_total=0;
            if($d['coupon_val']->CouponDiscountType==1) {
                $new_coupon_total = ($this->cart->total() * $d['coupon_val']->CouponValue / 100);
            }else{
                $temp_val=$d['coupon_val']->CouponValue;
                $new_coupon_total=  $temp_val;
            }

            if($cart_total > $new_coupon_total AND $new_coupon_total !=$cart_total){
                $this->session->unset_userdata('discount_type');
                $this->session->unset_userdata('coupon_value');
                $this->session->unset_userdata('coupon_code');

                $this->session->set_userdata("discount_type", $d['coupon_val']->CouponDiscountType ) ;
                $this->session->set_userdata("coupon_value", $d['coupon_val']->CouponValue ) ;
                $this->session->set_userdata("coupon_code", $d['coupon_val']->CouponCode ) ;
                echo json_encode('1');
            }else{
                echo json_encode('3');


            }

//            p($this->session->discount_type);
//            p($this->session->coupon_value);
//            p($d['coupon_val']);

        }else{
//            p('asds');
            echo json_encode('2');
        }

    }

    function remove_coupon_code(){
        $coupon_code=$this->input->post('coupon_code');

        $this->session->unset_userdata('discount_type');
        $this->session->unset_userdata('coupon_value');
        $this->session->unset_userdata('coupon_code');
        echo json_encode('done');
    }

    function validate_Voucher_code(){
        $today=date('Y-m-d');
        $voucher_code=$this->input->post('voucher_code');

        $where='VoucherNumber ="'.$voucher_code.'" AND IsDeleted=0 AND Order=0 AND VoucherExpireDate >="'.$today.'"';
        $this->db->select('*');
        $this->db->from('voucher');
        $this->db->where($where);
        $d['voucher_val'] = $this->db->get()->row();

        if($d['voucher_val']){

            $this->session->unset_userdata('VoucherCode');
            $this->session->unset_userdata('VoucherNumber');
            $this->session->unset_userdata('VoucherValue');

            $this->session->set_userdata("VoucherCode", $d['voucher_val']->VoucherCode ) ;
            $this->session->set_userdata("VoucherNumber", $d['voucher_val']->VoucherNumber ) ;
            $this->session->set_userdata("VoucherValue", $d['voucher_val']->VoucherValue ) ;

//            p($this->session->discount_type);
//            p($this->session->coupon_value);
//            p($d['coupon_val']);
            echo json_encode('1');
        }else{
//            p('asds');
            echo json_encode('2');
        }

    }

    function remove_voucher_code(){
        $voucher_code=$this->input->post('voucher_code');

        $this->session->unset_userdata('VoucherCode');
        $this->session->unset_userdata('VoucherNumber');
        $this->session->unset_userdata('VoucherValue');
        echo json_encode('done');
    }


    function order()
    {
        date_default_timezone_set('Asia/Colombo');
//        p($this->input->post_get('step'));
        $step = $this->uri->segment(2);
        $d['bank']= $this->bank->order_by("BankId", "ASC")->limit(1)->get_all();
        $today = date('Y-m-d');
        $where = 'VoucherExpireDate >="' . $today . '" AND Order=0 AND IsDeleted=0';
        $this->db->select('*');
        $this->db->from('voucher');
        $this->db->where($where);
        $d['voucher_data'] = $this->db->get()->result_object();

        $where = 'CouponExpireDate >="' . $today . '" AND IsDeleted=0';
        $this->db->select('*');
        $this->db->from('coupon');
        $this->db->where($where);
        $d['copon_data'] = $this->db->get()->result_object();

        switch ($step) {
            case 1 :
                $d['today'] = date('Y-m-d');
//                $this->view('shopping_cart_step1',$d);
                $d['country'] = $this->country->order_by('CountryTitle', 'ASC')->get_all();
                $this->view('sign_in', $d);
                break;
            case 2 :
                if (count($this->cart->contents()) > 0 && !empty($this->session->front_user_main)) {
                    $d['today'] = date('Y-m-d');

                    $d['one_customer'] = $this->customer->get($this->session->front_user_main->CustomerId);
                    $d['one_customer_city'] = $this->city->get($this->session->front_user_main->CityId);
                    $d['one_customer_country'] = $this->country->get($this->session->front_user_main->CountryId);

                    $d['country'] = $this->country->order_by('CountryTitle', 'ASC')->get_all();


                    if ($this->input->post('submit')) {

                        $this->form_validation->set_rules("form[DAFirstName]", "First Name", "required");
                        $this->form_validation->set_rules("form[DALastName]", "Last Name", "required");
                        $this->form_validation->set_rules("form[DAAddress1]", "Address", "required");
                        $this->form_validation->set_rules("form[DACountryId]", "Country", "required");
                        $this->form_validation->set_rules("form[DACityId]", "City", "required");
                        $this->form_validation->set_rules("form[MobileNo]", "Mobile Number", "required");
                        $this->form_validation->set_rules("form[ShipMethod]", "Shipping Method", "required");

                        if ($this->form_validation->run()) {
                            $post = (object)$this->input->post('form');
                            $this->session->set_userdata("front_user_other_address", $post);
                            redirect(base_url('Shopping-Cart-Order-Step/3'));
                        }

                    }

                    $this->view('shopping_cart_step2', $d);
                } else {
                    redirect(base_url('Shopping-Cart'));
                }

                break;
            case 3 :
                if (count($this->cart->contents()) > 0 && !empty($this->session->front_user_main)) {
                    $d['today'] = date('Y-m-d');
                    $d['one_customer'] = $this->customer->get($this->session->front_user_main->CustomerId);
                    $d['one_customer_city'] = $this->city->get(($this->session->front_user_other_address) ? $this->session->front_user_other_address->DACityId : $this->session->front_user_main->CityId);
                    $d['one_customer_country'] = $this->country->get(($this->session->front_user_other_address) ? $this->session->front_user_other_address->DACountryId : $this->session->front_user_main->CountryId);

                    $free_ship = $this->freeship->get(1);
                    $d['free_ship_price'] = number_format($free_ship->Value, 2);
                    $d['cart_total'] = $this->cart->format_number($this->cart->total());

                    $Weight = 0;
                    foreach ($this->cart->contents() as $items):
                        $Weight += $items[Weight];
                    endforeach;

                    if ($this->session->front_user_other_address) {
                        $country_id = $this->session->front_user_other_address->DACountryId;
                        $city_id = $this->session->front_user_other_address->DACityId;
                        //$where='CountryId='.$country_id.' AND CityId='.$city_id ;
//                        $where='deliveryprice.IsDeleted=0 AND CountryId='.$country_id.' AND CityId='.$city_id ;
                        $where = 'deliveryprice.IsDeleted=0 AND CountryId=' . $country_id . ' AND CityId=' . $city_id . ' AND FromWeight <=' . $Weight . ' AND ToWeight>=' . $Weight;
                    } else {
                        $country_id = $this->session->front_user_main->CountryId;
                        $city_id = $this->session->front_user_main->CityId;
                        // $where='CountryId='.$country_id.' AND CityId='.$city_id ;
                        $where = 'deliveryprice.IsDeleted=0 AND CountryId=' . $country_id . ' AND CityId=' . $city_id . ' AND FromWeight <=' . $Weight . ' AND ToWeight>=' . $Weight;
                    }

//                    $Weight;
                    $this->db->select('deliveryprice.*,mediacom.MediaComTitle,mediacom.Image');
                    $this->db->from('deliveryprice');
                    $this->db->join('mediacom', 'deliveryprice.MediaComId = mediacom.MediaComId');
                    $this->db->where($where)->order_by('DeliveryPrice', 'ASC');
                    $d['delivery_data'] = $this->db->get()->result_object();


//                    p($this->db->last_query());
//                    p($Weight);
//                    p($this->session);

                    if ($this->session->front_user_other_address->ShipMethod == 1 OR $this->session->front_user_other_address->ShipMethod == 2) {
//                        p('in');
                    } else {
//                        p('else');
                        redirect(base_url('Shopping-Cart-Order-Step/4'));
                    }


                    if ($this->input->post('submit')) {
                        $deliveryId = $this->input->post('form[shipping]');
//                        p($deliveryId);exit;

                        $this->session->unset_userdata('deliveryId');
                        $this->session->set_userdata("deliveryId", $deliveryId);

                        redirect(base_url('Shopping-Cart-Order-Step/4'));
                    } else {
                        $this->view('shopping_cart_step3', $d);
                    }


                } else {
                    redirect(base_url('Shopping-Cart'));
                }

//                p($this->session);
//                p('asdasdsadsadsad');
                break;

            case 4 :
//                p($this->session);
                if (count($this->cart->contents()) > 0 && !empty($this->session->front_user_main)) {
                    $d['today'] = date('Y-m-d');

                    $d['one_delivery'] = $this->delivery->get($this->session->deliveryId);
                    $d['one_customer'] = $this->customer->get($this->session->front_user_main->CustomerId);
                    $d['one_customer_city'] = $this->city->get(($this->session->front_user_other_address) ? $this->session->front_user_other_address->DACityId : $this->session->front_user_main->CityId);
                    $d['one_customer_country'] = $this->country->get(($this->session->front_user_other_address) ? $this->session->front_user_other_address->DACountryId : $this->session->front_user_main->CountryId);

                    // p($d['one_delivery']);
                    if ($this->input->post('submit')) {


                        $new_voucher_total = 0;
                        $new_coupon_total = 0;
                        if ($this->session->discount_type AND $this->session->coupon_value) {
                            if ($this->session->discount_type == 1) {
                                $new_coupon_total = ($this->cart->total() * $this->session->coupon_value / 100);
                            } else {
                                $new_coupon_total = $this->session->coupon_value;
                            }
                        }

                        if ($this->session->VoucherCode AND $this->session->VoucherNumber AND $this->session->VoucherValue) {
                            $new_voucher_total = $this->session->VoucherValue;
                        }

                        //                    $total=$this->cart->total()-($new_coupon_total+$new_voucher_total)+$d['one_delivery']->DeliveryPrice;

                        if ($this->cart->format_number($this->cart->total() - ($new_coupon_total + $new_voucher_total) + $d['one_delivery']->DeliveryPrice) > 0) {
                            $total = $this->cart->format_number($this->cart->total() - ($new_coupon_total + $new_voucher_total) + $d['one_delivery']->DeliveryPrice);
                        } else {
                            $total = 0.00;
                        }


                        $clientConfig = new ClientConfig();
                        $clientConfig->setServiceEndpoint(IPG_ENDPOINT);
                        $clientConfig->setAuthToken(IPG_AUTHTOKEN);
                        $clientConfig->setHmacSecret(IPG_HMACSECRET);
                        $clientConfig->setValidateOnly(FALSE);

                        $client = new GatewayClient($clientConfig);


                        $initRequest = new PaymentInitRequest();


//                        if (str_replace(',', '', $total) > 1500.00) {
                        //                        p('total > 1500');
                        //                        p('Client ID- '.IPG_CLIENTID);
                        $initRequest->setClientId(IPG_CLIENTID);
//                        } else {
                        //                        p('total < 1500 ');
                        //                        p('Client ID- '.IPG_CLIENTID_BELOW_1500);
//                            $initRequest->setClientId(IPG_CLIENTID_BELOW_1500);

//                        }

                        $initRequest->setTransactionType(TransactionType::$PURCHASE);

                        /*
                         * end payment init call
                         */
                        //                    p('Cart Total- '.$total);
                        //                    exit;

                        if($this->session->front_user_other_address->ShipMethod!=2){
                        if ($total > 0) {

                            // $10.10 dollars
                            if($this->session->front_user_other_address->ShipMethod!=2){
                                $intCarttotal=($this->cart->total() - ($new_coupon_total + $new_voucher_total) + $d['one_delivery']->DeliveryPrice);
                                $CartConvenienceRate=$intCarttotal*$d['bank'][0]->ConvenienceRate/100;
                                $total=number_format($intCarttotal+$CartConvenienceRate,2);
                            }

                            $transactionAmount = new TransactionAmount();
                            $transactionAmount->setPaymentAmount(str_replace(',', '', $total) * 100);
                            $transactionAmount->setCurrency("LKR");
                            $initRequest->setTransactionAmount($transactionAmount);
                            $initRequest->setClientRef("No Reference");
                            $initRequest->setComment("No Comment");
                            $initRequest->setTokenize(FALSE);
                            $redirect = new Redirect();
                            //                      $redirect->setReturnUrl($response_url);
                            $redirect->setReturnUrl(base_url('Shopping-Cart-Payment'));
                            $redirect->setReturnMethod("POST");
                            $initRequest->setRedirect($redirect);

                            $initResponse = $client->payment()->init($initRequest);
                            //                      redirect($initResponse->getPaymentPageUrl());

                            //                        p('22');
                            //                        p($initRequest);
                            //                        p($initResponse);
                            //                        exit;
                            if ($initResponse->getPaymentPageUrl() != null) {

                                $this->session->set_userdata('ipg_response_id', $initResponse->getReqid());
                                $this->session->set_userdata('ipg_response_id_expire', $initResponse->getExpireAt());
                                redirect($initResponse->getPaymentPageUrl());
                            } else {
                                $this->session->set_flashdata('error', " Sorry. Could not establish a secure connection to Samapath Bank Internet Payment Gateway  ");
                                redirect(base_url() . 'Shopping-Cart');
                            }


                        } else {
                            //                        if total 0.00
                            $this->save_free_data();
                        }
                        }else{
                            $this->save_free_data();
                        }

                    }

                    $this->view('shopping_cart_step4', $d);
                } else {
                    redirect(base_url('Shopping-Cart'));
                }
                break;

            default :

                $this->view('shopping_cart', $d);
                break;


        }
    }


    function save_free_data(){
        date_default_timezone_set('Asia/Colombo');
        $d['one_delivery']=$this->delivery->get($this->session->deliveryId);

        $receiptNo=time();
        $Customer_Id=$this->session->front_user_main->CustomerId;
        //Shipping Data
        $FirstName=($this->session->front_user_other_address)?$this->session->front_user_other_address->DAFirstName :$this->session->front_user_main->FirstName ;
        $LastName=($this->session->front_user_other_address)?$this->session->front_user_other_address->DALastName :$this->session->front_user_main->LastName;
        $Address1=($this->session->front_user_other_address)?$this->session->front_user_other_address->DAAddress1 :$this->session->front_user_main->Address1;
        $Address2=($this->session->front_user_other_address)?$this->session->front_user_other_address->DAAddress2 :$this->session->front_user_main->Address2;
        $CountryId=($this->session->front_user_other_address)?$this->session->front_user_other_address->DACountryId :$this->session->front_user_main->CountryId;
        $CityId=($this->session->front_user_other_address)?$this->session->front_user_other_address->DACityId :$this->session->front_user_main->CityId;
        $MobileNo=($this->session->front_user_other_address)?$this->session->front_user_other_address->MobileNo :$this->session->front_user_main->MobileNumber;
        $TelephoneNo=($this->session->front_user_other_address)?$this->session->front_user_other_address->TelephoneNo :$this->session->front_user_main->LandPhoneNumber;

        $OrderType=($this->session->front_user_other_address->ShipMethod)?$this->session->front_user_other_address->ShipMethod :'';

        //Cart Data
        $Cart=json_encode($this->cart->contents());
        $cartTotal=$this->cart->total();
        //Discount Data
        $coupon_discount_type=($this->session->discount_type)?$this->session->discount_type:'';
        $coupon_value=($this->session->coupon_value)?$this->session->coupon_value:'';
        $coupon_code=($this->session->coupon_code)?$this->session->coupon_code:'';
        $VoucherCode=($this->session->VoucherCode)?$this->session->VoucherCode:'';
        $VoucherNumber=($this->session->VoucherNumber)?$this->session->VoucherNumber:'';
        $VoucherValue=($this->session->VoucherValue)?$this->session->VoucherValue:'';
        //Delivery Cost
        $deliveryCost= $d['one_delivery']->DeliveryPrice;
        $deliveryId= $d['one_delivery']->DeliveryId;

        $creditCardType='';
        $creditCardHolderName='';
        $creditCardNumber='';
        $creditCardExpiry='';
        $creditCardSecureId='';
        $responseCode = '';
        $responseText = '';
        $txtReference = '';
        $authCode = '';

        $orderDate = date('Y-m-d H:i:s');


        $data = array(
            'ReceiptNo' => $receiptNo,
            'CustomerId' => $Customer_Id,
            'FirstName' => $FirstName,
            'LastName' => $LastName,
            'Address1' => $Address1,
            'Address2' => $Address2,
            'CountryId' => $CountryId,
            'CityId' => $CityId,
            'Cart' => $Cart,
            'CartTotal' => $cartTotal,
            'CouponDiscountType' => $coupon_discount_type,
            'CouponValue' => $coupon_value,
            'CouponCode' => $coupon_code,
            'VoucherCode' => $VoucherCode,
            'VoucherNumber' => $VoucherNumber,
            'VoucherValue' => $VoucherValue,
            'DeliveryCost' => $deliveryCost,
            'CreditCardType' => $creditCardType,
            'CreditCardHolderName' => $creditCardHolderName,
            'CreditCardNumber' => $creditCardNumber,
            'CreditCardExpiry' => $creditCardExpiry,
            'CreditCardSecureId' => $creditCardSecureId,
            'ResponseCode' => $responseCode,
            'ResponseText' => $responseText,
            'TxtReference' => $txtReference,
            'AuthCode' => $authCode,
            'OrderDate' => $orderDate,
            'OrderType' => $OrderType,
            'Dispatch' => 0,
            'DispatchedDate' => '',
            'IsDeleted' => 0,
            'DeliveryId' => $deliveryId,
            'MobileNo' => $MobileNo,
            'TelephoneNo' => $TelephoneNo
        );

//        p('DC-'.$deliveryCost);

//        exit;
        // SQLQuery
        $this->db->trans_begin();
//============================================START success SQL Query====================================================
        foreach ($this->cart->contents() as $items){
            $stockQty=$items['options']->Qty;
            $buyQty=$items['qty'];
            $option_id=$items['options']->ProductOptionId;
            //Stock Update Sql Query
            $this->db->set('Qty', $stockQty-$buyQty);
            $this->db->where('ProductOptionId', $option_id);
            $this->db->update('product_option');
        }

        $this->db->insert('order', $data);

        if($this->session->VoucherNumber){
            $this->db->set('Order', 1);
            $this->db->where('VoucherNumber', $this->session->VoucherNumber);
            $this->db->update('voucher');
        }

        $this->customer->update_customer_cart(array('Cart' => '[]' ) , "CustomerId=".$this->session->userdata('front_user_main')->CustomerId);
//============================================END success SQL Query======================================================
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong>   Your Order was not successful !!! </strong>']);
        } else {
            $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Your Order successful !! </strong>']);
            $this->db->trans_commit();
            $d['ReceiptNo']=$receiptNo;

            //eMail Data
            $d['one_customer']=$this->customer->get($this->session->front_user_main->CustomerId);
            $d['one_customer_ori_city']=$this->city->get($d['one_customer']->CityId);
            $d['one_customer_ori_country']=$this->country->get($d['one_customer']->CountryId);

            $where='ReceiptNo ="'.$receiptNo.'" AND IsDeleted=0';
            $this->db->select('*');
            $this->db->from('order');
            $this->db->where($where);
            $d['one_receipt'] = $this->db->get()->row();
            $d['one_customer_city']=$this->city->get($d['one_receipt']->CityId);
            $d['one_customer_country']=$this->country->get($d['one_receipt']->CountryId);
            $d['delivery']=$this->delivery->join('mediacom')->join('country')->join('city')
                ->fields("{$this->delivery->table()}.* , MediaComTitle,CountryTitle ,CityTitle  ")->order_by("Order", "ASC")
                ->get($d['one_receipt']->DeliveryId);

            ob_start();
            $this->load->view('email/order-email-template',$d);
            $mge = ob_get_contents();
            ob_clean();

            $to = $d['one_customer']->Email;
            $subject = 'Order Detail ';

            $headers = "From: ".Oder_Email." \r\n";
            $headers .= "Reply-To: ".Oder_Email." \r\n";
            $headers .= "CC: ".Oder_CC_Email."\r\n";
            $headers .= "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";
//
            mail($to,$subject,$mge,$headers);

            unset($_SESSION['cart_contents']);
            $this->session->unset_userdata('discount_type');
            $this->session->unset_userdata('coupon_value');
            $this->session->unset_userdata('coupon_code');
            $this->session->unset_userdata('VoucherCode');
            $this->session->unset_userdata('VoucherNumber');
            $this->session->unset_userdata('VoucherValue');
            unset($_SESSION['front_user_other_address']);

            $this->session->unset_userdata('deliveryId');

        }

//        p($d);exit;

        $this->view('payment_success',$d);

    }


    function response(){
        date_default_timezone_set('Asia/Colombo');
        /* ------------------------------------------------------------------------------
          STEP1: Build PaycorpClientConfig object
         ------------------------------------------------------------------------------ */
//        $trans_success = false;
        $clientConfig = new ClientConfig();
        $clientConfig->setServiceEndpoint(IPG_ENDPOINT);
        $clientConfig->setAuthToken(IPG_AUTHTOKEN);
        $clientConfig->setHmacSecret(IPG_HMACSECRET);
        $clientConfig->setValidateOnly(FALSE);
        /* ------------------------------------------------------------------------------
                  STEP2: Build PaycorpClient object
        ------------------------------------------------------------------------------ */
        $client = new GatewayClient($clientConfig);
        /* ------------------------------------------------------------------------------
          STEP3: Build PaymentCompleteRequest object
        ------------------------------------------------------------------------------ */
        $completeRequest = new PaymentCompleteRequest();
        $completeRequest->setClientId(IPG_CLIENTID);
        $completeRequest->setReqid($this->session->ipg_response_id);
        /* ------------------------------------------------------------------------------
          STEP4: Process PaymentCompleteRequest object
        ------------------------------------------------------------------------------ */
        $completeResponse = $client->payment()->complete($completeRequest);

//===============================================================================================================

        $d['one_delivery']=$this->delivery->get($this->session->deliveryId);

        $receiptNo=time();
        $Customer_Id=$this->session->front_user_main->CustomerId;
        //Shipping Data
        $FirstName=($this->session->front_user_other_address)?$this->session->front_user_other_address->DAFirstName :$this->session->front_user_main->FirstName ;
        $LastName=($this->session->front_user_other_address)?$this->session->front_user_other_address->DALastName :$this->session->front_user_main->LastName;
        $Address1=($this->session->front_user_other_address)?$this->session->front_user_other_address->DAAddress1 :$this->session->front_user_main->Address1;
        $Address2=($this->session->front_user_other_address)?$this->session->front_user_other_address->DAAddress2 :$this->session->front_user_main->Address2;
        $CountryId=($this->session->front_user_other_address)?$this->session->front_user_other_address->DACountryId :$this->session->front_user_main->CountryId;
        $CityId=($this->session->front_user_other_address)?$this->session->front_user_other_address->DACityId :$this->session->front_user_main->CityId;
        $MobileNo=($this->session->front_user_other_address)?$this->session->front_user_other_address->MobileNo :$this->session->front_user_main->MobileNumber;
        $TelephoneNo=($this->session->front_user_other_address)?$this->session->front_user_other_address->TelephoneNo :$this->session->front_user_main->LandPhoneNumber;

        $OrderType=($this->session->front_user_other_address->ShipMethod)?$this->session->front_user_other_address->ShipMethod :'';
        //Cart Data
        $Cart=json_encode($this->cart->contents());
        $cartTotal=$this->cart->total();
        //Discount Data
        $coupon_discount_type=($this->session->discount_type)?$this->session->discount_type:'';
        $coupon_value=($this->session->coupon_value)?$this->session->coupon_value:'';
        $coupon_code=($this->session->coupon_code)?$this->session->coupon_code:'';
        $VoucherCode=($this->session->VoucherCode)?$this->session->VoucherCode:'';
        $VoucherNumber=($this->session->VoucherNumber)?$this->session->VoucherNumber:'';
        $VoucherValue=($this->session->VoucherValue)?$this->session->VoucherValue:'';
        //Delivery Cost
        $deliveryCost= ($d['one_delivery']->DeliveryPrice!=null) ?$d['one_delivery']->DeliveryPrice : 0.00;
        $deliveryId= ($d['one_delivery']->DeliveryId !=null)? $d['one_delivery']->DeliveryId: 0 ;


        $creditCard = $completeResponse->getCreditCard();

        $creditCardType=$creditCard->getType();
        $creditCardHolderName=$creditCard->getHolderName();
        $creditCardNumber=$creditCard->getNumber();
        $creditCardExpiry=$creditCard->getExpiry();
        $creditCardSecureId=$creditCard->getSecureId();



        $responseCode = $completeResponse->getResponseCode();
        $responseText = $completeResponse->getResponseText();
        $txtReference = $completeResponse->getTxnReference();
        $authCode = $completeResponse->getAuthCode();

        //ConvenienceRate
        $d['bank']= $this->bank->order_by("BankId", "ASC")->limit(1)->get_all();
        $intCarttotal=($this->cart->total() - ($VoucherValue + $coupon_value) + $deliveryCost);
        $ConvenienceValue=$intCarttotal*$d['bank'][0]->ConvenienceRate/100;
        $ConvenienceRate=$d['bank'][0]->ConvenienceRate;


        $orderDate = date('Y-m-d H:i:s');


        $data = array(
            'ReceiptNo' => $receiptNo,
            'CustomerId' => $Customer_Id,
            'FirstName' => $FirstName,
            'LastName' => $LastName,
            'Address1' => $Address1,
            'Address2' => $Address2,
            'CountryId' => $CountryId,
            'CityId' => $CityId,
            'Cart' => $Cart,
            'CartTotal' => $cartTotal,
            'CouponDiscountType' => $coupon_discount_type,
            'CouponValue' => $coupon_value,
            'CouponCode' => $coupon_code,
            'VoucherCode' => $VoucherCode,
            'VoucherNumber' => $VoucherNumber,
            'VoucherValue' => $VoucherValue,
            'DeliveryCost' => $deliveryCost,
            'CreditCardType' => $creditCardType,
            'CreditCardHolderName' => $creditCardHolderName,
            'CreditCardNumber' => $creditCardNumber,
            'CreditCardExpiry' => $creditCardExpiry,
            'CreditCardSecureId' => $creditCardSecureId,
            'ResponseCode' => $responseCode,
            'ResponseText' => $responseText,
            'TxtReference' => $txtReference,
            'AuthCode' => $authCode,
            'OrderDate' => $orderDate,
            'OrderType' => $OrderType,
            'ConvenienceRate' => $ConvenienceRate,
            'ConvenienceValue' => $ConvenienceValue,
            'Dispatch' => 0,
            'DispatchedDate' => '',
            'IsDeleted' => 0,
            'DeliveryId' => $deliveryId,
            'MobileNo' => $MobileNo,
            'TelephoneNo' => $TelephoneNo
        );


//        p();
//        p($completeResponse);
//        p($data);
//        p($deliveryCost);
//        p($this->cart->contents());

//        exit;



//        p($this->session);




//        p('===================');
//        p($this->session);


        if($completeResponse->getResponseCode() != null){

            if($completeResponse->getResponseCode() == '00'){
           // if($completeResponse->getResponseCode() == 'VA'){

                // SQLQuery
                $this->db->trans_begin();
//============================================START success SQL Query====================================================
                foreach ($this->cart->contents() as $items){
                    $stockQty=$items['options']->Qty;
                    $buyQty=$items['qty'];
                    $option_id=$items['options']->ProductOptionId;
                    //Stock Update Sql Query
                    $this->db->set('Qty', $stockQty-$buyQty);
                    $this->db->where('ProductOptionId', $option_id);
                    $this->db->update('product_option');
                }

                $this->db->insert('order', $data);

                if($this->session->VoucherNumber){
                    $this->db->set('Order', 1);
                    $this->db->where('VoucherNumber', $this->session->VoucherNumber);
                    $this->db->update('voucher');
                }

                $this->customer->update_customer_cart(array('Cart' => '[]' ) , "CustomerId=".$this->session->userdata('front_user_main')->CustomerId);
//============================================END success SQL Query======================================================
                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong>   Your Payment was not successful !!! </strong>']);
                } else {
                    $this->session->set_flashdata('notification', ["alert" => "success", "text" => '<strong> Transaction was processed successfully !! </strong>']);
                    $this->db->trans_commit();
                    $this->trigger_event();
                    $d['ReceiptNo']=$receiptNo;

                    //eMail Data
                    $d['one_customer']=$this->customer->get($this->session->front_user_main->CustomerId);
                    $d['one_customer_ori_city']=$this->city->get($d['one_customer']->CityId);
                    $d['one_customer_ori_country']=$this->country->get($d['one_customer']->CountryId);

                    $where='ReceiptNo ="'.$receiptNo.'" AND IsDeleted=0';
                    $this->db->select('*');
                    $this->db->from('order');
                    $this->db->where($where);
                    $d['one_receipt'] = $this->db->get()->row();
                    $d['one_customer_city']=$this->city->get($d['one_receipt']->CityId);
                    $d['one_customer_country']=$this->country->get($d['one_receipt']->CountryId);
                    $d['delivery']=$this->delivery->join('mediacom')->join('country')->join('city')
                        ->fields("{$this->delivery->table()}.* , MediaComTitle,CountryTitle ,CityTitle  ")->order_by("Order", "ASC")
                        ->get($d['one_receipt']->DeliveryId);

                    ob_start();
                    $this->load->view('email/order-email-template',$d);
                    $mge = ob_get_contents();
                    ob_clean();

                    $to = $d['one_customer']->Email;
                    $subject = 'Order Detail ';

                    $headers = "From: ".Oder_Email." \r\n";
                    $headers .= "Reply-To: ".Oder_Email." \r\n";
                    $headers .= "CC: ".Oder_CC_Email.','.Oder_Email."\r\n";
                    $headers .= "MIME-Version: 1.0\r\n";
                    $headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";
//
                    mail($to,$subject,$mge,$headers);

                    unset($_SESSION['cart_contents']);
                    $this->session->unset_userdata('discount_type');
                    $this->session->unset_userdata('coupon_value');
                    $this->session->unset_userdata('coupon_code');
                    $this->session->unset_userdata('VoucherCode');
                    $this->session->unset_userdata('VoucherNumber');
                    $this->session->unset_userdata('VoucherValue');
                    unset($_SESSION['front_user_other_address']);

                    $this->session->unset_userdata('deliveryId');
                    $this->session->unset_userdata('ipg_response_id');
                    $this->session->unset_userdata('ipg_response_id_expire');


                }


            }else{
                $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong>   Your Payment was not successful !!! </strong>']);

            }
        }else{
            $this->session->set_flashdata('notification', ["alert" => "danger", "text" => '<strong>   Could not establish a secure connection to Sampath Bank IPG. !!! </strong>']);
        }


//        echo '<br><br>PCW Payment-Complete Respopnse: ----------------------------------';
//        echo '<br>Response Code : ' . $completeResponse->getResponseCode();
//        echo '<br>Txn Reference : ' . $completeResponse->getTxnReference();
//        echo '<br>Response Code : ' . $completeResponse->getResponseCode();
//        echo '<br>Response Text : ' . $completeResponse->getResponseText();
//        echo '<br>Settlement Date : ' . $completeResponse->getSettlementDate();
//        echo '<br>Auth Code : ' . $completeResponse->getAuthCode();
//        echo '<br>Token : ' . $completeResponse->getToken();
//        echo '<br>Token Response Text: ' . $completeResponse->getTokenResponseText();
//        echo '<br>----------------------------------------------------------------------';
//        exit();

        $this->view('payment_success',$d);

    }

    public function trigger_event()
    {
        // Load the library.
        // You can also autoload the library by adding it to config/autoload.php
        $this->load->library('ci_pusher');

        $pusher = $this->ci_pusher->get_pusher();

        // Set message
        $data['message'] = 'You have a new order.';

        // Send message
        $event = $pusher->trigger('my-channel', 'my_event', $data);


//        if ($event === TRUE)
//        {
//            echo 'Event triggered successfully!';
//        }
//        else
//        {
//            echo 'Ouch, something happend. Could not trigger event.';
//        }
    }



    function Voucher_value_minus_check(){

        if($this->session->discount_type AND $this->session->coupon_value){
            if($this->session->discount_type==1) {
                $new_coupon_price = ($this->cart->total() * $this->session->coupon_value / 100);
            }else{
                $new_coupon_price=  $this->session->coupon_value;
            }
        }

        $cartTotal=$this->cart->total()-$new_coupon_price;
        if($this->session->VoucherValue > $cartTotal){
            $minus=($this->session->VoucherValue-$cartTotal);
            $this->session->set_userdata("VoucherMinusValue", $minus ) ;
            $minus=number_format($minus,2);
            echo json_encode(['status'=>1,"responseMsg"=>"
            <h4>Total Value Minus LKR. $minus</h4>
           <p> You Total Value is Minus Amount but in checkout delivery cost may take affect to make Plus value</p>
            <p>after delivery cost added also if it minus you will take responsible for that </p>
            <p>Note : you can add more item to equal</p>"]);
        }else{
            $this->session->unset_userdata('VoucherMinusValue');
            echo json_encode(['status'=>2,"responseMsg"=>""]);
        }

    }
}
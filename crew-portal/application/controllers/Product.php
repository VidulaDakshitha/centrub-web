<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 10/18/2016
 * Time: 10:49 AM
 */
class Product extends Front_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Product_model', 'product');
        $this->load->model('Category_model', 'category');
        $this->load->model('Subcategory_model', 'subcategory');
        $this->load->model('Secondsubcategory_model', 'secondsubcategory');

        $this->load->model('Banner_model', 'banner');

        $this->load->model('Bank_model', 'bank');
//        $this->load->model('Garments_model', 'garment');

        $this->load->helper("url");
        $this->load->library('pagination');

        $this->load->helper('download');

        $this->load->library('cart');

    }


    function index()
    {
		date_default_timezone_set('Asia/Colombo');
        $d['today']=date('Y-m-d');
//        echo 'asdsadsa';
//        p($this->input->get('key'));

//        p($this->input->get('key'));
//        p($this->input->get('category_id'));

        if($this->input->get('category_id')){
            $this->db->join('category', 'product.CategoryId=category.CategoryID');
            $this->db->select("product.*,category.CategoryTitle");
            $this->db->or_like('CategoryTitle', $this->input->get('key'));
            $this->db->or_like('product.ProductTitle', $this->input->get('key'));
            $this->db->or_like('product.ShortDescription', $this->input->get('key'));
            $this->db->or_like('product.Description', $this->input->get('key'));
        }else{
            $this->db->select("product.*");
            $this->db->like('product.CategoryID', $this->input->get('category_id'));
            $this->db->group_start();
            $this->db->or_like('product.ProductTitle', $this->input->get('key'));
            $this->db->or_like('product.ShortDescription', $this->input->get('key'));
            $this->db->or_like('product.Description', $this->input->get('key'));
            $this->db->group_end();

        }
        $d['products1'] = $this->product->order_by("Order", "ASC")->get_all();

//        p($this->db->last_query());

//        p($d['products']);
//        p(count($d['products']));

        $d['total_count'] = count($d['products1']);
        $config["base_url"] = base_url() . "Products/Search?category_id=".$this->input->get('category_id')."&key=".$this->input->get('key');
        $config["total_rows"] = count($d['products1']);

        $config["per_page"] = 8;
        $config["uri_segment"] = 2;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] = round($choice);

        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';
//        $config["use_page_numbers"] = TRUE;
        $config['cur_tag_open'] = '<li class="active"><a>';
        $config['cur_tag_close'] = '</a></li>';
        $config["num_tag_open"] ='<li  >';
        $config["num_tag_close"] ='</li>';
        $config["next_tag_open"] ='<li  >';
        $config["next_tag_close"] ='</li>';

        $config["prev_tag_open"] ='<li  >';
        $config["prev_tag_close"] ='</li>';

//        $config['next_link'] = 'Next';
//        $config['prev_link'] = 'Previous';
//        p($this->uri->segment(2));


        $this->pagination->initialize($config);
//        $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 1;
        if($this->input->get('page')){
            $page = $this->input->get('page') ;
        }
        else{
            $page = 1;
        }

        if(empty($this->input->get('category_id'))){
//            p('asdsadsa');
//            $this->db->join('brand', 'product.BrandId=brand.BrandId');
            $this->db->join('category', 'product.CategoryId=category.CategoryID');
            $this->db->select("product.*,category.CategoryTitle");
//            $this->db->like('BrandTitle', $this->input->get('key'));
            $this->db->or_like('CategoryTitle', $this->input->get('key'));
            $this->db->or_like('product.ProductTitle', $this->input->get('key'));
            $this->db->or_like('product.ShortDescription', $this->input->get('key'));
            $this->db->or_like('product.Description', $this->input->get('key'));
//            $this->db->or_like('ModelNumber', $this->input->get('key'));
//            $this->db->or_like('SerialNumber', $this->input->get('key'));
        }else{

            $this->db->select("product.*");
            $this->db->like('product.CategoryID', $this->input->get('category_id'));
            $this->db->group_start();
            $this->db->or_like('product.ProductTitle', $this->input->get('key'));
            $this->db->or_like('product.ShortDescription', $this->input->get('key'));
            $this->db->or_like('product.Description', $this->input->get('key'));
            $this->db->group_end();

        }
        $d['products_data'] = $this->product->order_by("Order", "ASC")->limit($config["per_page"],$page)->get_all();
//        p($this->db->last_query());
//        p($page-1);
        $d['pages']=round($choice);
//      $d['products'] = $this->product->order_by("Order", "ASC")->limit($config["per_page"],($page-1)*8)->get_all();
        $d["links"] = $this->pagination->create_links();
        $d['link'] = "";






//        $this->view('search', $d);


    }

    function product_index(){
		date_default_timezone_set('Asia/Colombo');

        $d['today']=date('Y-m-d');
        $d['total_count'] =  $this->product->count_by([]);;

        $config["base_url"] = base_url() . "Products";
        $config["total_rows"] = $this->product->count_by([]);;
        $config["per_page"] = 16;
        $config["uri_segment"] = 2;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] = round($choice);
        $config["use_page_numbers"] = TRUE;
        $config['cur_tag_open'] = '<li class="active"><span>';
        $config['cur_tag_close'] = '</span></li>';
        $config["num_tag_open"] ='<li>';
        $config["num_tag_close"] ='</li>';
        $config["next_tag_open"] ='<li>';
        $config["next_tag_close"] ='</li>';
        $config["prev_tag_open"] ='<li>';
        $config["prev_tag_close"] ='</li>';

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 1;
        $d["products"] = $this->product->order_by("Order", "ASC")->limit($config["per_page"],($page-1)*16)->get_all();
        $d['pages']=round($choice);
        $d["links"] = $this->pagination->create_links();



        $this->view('products',$d);


    }

    function product_second_sub_category($CategoryId){
        date_default_timezone_set('Asia/Colombo');
        $d['today']=date('Y-m-d');
        $temp_CategoryId='ssc-'.$CategoryId;
        $where="CategoryId=".'"'.$temp_CategoryId.'"';

        $d['side_menu'] = $this->category->order_by("Order", "ASC")->get_all();
        foreach($d['side_menu'] as &$cat  ) {
            $cat->sub = $this->subcategory->get_many_by('CategoryId',$cat->CategoryId);
            foreach($cat->sub as &$scat  ) {
                $scat->product_count = $this->product->count_by(array('CategoryId ' => $cat->CategoryId, "SubCategoryId" => $scat->SubCategoryId));
            }
        }

//        $d['total_count'] = $this->product->count_by(['SubCategoryId'=>$CategoryId]);
        $d['total_count'] = $this->db->get_where('product_category', $where)->num_rows();

//        $d['count'] = $this->product->get_many_by(['SubCategoryId'=>$CategoryId]);
        $d['count'] = $this->db->get_where('product_category', $where)->num_rows();


        $d['one_second_sub_category'] = $this->secondsubcategory->get($CategoryId);
        $d['one_sub_category'] = $this->subcategory->get($d['one_second_sub_category']->SubCategoryId);
        $d['one_category'] = $this->category->get($d['one_second_sub_category']->CategoryId);

        $d['sub_category_list'] = $this->secondsubcategory->order_by("Order", "ASC")->limit(5)->get_many_by(['SubCategoryId'=>$CategoryId]);

        $CategoryId_for_count='"'.$temp_CategoryId.'"';
        $where='product_category.CategoryId='.$CategoryId_for_count.'   AND product_option.Qty > 0';
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->where($where)->order_by('product_category.CategoryOrder','ASC')->group_by('product.ProductId');
        $product_count = $this->db->get()->num_rows();

//        ============================================================================
        $config["base_url"] = base_url() . "Product-Range/".url_title($this->uri->segment(2)).'/'.url_title($this->uri->segment(3)).'/'.'/'.url_title($this->uri->segment(4)).'/'.$CategoryId;
//        $config["total_rows"] = $this->product->count_by(['CategoryId'=>$CategoryId]);
        $config["total_rows"] = $product_count;

        $config["per_page"] = 9;
        $config["uri_segment"] = 6;
        $choice = $config["total_rows"] / $config["per_page"];
//        $config["num_links"] = round($choice);
        $config["num_links"] = 3;

        $config["use_page_numbers"] = TRUE;
        $config['cur_tag_open'] = '<li class="active"><a>';
        $config['cur_tag_close'] = '</a></li>';
        $config["num_tag_open"] ='<li>';
        $config["num_tag_close"] ='</li>';
        $config["next_tag_open"] ='<li>';
        $config["next_tag_close"] ='</li>';
        $config["prev_tag_open"] ='<li>';
        $config["prev_tag_close"] ='</li>';

        $config["first_link"] = "&laquo;";
        $config["first_tag_open"] = '<li  class="list-inline-item button-gray"> ';
        $config["first_tag_close"] = '</li>';

        $config["last_link"] = "&raquo;";
        $config["last_tag_open"] = '<li  class="list-inline-item button-gray">';
        $config["last_tag_close"] = '</li>';


        $this->pagination->initialize($config);
        $page = ($this->uri->segment(6)) ? $this->uri->segment(6) : 1;

//        $d["products"] = $this->product->order_by("Order", "ASC")->limit($config["per_page"],($page-1)*9)->get_many_by(['CategoryId'=>$CategoryId]);

        $where_id_pro="".'"'.$temp_CategoryId.'"';

//        $where='product_category.CategoryId='.$where_id_pro.' AND product_option.OptionId=1 AND product_option.Qty > 0';
        $where='product_category.CategoryId='.$where_id_pro.'   AND product_option.Qty > 0';
        $this->db->select('product.*,product_option.*,OptionTitle,COUNT(OptionTitle) as optioncount');
        $this->db->from('product_category');
        $this->db->join('product_option', 'product_option.ProductId = product_category.ProductId');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->join('option', 'option.OptionId = product_option.OptionId');
        $this->db->limit($config["per_page"],($page-1)*9);
        $this->db->where($where)->order_by('product_category.CategoryOrder','ASC')->group_by('product.ProductId');
        $d['products'] = $this->db->get()->result();



//        p($this->db->last_query());


//        p($d["products"]);

        $d["links"] = $this->pagination->create_links();


        $d['pages']=round($choice);

        $d['link'] = "";

        $d['main_cate']=' <a href="'.base_url('Product-Range/').url_title($d['one_category']->CategoryTitle).'/'.$d['one_category']->CategoryId .'"> '.$d['one_category']->CategoryTitle.' </a>';
        $d['main_cate_sub']=' <a href="'.base_url('Product-Range/').url_title($d['one_category']->CategoryTitle).'/'.url_title($d['one_sub_category']->SubCategoryTitle).'/'.$d['one_sub_category']->SubCategoryId .'"> '.$d['one_sub_category']->SubCategoryTitle.' </a>';
//        $d['main_cate']='  <li><a href="javascript::"> '.$d['one_category']->CategoryTitle.' </a><i class="fa fa-angle-right"></i> </li>';
        $d['main_cate_second_sub']=' <span class="navigation_page"> '.$d['one_second_sub_category']->SecondSubCategoryTitle.' </span>';

//        <a class="home" href="#" title="Return to Home">Home</a>


//        p($this->db->last_query());
//        p($this->uri->segment(6));
//        p($d['total_rows']);
//        exit;

        $this->view('product_second_sub_category',$d);
//        $this->view('product');

    }

    function product_sub_category($CategoryId){
		date_default_timezone_set('Asia/Colombo');
        $d['today']=date('Y-m-d');
        $temp_CategoryId='sc-'.$CategoryId;
        $where="CategoryId=".'"'.$temp_CategoryId.'"';


//        $d['total_count'] = $this->product->count_by(['SubCategoryId'=>$CategoryId]);
        $d['total_count'] = $this->db->get_where('product_category', $where)->num_rows();

//        $d['count'] = $this->product->get_many_by(['SubCategoryId'=>$CategoryId]);
        $d['count'] = $this->db->get_where('product_category', $where)->num_rows();


        $d['one_sub_category'] = $this->subcategory->get($CategoryId);
        $d['one_category'] = $this->category->get($d['one_sub_category']->CategoryId);
        $d['sub_category_list'] = $this->secondsubcategory->order_by("Order", "ASC")->limit(5)->get_many_by(['SubCategoryId'=>$CategoryId]);

        $CategoryId_for_count='"'.$temp_CategoryId.'"';
        $where='product_category.CategoryId='.$CategoryId_for_count.' AND `product`.IsDeleted =0';
        $this->db->select('product.*');
        $this->db->from('product_category');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->where($where)->order_by('product_category.CategoryOrder','ASC')->group_by('product.ProductId');
        $product_count = $this->db->get()->num_rows();



//        ============================================================================
        $config["base_url"] = base_url() . "Products/".url_title($this->uri->segment(2)).'/'.url_title($this->uri->segment(3)).'/'.$CategoryId;
//        $config["total_rows"] = $this->product->count_by(['CategoryId'=>$CategoryId]);
        $config["total_rows"] = $product_count;

        $config["per_page"] = 16;
        $config["uri_segment"] = 5;
        $choice = $config["total_rows"] / $config["per_page"];
//        $config["num_links"] = round($choice);
        $config["num_links"] = 3;

        $config["use_page_numbers"] = TRUE;
        $config['cur_tag_open'] = '<li class="active"><a>';
        $config['cur_tag_close'] = '</a></li>';
        $config["num_tag_open"] ='<li>';
        $config["num_tag_close"] ='</li>';
        $config["next_tag_open"] ='<li>';
        $config["next_tag_close"] ='</li>';
        $config["prev_tag_open"] ='<li>';
        $config["prev_tag_close"] ='</li>';

        $config["first_link"] = "&laquo;";
        $config["first_tag_open"] = '<li  class="list-inline-item button-gray"> ';
        $config["first_tag_close"] = '</li>';

        $config["last_link"] = "&raquo;";
        $config["last_tag_open"] = '<li  class="list-inline-item button-gray">';
        $config["last_tag_close"] = '</li>';


        $this->pagination->initialize($config);
        $page = ($this->uri->segment(5)) ? $this->uri->segment(5) : 1;


        $where_id_pro="".'"'.$temp_CategoryId.'"';

//        $where='product_category.CategoryId='.$where_id_pro.' AND product_option.OptionId=1 AND product_option.Qty > 0';
        $where='product_category.CategoryId='.$where_id_pro.' AND `product`.IsDeleted =0';
        $this->db->select('product.*');
        $this->db->from('product_category');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->limit($config["per_page"],($page-1)*16);
        $this->db->where($where)->order_by('product_category.CategoryOrder','ASC')->group_by('product.ProductId');
        $d['products'] = $this->db->get()->result();



        $d["links"] = $this->pagination->create_links();


        $d['pages']=round($choice);

        $d['link'] = "";

//        $d['main_cate']='  <span>'.$d['one_category']->CategoryTitle.'</span>';

        $d['main_cate']=' <a href="'.base_url('Products/').url_title($d['one_category']->CategoryTitle).'/'.$d['one_category']->CategoryId .'"> '.$d['one_category']->CategoryTitle.' </a>';
//        $d['main_cate']='  <li><a href="javascript::"> '.$d['one_category']->CategoryTitle.' </a><i class="fa fa-angle-right"></i> </li>';
        $d['main_cate_sub']=' <span> '.$d['one_sub_category']->SubCategoryTitle.' </span>';
        $d['main_cate_second_sub']='';

//        $this->view('product_sub_category',$d);
        $this->view('products',$d);

    }


    function product_category($CategoryId){
		date_default_timezone_set('Asia/Colombo');
        $d['today']=date('Y-m-d');
        $temp_CategoryId='c-'.$CategoryId;
        $where="CategoryId=".'"'.$temp_CategoryId.'"';


//        $d['total_count'] = $this->db->get_where('product_category', $where)->num_rows();


        $d['count'] = $this->db->get_where('product_category', $where)->num_rows();
        $d['one_category'] = $this->category->get($CategoryId);
        $d['category_list'] = $this->category->order_by("Order", "ASC")->get_all();
        $d['sub_category_list'] = $this->subcategory->order_by("Order", "ASC")->limit(5)->get_many_by(['CategoryId'=>$CategoryId]);



		$CategoryId_for_count='"'.$temp_CategoryId.'"';
        $where='product_category.CategoryId='.$CategoryId_for_count.' AND `product`.IsDeleted =0';
        $this->db->select('product.*');
        $this->db->from('product_category');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->where($where)->order_by('product_category.CategoryOrder','ASC')->group_by('product.ProductId');
        $product_count = $this->db->get()->num_rows();
//        p($this->db->last_query());exit;

//        ============================================================================
        $config["base_url"] = base_url() . "Products/".url_title($this->uri->segment(2)).'/'.$d['one_category']->CategoryId;
//        $config["total_rows"] = $this->product->count_by(['CategoryId'=>$CategoryId]);
        $config["total_rows"] = $product_count;

        $config["per_page"] = 16;
        $config["uri_segment"] = 4;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] = round($choice);

        $config["use_page_numbers"] = TRUE;
        $config['cur_tag_open'] = '<li class="active"><a>';
        $config['cur_tag_close'] = '</a></li>';
        $config["num_tag_open"] ='<li>';
        $config["num_tag_close"] ='</li>';
        $config["next_tag_open"] ='<li>';
        $config["next_tag_close"] ='</li>';
        $config["prev_tag_open"] ='<li>';
        $config["prev_tag_close"] ='</li>';


        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 1;

        $where_id_pro="".'"'.$temp_CategoryId.'"';
//        $where_id_pro="'$temp_CategoryId'";
//        p($where_id_pro);

        $where='product_category.CategoryId='.$where_id_pro.' AND `product`.IsDeleted =0' ;
        $this->db->select('product.*');
        $this->db->from('product_category');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->limit($config["per_page"],($page-1)*16);
        $this->db->where($where)->order_by('product_category.CategoryOrder','ASC')->group_by('product.ProductId');
        $d['products'] = $this->db->get()->result();

//        p($this->db->last_query());exit;

        $d["links"] = $this->pagination->create_links();


        $d['pages']=round($choice);

        $d['main_cate']='  <span>'.$d['one_category']->CategoryTitle.'</span>';
        $d['main_cate_sub']='';
        $d['main_cate_second_sub']='';

        $d['link'] = "";


        $this->view('products',$d);

    }




    function detail($ProductId)
    {
		date_default_timezone_set('Asia/Colombo');
        $d['today']=date('Y-m-d');




        $d['details'] = $this->product->get($ProductId);

//        $where='VoucherExpireDate >="'.$today.'" AND Order=0 AND IsDeleted=0';
        // Get product option
            /*$where='ProductId='.$ProductId.' AND Qty > 0';
            $this->db->select('product_option.*,OptionTitle');
            $this->db->from('product_option');
            $this->db->join('option', 'product_option.OptionId = option.OptionId');
            $this->db->where($where);
            $this->db->order_by("OptionId", "ASC");
            $d['details']->option = $this->db->get()->result();*/




//       $d['related_products'] = $this->product->get_related_products($ProductId,7);


        $d['one_sub_category'] = $this->subcategory->get($d['details']->SubCategoryId);
        $d['one_category'] = $this->category->get($d['details']->CategoryId);


        $d['main_cate']=' <a href="'.base_url('Products/').url_title($d['one_category']->CategoryTitle).'/'.$d['one_category']->CategoryId.'"> '.$d['one_category']->CategoryTitle.' </a>';

        if($d['details']->SubCategoryId != 0){
            $d['main_cate_sub']=' <a href="'.base_url('Product/').url_title($d['one_category']->CategoryTitle).'/'.url_title($d['one_sub_category']->SubCategoryTitle) .'/'.$d['one_sub_category']->SubCategoryId.'"> '.$d['one_sub_category']->SubCategoryTitle.' </li><i class="fa fa-angle-right"></i>';
        }else{
            $d['main_cate_sub']=' ';
        }

        $d['siteTitle']= $d['details']->ProductTitle.' | '.TITLE;
        $d['metaDescription']=$d['details']->SeoDescription;
        $d['metakeywords']=$d['details']->MetaKeywords;

        $this->view('product_detail', $d);

    }


    function search(){
		date_default_timezone_set('Asia/Colombo');
        $d['today']=date('Y-m-d');


        $d['total_count'] = $this->product->count_by([]);
        $d['count'] = $this->product->count_by([]);
        $d['category_list'] = $this->category->order_by("Order", "ASC")->get_all();

//        ============================================================================
        $config["base_url"] = base_url() . "Search?key=".$this->input->get('key');

        $this->db->select("product.*");
        $this->db->like('product.ProductTitle', $this->input->get('key'));
        $this->db->like('product.ShortDescription', $this->input->get('key'));
        $this->db->like('product.Description', $this->input->get('key'));
        $d['products_count'] = $this->product->order_by("Order", "ASC")->get_all();




        $config["total_rows"] = count($d['products_count']);


        $config["per_page"] = 16;
        $config["uri_segment"] = 2;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] =  round($choice);;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';

        $config["use_page_numbers"] = TRUE;
        $config['cur_tag_open'] = '<li class="active"><a>';
        $config['cur_tag_close'] = '</a></li>';
        $config["num_tag_open"] ='<li>';
        $config["num_tag_close"] ='</li>';
        $config["next_tag_open"] ='<li>';
        $config["next_tag_close"] ='</li>';
        $config["prev_tag_open"] ='<li>';
        $config["prev_tag_close"] ='</li>';

        $config["first_link"] = "&laquo;";
        $config["first_tag_open"] = '<li  class="list-inline-item button-gray"> ';
        $config["first_tag_close"] = '</li>';

        $config["last_link"] = "&raquo;";
        $config["last_tag_open"] = '<li  class="list-inline-item button-gray">';
        $config["last_tag_close"] = '</li>';


        $this->pagination->initialize($config);
        if($this->input->get('page')){
            $page = $this->input->get('page') ;
        }
        else{
            $page = 1;
        }

        $d['pages']=round($choice);

        $this->db->select("product.*");
        $this->db->like('product.ProductTitle', $this->input->get('key'));
        $this->db->like('product.ShortDescription', $this->input->get('key'));
        $this->db->like('product.Description', $this->input->get('key'));

        $d['products'] = $this->product->order_by("Order", "ASC")->limit($config["per_page"],($page-1)*16)->get_all();



        $d["links"] = $this->pagination->create_links();


        $d['link'] = "";

        $this->view('products',$d);

    }


    function special_offer(){

		date_default_timezone_set('Asia/Colombo');
        $d['today']=date('Y-m-d');



        $where="PriceRangeFrom!= 0  AND `product`.IsDeleted =0";
        $this->db->select('product.*,product_category.*');
        $this->db->from('product_category');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->where($where);
        $this->db->group_by('product_category.CategoryId');
        $this->db->order_by('product.Order', 'ASC');
        $d['side']=$this->db->get()->result();

        foreach($d['side'] as $key => $pro_data){
            $category_ID=ltrim($pro_data->CategoryId,"c-");
            $pro_data->cat=$this->category->get($category_ID);
        }


//        p($this->db->last_query());exit;

        $d['banners'] = $this->banner->order_by("BanneryId", "DESC")->limit(1)->get_all();

        $product_count = $this->product->order_by("Order", "ASC")->get_many_by('PriceRangeFrom!= 0');


//        $d['total_count'] = $this->product->count_by([]);
        $d['total_count'] = count($product_count);

//        $d['count'] = $this->product->count_by([]);
        $d['count'] = count($product_count);
//        $d['one_category'] = $this->category->get($CategoryId);
        $d['category_list'] = $this->category->order_by("Order", "ASC")->get_all();

//        ============================================================================
        $config["base_url"] = base_url() . "Special-Offers";
//        $config["total_rows"] = $this->product->count_by([]);
        $config["total_rows"] = count($product_count);

        $config["per_page"] = 12;
        $config["uri_segment"] = 2;
        $choice = $config["total_rows"] / $config["per_page"];
//        $config["num_links"] = round($choice);
        $config["num_links"] = 3;
        $config["use_page_numbers"] = TRUE;
        $config['cur_tag_open'] = '<li class="active"><a>';
        $config['cur_tag_close'] = '</a></li>';
        $config["num_tag_open"] ='<li>';
        $config["num_tag_close"] ='</li>';
        $config["next_tag_open"] ='<li>';
        $config["next_tag_close"] ='</li>';
        $config["prev_tag_open"] ='<li>';
        $config["prev_tag_close"] ='</li>';

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 1;

        $d['pages']=round($choice);


        $d['products'] = $this->product->order_by("Order", "ASC")->limit($config["per_page"],($page-1)*12)->get_many_by('PriceRangeFrom!= 0');
        $d["links"] = $this->pagination->create_links();

        $d['link'] = "";

        $this->view('special_offer',$d);
    }

    function special_offer_category($CategoryId){

        date_default_timezone_set('Asia/Colombo');
        $d['today']=date('Y-m-d');
        $temp_CategoryId='c-'.$CategoryId;
        $where="CategoryId=".'"'.$temp_CategoryId.'"';

        $where_new="PriceRangeFrom != 0  AND `product`.IsDeleted =0";
        $this->db->select('product.*,product_category.*');
        $this->db->from('product_category');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->where($where_new);
        $this->db->group_by('product_category.CategoryId');
        $this->db->order_by('product.Order', 'ASC');
        $d['side']=$this->db->get()->result();
//        p($this->db->last_query());
        foreach($d['side'] as $key => $pro_data){
            $category_ID=ltrim($pro_data->CategoryId,"c-");
            $pro_data->cat=$this->category->get($category_ID);
        }
//        $d['total_count'] = $this->db->get_where('product_category', $where)->num_rows();
//        p($d['side']);
//        p($this->db->last_query());exit;

        $d['count'] = $this->db->get_where('product_category', $where)->num_rows();
        $d['one_category'] = $this->category->get($CategoryId);
        $d['category_list'] = $this->category->order_by("Order", "ASC")->get_all();
        $d['sub_category_list'] = $this->subcategory->order_by("Order", "ASC")->limit(5)->get_many_by(['CategoryId'=>$CategoryId]);

//        p($this->db->last_query());exit;

        $CategoryId_for_count='"'.$temp_CategoryId.'"';
        $where='product_category.CategoryId='.$CategoryId_for_count.' AND `PriceRangeFrom` !=0  AND `product`.IsDeleted =0';
        $this->db->select('product.*');
        $this->db->from('product_category');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->where($where)->order_by('product_category.CategoryOrder','ASC')->group_by('product.ProductId');
        $product_count = $this->db->get()->num_rows();

//        p($this->db->last_query());exit;
//        ============================================================================
        $config["base_url"] = base_url() . "Special-Offer/".url_title($this->uri->segment(2)).'/'.$d['one_category']->CategoryId;
//        $config["total_rows"] = $this->product->count_by(['CategoryId'=>$CategoryId]);
        $config["total_rows"] = $product_count;

        $config["per_page"] = 12;
        $config["uri_segment"] = 4;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] = round($choice);

        $config["use_page_numbers"] = TRUE;
        $config['cur_tag_open'] = '<li class="active"><a>';
        $config['cur_tag_close'] = '</a></li>';
        $config["num_tag_open"] ='<li>';
        $config["num_tag_close"] ='</li>';
        $config["next_tag_open"] ='<li>';
        $config["next_tag_close"] ='</li>';
        $config["prev_tag_open"] ='<li>';
        $config["prev_tag_close"] ='</li>';


        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 1;

        $where_id_pro="".'"'.$temp_CategoryId.'"';

        $where='product_category.CategoryId='.$where_id_pro.' AND `PriceRangeFrom` !=0  AND `product`.IsDeleted =0';
        $this->db->select('product.*');
        $this->db->from('product_category');
        $this->db->join('product', 'product.ProductId = product_category.ProductId');
        $this->db->limit($config["per_page"],($page-1)*12);
        $this->db->where($where)->order_by('product_category.CategoryOrder','ASC')->group_by('product.ProductId');
        $d['products'] = $this->db->get()->result();

        $d["links"] = $this->pagination->create_links();

        $d['pages']=round($choice);

        $d['main_cate']='  <li class="active">'.$d['one_category']->CategoryTitle.'</li>';
        $d['main_cate_sub']='';
        $d['main_cate_second_sub']='';

        $d['link'] = "";


        $this->view('special_offer',$d);
//        $this->view('product');

    }

    function notify_me_alert(){

//        p($this->input->post());

        $ProductId=$this->input->post('id');
        $avl_qty=$this->input->post('avl_qty');
        $qty=$this->input->post('qty');
        $product_option_id=$this->input->post('product_option_id');
        echo json_encode('done');

    }



    function new_arrivals(){
        date_default_timezone_set('Asia/Colombo');
        $new_arrivals=$this->product->get_new_arrivals();
        $d['today']=date('Y-m-d');
        $d['total_count'] = count($new_arrivals);
        $config["base_url"] = base_url() . "New-Arrivals";
        $config["total_rows"] = count($new_arrivals);
        $config["per_page"] = 12;
        $config["uri_segment"] = 2;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] = round($choice);
        $config["use_page_numbers"] = TRUE;
        $config['cur_tag_open'] = '<li class="active"><a>';
        $config['cur_tag_close'] = '</a></li>';
        $config["num_tag_open"] ='<li>';
        $config["num_tag_close"] ='</li>';
        $config["next_tag_open"] ='<li>';
        $config["next_tag_close"] ='</li>';
        $config["prev_tag_open"] ='<li>';
        $config["prev_tag_close"] ='</li>';
        $this->pagination->initialize($config);
        $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 1;
        $d['products']=$this->product->get_new_arrivals($config["per_page"],$page);
        $d['pages']=round($choice);
        $d["links"] = $this->pagination->create_links();
        $d['bank']= $this->bank->order_by("BankId", "ASC")->limit(1)->get_all();
        $this->view('new_arrivals', $d);
    }

  function deals(){
        date_default_timezone_set('Asia/Colombo');
        $new_arrivals=$this->product->get_deals();
        $d['today']=date('Y-m-d');
        $d['total_count'] = count($new_arrivals);
        $config["base_url"] = base_url() . "Deals";
        $config["total_rows"] = count($new_arrivals);
        $config["per_page"] = 12;
        $config["uri_segment"] = 2;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] = round($choice);
        $config["use_page_numbers"] = TRUE;
        $config['cur_tag_open'] = '<li class="active"><a>';
        $config['cur_tag_close'] = '</a></li>';
        $config["num_tag_open"] ='<li>';
        $config["num_tag_close"] ='</li>';
        $config["next_tag_open"] ='<li>';
        $config["next_tag_close"] ='</li>';
        $config["prev_tag_open"] ='<li>';
        $config["prev_tag_close"] ='</li>';
        $this->pagination->initialize($config);
        $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 1;
        $d['products']=$this->product->get_deals($config["per_page"],$page);
        $d['pages']=round($choice);
        $d["links"] = $this->pagination->create_links();
        $d['bank']= $this->bank->order_by("BankId", "ASC")->limit(1)->get_all();
        $this->view('deals', $d);
    }

 function special_offers(){


        date_default_timezone_set('Asia/Colombo');
        $new_arrivals=$this->product->get_special_offers();
        $d['today']=date('Y-m-d');
        $d['total_count'] = count($new_arrivals);
        $config["base_url"] = base_url() . "Special-Offers";
        $config["total_rows"] = count($new_arrivals);
        $config["per_page"] = 12;
        $config["uri_segment"] = 2;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] = round($choice);
        $config["use_page_numbers"] = TRUE;
        $config['cur_tag_open'] = '<li class="active"><a>';
        $config['cur_tag_close'] = '</a></li>';
        $config["num_tag_open"] ='<li>';
        $config["num_tag_close"] ='</li>';
        $config["next_tag_open"] ='<li>';
        $config["next_tag_close"] ='</li>';
        $config["prev_tag_open"] ='<li>';
        $config["prev_tag_close"] ='</li>';
        $this->pagination->initialize($config);
        $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 1;
        $d['products']=$this->product->get_special_offers($config["per_page"],$page);
        $d['pages']=round($choice);
        $d["links"] = $this->pagination->create_links();
        $d['bank']= $this->bank->order_by("BankId", "ASC")->limit(1)->get_all();
        $this->view('special_offer', $d);
    }

    function gift_vouchers(){
        date_default_timezone_set('Asia/Colombo');
        $gift_vouchers=$this->product->get_gift_vouchers();
        $d['today']=date('Y-m-d');
        $d['total_count'] = count($gift_vouchers);
        $config["base_url"] = base_url() . "Special-Offers";
        $config["total_rows"] = count($gift_vouchers);
        $config["per_page"] = 12;
        $config["uri_segment"] = 2;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] = round($choice);
        $config["use_page_numbers"] = TRUE;
        $config['cur_tag_open'] = '<li class="active"><a>';
        $config['cur_tag_close'] = '</a></li>';
        $config["num_tag_open"] ='<li>';
        $config["num_tag_close"] ='</li>';
        $config["next_tag_open"] ='<li>';
        $config["next_tag_close"] ='</li>';
        $config["prev_tag_open"] ='<li>';
        $config["prev_tag_close"] ='</li>';
        $this->pagination->initialize($config);
        $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 1;
        $d['products']=$this->product->get_gift_vouchers($config["per_page"],$page);
        $d['pages']=round($choice);
        $d["links"] = $this->pagination->create_links();
        $d['bank']= $this->bank->order_by("BankId", "ASC")->limit(1)->get_all();
        $this->view('gift_vouchers', $d);
    }




    function product_search($keyword){
        date_default_timezone_set('Asia/Colombo');
        if($this->input->post('Keyword')){
            $keyword=$this->input->post('Keyword');
        }
        $d['keyword']=$keyword;
        $new_arrivals=$this->product->product_search($keyword);
        $d['today']=date('Y-m-d');
        $d['total_count'] = count($new_arrivals);
        $config["base_url"] = base_url() . "Product-Search/$keyword";
        $config["total_rows"] = count($new_arrivals);
        $config["per_page"] = 12;
        $config["uri_segment"] = 3;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] = round($choice);
        $config["use_page_numbers"] = TRUE;
        $config['cur_tag_open'] = '<li class="active"><a>';
        $config['cur_tag_close'] = '</a></li>';
        $config["num_tag_open"] ='<li>';
        $config["num_tag_close"] ='</li>';
        $config["next_tag_open"] ='<li>';
        $config["next_tag_close"] ='</li>';
        $config["prev_tag_open"] ='<li>';
        $config["prev_tag_close"] ='</li>';
        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 1;
        $d['products']=$this->product->product_search($keyword,$config["per_page"],$page);
        $d['pages']=round($choice);
        $d["links"] = $this->pagination->create_links();
        $d['bank']= $this->bank->order_by("BankId", "ASC")->limit(1)->get_all();
        $this->view('product_search', $d);
    }








}
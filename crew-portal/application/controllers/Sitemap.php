<?php

/**
 * Created by PhpStorm.
 * User: ITMart-6
 * Date: 10/18/2016
 * Time: 10:49 AM
 */
class Sitemap extends Front_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Product_model', 'product');
               $this->load->model('Product_model', 'product');
        $this->load->model('Brand_model', 'brands');

        $this->load->model('Category_model', 'category');
        $this->load->model('Secondsubcategory_model', 'Secondsubcategory');
    }


     function index()
    {
        //Product-Range/Electronics/Television/43-Inch/4
        $products_url =array();//select urls from DB to Array
        $products=$this->product->order_by("Order", "ASC")->get_all();
        foreach($products as $product){
            $url='Product-Details/'.url_title($product->ProductTitle).'/'.$product->ProductId;
            $lastmod = date("Y-m-d\Th:m:s+00:00",strtotime($product->ModifiedDate));
            $products_url[]=['url'=>$url,'lastmod'=>$lastmod];
        }

        //brands url //
        $brand_url =array();//select urls from DB to Array
        $brands=$this->brands->order_by("Order", "ASC")->get_all();
        foreach($brands as $brand){
            $url='Product-Details/'.url_title($brand->BrandTitle).'/'.$brand->BrandId;
            $lastmod = date("Y-m-d\Th:m:s+00:00",strtotime($brand->ModifiedDate));
            $brand_url[]=['url'=>$url,'lastmod'=>$lastmod];
        }

        //main category url//
        //Product-Range/Bundle-Offers/9
        $category_url =array();//select urls from DB to Array
        $categories=$this->category->order_by("Order", "ASC")->get_all();
        foreach($categories as $category){
            $url='Product-Range/'.url_title($category->CategoryTitle).'/'.$category->CategoryId;
            $lastmod = date("Y-m-d\Th:m:s+00:00",strtotime($category->ModifiedDate));
            $category_url[]=['url'=>$url,'lastmod'=>$lastmod];
        }

         //sub category url//
        //Product-Range/Bundle-Offers/9
        $sub_category_url =array();//select urls from DB to Array
        $main_categories=$this->category->with('sub')->order_by("Order", "ASC")->get_all();
        foreach($main_categories as $category){

            foreach($category->sub as $subcategory){

                $url='Product-Range/'.url_title($category->CategoryTitle).'/'.url_title($subcategory->SubCategoryTitle).'/'.$subcategory->SubCategoryId;
                $lastmod = date("Y-m-d\Th:m:s+00:00",strtotime($subcategory->ModifiedDate));
                $sub_category_url[]=['url'=>$url,'lastmod'=>$lastmod];
            }

        }
        //sub category url//
        //Product-Range/Bundle-Offers/9
        $Second_sub_category_url =array();//select urls from DB to Array
        $Secondsubcategories=$this->Secondsubcategory->with('category')->with('sub_category')->order_by("Order", "ASC")->get_all();
        foreach($Secondsubcategories as $Secondsubcategory){

            $CategoryTitle=$Secondsubcategory->category->CategoryTitle;
            $SubCategoryTitle=$Secondsubcategory->sub_category->SubCategoryTitle;
                $url='Product-Range/'.url_title($CategoryTitle).'/'.url_title($SubCategoryTitle).'/'.url_title($Secondsubcategory->SecondSubCategoryTitle).'/'.$Secondsubcategory->SecondSubCategoryId;
                $lastmod = date("Y-m-d\Th:m:s+00:00",strtotime($Secondsubcategory->ModifiedDate));
                $Second_sub_category_url[]=['url'=>$url,'lastmod'=>$lastmod];

        }


        header("Content-Type: text/xml;charset=iso-8859-1");

        $this->load->view("xml",[
            'products'=>$products_url,
            'brands'=>$brand_url,
            'categories'=>$category_url,
            'subcategories'=>$sub_category_url,
            'SecondSubcategories'=>$Second_sub_category_url
        ]);
    }


}
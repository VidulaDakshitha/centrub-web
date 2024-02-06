<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'home';


$route['404_override'] = 'Home/e_404';
$route['translate_uri_dashes'] = FALSE;

//$route['admin'] = 'admin/Home';



$route['About-Us'] = 'Home/about_us';
$route['Testimonials'] = 'Home/testimonials';



$route['Foreign-Principals'] = 'Home/foreign_principal';
$route['Mychemist-International'] = 'Home/mychemist_international';
$route['Board-Of-Directors'] = 'Home/board_of_directors';
$route['Derma-Care'] = 'Home/derma_care';
$route['Beauty-Body-Care'] = 'Home/body_care';

$route['Contact-Us'] = 'Home/contact_us';
$route['Services'] = 'Home/services';
$route['Upload-Your-CV'] = 'Home/resumes';
$route['Privacy-Policy'] = 'Home/privacy';
$route['Terms-of-Use'] = 'Home/terms';



$route['Our-Clients'] = 'Home/client';
$route['Our-team'] = 'Home/our_team';
$route['Terms-conditions'] = 'Home/terms';
$route['Privacy-policy'] = 'Home/privacy_policy';
$route['Delivery-Information'] = 'Home/delivery';
$route['Buyers-Guide'] = 'Home/buy_guid';
$route['FAQ'] = 'Home/faq';
$route['Track-Your-Order'] = 'Home/track';




$route['Testimonials'] = 'Home/testimonials';

$route['Gallery/(:num)'] = 'Photogallery/index';
$route['Gallery'] = 'Photogallery/index';
$route['Gallery-Details/(.+)/(:num)'] = 'Photogallery/details/$2';

$route['Products'] = 'product/product_index';
$route['Products/(:num)'] = 'product/product_index/$1';
//
$route['Products/(:any)/(:num)/(:num)'] = 'product/product_category/$2/$3';
$route['Products/(:any)/(:num)'] = 'product/product_category/$2';
//
$route['Products/(:any)/(:any)/(:num)/(:num)'] = 'product/product_sub_category/$3/$4';
$route['Products/(:any)/(:any)/(:num)'] = 'product/product_sub_category/$3';


//$route['Product-Range'] = 'product/product_index';
//$route['Product-Range/(:num)'] = 'product/product_index/$1';

//$route['Product-Range/(:any)/(:num)/(:num)'] = 'product/product_category/$2/$3';
//$route['Product-Range/(:any)/(:num)'] = 'product/product_category/$2';

//$route['Product-Range/(:any)/(:any)/(:num)/(:num)'] = 'product/product_sub_category/$3/$4';
//$route['Product-Range/(:any)/(:any)/(:num)'] = 'product/product_sub_category/$3';

//$route['Product-Range/(:any)/(:any)/(:any)/(:num)/(:num)'] = 'product/product_second_sub_category/$4/$5';
//$route['Product-Range/(:any)/(:any)/(:any)/(:num)'] = 'product/product_second_sub_category/$4';

$route['Product-Details/(.+)/(.+)'] = 'product/detail/$2';

$route['Search?'] = 'Vacancies/search';
//$route['Products/Search?'] = 'product/index';

$route['User/Feedback'] = 'User/feedback';

$route['User/Register'] = 'User/register';
$route['User/Sign-In'] = 'User/index';
$route['User/Sign-Out'] = 'User/logout';
$route['User/My-Account'] = 'User/my_account';
$route['User/My-Account-Update'] = 'User/my_account_edit';
$route['User/Forgot-Password'] = 'User/forgot_password';

$route['User/Create-Your-CV'] = 'User/create_cv';
$route['User/Job-Applied'] = 'User/applied_job';

$route['Shopping-Cart'] = 'Cart/viewcart';
$route['Shopping-Cart-Order-Step/(:num)'] = 'Cart/order';
$route['Shopping-Cart-Payment'] = 'Cart/response';
$route['Order-History/(:num)'] = 'User/order_history/$1';
$route['User/My-Orders'] = 'User/my_orders';

$route['Blog'] = 'Blog/index';
$route['Blog/(.+)'] = 'Blog/index/$1';
$route['Blog-Detail/(.+)/(.+)'] = 'Blog/details/$2';

$route['Jobs'] = 'Vacancies/index';
$route['Jobs/(.+)'] = 'Vacancies/index/$1';
$route['Job-Details/(.+)/(.+)'] = 'Vacancies/details/$2';
$route['Apply-Job/(.+)/(.+)'] = 'Vacancies/apply/$2';

$route['Brands/(:num)'] = 'brand/index/$2';
$route['Brands'] = 'brand/index';

$route['Brand/(.+)/(:num)/(:num)'] = 'brand/brand_category/$2/$3';
$route['Brand/(.+)/(:num)'] = 'brand/brand_category/$2';

$route['Special-Offers/(:num)'] = 'product/special_offer/$1';
$route['Special-Offers'] = 'product/special_offer';

$route['Special-Offer/(.+)/(:num)/(:num)'] = 'product/special_offer_category/$2/$3';
$route['Special-Offer/(.+)/(:num)'] = 'product/special_offer_category/$2';

$route['New-Arrivals'] = 'product/new_arrivals';
$route['New-Arrivals/(:num)'] = 'product/new_arrivals';

$route['Deals'] = 'product/deals';
$route['Deals/(:num)'] = 'product/deals';


//$route['Special-Offers'] = 'product/special_offers';
//$route['Special-Offers/(:num)'] = 'product/special_offers';

$route['Gift-Vouchers'] = 'product/gift_vouchers';
$route['Gift-Vouchers/(:num)'] = 'product/gift_vouchers';


$route['Product-Search'] = 'product/product_search';
$route['Product-Search/(.+)/(:num)'] = 'product/product_search/$1';

$route['Wish-Lists'] = 'WishList/index';
$route['Wish-Lists/(:num)'] = 'WishList/index';

$route['ex'] = 'Home/ex';
$route['trigger_event'] = 'Home/trigger_event';



$route['sitemap\.xml'] = "Sitemap/index";
$route['404_override'] = 'Home/e_404';

//$route['Foreign-Principals'] = 'Home/foreign_principals';
//$route['Vacancies'] = 'Vacancies/index';
//$route['Vacancy-Details/(.+)/(.+)'] = 'Vacancies/details/$2';
//$route['Apply-Now/(.+)/(.+)'] = 'Vacancies/apply/$2';
//$route['Community-Members'] = 'Home/member';
//$route['Recycling'] = 'Home/recycling';
//$route['Collector-Wanted'] = 'Home/collector_wanted';
//==================================================================

//$route['Products/Search?'] = 'product/index';




//$route['Seafood/Products/(:any)/(:any)/(:num)'] = 'seafood/Product/product_sub_category/$3';
//$route['Seafood/Products/(:any)/(:num)'] = 'seafood/Product/product_category/$2';
//$route['Seafood/Product-Details/(:any)/(:num)'] = 'seafood/Product/product/$2';
//$route['Seafood/Products'] = 'seafood/Product/index';



//===============================================================================================
//$route['Product/(.+)/(.+)/(:num)/(:num)'] = 'product/product_sub_category/$3/$4';
//$route['Product/(.+)/(.+)/(:num)'] = 'product/product_sub_category/$3';
//
//$route['Products/(.+)/(:num)/(:num)'] = 'product/product_category/$2';
//$route['Products/(.+)/(:num)'] = 'product/product_category/$2';
//
//$route['Product-Details/(.+)/(.+)'] = 'product/detail/$2';
//
//$route['Products/(:num)'] = 'product/product_index/$1';
//$route['Products'] = 'product/product_index';
//

//
//$route['Special-Offer-Details/(.+)/(:num)'] = 'product/special_offer_detail/$2';
//
//$route['Garments/(.+)/(:num)/(:num)'] = 'product/garment/$2/$3';
//$route['Garments/(.+)/(:num)'] = 'product/garment/$2';
//$route['Garment/(.+)/(:num)'] = 'product/garment_detail/$2';

//$route['Ongoing-Projects'] = 'Onproject/index';
//$route['Ongoing-Projects/(.+)'] = 'Onproject/index/$1';
//
//$route['Projects'] = 'Project/index';
//$route['Projects/(.+)'] = 'Project/index/$1';
////
//$route['Project-Detail/(.+)/(.+)'] = 'Project/details/$2';
//
//
//$route['Latest-News'] = 'Latestnews/index';
//$route['Latest-News/(.+)'] = 'Latestnews/index/$1';
//$route['News/(.+)/(.+)'] = 'Latestnews/details/$2';
//
//$route['Sri-Lanka-News'] = 'Slnews/index';
//$route['Sri-Lanka-News/(.+)'] = 'Slnews/index/$1';
//$route['SL-News/(.+)/(.+)'] = 'Slnews/details/$2';
//
//$route['Blog'] = 'Blog/index';
//$route['Blog/(.+)'] = 'Blog/index/$1';
//$route['Blog-Detail/(.+)/(.+)'] = 'Blog/details/$2';
//
//$route['Sponsorship'] = 'Sponsorship/index';
//$route['Sponsorship/(.+)'] = 'Sponsorship/index/$1';
//$route['Sponsorship-Detail/(.+)/(.+)'] = 'Sponsorship/details/$2';
//
//$route['Photo-Gallery'] = 'Photogallery/index';
//$route['Photo-Gallery/(.+)'] = 'Photogallery/index/$1';
//$route['Photo-Gallery-Detail/(.+)/(.+)'] = 'Photogallery/details/$2';
//
//$route['Video-Gallery'] = 'Videogallery/index';
//$route['Video-Gallery/(.+)'] = 'Videogallery/index/$1';



//$route['Product/(.+)/(.+)/(.+)/(.+)'] = 'product/detail/$2/$4';

//$route['News-Events'] = 'Home/news_events';
//$route['Price-List'] = 'Home/price_list';

//$route['Price-List/Search?'] = 'product/index';
//$route['Price-List'] = 'product/product_category';
//$route['Price-List/(.+)'] = 'product/product_category/$1';

//$route['News-Events'] = 'Events/index';
//$route['News-Events/(.+)'] = 'Events/index/$1';
//$route['News-Event/(.+)/(.+)'] = 'Events/detail/$2';


//$route['who_we_are'] = 'home/static_page/who_we_are';
//$route['executive_committee'] = 'home/static_page/executive_committee';
//$route['chairman_message'] = 'home/static_page/chairman_message';
//$route['secretary_message'] = 'home/static_page/secretary_message';
//$route['treasurer_message'] = 'home/static_page/treasurer_message';
//$route['our_history'] = 'home/static_page/our_history';
//$route['kasl_documents'] = 'home/static_page/kasl_documents';
//$route['trophies'] = 'home/static_page/trophies';
//$route['contact_us'] = 'home/static_page/contact_us';
//$route['breeders'] = 'home/breeders';

//$route['gallery/(.+)/(.+)'] = 'gallery/detail/$2';
//$route['show/(.+)/(.+)'] = 'show/detail/$2';
//$route['winners/(.+)/(.+)'] = 'winners/detail/$2';
//$route['events/(.+)/(.+)'] = 'events/detail/$2';
//$route['breed/(.+)/(.+)'] = 'home/breeder_detail/$2';

//$route['Product/(.+)/(.+)/(.+)/(.+)'] = 'product/detail/$2/$4';
//$route['Product/(.+)/(.+)'] = 'product/detail/$2';
//
//$route['Products/(.+)/(.+)/(.+)'] = 'product/product_category/$2/$3';
//$route['Products/(.+)/(.+)'] = 'product/product_category/$2';

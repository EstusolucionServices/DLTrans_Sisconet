<?php
defined('BASEPATH') or exit('No direct script access allowed');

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
|	https://codeigniter.com/userguide3/general/routing.html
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
$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['shopify/install']  = 'Shopify/install';
$route['shopify/callback'] = 'Shopify/callback';
$route['shopify/launch'] = 'Shopify/launch';
$route['shopify/health'] = 'shopify/health';

// Webhooks de Shopify
$route['shopify/webhooks/(:any)/(:any)'] = 'shopify/webhooks/$1/$2';
$route['shopify/webhooks/(:any)']        = 'shopify/webhooks/$1';


// site_url() para generar URLs respetando index_page
// base_url() es solo para assets.

// Contexto EMBEDDED (requiere ?shop=&host=)
// $route['shopify']               = 'shopify/index';
// $route['shopify/dashboard']     = 'shopify/dashboard';
$route['shopify/config']        = 'shopify/config';
$route['shopify/logs']          = 'shopify/logs';

// Contexto ADMIN (multi-tienda, navegador directo)
$route['admin']                         = 'admin/index';                  // lista de tiendas
$route['admin/shops/(:num)']            = 'admin/shop/$1';                // dashboard de la tienda
$route['admin/shops/(:num)/config']     = 'admin/config/$1';
$route['admin/shops/(:num)/logs']       = 'admin/logs/$1';

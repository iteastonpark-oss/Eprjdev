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



$route[''] = 'Home/index';
$route['about'] = 'Home/about';
$route['facility'] = 'Home/facility';
$route['gallery'] = 'Home/gallery';
$route['contact'] = 'Home/contact';
$route['report'] = 'Home/report';
$route['page/(:any)'] = 'Home/page/$1';
$route['bayar'] = 'Bayar/index';

// Registrasi acara publik (tanpa login) — URL bersih untuk QR Code, mis. /acara/17agustus2026
$route['acara/(:any)'] = 'Registrasi/index/$1';

// Admin CMS kelola Acara (controller AcaraAdmin) — translate_uri_dashes=FALSE
// di bawah, jadi URL berdash butuh route eksplisit ke nama file/class asli.
$route['acara-admin'] = 'AcaraAdmin/index';
$route['acara-admin/(.+)'] = 'AcaraAdmin/$1';



$route['upload/post/(:any)'] = 'upload/post/$1';



$route['default_controller'] = 'Home';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

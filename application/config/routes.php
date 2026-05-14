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
$route['default_controller'] = 'auth/login';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;


// Default page = login
// $route['default_controller'] = 'auth/login';

// Auth routes
$route['auth/login']    = 'auth/login';
$route['auth/register'] = 'auth/register';
$route['auth/logout']   = 'auth/logout';

// Placeholder routes (we'll build these next)
$route['admin/dashboard'] = 'admin/dashboard';
$route['admin/categories']             = 'admin/categories';
$route['admin/categories/add']         = 'admin/add_category';
$route['admin/categories/edit/(:num)'] = 'admin/edit_category/$1';
$route['admin/categories/delete/(:num)'] = 'admin/delete_category/$1';

// ── Books ──
$route['admin/books']                    = 'admin/books';
$route['admin/books/add']                = 'admin/add_book';
$route['admin/books/edit/(:num)']        = 'admin/edit_book/$1';
$route['admin/books/delete/(:num)']      = 'admin/delete_book/$1';

// ── Users ──
$route['admin/users']                  = 'admin/users';
$route['admin/users/delete/(:num)']    = 'admin/delete_user/$1';

// ── Issue & Return ──
$route['admin/issue_book']             = 'admin/issue_book';
$route['admin/issued_books']           = 'admin/issued_books';
$route['admin/return_book/(:num)']     = 'admin/return_book/$1';


$route['user/dashboard']  = 'user/dashboard';
$route['user/browse_books'] = 'user/browse_books';
$route['user/my_books']     = 'user/my_books';
$route['user/profile']      = 'user/profile';

// ── Book Requests (Admin) ──
$route['admin/book_requests']              = 'admin/book_requests';
$route['admin/approve_request/(:num)']     = 'admin/approve_request/$1';
$route['admin/reject_request/(:num)']      = 'admin/reject_request/$1';

// ── Book Requests (User) ──
$route['user/request_book/(:num)']         = 'user/request_book/$1';
$route['user/my_requests']                 = 'user/my_requests';
$route['user/cancel_request/(:num)']       = 'user/cancel_request/$1';
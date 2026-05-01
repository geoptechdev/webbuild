<?php
// defined('BASEPATH') OR exit('No direct script access allowed');

defined('BASEPATH') OR exit('No direct script access allowed');

// Default controller
// $route['default_controller'] = 'frontend';
$route['default_controller'] = 'user/login_signup';
$route['404_override'] = 'User';
$route['translate_uri_dashes'] = FALSE;

// Frontend Routes
$route['about'] = 'frontend/about';  // This is the correct route
$route['faq'] = 'frontend/faq';
$route['contact'] = 'frontend/contact';
$route['models'] = 'frontend/models';
$route['models/featured'] = 'frontend/featured';
$route['blog'] = 'frontend/blog';
$route['privacy'] = 'frontend/privacy';

// User/Auth Pages
$route['login'] = 'user/login_signup';
$route['register'] = 'user/login_signup';
$route['login_signup'] = 'user/login_signup';

// User/Auth Actions (POST endpoints)
$route['user/login'] = 'user/login';
$route['user/register'] = 'user/register';
$route['user/logout'] = 'user/logout';
$route['user/check_session'] = 'user/check_session';
$route['user/refresh_captcha'] = 'user/refresh_captcha';


$route['user/send-otp'] = 'user/send_otp';
$route['user/verify-otp'] = 'user/verify_otp_login';
$route['user/resend-otp'] = 'user/resend_otp';
$route['user/check-phone'] = 'user/check_phone';
$route['user/complete-profile'] = 'user/complete_profile';

// Dashboard
$route['dashboard'] = 'user/dashboard';
$route['user/dashboard'] = 'user/dashboard';

// Sidebar Navigation Routes
$route['user/profile'] = 'user/profile';
$route['user/profile/edit'] = 'user/edit_profile';

$route['user/auditions'] = 'user/auditions';
$route['user/apply_audition/(:num)'] = 'user/apply_audition/$1';

$route['user/audition_detail/(:num)'] = 'user/audition_detail/$1';
// User Profile Routes
$route['user/profile'] = 'user/profile';
$route['user/update_profile'] = 'user/update_profile';
$route['user/settings'] = 'user/settings';
$route['user/update_password'] = 'user/update_password';
$route['user/update_notifications'] = 'user/update_notifications';

$route['user/gallery'] = 'user/gallery';
$route['user/gallery/add'] = 'user/add_gallery';
$route['user/gal-index'] = 'user/gallery';

$route['user/skills'] = 'user/skills';
$route['user/skills/add'] = 'user/add_skill';
$route['user/skill-index'] = 'user/skills';

$route['user/social'] = 'user/social_links';
$route['user/social/add'] = 'user/add_social_link';
$route['user/social-index'] = 'user/social_links';

// ========== MUSIC AUDITION ROUTES ==========
// POINT user/Apply TO Music_audition CONTROLLER
$route['user/Apply'] = 'Music_audition/index';  // ← THIS IS THE KEY LINE
$route['user/music-audition'] = 'Music_audition/index';
$route['user/music-audition/create'] = 'Music_audition/create';
$route['user/music-audition/store'] = 'Music_audition/store';
$route['user/music-audition/show/(:num)'] = 'Music_audition/show/$1';
$route['api/music-audition/apply'] = 'Music_audition/api_store';
$route['api/music-audition/status/(:any)'] = 'Music_audition/api_status/$1';

$route['user/informations'] = 'user/specifications';
$route['user/specifications'] = 'user/specifications';

$route['user/package'] = 'user/packages';
$route['user/packages'] = 'user/packages';
$route['user-package'] = 'user/packages';

$route['user/settings'] = 'user/settings';

// Forgot Password Routes

$route['user/forgot_password'] = 'user/forgot_password';
$route['user/send_reset_link'] = 'user/send_reset_link';

$route['user/delete_account'] = 'user/delete_account';
$route['user/cancel_deletion'] = 'user/cancel_deletion';

// ========== API ROUTES ==========
// $route['api/music-audition/apply'] = 'Music_audition/api_store';
// $route['api/music-audition/status/(:any)'] = 'Music_audition/api_status/$1';


$route['admin']              = 'Admin_login/index';
$route['admin/login']        = 'Admin_login/index';
$route['admin/login_submit'] = 'Admin_login/login_submit';
$route['admin/logout']       = 'Admin_login/logout';
$route['admin/dashboard']    = 'Admin_dashboard/index';

$route['admin/user-index']           = 'Admin_dashboard/users';
$route['admin/music-audition-index'] = 'Admin_dashboard/music_auditions';
$route['admin/plan-index']           = 'Admin_dashboard/plans';
$route['admin/blog-index']           = 'Admin_dashboard/blogs';
$route['admin/cat-index']            = 'Admin_dashboard/categories';
$route['admin/tstm-index']           = 'Admin_dashboard/testimonials';
$route['admin/gs-socialsetting']     = 'Admin_dashboard/social_settings';

// Auditions Routes
$route['admin/audition-create'] = 'Admin_dashboard/audition_create';
$route['admin/audition-store'] = 'Admin_dashboard/audition_store';
$route['admin/audition-view/(:num)'] = 'Admin_dashboard/audition_view/$1';
$route['admin/api_auditions'] = 'Admin_dashboard/api_auditions';
$route['admin/api_delete_audition/(:num)'] = 'Admin_dashboard/api_delete_audition/$1';
// $route['admin/api_get_audition/(:num)'] = 'Admin_dashboard/api_get_audition/$1';
$route['admin/api_update_audition/(:any)'] = 'Admin_dashboard/api_update_audition/$1';
$route['admin/api_update_status/(:num)'] = 'Admin_dashboard/api_update_status/$1';
$route['admin/api_audition_store'] = 'Admin_dashboard/api_audition_store';


// Mobile App API Routes
$route['api/auditions'] = 'Admin_dashboard/api_mobile_auditions';
$route['api/auditions/(:num)'] = 'Admin_dashboard/api_mobile_audition_detail/$1';
$route['api/instruments'] = 'Admin_dashboard/api_instruments';
$route['admin/api_bulk_action_auditions'] = 'Admin_dashboard/api_bulk_action_auditions';

// Auditions Routes
$route['admin/auditions'] = 'Admin_dashboard/auditions';
$route['admin/api_auditions'] = 'Admin_dashboard/api_auditions';
$route['admin/api_get_audition/(:num)'] = 'Admin_dashboard/api_get_audition/$1';
$route['admin/api_update_audition/(:num)'] = 'Admin_dashboard/api_update_audition/$1';
$route['admin/api_delete_audition/(:num)'] = 'Admin_dashboard/api_delete_audition/$1';
$route['admin/audition_store'] = 'Admin_dashboard/audition_store';
$route['admin/test_api'] = 'Admin_dashboard/test_api';


// User Management Routes
// $route['admin/user-create'] = 'Admin_dashboard/user_create';
// $route['admin/user-store'] = 'Admin_dashboard/user_store';
// $route['admin/user-view/(:num)'] = 'Admin_dashboard/user_view/$1';
// $route['admin/user-edit/(:num)'] = 'Admin_dashboard/user_edit/$1';
// $route['admin/user-update/(:num)'] = 'Admin_dashboard/user_update/$1';
// $route['admin/user-delete/(:num)'] = 'Admin_dashboard/user_delete/$1';
// $route['admin/user-bulk-action'] = 'Admin_dashboard/user_bulk_action';



$route['admin/user-index'] = 'Admin_dashboard/users';
$route['admin/user-create'] = 'Admin_dashboard/user_create';
$route['admin/user-view/(:num)'] = 'Admin_dashboard/user_view/$1';
$route['admin/user-edit/(:num)'] = 'Admin_dashboard/user_edit/$1';
$route['admin/user-update/(:num)'] = 'Admin_dashboard/user_update/$1';
$route['admin/user-delete/(:num)'] = 'Admin_dashboard/user_delete/$1';
$route['admin/user-bulk-action'] = 'Admin_dashboard/user_bulk_action';
// In application/config/routes.php
$route['admin/user-store'] = 'admin_dashboard/user_store';


$route['admin/music-auditions'] = 'Admin_dashboard/music_auditions';
$route['admin/view-application/(:num)'] = 'Admin_dashboard/view_application/$1';
$route['admin/edit-application/(:num)'] = 'Admin_dashboard/edit_application/$1';
$route['admin/update-application/(:num)'] = 'Admin_dashboard/update_application/$1';
$route['admin/delete-application/(:num)'] = 'Admin_dashboard/delete_application/$1';


$route['admin/plans'] = 'Admin_dashboard/plans';
$route['admin/plan-create'] = 'Admin_dashboard/plan_create';
$route['admin/plan-store'] = 'Admin_dashboard/plan_store';
$route['admin/plan-edit/(:num)'] = 'Admin_dashboard/plan_edit/$1';
$route['admin/plan-update/(:num)'] = 'Admin_dashboard/plan_update/$1';
$route['admin/plan-delete/(:num)'] = 'Admin_dashboard/plan_delete/$1';


// Blog Routes
// Blog Routes
$route['admin/blogs'] = 'Admin_dashboard/blogs';
$route['admin/blog-create'] = 'Admin_dashboard/blog_create';
$route['admin/blog-store'] = 'Admin_dashboard/blog_store';
$route['admin/blog-view/(:num)'] = 'Admin_dashboard/blog_view/$1';
$route['admin/blog-edit/(:num)'] = 'Admin_dashboard/blog_edit/$1';
$route['admin/blog-update/(:num)'] = 'Admin_dashboard/blog_update/$1';
$route['admin/blog-delete/(:num)'] = 'Admin_dashboard/blog_delete/$1';


// Categories Routes
$route['admin/categories'] = 'Admin_dashboard/categories';
$route['admin/category-create'] = 'Admin_dashboard/category_create';
$route['admin/category-store'] = 'Admin_dashboard/category_store';
$route['admin/category-edit/(:num)'] = 'Admin_dashboard/category_edit/$1';
$route['admin/category-update/(:num)'] = 'Admin_dashboard/category_update/$1';
$route['admin/category-delete/(:num)'] = 'Admin_dashboard/category_delete/$1';

// Testimonials Routes
$route['admin/testimonials'] = 'Admin_dashboard/testimonials';
$route['admin/testimonial-create'] = 'Admin_dashboard/testimonial_create';
$route['admin/testimonial-store'] = 'Admin_dashboard/testimonial_store';
$route['admin/testimonial-edit/(:num)'] = 'Admin_dashboard/testimonial_edit/$1';
$route['admin/testimonial-update/(:num)'] = 'Admin_dashboard/testimonial_update/$1';
$route['admin/testimonial-delete/(:num)'] = 'Admin_dashboard/testimonial_delete/$1';

// Social Settings Routes
$route['admin/social-settings'] = 'Admin_dashboard/social_settings';
$route['admin/social-link-create'] = 'Admin_dashboard/social_link_create';
$route['admin/social-link-store'] = 'Admin_dashboard/social_link_store';
$route['admin/social-link-edit/(:num)'] = 'Admin_dashboard/social_link_edit/$1';
$route['admin/social-link-update/(:num)'] = 'Admin_dashboard/social_link_update/$1';
$route['admin/social-link-delete/(:num)'] = 'Admin_dashboard/social_link_delete/$1';


// Terms 
$route['admin/terms']   = 'Admin_dashboard/getTerms';
$route['admin/privacy'] = 'Admin_dashboard/getPrivacy';
$route['admin/contact'] = 'Admin_dashboard/getContact';
$route['admin/about']   = 'Admin_dashboard/getAbout';
$route['admin/Faq']     = 'Admin_dashboard/getFAQ';

$route['admin/static-pages'] = 'Admin_dashboard/Pages';
$route['admin/create-page'] = 'Admin_dashboard/create_page';
$route['admin/save-page'] = 'Admin_dashboard/save_page';
$route['admin/edit-page/(:num)'] = 'Admin_dashboard/edit_page/$1';
$route['admin/update-page/(:num)'] = 'Admin_dashboard/update_page/$1';
$route['admin/delete-page/(:num)'] = 'Admin_dashboard/delete_page/$1';





// Social Links API Routes
$route['admin/social-links'] = 'Admin_dashboard/api_social_links';
// subscription controller

$route['subscription/'] = 'Subscription/social_settings';




$route['admin/portfolio_categories'] = 'Admin_dashboard/portfolio_categories';
$route['admin/portfolio_media'] = 'Admin_dashboard/portfolio_media';

// Portfolio Actions
$route['admin/portfolio_category_save'] = 'Admin_dashboard/portfolio_category_save';
$route['admin/portfolio_category_delete/(:num)'] = 'Admin_dashboard/portfolio_category_delete/$1';
$route['admin/portfolio_media_save'] = 'Admin_dashboard/portfolio_media_save';
$route['admin/portfolio_media_bulk_save'] = 'Admin_dashboard/portfolio_media_bulk_save';
$route['admin/portfolio_media_delete/(:num)'] = 'Admin_dashboard/portfolio_media_delete/$1';
$route['admin/update_media_order'] = 'Admin_dashboard/update_media_order';

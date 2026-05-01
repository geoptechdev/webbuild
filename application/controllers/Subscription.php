<?php
/**
 * User Controller for authentication
 * 
 * @property CI_Session $session
 * @property CI_Form_validation $form_validation
 * @property CI_Input $input
 * @property CI_DB_query_builder $db
 * @property CI_DB $dbforge
 */

class Subscription extends CI_Controller{
	
	public function __construct(){
    parent::__construct();

    $this->load->library('session');
    $this->load->helper('url');
    $this->load->database();

    // ✅ API methods that should bypass admin login
    $public_api_methods = [
        'api_auditions',
        'api_get_audition'
    ];

    // if (in_array($this->router->fetch_method(), $public_api_methods)) {
    //     return;
    // }


    // 🔐 Admin Auth Guard
    if (!$this->session->userdata('admin_logged_in')) {
        redirect('admin');
        exit;
    }
}
}

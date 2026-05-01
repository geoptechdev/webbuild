<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Frontend extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
    }

    public function index()
    {
        $data['title'] = 'Virtual Talent';
        $this->load->view('layouts/front', $data);
    }

    public function models()
    {
        $data['title'] = 'Models - Virtual Talent';
        $data['content'] = 'front/models_content';
        $this->load->view('layouts/front', $data);
    }

    public function featured()
    {
        $data['title'] = 'Featured Models - Virtual Talent';
        $data['content'] = 'front/featured_content';
        $this->load->view('layouts/front', $data);
    }

    public function about()  // This handles /about URL
    {
        $data['title'] = 'About Us - Virtual Talent';  // Title shows "About Us"
        $data['content'] = 'front/about_content';
        $this->load->view('layouts/front', $data);
    }

    public function blog()
    {
        $data['title'] = 'Blog - Virtual Talent';
        $data['content'] = 'front/blog_content';
        $this->load->view('layouts/front', $data);
    }
 public function privacy()
    {
        $data['title'] = 'Privacy Policy';
        $data['content'] = 'front/privacy_policy';
        $this->load->view('layouts/front', $data);
    }
	

	
    public function login()
    {
        $data['title'] = 'Login - Virtual Talent';
        $this->load->view('front/login', $data);
    }
}

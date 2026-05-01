<?php

/**
 * User Controller for authentication
 * 
 * @property CI_Session $session
 * @property CI_Form_validation $form_validation
 * @property CI_Input $input
 * @property CI_DB_query_builder $db
* @property  CI_Email $email 
*/

class Admin_login extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library(['session', 'form_validation']);
        $this->load->helper('url');
        $this->load->database();
    }

    public function index()
    {
        // ALWAYS load login page
        $this->load->view('admin/login', [
            'title' => 'Admin Login',
          
        ]);
		    if ($this->session->userdata('admin_logged_in')) {
        redirect('admin/dashboard');
        exit;
    }

    }

public function login_submit()
{
    if ($this->input->method() !== 'post') {
        return $this->json(false, 'Invalid request');
    }

    $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
    $this->form_validation->set_rules('password', 'Password', 'required');

    if ($this->form_validation->run() === false) {
        return $this->json(false, strip_tags(validation_errors()));
    }

    $email    = trim($this->input->post('email'));
    $password = $this->input->post('password');

    // ✅ SIMPLE QUERY (NO LOWER)
    $admin = $this->db->where('email', $email)->get('admins')->row();

    if (!$admin) {
        return $this->json(false, 'Invalid email or password');
    }

    // ✅ HASH VERIFICATION (THIS FIXES EVERYTHING)
    if (!password_verify($password, $admin->password)) {
        return $this->json(false, 'Invalid email or password');
    }

    $this->session->set_userdata([
        'admin_id'        => $admin->id,
        'admin_name'      => $admin->name,
        'admin_email'     => $admin->email,
        'admin_role'      => $admin->role,
        'admin_logged_in' => true
    ]);

    return $this->json(true, 'Login successful');
}

private function json($status, $message)
{
    header('Content-Type: application/json');
    echo json_encode([
        'status'  => $status,
        'message' => $message
    ]);
    exit; // 🔴 THIS IS CRITICAL
}



    public function logout()
    {
        $this->session->sess_destroy();
        redirect('admin');
    }
}


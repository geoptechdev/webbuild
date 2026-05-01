<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * User Controller for authentication
 * 
 * @property CI_Session $session
 * @property CI_Form_validation $form_validation
 * @property CI_Input $input
 * @property CI_DB_query_builder $db
 * @property CI_output $output
 * @property CI_DB_query_builder::insert_id $insert_id
 */



// class Music_audition extends CI_Controller {

//     public function __construct()
//     {
//         parent::__construct();
//         $this->load->helper(['url', 'form', 'security']);
//         $this->load->library(['session', 'form_validation']);
//         $this->load->database();
//     }

//     /**
//      * Show Apply Auditions page (User Side)
//      */
//     public function index()
//     {
//         $user_id = $this->session->userdata('user_id');
        
//         if (!$user_id) {
//             redirect('login');
//         }
        
//         $user = $this->db->where('id', $user_id)->get('users')->row();
        
//         // Query applications by user_id (preferred) OR email as fallback
//         $applications = $this->db->where('user_id', $user_id)
//                                 ->order_by('created_at', 'desc')
//                                 ->get('music_audition_applications')
//                                 ->result();
        
//         // If no results with user_id, try email
//         if (empty($applications)) {
//             $applications = $this->db->where('email', $user->email)
//                                     ->order_by('created_at', 'desc')
//                                     ->get('music_audition_applications')
//                                     ->result();
//         }
        
//         $data = [
//             'title' => 'Apply Auditions',
//             'user' => $user,
//             'applications' => $applications
//         ];

//         $this->load->view('users/music_audition/index', $data);
//     }

//     /**
//      * Show application form
//      */
//     public function create()
//     {
//         $user_id = $this->session->userdata('user_id');
//         $user = $this->db->where('id', $user_id)->get('users')->row();

//         $data = [
//             'title' => 'Apply for Audition',
//             'user' => $user
//         ];

//         $this->load->view('users/music_audition/create', $data);
//     }

//     /**
//      * Store application (POST - AJAX/Form)
//      */
//     public function store()
//     {
//         $this->load->library('form_validation');
        
//         // Validation rules
//         $this->form_validation->set_rules('full_name', 'Full Name', 'required|trim|max_length[100]');
//         $this->form_validation->set_rules('father_name', 'Father Name', 'required|trim|max_length[100]');
//         $this->form_validation->set_rules('date_of_birth', 'Date of Birth', 'required');
//         $this->form_validation->set_rules('age_years', 'Age Years', 'required|integer');
//         $this->form_validation->set_rules('email', 'Email', 'required|valid_email|max_length[150]');
//         $this->form_validation->set_rules('mobile_number', 'Mobile Number', 'required|max_length[15]');
//         $this->form_validation->set_rules('audition_place', 'Audition Place', 'required|max_length[50]');
//         $this->form_validation->set_rules('singing_experience', 'Singing Experience', 'required');
//         $this->form_validation->set_rules('mother_tongue', 'Mother Tongue', 'required|max_length[50]');
//         $this->form_validation->set_rules('permanent_address', 'Permanent Address', 'required');
//         $this->form_validation->set_rules('terms_accepted', 'Terms & Conditions', 'required');

//         if ($this->form_validation->run() == FALSE) {
//             if ($this->input->is_ajax_request()) {
//                 $errors = [];
//                 foreach ($this->form_validation->error_array() as $key => $value) {
//                     $errors[] = $value;
//                 }
//                 $this->output
//                     ->set_content_type('application/json')
//                     ->set_output(json_encode([
//                         'status' => false,
//                         'message' => implode('<br>', $errors)
//                     ]));
//                 return;
//             }
//             $this->session->set_flashdata('errors', validation_errors());
//             redirect('Music_audition/create');
//         }

//         $user_id = $this->session->userdata('user_id');
//         $user = $this->db->where('id', $user_id)->get('users')->row();

//         // Check if table has user_id column
//         $table_fields = $this->db->list_fields('music_audition_applications');
//         $has_user_id = in_array('user_id', $table_fields);

//         // Prepare application data
//         $application_data = [
//             'application_id' => 'MUSIC-' . date('YmdHis') . rand(100, 999),
//             'status' => 'SUBMITTED',
            
//             'full_name' => $this->input->post('full_name', TRUE),
//             'father_name' => $this->input->post('father_name', TRUE),
//             'mother_name' => $this->input->post('mother_name', TRUE) ?? 'N/A',
//             'date_of_birth' => $this->input->post('date_of_birth', TRUE),
            
//             'age_years' => $this->input->post('age_years', TRUE),
//             'age_months' => $this->input->post('age_months', TRUE) ?? 0,
//             'age_days' => $this->input->post('age_days', TRUE) ?? 0,
            
//             'email' => $this->input->post('email', TRUE),
//             'mobile_number' => $this->input->post('mobile_number', TRUE),
//             'whatsapp_number' => $this->input->post('whatsapp_number', TRUE),
            
//             'audition_place' => $this->input->post('audition_place', TRUE),
//             'singing_experience' => $this->input->post('singing_experience', TRUE),
//             'awards' => $this->input->post('awards', TRUE),
            
//             'mother_tongue' => $this->input->post('mother_tongue', TRUE),
//             'other_languages' => $this->input->post('other_languages', TRUE),
            
//             'permanent_address' => $this->input->post('permanent_address', TRUE),
//             'correspondence_address' => $this->input->post('correspondence_address', TRUE) ?? $this->input->post('permanent_address', TRUE),
//             'same_address' => $this->input->post('same_address', TRUE) ?? 1,
            
//             'terms_accepted' => 1,
//             'registration_fee' => 99.00,
//             'payment_status' => 'UNPAID',
//             'created_at' => date('Y-m-d H:i:s'),
//             'updated_at' => date('Y-m-d H:i:s')
//         ];

//         // Add user_id if column exists
//         if ($has_user_id) {
//             $application_data['user_id'] = $user_id;
//         }

//         // Insert application
//         if ($this->db->insert('music_audition_applications', $application_data)) {
//             $application_id = $this->db->insert_id();
            
//             if ($this->input->is_ajax_request()) {
//                 $this->output
//                     ->set_content_type('application/json')
//                     ->set_output(json_encode([
//                         'status' => true,
//                         'message' => 'Application submitted successfully',
//                         'application_id' => $application_data['application_id']
//                     ]));
//                 return;
//             }
            
//             $this->session->set_flashdata('success', 'Application submitted successfully! Your Application ID: ' . $application_data['application_id']);
//             redirect('Music_audition');
//         } else {
//             if ($this->input->is_ajax_request()) {
//                 $this->output
//                     ->set_content_type('application/json')
//                     ->set_output(json_encode([
//                         'status' => false,
//                         'message' => 'Failed to submit application. Please try again.'
//                     ]));
//                 return;
//             }
            
//             $this->session->set_flashdata('error', 'Failed to submit application. Please try again.');
//             redirect('Music_audition/create');
//         }
//     }

//     /**
//      * Show single application (User Side)
//      */
//     public function show($id)
//     {
//         $user_id = $this->session->userdata('user_id');
//         $user = $this->db->where('id', $user_id)->get('users')->row();
        
//         // Get application by ID and user's email
//         $application = $this->db->where('id', $id)
//                                ->where('email', $user->email)
//                                ->get('music_audition_applications')
//                                ->row();

//         if (!$application) {
//             show_404();
//         }

//         $data = [
//             'title' => 'Application Details',
//             'user' => $user,
//             'application' => $application
//         ];

//         $this->load->view('users/music_audition/show', $data);
//     }

//     /**
//      * Update existing application (User Side)
//      */
//     public function update($id)
//     {
//         $user_id = $this->session->userdata('user_id');
//         if (!$user_id) {
//             redirect('login');
//         }

//         $user = $this->db->where('id', $user_id)->get('users')->row();
//         $application = $this->db->where('id', $id)
//                                ->where('email', $user->email)
//                                ->get('music_audition_applications')
//                                ->row();

//         if (!$application) {
//             show_404();
//         }

//         // Check if application can be edited (only if not approved/rejected)
//         if (in_array($application->status, ['APPROVED', 'REJECTED', 'CANCELLED'])) {
//             $this->session->set_flashdata('error', 'This application cannot be edited as it has been ' . $application->status);
//             redirect('Music_audition');
//         }

//         $data = [
//             'title' => 'Edit Application',
//             'user' => $user,
//             'application' => $application
//         ];

//         $this->load->view('users/music_audition/edit', $data);
//     }

//     /**
//      * Process update (POST)
//      */
//     public function process_update($id)
//     {
//         $user_id = $this->session->userdata('user_id');
//         if (!$user_id) {
//             redirect('login');
//         }

//         $user = $this->db->where('id', $user_id)->get('users')->row();
//         $application = $this->db->where('id', $id)
//                                ->where('email', $user->email)
//                                ->get('music_audition_applications')
//                                ->row();

//         if (!$application) {
//             show_404();
//         }

//         $this->load->library('form_validation');
        
//         // Validation rules
//         $this->form_validation->set_rules('full_name', 'Full Name', 'required|trim|max_length[100]');
//         $this->form_validation->set_rules('father_name', 'Father Name', 'required|trim|max_length[100]');
//         $this->form_validation->set_rules('date_of_birth', 'Date of Birth', 'required');
//         $this->form_validation->set_rules('age_years', 'Age Years', 'required|integer');
//         $this->form_validation->set_rules('email', 'Email', 'required|valid_email|max_length[150]');
//         $this->form_validation->set_rules('mobile_number', 'Mobile Number', 'required|max_length[15]');
//         $this->form_validation->set_rules('audition_place', 'Audition Place', 'required|max_length[50]');
//         $this->form_validation->set_rules('singing_experience', 'Singing Experience', 'required');
//         $this->form_validation->set_rules('mother_tongue', 'Mother Tongue', 'required|max_length[50]');
//         $this->form_validation->set_rules('permanent_address', 'Permanent Address', 'required');

//         if ($this->form_validation->run() == FALSE) {
//             $this->session->set_flashdata('errors', validation_errors());
//             redirect('Music_audition/update/' . $id);
//         }

//         // Check if table has user_id column
//         $table_fields = $this->db->list_fields('music_audition_applications');
//         $has_user_id = in_array('user_id', $table_fields);

//         // Prepare update data
//         $update_data = [
//             'full_name' => $this->input->post('full_name', TRUE),
//             'father_name' => $this->input->post('father_name', TRUE),
//             'mother_name' => $this->input->post('mother_name', TRUE) ?? 'N/A',
//             'date_of_birth' => $this->input->post('date_of_birth', TRUE),
            
//             'age_years' => $this->input->post('age_years', TRUE),
//             'age_months' => $this->input->post('age_months', TRUE) ?? 0,
//             'age_days' => $this->input->post('age_days', TRUE) ?? 0,
            
//             'email' => $this->input->post('email', TRUE),
//             'mobile_number' => $this->input->post('mobile_number', TRUE),
//             'whatsapp_number' => $this->input->post('whatsapp_number', TRUE),
            
//             'audition_place' => $this->input->post('audition_place', TRUE),
//             'singing_experience' => $this->input->post('singing_experience', TRUE),
//             'awards' => $this->input->post('awards', TRUE),
            
//             'mother_tongue' => $this->input->post('mother_tongue', TRUE),
//             'other_languages' => $this->input->post('other_languages', TRUE),
            
//             'permanent_address' => $this->input->post('permanent_address', TRUE),
//             'correspondence_address' => $this->input->post('correspondence_address', TRUE) ?? $this->input->post('permanent_address', TRUE),
//             'same_address' => $this->input->post('same_address', TRUE) ?? 1,
            
//             'updated_at' => date('Y-m-d H:i:s')
//         ];

//         // Add user_id if column exists
//         if ($has_user_id) {
//             $update_data['user_id'] = $user_id;
//         }

//         // Update application
//         $this->db->where('id', $id);
//         if ($this->db->update('music_audition_applications', $update_data)) {
//             $this->session->set_flashdata('success', 'Application updated successfully!');
//             redirect('Music_audition/show/' . $id);
//         } else {
//             $this->session->set_flashdata('error', 'Failed to update application. Please try again.');
//             redirect('Music_audition/update/' . $id);
//         }
//     }

//     /**
//      * API Endpoint for external submissions (Postman/Flutter)
//      */
//     public function api_store()
//     {
//         // Set JSON response header FIRST
//         header('Content-Type: application/json');
        
//         // Only accept POST requests
//         if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
//             echo json_encode([
//                 'status' => false,
//                 'message' => 'Method not allowed'
//             ]);
//             exit;
//         }

//         // Get JSON input
//         $json = file_get_contents('php://input');
//         $data = json_decode($json, true);

//         // Check if JSON is valid
//         if (json_last_error() !== JSON_ERROR_NONE) {
//             echo json_encode([
//                 'status' => false,
//                 'message' => 'Invalid JSON format'
//             ]);
//             exit;
//         }

//         // Validate required fields
//         $required_fields = [
//             'full_name', 'father_name', 'date_of_birth', 'age_years',
//             'email', 'mobile_number', 'audition_place', 'singing_experience',
//             'mother_tongue', 'permanent_address', 'terms_accepted'
//         ];

//         foreach ($required_fields as $field) {
//             if (!isset($data[$field]) || empty($data[$field])) {
//                 echo json_encode([
//                     'status' => false,
//                     'message' => "Field '$field' is required"
//                 ]);
//                 exit;
//             }
//         }

//         // Additional validation
//         if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
//             echo json_encode([
//                 'status' => false,
//                 'message' => 'Invalid email format'
//             ]);
//             exit;
//         }

//         if (!preg_match('/^[0-9]{10}$/', $data['mobile_number'])) {
//             echo json_encode([
//                 'status' => false,
//                 'message' => 'Mobile number must be 10 digits'
//             ]);
//             exit;
//         }

//         // Check if user_id is provided and validate it
//         if (isset($data['user_id'])) {
//             $user_id = intval($data['user_id']);
            
//             // Validate user_id exists in users table
//             $user = $this->db->where('id', $user_id)->get('users')->row();
//             if (!$user) {
//                 echo json_encode([
//                     'status' => false,
//                     'message' => 'Invalid user_id. User does not exist'
//                 ]);
//                 exit;
//             }
            
//             // Check if email matches user's email if user_id is provided
//             if (isset($user->email) && strtolower($user->email) !== strtolower($data['email'])) {
//                 echo json_encode([
//                     'status' => false,
//                     'message' => 'Email does not match with the provided user_id'
//                 ]);
//                 exit;
//             }
//         } else {
//             $user_id = 0; // Default for external applications
//         }

//         // Check if table has user_id column
//         $table_fields = $this->db->list_fields('music_audition_applications');
//         $has_user_id = in_array('user_id', $table_fields);

//         // Prepare application data
//         $application_data = [
//             'application_id' => 'MUSIC-' . date('YmdHis') . rand(100, 999),
//             'status' => 'SUBMITTED',
            
//             'full_name' => htmlspecialchars($data['full_name']),
//             'father_name' => htmlspecialchars($data['father_name']),
//             'mother_name' => isset($data['mother_name']) ? htmlspecialchars($data['mother_name']) : 'N/A',
//             'date_of_birth' => $data['date_of_birth'],
            
//             'age_years' => intval($data['age_years']),
//             'age_months' => isset($data['age_months']) ? intval($data['age_months']) : 0,
//             'age_days' => isset($data['age_days']) ? intval($data['age_days']) : 0,
            
//             'email' => htmlspecialchars($data['email']),
//             'mobile_number' => $data['mobile_number'],
//             'whatsapp_number' => isset($data['whatsapp_number']) ? $data['whatsapp_number'] : '',
            
//             'audition_place' => htmlspecialchars($data['audition_place']),
//             'singing_experience' => htmlspecialchars($data['singing_experience']),
//             'awards' => isset($data['awards']) ? htmlspecialchars($data['awards']) : '',
            
//             'mother_tongue' => htmlspecialchars($data['mother_tongue']),
//             'other_languages' => isset($data['other_languages']) ? htmlspecialchars($data['other_languages']) : '',
            
//             'permanent_address' => htmlspecialchars($data['permanent_address']),
//             'correspondence_address' => isset($data['correspondence_address']) ? htmlspecialchars($data['correspondence_address']) : htmlspecialchars($data['permanent_address']),
//             'same_address' => isset($data['same_address']) ? intval($data['same_address']) : 1,
            
//             'terms_accepted' => 1,
//             'registration_fee' => 99.00,
//             'payment_status' => 'UNPAID',
//             'created_at' => date('Y-m-d H:i:s'),
//             'updated_at' => date('Y-m-d H:i:s')
//         ];

//         // Add user_id if column exists
//         if ($has_user_id) {
//             $application_data['user_id'] = $user_id;
//         }

//         // Insert application
//         if ($this->db->insert('music_audition_applications', $application_data)) {
//             echo json_encode([
//                 'status' => true,
//                 'message' => 'Application submitted successfully',
//                 'application_id' => $application_data['application_id'],
//                 'user_id' => $user_id,
//                 'data' => $application_data
//             ], JSON_PRETTY_PRINT);
//         } else {
//             echo json_encode([
//                 'status' => false,
//                 'message' => 'Failed to submit application to database'
//             ]);
//         }
//         exit;
//     }

//     /**
//      * API Update existing application (External API)
//      */
    // public function api_update($application_id = null)
    // {
    //     // Set JSON response header FIRST
    //     header('Content-Type: application/json');
        
    //     // Only accept POST requests
    //     if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    //         echo json_encode([
    //             'status' => false,
    //             'message' => 'Method not allowed. Only POST is accepted.'
    //         ]);
    //         exit;
    //     }

    //     // Check if application_id is provided
    //     if (empty($application_id)) {
    //         echo json_encode([
    //             'status' => false,
    //             'message' => 'Application ID is required in URL'
    //         ]);
    //         exit;
    //     }

    //     // Get JSON input
    //     $json = file_get_contents('php://input');
    //     $data = json_decode($json, true);

    //     // Check if JSON is valid
    //     if (json_last_error() !== JSON_ERROR_NONE) {
    //         echo json_encode([
    //             'status' => false,
    //             'message' => 'Invalid JSON format'
    //         ]);
    //         exit;
    //     }

    //     // Check if application exists
    //     $application = $this->db->where('application_id', $application_id)
    //                            ->get('music_audition_applications')
    //                            ->row();

    //     if (!$application) {
    //         echo json_encode([
    //             'status' => false,
    //             'message' => 'Application not found'
    //         ]);
    //         exit;
    //     }

    //     // Check if application can be edited (only if not approved/rejected)
    //     if (in_array($application->status, ['APPROVED', 'REJECTED', 'CANCELLED'])) {
    //         echo json_encode([
    //             'status' => false,
    //             'message' => 'This application cannot be edited as it has been ' . $application->status
    //         ]);
    //         exit;
    //     }

    //     // Validate user authorization
    //     $user_id = isset($data['user_id']) ? intval($data['user_id']) : 0;
    //     if ($user_id > 0 && isset($application->user_id) && $application->user_id != $user_id) {
    //         echo json_encode([
    //             'status' => false,
    //             'message' => 'You are not authorized to update this application'
    //         ]);
    //         exit;
    //     }

    //     // Basic validation for provided fields
    //     if (isset($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    //         echo json_encode([
    //             'status' => false,
    //             'message' => 'Invalid email format'
    //         ]);
    //         exit;
    //     }

    //     if (isset($data['mobile_number']) && !preg_match('/^[0-9]{10}$/', $data['mobile_number'])) {
    //         echo json_encode([
    //             'status' => false,
    //             'message' => 'Mobile number must be 10 digits'
    //         ]);
    //         exit;
    //     }

    //     // Prepare update data
    //     $update_data = [
    //         'updated_at' => date('Y-m-d H:i:s')
    //     ];

    //     // Update only provided fields
    //     $updatable_fields = [
    //         'full_name', 'father_name', 'mother_name', 'date_of_birth',
    //         'age_years', 'age_months', 'age_days', 'email', 'mobile_number',
    //         'whatsapp_number', 'audition_place', 'singing_experience', 'awards',
    //         'mother_tongue', 'other_languages', 'permanent_address',
    //         'correspondence_address', 'same_address'
    //     ];

    //     foreach ($updatable_fields as $field) {
    //         if (isset($data[$field]) && !empty($data[$field])) {
    //             if (in_array($field, ['full_name', 'father_name', 'mother_name', 'audition_place', 
    //                                   'singing_experience', 'awards', 'mother_tongue', 'other_languages',
    //                                   'permanent_address', 'correspondence_address'])) {
    //                 $update_data[$field] = htmlspecialchars($data[$field]);
    //             } elseif (in_array($field, ['age_years', 'age_months', 'age_days', 'same_address'])) {
    //                 $update_data[$field] = intval($data[$field]);
    //             } else {
    //                 $update_data[$field] = $data[$field];
    //             }
    //         }
    //     }

    //     // If same_address is provided and true, update correspondence_address
    //     if (isset($data['same_address']) && $data['same_address'] == 1 && isset($data['permanent_address'])) {
    //         $update_data['correspondence_address'] = htmlspecialchars($data['permanent_address']);
    //     }

    //     // If correspondence_address is not provided but same_address is false, keep original
    //     if (isset($data['same_address']) && $data['same_address'] == 0 && !isset($data['correspondence_address'])) {
    //         unset($update_data['correspondence_address']);
    //     }

    //     // Update application
    //     $this->db->where('application_id', $application_id);
    //     if ($this->db->update('music_audition_applications', $update_data)) {
    //         // Get updated application
    //         $updated_application = $this->db->where('application_id', $application_id)
    //                                        ->get('music_audition_applications')
    //                                        ->row();
            
    //         echo json_encode([
    //             'status' => true,
    //             'message' => 'Application updated successfully',
    //             'application_id' => $application_id,
    //             'updated_fields' => array_keys($update_data),
    //             'data' => $updated_application
    //         ], JSON_PRETTY_PRINT);
    //     } else {
    //         echo json_encode([
    //             'status' => false,
    //             'message' => 'Failed to update application'
    //         ]);
    //     }
    //     exit;
    // }

    // /**
    //  * API Update application by ID (Alternative method)
    //  */
    // public function api_update_by_id($id = null)
    // {
    //     // Set JSON response header FIRST
    //     header('Content-Type: application/json');
        
    //     // Only accept POST requests
    //     if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    //         echo json_encode([
    //             'status' => false,
    //             'message' => 'Method not allowed. Only POST is accepted.'
    //         ]);
    //         exit;
    //     }

    //     // Check if ID is provided
    //     if (empty($id)) {
    //         echo json_encode([
    //             'status' => false,
    //             'message' => 'Application ID is required in URL'
    //         ]);
    //         exit;
    //     }

    //     // Get JSON input
    //     $json = file_get_contents('php://input');
    //     $data = json_decode($json, true);

    //     // Check if JSON is valid
    //     if (json_last_error() !== JSON_ERROR_NONE) {
    //         echo json_encode([
    //             'status' => false,
    //             'message' => 'Invalid JSON format'
    //         ]);
    //         exit;
    //     }

    //     // Check if application exists
    //     $application = $this->db->where('id', $id)
    //                            ->get('music_audition_applications')
    //                            ->row();

    //     if (!$application) {
    //         echo json_encode([
    //             'status' => false,
    //             'message' => 'Application not found'
    //         ]);
    //         exit;
    //     }

    //     // Validate user authorization
    //     $user_id = isset($data['user_id']) ? intval($data['user_id']) : 0;
    //     if ($user_id > 0 && isset($application->user_id) && $application->user_id != $user_id) {
    //         echo json_encode([
    //             'status' => false,
    //             'message' => 'You are not authorized to update this application'
    //         ]);
    //         exit;
    //     }

    //     // Prepare update data
    //     $update_data = [
    //         'updated_at' => date('Y-m-d H:i:s')
    //     ];

    //     // Update fields
    //     $fields = [
    //         'full_name', 'father_name', 'mother_name', 'date_of_birth',
    //         'age_years', 'age_months', 'age_days', 'email', 'mobile_number',
    //         'whatsapp_number', 'audition_place', 'singing_experience', 'awards',
    //         'mother_tongue', 'other_languages', 'permanent_address',
    //         'correspondence_address', 'same_address', 'status', 'payment_status'
    //     ];

    //     foreach ($fields as $field) {
    //         if (isset($data[$field]) && $data[$field] !== '') {
    //             if (in_array($field, ['full_name', 'father_name', 'mother_name', 'audition_place', 
    //                                   'singing_experience', 'awards', 'mother_tongue', 'other_languages',
    //                                   'permanent_address', 'correspondence_address'])) {
    //                 $update_data[$field] = htmlspecialchars($data[$field]);
    //             } elseif (in_array($field, ['age_years', 'age_months', 'age_days', 'same_address'])) {
    //                 $update_data[$field] = intval($data[$field]);
    //             } else {
    //                 $update_data[$field] = $data[$field];
    //             }
    //         }
    //     }

    //     // Update application
    //     $this->db->where('id', $id);
    //     if ($this->db->update('music_audition_applications', $update_data)) {
    //         // Get updated application
    //         $updated_application = $this->db->where('id', $id)
    //                                        ->get('music_audition_applications')
    //                                        ->row();
            
    //         echo json_encode([
    //             'status' => true,
    //             'message' => 'Application updated successfully',
    //             'id' => $id,
    //             'application_id' => $updated_application->application_id,
    //             'updated_fields' => array_keys($update_data),
    //             'data' => $updated_application
    //         ], JSON_PRETTY_PRINT);
    //     } else {
    //         echo json_encode([
    //             'status' => false,
    //             'message' => 'Failed to update application'
    //         ]);
    //     }
    //     exit;
    // }

//     /**
//      * Get application status (API)
//      */
//     public function api_status($application_id = null)
//     {
//         // Set JSON header FIRST
//         header('Content-Type: application/json');
        
//         // Check if application_id is provided
//         if (empty($application_id)) {
//             echo json_encode([
//                 'status' => false,
//                 'message' => 'Application ID is required'
//             ]);
//             exit;
//         }

//         $application = $this->db->where('application_id', $application_id)
//                                ->get('music_audition_applications')
//                                ->row();

//         if (!$application) {
//             echo json_encode([
//                 'status' => false,
//                 'message' => 'Application not found'
//             ]);
//             exit;
//         }

//         $response = [
//             'status' => true,
//             'data' => [
//                 'application_id' => $application->application_id,
//                 'full_name' => $application->full_name,
//                 'email' => $application->email,
//                 'mobile_number' => $application->mobile_number,
//                 'audition_place' => $application->audition_place,
//                 'status' => $application->status,
//                 'payment_status' => $application->payment_status,
//                 'registration_fee' => $application->registration_fee,
//                 'created_at' => $application->created_at,
//                 'updated_at' => $application->updated_at
//             ]
//         ];

//         // Add user_id if exists in response
//         if (property_exists($application, 'user_id')) {
//             $response['data']['user_id'] = $application->user_id;
//         }

//         echo json_encode($response, JSON_PRETTY_PRINT);
//         exit;
//     }

//     /**
//      * Get all applications for a specific user (API)
//      */
    // public function api_user_applications($user_id = null)
    // {
    //     // Set JSON header FIRST
    //     header('Content-Type: application/json');
        
    //     // Check if user_id is provided
    //     if (empty($user_id)) {
    //         echo json_encode([
    //             'status' => false,
    //             'message' => 'User ID is required'
    //         ]);
    //         exit;
    //     }

    //     // Validate user exists
    //     $user = $this->db->where('id', $user_id)->get('users')->row();
    //     if (!$user) {
    //         echo json_encode([
    //             'status' => false,
    //             'message' => 'User not found'
    //         ]);
    //         exit;
    //     }

    //     // Get applications for this user
    //     $applications = $this->db->where('user_id', $user_id)
    //                             ->order_by('created_at', 'desc')
    //                             ->get('music_audition_applications')
    //                             ->result_array();

    //     $response = [
    //         'status' => true,
    //         'user_id' => $user_id,
    //         'total_applications' => count($applications),
    //         'applications' => $applications
    //     ];

    //     echo json_encode($response, JSON_PRETTY_PRINT);
    //     exit;
    // }

//     /**
//      * Update application status (API - Admin function)
//      */
//     public function api_update_status()
//     {
//         // Set JSON header FIRST
//         header('Content-Type: application/json');
        
//         // Only accept POST requests
//         if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
//             echo json_encode([
//                 'status' => false,
//                 'message' => 'Method not allowed'
//             ]);
//             exit;
//         }

//         // Get JSON input
//         $json = file_get_contents('php://input');
//         $data = json_decode($json, true);

//         // Check if JSON is valid
//         if (json_last_error() !== JSON_ERROR_NONE) {
//             echo json_encode([
//                 'status' => false,
//                 'message' => 'Invalid JSON format'
//             ]);
//             exit;
//         }

//         // Validate required fields
//         $required_fields = ['application_id', 'status'];
//         foreach ($required_fields as $field) {
//             if (!isset($data[$field]) || empty($data[$field])) {
//                 echo json_encode([
//                     'status' => false,
//                     'message' => "Field '$field' is required"
//                 ]);
//                 exit;
//             }
//         }

//         // Validate status value
//         $allowed_statuses = ['SUBMITTED', 'UNDER_REVIEW', 'APPROVED', 'REJECTED', 'CANCELLED'];
//         if (!in_array($data['status'], $allowed_statuses)) {
//             echo json_encode([
//                 'status' => false,
//                 'message' => 'Invalid status. Allowed values: ' . implode(', ', $allowed_statuses)
//             ]);
//             exit;
//         }

//         // Check if application exists
//         $application = $this->db->where('application_id', $data['application_id'])
//                                ->get('music_audition_applications')
//                                ->row();
//         if (!$application) {
//             echo json_encode([
//                 'status' => false,
//                 'message' => 'Application not found'
//             ]);
//             exit;
//         }

//         // Update application status
//         $update_data = [
//             'status' => $data['status'],
//             'updated_at' => date('Y-m-d H:i:s')
//         ];

//         if ($this->db->where('application_id', $data['application_id'])
//                     ->update('music_audition_applications', $update_data)) {
//             echo json_encode([
//                 'status' => true,
//                 'message' => 'Application status updated successfully',
//                 'application_id' => $data['application_id'],
//                 'new_status' => $data['status']
//             ], JSON_PRETTY_PRINT);
//         } else {
//             echo json_encode([
//                 'status' => false,
//                 'message' => 'Failed to update application status'
//             ]);
//         }
//         exit;
//     }

//     /**
//      * Update payment status (API)
//      */
//     public function api_update_payment()
//     {
//         // Set JSON header FIRST
//         header('Content-Type: application/json');
        
//         // Only accept POST requests
//         if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
//             echo json_encode([
//                 'status' => false,
//                 'message' => 'Method not allowed'
//             ]);
//             exit;
//         }

//         // Get JSON input
//         $json = file_get_contents('php://input');
//         $data = json_decode($json, true);

//         // Check if JSON is valid
//         if (json_last_error() !== JSON_ERROR_NONE) {
//             echo json_encode([
//                 'status' => false,
//                 'message' => 'Invalid JSON format'
//             ]);
//             exit;
//         }

//         // Validate required fields
//         $required_fields = ['application_id', 'payment_status', 'payment_reference'];
//         foreach ($required_fields as $field) {
//             if (!isset($data[$field]) || empty($data[$field])) {
//                 echo json_encode([
//                     'status' => false,
//                     'message' => "Field '$field' is required"
//                 ]);
//                 exit;
//             }
//         }

//         // Validate payment status
//         $allowed_payment_statuses = ['UNPAID', 'PAID', 'FAILED', 'REFUNDED'];
//         if (!in_array($data['payment_status'], $allowed_payment_statuses)) {
//             echo json_encode([
//                 'status' => false,
//                 'message' => 'Invalid payment status. Allowed values: ' . implode(', ', $allowed_payment_statuses)
//             ]);
//             exit;
//         }

//         // Check if application exists
//         $application = $this->db->where('application_id', $data['application_id'])
//                                ->get('music_audition_applications')
//                                ->row();
//         if (!$application) {
//             echo json_encode([
//                 'status' => false,
//                 'message' => 'Application not found'
//             ]);
//             exit;
//         }

//         // Update payment status
//         $update_data = [
//             'payment_status' => $data['payment_status'],
//             'payment_reference' => htmlspecialchars($data['payment_reference']),
//             'updated_at' => date('Y-m-d H:i:s')
//         ];

//         if ($this->db->where('application_id', $data['application_id'])
//                     ->update('music_audition_applications', $update_data)) {
//             echo json_encode([
//                 'status' => true,
//                 'message' => 'Payment status updated successfully',
//                 'application_id' => $data['application_id'],
//                 'payment_status' => $data['payment_status'],
//                 'payment_reference' => $data['payment_reference']
//             ], JSON_PRETTY_PRINT);
//         } else {
//             echo json_encode([
//                 'status' => false,
//                 'message' => 'Failed to update payment status'
//             ]);
//         }
//         exit;
//     }

//     /**
//      * Get all applications (API - Admin function)
//      */
    // public function api_all_applications()
    // {
    //     // Set JSON header FIRST
    //     header('Content-Type: application/json');
        
    //     // Optional filters
    //     $status = $this->input->get('status');
    //     $payment_status = $this->input->get('payment_status');
    //     $audition_place = $this->input->get('audition_place');
    //     $date_from = $this->input->get('date_from');
    //     $date_to = $this->input->get('date_to');
        
    //     $this->db->select('*')->from('music_audition_applications');
        
    //     // Apply filters
    //     if ($status) {
    //         $this->db->where('status', $status);
    //     }
    //     if ($payment_status) {
    //         $this->db->where('payment_status', $payment_status);
    //     }
    //     if ($audition_place) {
    //         $this->db->where('audition_place', $audition_place);
    //     }
    //     if ($date_from) {
    //         $this->db->where('DATE(created_at) >=', $date_from);
    //     }
    //     if ($date_to) {
    //         $this->db->where('DATE(created_at) <=', $date_to);
    //     }
        
    //     $applications = $this->db->order_by('created_at', 'desc')
    //                             ->get()
    //                             ->result_array();
        
    //     $response = [
    //         'status' => true,
    //         'total_applications' => count($applications),
    //         'filters' => [
    //             'status' => $status,
    //             'payment_status' => $payment_status,
    //             'audition_place' => $audition_place,
    //             'date_from' => $date_from,
    //             'date_to' => $date_to
    //         ],
    //         'applications' => $applications
    //     ];
        
    //     echo json_encode($response, JSON_PRETTY_PRINT);
    //     exit;
    // }

//     /**
//      * Health check endpoint
//      */
//     public function api_health()
//     {
//         header('Content-Type: application/json');
        
//         // Check database connection
//         $db_connected = $this->db->conn_id ? true : false;
        
//         // Check table exists
//         $table_exists = $this->db->table_exists('music_audition_applications');
        
//         // Get application count
//         $application_count = $this->db->count_all('music_audition_applications');
        
//         echo json_encode([
//             'status' => true,
//             'message' => 'Music Audition API is running',
//             'timestamp' => date('Y-m-d H:i:s'),
//             'database' => [
//                 'connected' => $db_connected,
//                 'table_exists' => $table_exists,
//                 'total_applications' => $application_count
//             ],
//             'endpoints' => [
//                 'POST /api_store' => 'Submit new application',
//                 'POST /api_update/{application_id}' => 'Update application by application_id',
//                 'POST /api_update_by_id/{id}' => 'Update application by database ID',
//                 'GET /api_status/{application_id}' => 'Get application status',
//                 'GET /api_user_applications/{user_id}' => 'Get user applications',
//                 'POST /api_update_status' => 'Update application status',
//                 'POST /api_update_payment' => 'Update payment status',
//                 'GET /api_all_applications' => 'Get all applications (with filters)',
//                 'GET /api_health' => 'Health check'
//             ]
//         ], JSON_PRETTY_PRINT);
//         exit;
//     }

//     /**
//      * Debug method
//      */
//     public function debug()
//     {
//         echo "<h1>Music Audition Controller Debug</h1>";
//         echo "<p>Controller: Music_audition</p>";
        
//         // Check table structure
//         echo "<h3>Table Fields:</h3>";
//         $fields = $this->db->list_fields('music_audition_applications');
//         echo "<pre>";
//         print_r($fields);
//         echo "</pre>";
        
//         echo "<h3>Has user_id column: " . (in_array('user_id', $fields) ? 'YES' : 'NO') . "</h3>";
        
//         echo '<a href="' . base_url('user/Apply') . '">Go to Apply Auditions</a>';
//     }
// }
 

class Music_audition extends CI_Controller {


    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'form', 'security']);
        $this->load->library(['session', 'form_validation']);
        $this->load->database();
    }

    /**
     * Show Apply Auditions page (User Side)
     */
    public function index()
    {
        $user_id = $this->session->userdata('user_id');
        
        if (!$user_id) {
            redirect('login');
        }
        
        $user = $this->db->where('id', $user_id)->get('users')->row();
        
        // Query applications by user_id (preferred) OR email as fallback
        $applications = $this->db->where('user_id', $user_id)
                                ->order_by('created_at', 'desc')
                                ->get('music_audition_applications')
                                ->result();
        
        // If no results with user_id, try email
        if (empty($applications)) {
            $applications = $this->db->where('email', $user->email)
                                    ->order_by('created_at', 'desc')
                                    ->get('music_audition_applications')
                                    ->result();
        }
        
        $data = [
            'title' => 'Apply Auditions',
            'user' => $user,
            'applications' => $applications
        ];

        $this->load->view('users/music_audition/index', $data);
    }

    /**
     * Show application form
     */
    public function create()
    {
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            redirect('login');
        }
        
        $user = $this->db->where('id', $user_id)->get('users')->row();

        // Check if user already has an application
        $existing_application = $this->db->where('user_id', $user_id)
                                        ->get('music_audition_applications')
                                        ->row();
        
        if ($existing_application) {
            $this->session->set_flashdata('error', 'You have already submitted an application');
            redirect('user/music-audition/create');
        }

        $data = [
            'title' => 'Apply for Audition',
            'user' => $user
        ];

        $this->load->view('users/music_audition/create', $data);
    }

    /**
     * Store application (POST - AJAX/Form)
     */
    public function store()
    {
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            if ($this->input->is_ajax_request()) {
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode([
                        'status' => false,
                        'message' => 'User not authenticated'
                    ]));
                return;
            }
            redirect('login');
        }

        $user = $this->db->where('id', $user_id)->get('users')->row();

        // Check if user already has an application
        $existing_application = $this->db->where('user_id', $user_id)
                                        ->get('music_audition_applications')
                                        ->row();
        
        if ($existing_application) {
            if ($this->input->is_ajax_request()) {
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode([
                        'status' => false,
                        'message' => 'You have already submitted an application'
                    ]));
                return;
            }
            $this->session->set_flashdata('error', 'You have already submitted an application');
            redirect('user/Apply');
        }

        $this->load->library('form_validation');
        
        // Validation rules for web form
        $this->form_validation->set_rules('full_name', 'Full Name', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|max_length[150]');
        $this->form_validation->set_rules('mobile_number', 'Mobile Number', 'required|max_length[15]');
        $this->form_validation->set_rules('audition_place', 'Audition Place', 'required|max_length[50]');
        $this->form_validation->set_rules('singing_experience', 'Singing Experience', 'required');
        $this->form_validation->set_rules('permanent_address', 'Permanent Address', 'required');
        $this->form_validation->set_rules('terms_accepted', 'Terms & Conditions', 'required');

        if ($this->form_validation->run() == FALSE) {
            if ($this->input->is_ajax_request()) {
                $errors = [];
                foreach ($this->form_validation->error_array() as $key => $value) {
                    $errors[] = $value;
                }
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode([
                        'status' => false,
                        'message' => implode('<br>', $errors)
                    ]));
                return;
            }
            $this->session->set_flashdata('errors', validation_errors());
            redirect('user/music-audition/create');
        }

        // Prepare application data for web form
        $application_data = [
            'application_id' => 'MUSIC-' . date('YmdHis') . rand(100, 999),
            'user_id' => $user_id,
            'full_name' => $this->input->post('full_name', TRUE),
            'email' => $this->input->post('email', TRUE),
            'mobile_number' => $this->input->post('mobile_number', TRUE),
            'audition_place' => $this->input->post('audition_place', TRUE),
            'singing_experience' => $this->input->post('singing_experience', TRUE),
            'permanent_address' => $this->input->post('permanent_address', TRUE),
            'terms_accepted' => 1,
            'status' => 'SUBMITTED',
            'payment_status' => 'UNPAID',
            
            // Social media fields (optional)
            'instagram_url' => $this->input->post('instagram_url', TRUE) ?? '',
            'linkedin_url' => $this->input->post('linkedin_url', TRUE) ?? '',
            'twitter_url' => $this->input->post('twitter_url', TRUE) ?? '',
            'snapchat_url' => $this->input->post('snapchat_url', TRUE) ?? '',
            'youtube_url' => $this->input->post('youtube_url', TRUE) ?? '',
            'facebook_url' => $this->input->post('facebook_url', TRUE) ?? '',
            'other_social_url' => $this->input->post('other_social_url', TRUE) ?? '',
            
            // Video link (optional)
            'video_link_1' => $this->input->post('video_link_1', TRUE) ?? '',
            
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        // Insert application
        if ($this->db->insert('music_audition_applications', $application_data)) {
            $insert_id = $this->db->insert_id();
            $formatted_id = 'APP' . str_pad($insert_id, 6, '0', STR_PAD_LEFT);
            
            // Update application_id with formatted ID
            $this->db->where('id', $insert_id)->update('music_audition_applications', [
                'application_id' => $formatted_id
            ]);
            
            if ($this->input->is_ajax_request()) {
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode([
                        'status' => true,
                        'message' => 'Application submitted successfully',
                        'application_id' => $formatted_id
                    ]));
                return;
            }
            
            $this->session->set_flashdata('success', 'Application submitted successfully! Your Application ID: ' . $formatted_id);
            redirect('user/Apply');
        } else {
            if ($this->input->is_ajax_request()) {
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode([
                        'status' => false,
                        'message' => 'Failed to submit application. Please try again.'
                    ]));
                return;
            }
            
            $this->session->set_flashdata('error', 'Failed to submit application. Please try again.');
            redirect('user/music-audition/create');
        }
    }

    /**
     * Show single application (User Side)
     */
    public function show($id)
    {
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            redirect('login');
        }
        
        $user = $this->db->where('id', $user_id)->get('users')->row();
        
        // Get application by ID and user_id
        $application = $this->db->where('id', $id)
                               ->where('user_id', $user_id)
                               ->get('music_audition_applications')
                               ->row();

        if (!$application) {
            show_404();
        }

        $data = [
            'title' => 'Application Details',
            'user' => $user,
            'application' => $application
        ];

        $this->load->view('users/music_audition/show', $data);
    }

    /**
     * API Endpoint for external submissions (Flutter App)
     */
/**
 * API Endpoint for external submissions (Flutter App)
 */
public function api_store()
{
    // Set JSON response header FIRST
    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    
    // Handle preflight requests
    if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    // Only accept POST requests
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode([
            'status' => false,
            'message' => 'Method not allowed. Only POST is accepted.'
        ]);
        exit;
    }

    // Get JSON input
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    // Check if JSON is valid
    if (json_last_error() !== JSON_ERROR_NONE) {
        echo json_encode([
            'status' => false,
            'message' => 'Invalid JSON format'
        ]);
        exit;
    }

    // Validate required fields
    $required_fields = [
        'user_id',
        'full_name',
        'email', 
        'mobile_number',
        'category',
        'audition_place',
        'singing_experience',
        'permanent_address',
        'terms_accepted'
    ];

    $missing_fields = [];
    foreach ($required_fields as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            $missing_fields[] = $field;
        }
    }
    
    if (!empty($missing_fields)) {
        echo json_encode([
            'status' => false,
            'message' => 'Missing required fields: ' . implode(', ', $missing_fields)
        ]);
        exit;
    }

    // Additional validation
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            'status' => false,
            'message' => 'Invalid email format'
        ]);
        exit;
    }

    if (!preg_match('/^[0-9]{10}$/', $data['mobile_number'])) {
        echo json_encode([
            'status' => false,
            'message' => 'Mobile number must be 10 digits'
        ]);
        exit;
    }

    // Validate category
    $allowed_categories = ['Singing', 'Acting', 'Dancing', 'Music','Other','Signing'];
    if (!in_array($data['category'], $allowed_categories)) {
        echo json_encode([
            'status' => false,
            'message' => 'Invalid category. Allowed values: ' . implode(', ', $allowed_categories)
        ]);
        exit;
    }

    // Validate user_id exists in users table
    $user = $this->db->where('id', $data['user_id'])->get('users')->row();
    if (!$user) {
        echo json_encode([
            'status' => false,
            'message' => 'Invalid user_id. User does not exist'
        ]);
        exit;
    }

    // ✅ REMOVED: Check if user already has an application
    // Users are now allowed to submit multiple applications
    
    // Check if terms are accepted
    if ($data['terms_accepted'] != 1) {
        echo json_encode([
            'status' => false,
            'message' => 'You must accept terms and conditions'
        ]);
        exit;
    }

    // Prepare application data
    $application_data = [
        'application_id' => 'MUSIC-' . date('YmdHis') . rand(100, 999),
        'user_id' => $data['user_id'],
        'full_name' => htmlspecialchars($data['full_name']),
        'email' => htmlspecialchars($data['email']),
        'mobile_number' => $data['mobile_number'],
        'category' => htmlspecialchars($data['category']),
        'audition_place' => htmlspecialchars($data['audition_place']),
        'singing_experience' => htmlspecialchars($data['singing_experience']),
        'permanent_address' => htmlspecialchars($data['permanent_address']),
        'terms_accepted' => 1,
        'status' => 'SUBMITTED',
        'payment_status' => 'UNPAID',
        
        // Optional social media fields
        'instagram_url' => isset($data['instagram_url']) ? htmlspecialchars($data['instagram_url']) : '',
        'linkedin_url' => isset($data['linkedin_url']) ? htmlspecialchars($data['linkedin_url']) : '',
        'twitter_url' => isset($data['twitter_url']) ? htmlspecialchars($data['twitter_url']) : '',
        'snapchat_url' => isset($data['snapchat_url']) ? htmlspecialchars($data['snapchat_url']) : '',
        'youtube_url' => isset($data['youtube_url']) ? htmlspecialchars($data['youtube_url']) : '',
        'facebook_url' => isset($data['facebook_url']) ? htmlspecialchars($data['facebook_url']) : '',
        'other_social_url' => isset($data['other_social_url']) ? htmlspecialchars($data['other_social_url']) : '',
        
        // Optional video link
        'video_link_1' => isset($data['video_link_1']) ? htmlspecialchars($data['video_link_1']) : '',
        
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ];

    // Insert application
    if ($this->db->insert('music_audition_applications', $application_data)) {
        $insert_id = $this->db->insert_id();
        $formatted_id = 'APP' . str_pad($insert_id, 6, '0', STR_PAD_LEFT);
        
        // Update application_id with formatted ID
        $this->db->where('id', $insert_id)->update('music_audition_applications', [
            'application_id' => $formatted_id
        ]);
        
        echo json_encode([
            'status' => true,
            'message' => 'Application submitted successfully',
            'application_id' => $formatted_id,
            'user_id' => $data['user_id'],
            'category' => $data['category'],
            'data' => [
                'id' => $insert_id,
                'full_name' => $application_data['full_name'],
                'email' => $application_data['email'],
                'category' => $application_data['category'],
                'audition_place' => $application_data['audition_place'],
                'submitted_at' => $application_data['created_at']
            ]
        ], JSON_PRETTY_PRINT);
    } else {
        echo json_encode([
            'status' => false,
            'message' => 'Failed to submit application to database'
        ]);
    }
    exit;
}

    /**
     * Check application status (API)
     */
    public function api_status($application_id = null)
    {
        // Set JSON header FIRST
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        
        // Handle preflight
        if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
            http_response_code(200);
            exit();
        }
        
        // Only accept GET requests
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            echo json_encode([
                'status' => false,
                'message' => 'Method not allowed. Only GET is accepted.'
            ]);
            exit;
        }
        
        // Check if application_id is provided
        if (empty($application_id)) {
            echo json_encode([
                'status' => false,
                'message' => 'Application ID is required'
            ]);
            exit;
        }

        $application = $this->db->where('application_id', $application_id)
                               ->get('music_audition_applications')
                               ->row();

        if (!$application) {
            echo json_encode([
                'status' => false,
                'message' => 'Application not found'
            ]);
            exit;
        }

        $response = [
            'status' => true,
            'data' => [
                'application_id' => $application->application_id,
                'full_name' => $application->full_name,
                'email' => $application->email,
                'mobile_number' => $application->mobile_number,
                'audition_place' => $application->audition_place,
                'status' => $application->status,
                'payment_status' => $application->payment_status,
                'created_at' => $application->created_at,
                'updated_at' => $application->updated_at
            ]
        ];

        // Add user_id if exists in response
        if (property_exists($application, 'user_id')) {
            $response['data']['user_id'] = $application->user_id;
        }

        echo json_encode($response, JSON_PRETTY_PRINT);
        exit;
    }

    /**
     * Get all applications for a specific user (API)
     */
    public function api_user_applications($user_id = null)
    {
        // Set JSON header FIRST
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        
        if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
            http_response_code(200);
            exit();
        }
        
        // Check if user_id is provided
        if (empty($user_id)) {
            echo json_encode([
                'status' => false,
                'message' => 'User ID is required'
            ]);
            exit;
        }

        // Validate user exists
        $user = $this->db->where('id', $user_id)->get('users')->row();
        if (!$user) {
            echo json_encode([
                'status' => false,
                'message' => 'User not found'
            ]);
            exit;
        }

        // Get applications for this user
        $applications = $this->db->where('user_id', $user_id)
                                ->order_by('created_at', 'desc')
                                ->get('music_audition_applications')
                                ->result_array();

        $response = [
            'status' => true,
            'user_id' => $user_id,
            'total_applications' => count($applications),
            'applications' => $applications
        ];

        echo json_encode($response, JSON_PRETTY_PRINT);
        exit;
    }

    /**
     * Update application status (API - Admin function)
     */
    public function api_update_status()
    {
        // Set JSON header FIRST
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        
        if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
            http_response_code(200);
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode([
                'status' => false,
                'message' => 'Method not allowed'
            ]);
            exit;
        }

        // Get JSON input
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        // Check if JSON is valid
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo json_encode([
                'status' => false,
                'message' => 'Invalid JSON format'
            ]);
            exit;
        }

        // Validate required fields
        $required_fields = ['application_id', 'status'];
        foreach ($required_fields as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                echo json_encode([
                    'status' => false,
                    'message' => "Field '$field' is required"
                ]);
                exit;
            }
        }

        // Validate status value
        $allowed_statuses = ['SUBMITTED', 'UNDER_REVIEW', 'APPROVED', 'REJECTED', 'CANCELLED'];
        if (!in_array($data['status'], $allowed_statuses)) {
            echo json_encode([
                'status' => false,
                'message' => 'Invalid status. Allowed values: ' . implode(', ', $allowed_statuses)
            ]);
            exit;
        }

        // Check if application exists
        $application = $this->db->where('application_id', $data['application_id'])
                               ->get('music_audition_applications')
                               ->row();
        if (!$application) {
            echo json_encode([
                'status' => false,
                'message' => 'Application not found'
            ]);
            exit;
        }

        // Update application status
        $update_data = [
            'status' => $data['status'],
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if ($this->db->where('application_id', $data['application_id'])
                    ->update('music_audition_applications', $update_data)) {
            echo json_encode([
                'status' => true,
                'message' => 'Application status updated successfully',
                'application_id' => $data['application_id'],
                'new_status' => $data['status']
            ], JSON_PRETTY_PRINT);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Failed to update application status'
            ]);
        }
        exit;
    }

    /**
     * Update payment status (API)
     */
    public function api_update_payment()
    {
        // Set JSON header FIRST
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        
        if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
            http_response_code(200);
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode([
                'status' => false,
                'message' => 'Method not allowed'
            ]);
            exit;
        }

        // Get JSON input
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        // Check if JSON is valid
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo json_encode([
                'status' => false,
                'message' => 'Invalid JSON format'
            ]);
            exit;
        }

        // Validate required fields
        $required_fields = ['application_id', 'payment_status', 'payment_reference'];
        foreach ($required_fields as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                echo json_encode([
                    'status' => false,
                    'message' => "Field '$field' is required"
                ]);
                exit;
            }
        }

        // Validate payment status
        $allowed_payment_statuses = ['UNPAID', 'PAID', 'FAILED', 'REFUNDED'];
        if (!in_array($data['payment_status'], $allowed_payment_statuses)) {
            echo json_encode([
                'status' => false,
                'message' => 'Invalid payment status. Allowed values: ' . implode(', ', $allowed_payment_statuses)
            ]);
            exit;
        }

        // Check if application exists
        $application = $this->db->where('application_id', $data['application_id'])
                               ->get('music_audition_applications')
                               ->row();
        if (!$application) {
            echo json_encode([
                'status' => false,
                'message' => 'Application not found'
            ]);
            exit;
        }

        // Update payment status
        $update_data = [
            'payment_status' => $data['payment_status'],
            'payment_reference' => htmlspecialchars($data['payment_reference']),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if ($this->db->where('application_id', $data['application_id'])
                    ->update('music_audition_applications', $update_data)) {
            echo json_encode([
                'status' => true,
                'message' => 'Payment status updated successfully',
                'application_id' => $data['application_id'],
                'payment_status' => $data['payment_status'],
                'payment_reference' => $data['payment_reference']
            ], JSON_PRETTY_PRINT);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Failed to update payment status'
            ]);
        }
        exit;
    }

 
    public function api_update_by_id($id = null)
    {
        // Set JSON header FIRST
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        
        if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
            http_response_code(200);
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode([
                'status' => false,
                'message' => 'Method not allowed. Only POST is accepted.'
            ]);
            exit;
        }

        if (empty($id)) {
            echo json_encode([
                'status' => false,
                'message' => 'Application ID is required in URL'
            ]);
            exit;
        }

        // Get JSON input
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        // Check if JSON is valid
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo json_encode([
                'status' => false,
                'message' => 'Invalid JSON format'
            ]);
            exit;
        }

        // Check if application exists
        $application = $this->db->where('id', $id)
                               ->get('music_audition_applications')
                               ->row();

        if (!$application) {
            echo json_encode([
                'status' => false,
                'message' => 'Application not found'
            ]);
            exit;
        }

        // Validate user authorization
        if (isset($data['user_id']) && $application->user_id != $data['user_id']) {
            echo json_encode([
                'status' => false,
                'message' => 'You are not authorized to update this application'
            ]);
            exit;
        }

        // Prepare update data
        $update_data = [
            'updated_at' => date('Y-m-d H:i:s')
        ];

        // Update fields
        $fields = [
            'full_name', 'mobile_number', 'audition_place', 'singing_experience',
            'permanent_address', 'instagram_url', 'linkedin_url', 'twitter_url',
            'snapchat_url', 'youtube_url', 'facebook_url', 'other_social_url',
            'video_link_1', 'status', 'payment_status'
        ];

        foreach ($fields as $field) {
            if (isset($data[$field]) && $data[$field] !== '') {
                $update_data[$field] = htmlspecialchars($data[$field]);
            }
        }

        // Update application
        $this->db->where('id', $id);
        if ($this->db->update('music_audition_applications', $update_data)) {
            // Get updated application
            $updated_application = $this->db->where('id', $id)
                                           ->get('music_audition_applications')
                                           ->row();
            
            echo json_encode([
                'status' => true,
                'message' => 'Application updated successfully',
                'id' => $id,
                'application_id' => $updated_application->application_id,
                'updated_fields' => array_keys($update_data),
                'data' => $updated_application
            ], JSON_PRETTY_PRINT);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Failed to update application'
            ]);
        }
        exit;
    }

    /**
     * Health check endpoint
     */
    public function api_health()
    {
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        
        if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
            http_response_code(200);
            exit();
        }
        
        $db_connected = $this->db->conn_id ? true : false;
        $table_exists = $this->db->table_exists('music_audition_applications');
        $application_count = $this->db->count_all('music_audition_applications');
        
        echo json_encode([
            'status' => true,
            'message' => 'Music Audition API is running',
            'timestamp' => date('Y-m-d H:i:s'),
            'database' => [
                'connected' => $db_connected,
                'table_exists' => $table_exists,
                'total_applications' => $application_count
            ],
            'endpoints' => [
                'GET /user/Apply' => 'User applications page',
                'GET /user/music-audition' => 'Music audition page',
                'GET /user/music-audition/create' => 'Create application form',
                'POST /user/music-audition/store' => 'Store application (web)',
                'GET /user/music-audition/show/(:num)' => 'Show application details',
                'POST /api/music-audition/apply' => 'Submit application (API)',
                'GET /api/music-audition/status/(:any)' => 'Check application status',
                'POST /Music_audition/api_update_status' => 'Update application status (admin)',
                'POST /Music_audition/api_update_payment' => 'Update payment status',
                'GET /Music_audition/api_all_applications' => 'Get all applications',
                'POST /Music_audition/api_update_by_id/(:num)' => 'Update application by ID',
                'GET /Music_audition/api_health' => 'Health check'
            ]
        ], JSON_PRETTY_PRINT);
        exit;
    }

    /**
     * Debug method
     */
    public function debug()
    {
        echo "<h1>Music Audition Controller Debug</h1>";
        echo "<p>Controller: Music_audition</p>";
        
        // Check table structure
        echo "<h3>Table Fields:</h3>";
        $fields = $this->db->list_fields('music_audition_applications');
        echo "<pre>";
        print_r($fields);
        echo "</pre>";
        
        echo "<h3>Has user_id column: " . (in_array('user_id', $fields) ? 'YES' : 'NO') . "</h3>";
        
        echo '<a href="' . base_url('user/Apply') . '">Go to Apply Auditions</a>';
    }
	

	//
	 public function api_update($application_id = null)
    {
        // Set JSON response header FIRST
        header('Content-Type: application/json');
        
        // Only accept POST requests
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode([
                'status' => false,
                'message' => 'Method not allowed. Only POST is accepted.'
            ]);
            exit;
        }

        // Check if application_id is provided
        if (empty($application_id)) {
            echo json_encode([
                'status' => false,
                'message' => 'Application ID is required in URL'
            ]);
            exit;
        }

        // Get JSON input
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        // Check if JSON is valid
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo json_encode([
                'status' => false,
                'message' => 'Invalid JSON format'
            ]);
            exit;
        }

        // Check if application exists
        $application = $this->db->where('application_id', $application_id)
                               ->get('music_audition_applications')
                               ->row();

        if (!$application) {
            echo json_encode([
                'status' => false,
                'message' => 'Application not found'
            ]);
            exit;
        }

        // Check if application can be edited (only if not approved/rejected)
        if (in_array($application->status, ['APPROVED', 'REJECTED', 'CANCELLED'])) {
            echo json_encode([
                'status' => false,
                'message' => 'This application cannot be edited as it has been ' . $application->status
            ]);
            exit;
        }

        // Validate user authorization
        $user_id = isset($data['user_id']) ? intval($data['user_id']) : 0;
        if ($user_id > 0 && isset($application->user_id) && $application->user_id != $user_id) {
            echo json_encode([
                'status' => false,
                'message' => 'You are not authorized to update this application'
            ]);
            exit;
        }

        // Basic validation for provided fields
        if (isset($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            echo json_encode([
                'status' => false,
                'message' => 'Invalid email format'
            ]);
            exit;
        }

        if (isset($data['mobile_number']) && !preg_match('/^[0-9]{10}$/', $data['mobile_number'])) {
            echo json_encode([
                'status' => false,
                'message' => 'Mobile number must be 10 digits'
            ]);
            exit;
        }

        // Prepare update data
        $update_data = [
            'updated_at' => date('Y-m-d H:i:s')
        ];

        // Update only provided fields
        $updatable_fields = [
            'full_name', 'father_name', 'mother_name', 'date_of_birth',
            'age_years', 'age_months', 'age_days', 'email', 'mobile_number',
            'whatsapp_number', 'audition_place', 'singing_experience', 'awards',
            'mother_tongue', 'other_languages', 'permanent_address',
            'correspondence_address', 'same_address'
        ];

        foreach ($updatable_fields as $field) {
            if (isset($data[$field]) && !empty($data[$field])) {
                if (in_array($field, ['full_name', 'father_name', 'mother_name', 'audition_place', 
                                      'singing_experience', 'awards', 'mother_tongue', 'other_languages',
                                      'permanent_address', 'correspondence_address'])) {
                    $update_data[$field] = htmlspecialchars($data[$field]);
                } elseif (in_array($field, ['age_years', 'age_months', 'age_days', 'same_address'])) {
                    $update_data[$field] = intval($data[$field]);
                } else {
                    $update_data[$field] = $data[$field];
                }
            }
        }

        // If same_address is provided and true, update correspondence_address
        if (isset($data['same_address']) && $data['same_address'] == 1 && isset($data['permanent_address'])) {
            $update_data['correspondence_address'] = htmlspecialchars($data['permanent_address']);
        }

        // If correspondence_address is not provided but same_address is false, keep original
        if (isset($data['same_address']) && $data['same_address'] == 0 && !isset($data['correspondence_address'])) {
            unset($update_data['correspondence_address']);
        }

        // Update application
        $this->db->where('application_id', $application_id);
        if ($this->db->update('music_audition_applications', $update_data)) {
            // Get updated application
            $updated_application = $this->db->where('application_id', $application_id)
                                           ->get('music_audition_applications')
                                           ->row();
            
            echo json_encode([
                'status' => true,
                'message' => 'Application updated successfully',
                'application_id' => $application_id,
                'updated_fields' => array_keys($update_data),
                'data' => $updated_application
            ], JSON_PRETTY_PRINT);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Failed to update application'
            ]);
        }
        exit;
    }

    public function api_all_applications()
    {
        // Set JSON header FIRST
        header('Content-Type: application/json');
        
        // Optional filters
        $status = $this->input->get('status');
        $payment_status = $this->input->get('payment_status');
        $audition_place = $this->input->get('audition_place');
        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');
        
        $this->db->select('*')->from('music_audition_applications');
        
        // Apply filters
        if ($status) {
            $this->db->where('status', $status);
        }
        if ($payment_status) {
            $this->db->where('payment_status', $payment_status);
        }
        if ($audition_place) {
            $this->db->where('audition_place', $audition_place);
        }
        if ($date_from) {
            $this->db->where('DATE(created_at) >=', $date_from);
        }
        if ($date_to) {
            $this->db->where('DATE(created_at) <=', $date_to);
        }
        
        $applications = $this->db->order_by('created_at', 'desc')
                                ->get()
                                ->result_array();
        
        $response = [
            'status' => true,
            'total_applications' => count($applications),
            'filters' => [
                'status' => $status,
                'payment_status' => $payment_status,
                'audition_place' => $audition_place,
                'date_from' => $date_from,
                'date_to' => $date_to
            ],
            'applications' => $applications
        ];
        
        echo json_encode($response, JSON_PRETTY_PRINT);
        exit;
    }

}




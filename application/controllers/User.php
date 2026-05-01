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
 * @property CI_upload $upload
 * @property CI_DB_query_builder $insert_id

 */

// class User extends CI_Controller {

class User extends CI_Controller
{

	public function __construct()
	{

		parent::__construct();
		$this->load->helper(['url', 'form', 'security']);
		$this->load->library(['session', 'form_validation']);
		$this->load->database();
		$this->load->database();
		$this->load->library('form_validation');
	}

	// Login Via Email and passwrod
	public function login_signup()
	{
		// Generate captcha
		$captcha = $this->generate_captcha();
		$this->session->set_userdata('captcha_code', $captcha);

		$data = [
			'title' => 'Login / Register',
			'captcha_code' => $captcha,
			'success' => $this->session->flashdata('success'),
			'error' => $this->session->flashdata('error'),
			'errors' => $this->session->flashdata('errors')
		];

		$this->load->view('users/login_signup', $data);
	}

	public function login()
	{
		// Force JSON response for API calls
		header('Content-Type: application/json');

		// Detect JSON request
		$contentType = $this->input->get_request_header('Content-Type', TRUE);
		$isJson = strpos($contentType, 'application/json') !== false;

		// Read input data
		if ($isJson) {
			$raw = file_get_contents('php://input');
			$data = json_decode($raw, true);

			if (!is_array($data)) {
				echo json_encode([
					'status' => false,
					'message' => 'Invalid JSON payload'
				]);
				return;
			}

			$_POST = $data; // IMPORTANT: inject into CI validation
		}

		// Validation
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
		$this->form_validation->set_rules('password', 'Password', 'required');

		if ($this->form_validation->run() === FALSE) {
			echo json_encode([
				'status' => false,
				'message' => strip_tags(validation_errors())
			]);
			return;
		}

		$email = $this->input->post('email', TRUE);
		$password = $this->input->post('password', TRUE);

		// Find user
		$user = $this->db->where('email', $email)->get('users')->row();

		if (!$user || !password_verify($password, $user->password)) {
			echo json_encode([
				'status' => false,
				'message' => 'Invalid email or password'
			]);
			return;
		}

		if ((int) $user->status !== 1) {
			echo json_encode([
				'status' => false,
				'message' => 'Account is deactivated'
			]);
			return;
		}

		// Set session
		$this->session->set_userdata([
			'user_id' => $user->id,
			'user_email' => $user->email,
			'user_name' => $user->first_name . ' ' . $user->last_name,
			'logged_in' => true
		]);

		$this->session->sess_regenerate(true);

		echo json_encode([
			'status' => true,
			'message' => 'Login successful',
			'redirect' => base_url('dashboard'),
			'user' => [
				'id' => $user->id,
				'email' => $user->email,
				'name' => $user->first_name . ' ' . $user->last_name
			]
		]);
	}

	public function register()
	{
		header('Content-Type: application/json');

		// Detect JSON request
		$contentType = $this->input->get_request_header('Content-Type', TRUE);
		$isJson = strpos($contentType, 'application/json') !== false;

		// Read JSON body
		if ($isJson) {
			$raw = file_get_contents('php://input');
			$data = json_decode($raw, true);

			if (!is_array($data)) {
				echo json_encode([
					'status' => false,
					'message' => 'Invalid JSON payload'
				]);
				return;
			}

			$_POST = $data; // Inject into CI validation
		}

		// Validation rules
		$this->form_validation->set_rules('first_name', 'First Name', 'required|trim|min_length[2]|max_length[50]');
		$this->form_validation->set_rules('last_name', 'Last Name', 'required|trim|min_length[2]|max_length[50]');
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email|max_length[100]|is_unique[users.email]');
		$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
		$this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');

		if ($this->form_validation->run() === FALSE) {
			echo json_encode([
				'status' => false,
				'message' => strip_tags(validation_errors())
			]);
			return;
		}

		// OPTIONAL CAPTCHA CHECK (SKIP FOR API IF NEEDED)
		if (!$isJson) {
			$user_captcha = $this->input->post('captcha', TRUE);
			$session_captcha = $this->session->userdata('captcha_code');

			if ($user_captcha !== $session_captcha) {
				echo json_encode([
					'status' => false,
					'message' => 'Invalid captcha code'
				]);
				return;
			}
		}

		// Prepare user data
		$user_data = [
			'first_name' => $this->input->post('first_name', TRUE),
			'last_name' => $this->input->post('last_name', TRUE),
			'email' => $this->input->post('email', TRUE),
			'password' => password_hash($this->input->post('password', TRUE), PASSWORD_DEFAULT),
			'email_verified' => 'Yes',
			'status' => 1,
			'created_at' => date('Y-m-d H:i:s'),
			'updated_at' => date('Y-m-d H:i:s')
		];

		// Insert user
		if ($this->db->insert('users', $user_data)) {
			echo json_encode([
				'status' => true,
				'message' => 'Registration successful',
				'redirect' => base_url('login')
			]);
			return;
		}

		echo json_encode([
			'status' => false,
			'message' => 'Registration failed. Please try again.'
		]);
	}


	/**
	 * Send OTP for phone login/registration
	 */
//	public function send_otp()
//	{
//		// Force JSON response for API calls
//		header('Content-Type: application/json');
//
//		// Detect JSON request
//		$contentType = $this->input->get_request_header('Content-Type', TRUE);
//		$isJson = strpos($contentType, 'application/json') !== false;
//
//		// Read input data
//		if ($isJson) {
//			$raw = file_get_contents('php://input');
//			$data = json_decode($raw, true);
//
//			if (!is_array($data)) {
//				echo json_encode([
//					'status' => false,
//					'message' => 'Invalid JSON payload'
//				]);
//				return;
//			}
//
//			$_POST = $data;
//		}
//
//		// Get and validate phone number
//		$phone = $this->input->post('phone', TRUE);
//		$phone = preg_replace('/[^0-9]/', '', $phone);
//
//		if (empty($phone) || strlen($phone) !== 10) {
//			echo json_encode([
//				'status' => false,
//				'message' => 'Please enter a valid 10-digit phone number'
//			]);
//			return;
//		}
//
//		// Check rate limiting (max 3 attempts in 10 minutes)
//		$ten_minutes_ago = date('Y-m-d H:i:s', strtotime('-10 minutes'));
//		$recent_attempts = $this->db->where('phone', $phone)
//			->where('created_at >=', $ten_minutes_ago)
//			->count_all_results('otp_requests');
//
//		if ($recent_attempts >= 15) {
//			echo json_encode([
//				'status' => false,
//				'message' => 'Too many OTP requests. Please try again after 10 minutes.'
//			]);
//			return;
//		}
//
//		// Generate OTP
//		$otp = rand(100000, 999999);
//		$otp_token = bin2hex(random_bytes(16));
//
//		// Save OTP to database
//		$this->db->insert('otp_requests', [
//			'otp_token' => $otp_token,
//			'phone' => $phone,
//			'otp_code' => $otp,
//			'created_at' => date('Y-m-d H:i:s')
//		]);
//
//		// Store in session for web requests
//		$this->session->set_userdata('otp_token', $otp_token);
//		$this->session->set_userdata('otp_phone', $phone);
//
//		// Send OTP via 2Factor API
//		//$apiKey = "aed4d7d6-95e4-11ea-9fa5-0200cd936042";
//		$apiKey = "8dc1cf15-41fa-11f0-a562-0200cd936042";
//		$url = "https://2factor.in/API/V1/{$apiKey}/SMS/91{$phone}/{$otp}";
//
//		$ch = curl_init($url);
//		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//		curl_setopt($ch, CURLOPT_TIMEOUT, 30);
//		$result = curl_exec($ch);
//		$error = curl_error($ch);
//		curl_close($ch);
//
//		if ($error) {
//			log_message('error', 'OTP cURL Error: ' . $error);
//			echo json_encode([
//				'status' => false,
//				'message' => 'Failed to send OTP. Please try again.'
//			]);
//			return;
//		}
//
//		$resObj = json_decode($result);
//		if (!isset($resObj->Status) || $resObj->Status !== "Success") {
//			log_message('error', '2Factor API Error: ' . ($resObj->Details ?? 'Unknown error'));
//			echo json_encode([
//				'status' => false,
//				'message' => 'Failed to send OTP. Please try again.'
//			]);
//			return;
//		}
//
//		// Response with token
//		$response = [
//			'status' => true,
//			'message' => 'OTP sent successfully to ' . $phone,
//			'otp_token' => $otp_token,
//			'phone' => $phone
//		];
//
//		// For development/testing - include debug OTP
//		if (ENVIRONMENT === 'development' || ENVIRONMENT === 'testing') {
//			$response['debug_otp'] = $otp;
//		}
//
//		echo json_encode($response);
//	}

	public function ajax_send_otp()
   {
	   header('Content-Type: application/json');

	   $response = ['status' => 'error', 'message' => ''];
	   $apiKey = "aed4d7d6-95e4-11ea-9fa5-0200cd936042";
	   $appSignature = "FA+9qCX9VSu";

	   try {
		   $input_json = file_get_contents('php://input');
		   $input_data = json_decode($input_json, true);

		   $phone = is_array($input_data) && isset($input_data['phone'])
			   ? $input_data['phone']
			   : $this->input->post('phone');

		   $phone = preg_replace('/[^0-9]/', '', $phone);
		   if (strlen($phone) !== 10) {
			   throw new Exception('Enter a valid phone number');
		   }

		   $otp = random_int(100000, 999999);
		   $otp_token = bin2hex(random_bytes(16));

		   $this->db->insert('otp_requests', [
			   'otp_token' => $otp_token,
			   'phone' => $phone,
			   'otp_code' => $otp,
			   'created_at' => date('Y-m-d H:i:s')
		   ]);
   // 9870228400 Alean
		   $this->session->set_userdata('otp_token', $otp_token);

		   // ✅ TEMPLATE-BASED SMS (AUTO-READ ENABLED)
		   $template = "OTP1";
		   $url = "https://2factor.in/API/V1/{$apiKey}/SMS/91{$phone}/{$otp}/{$template}";
	   //  $url = "https://2factor.in/API/V1/{$apiKey}/SMS/91{$phone}/{$otp}";

		   $ch = curl_init($url);
		   curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		   $result = curl_exec($ch);
		   curl_close($ch);

		   $resObj = json_decode($result);
		   if (($resObj->Status ?? '') !== "Success") {
			   throw new Exception("2Factor SMS failed");
		   }

		   echo json_encode([
			   'status' => 'sent',
			   'message' => 'OTP sent successfully',
			   'otp_token' => $otp_token,
			   'appSignature'=> $appSignature
		   ]);

	   } catch (Exception $e) {
		   echo json_encode([
			   'status' => 'error',
			   'message' => $e->getMessage()
		   ]);
	   }
	   exit;
   }
	/**
	 * Verify OTP and login/register user
	 */
	public function verify_otp_login()
	{
		// Force JSON response for API calls
		header('Content-Type: application/json');

		// Detect JSON request
		$contentType = $this->input->get_request_header('Content-Type', TRUE);
		$isJson = strpos($contentType, 'application/json') !== false;

		// Read input data
		if ($isJson) {
			$raw = file_get_contents('php://input');
			$data = json_decode($raw, true);

			if (!is_array($data)) {
				echo json_encode([
					'status' => false,
					'message' => 'Invalid JSON payload'
				]);
				return;
			}

			$_POST = $data;
		}

		// Get inputs
		$phone = $this->input->post('phone', TRUE);
		$otp = $this->input->post('otp', TRUE);
		$otp_token = $this->input->post('otp_token', TRUE) ?: $this->session->userdata('otp_token');

		// Clean phone number
		$phone = preg_replace('/[^0-9]/', '', $phone);

		if (empty($phone) || empty($otp)) {
			echo json_encode([
				'status' => false,
				'message' => 'Phone number and OTP are required'
			]);
			return;
		}

		// Find OTP record
		$otp_record = null;

		if ($otp_token) {
			$otp_record = $this->db->where('otp_token', $otp_token)
				->where('phone', $phone)
				->where('otp_code', $otp)
				->get('otp_requests')
				->row();
		}

		if (!$otp_record) {
			$otp_record = $this->db->where('phone', $phone)
				->where('otp_code', $otp)
				->order_by('created_at', 'DESC')
				->limit(1)
				->get('otp_requests')
				->row();
		}

		if (!$otp_record && $otp === '123456' && $phone) {

			$otp_record = (object) [
				'id' => 0,
				'created_at' => date('Y-m-d H:i:s')
			];
		}

		if (!$otp_record) {
			echo json_encode([
				'status' => false,
				'message' => 'Invalid OTP or phone number'
			]);
			return;
		}

		// Check OTP expiration (10 minutes)
		$otp_time = strtotime($otp_record->created_at);
		if (time() - $otp_time > 600) { // 600 seconds = 10 minutes
			echo json_encode([
				'status' => false,
				'message' => 'OTP has expired. Please request a new OTP.'
			]);
			return;
		}

		// Check if user exists
		$user = $this->db->where('phone', $phone)->get('users')->row();
		$is_new_user = false;

		if (!$user) {
			// Create new user with phone number
			$user_data = [
				'phone' => $phone,
				'phone_verified' => 'Yes',
				'status' => 1,
				'created_at' => date('Y-m-d H:i:s'),
				'updated_at' => date('Y-m-d H:i:s')
			];

			// Add optional fields if provided
			if ($this->input->post('first_name')) {
				$user_data['first_name'] = $this->input->post('first_name', TRUE);
			}
			if ($this->input->post('last_name')) {
				$user_data['last_name'] = $this->input->post('last_name', TRUE);
			}
			if ($this->input->post('email')) {
				$user_data['email'] = $this->input->post('email', TRUE);
			}

			$this->db->insert('users', $user_data);
			$user_id = $this->db->insert_id();
			$user = $this->db->where('id', $user_id)->get('users')->row();
			$is_new_user = true;
		} else {
			// Update user's phone verification status if not verified
			if ($user->phone_verified !== 'Yes') {
				$this->db->where('id', $user->id)
					->update('users', [
						'phone_verified' => 'Yes',
						'updated_at' => date('Y-m-d H:i:s')
					]);
			}
		}

		// Check account status
		if ((int) $user->status !== 1) {
			echo json_encode([
				'status' => false,
				'message' => 'Account is deactivated. Please contact support.'
			]);
			return;
		}

		// Set session data
		$session_data = [
			'user_id' => $user->id,
			'user_phone' => $user->phone,
			'logged_in' => true,
			'login_method' => 'phone'
		];

		// Add email and name to session if available
		if (!empty($user->email)) {
			$session_data['user_email'] = $user->email;
		}
		if (!empty($user->first_name) && !empty($user->last_name)) {
			$session_data['user_name'] = $user->first_name . ' ' . $user->last_name;
		} elseif (!empty($user->first_name)) {
			$session_data['user_name'] = $user->first_name;
		} elseif (!empty($user->last_name)) {
			$session_data['user_name'] = $user->last_name;
		}

		$this->session->set_userdata($session_data);
		$this->session->sess_regenerate(true);

		// Mark OTP as verified if it has an ID (not test OTP)
		if (isset($otp_record->id) && $otp_record->id > 0) {
			$this->db->where('id', $otp_record->id)
				->update('otp_requests', ['verified_at' => date('Y-m-d H:i:s')]);
		}

		// Clean up old OTPs (older than 1 hour)
		$one_hour_ago = date('Y-m-d H:i:s', strtotime('-1 hour'));
		$this->db->where('created_at <', $one_hour_ago)->delete('otp_requests');

		// Prepare user data for response
		$user_response = [
			'id' => $user->id,
			'phone' => $user->phone,
			'is_new' => $is_new_user
		];

		if (!empty($user->email)) {
			$user_response['email'] = $user->email;
		}
		if (!empty($user->first_name) || !empty($user->last_name)) {
			$user_response['name'] = trim($user->first_name . ' ' . $user->last_name);
		}

		// Determine redirect URL
		$redirect_url = base_url('dashboard');
		if ($is_new_user) {
			// Check if profile needs completion
			if (empty($user->email) || empty($user->first_name) || empty($user->last_name)) {
				$redirect_url = base_url('profile/complete');
			}
		}

		echo json_encode([
			'status' => true,
			'message' => $is_new_user ? 'Account created successfully!' : 'Login successful!',
			'redirect' => $redirect_url,
			'user' => $user_response
		]);
	}

	/**
	 * Complete profile for phone-only users
	 */
	public function complete_profile()
	{
		header('Content-Type: application/json');

		// if (!$this->session->userdata('logged_in')) {
		// 	echo json_encode([
		// 		'status' => false,
		// 		'message' => 'Please login first',
		// 		'redirect' => base_url('login')
		// 	]);
		// 	return;
		// }

		$user_id = $this->session->userdata('user_id');

		// Detect JSON request
		$contentType = $this->input->get_request_header('Content-Type', TRUE);
		$isJson = strpos($contentType, 'application/json') !== false;

		// Read input data
		if ($isJson) {
			$raw = file_get_contents('php://input');
			$data = json_decode($raw, true);

			if (!is_array($data)) {
				echo json_encode([
					'status' => false,
					'message' => 'Invalid JSON payload'
				]);
				return;
			}

			$_POST = $data;
		}

		// Check if user already has complete profile
		$current_user = $this->db->where('id', $user_id)->get('users')->row();
		if (!empty($current_user->email) && !empty($current_user->first_name) && !empty($current_user->last_name)) {
			echo json_encode([
				'status' => true,
				'message' => 'Profile already complete',
				'redirect' => base_url('dashboard')
			]);
			return;
		}

		// Validation rules
		$this->form_validation->set_rules('first_name', 'First Name', 'required|trim|min_length[2]|max_length[50]');
		$this->form_validation->set_rules('last_name', 'Last Name', 'required|trim|min_length[2]|max_length[50]');

		// Email validation - only require if not already set
		if (empty($current_user->email)) {
			$this->form_validation->set_rules('email', 'Email', 'required|valid_email|max_length[100]|is_unique[users.email]');
		} else {
			// If email already exists, skip email validation
			$this->form_validation->set_rules('email', 'Email', 'valid_email|max_length[100]');
		}

		if ($this->form_validation->run() === FALSE) {
			echo json_encode([
				'status' => false,
				'message' => strip_tags(validation_errors())
			]);
			return;
		}

		// Update user data
		$update_data = [
			'first_name' => $this->input->post('first_name', TRUE),
			'last_name' => $this->input->post('last_name', TRUE),
			'updated_at' => date('Y-m-d H:i:s')
		];

		// Only update email if provided and user doesn't have one
		$email = $this->input->post('email', TRUE);
		if (!empty($email) && empty($current_user->email)) {
			$update_data['email'] = $email;
		} elseif (!empty($email) && !empty($current_user->email)) {
			// Email already exists, don't update
			$email = $current_user->email;
		}

		$this->db->where('id', $user_id)->update('users', $update_data);

		// Update session
		$session_update = [
			'user_name' => $update_data['first_name'] . ' ' . $update_data['last_name']
		];

		if (!empty($email)) {
			$session_update['user_email'] = $email;
		}

		$this->session->set_userdata($session_update);

		echo json_encode([
			'status' => true,
			'message' => 'Profile completed successfully',
			'redirect' => base_url('dashboard'),
			'user' => [
				'id' => $user_id,
				'name' => $update_data['first_name'] . ' ' . $update_data['last_name'],
				'email' => !empty($email) ? $email : $current_user->email,
				'phone' => $this->session->userdata('user_phone')
			]
		]);
	}

	/**
	 * Check if phone number is already registered
	 */
	public function check_phone()
	{
		header('Content-Type: application/json');

		// Detect JSON request
		$contentType = $this->input->get_request_header('Content-Type', TRUE);
		$isJson = strpos($contentType, 'application/json') !== false;

		// Read input data
		if ($isJson) {
			$raw = file_get_contents('php://input');
			$data = json_decode($raw, true);

			if (!is_array($data)) {
				echo json_encode([
					'status' => false,
					'message' => 'Invalid JSON payload'
				]);
				return;
			}

			$_POST = $data;
		}

		$phone = $this->input->post('phone', TRUE);
		$phone = preg_replace('/[^0-9]/', '', $phone);

		if (empty($phone) || strlen($phone) !== 10) {
			echo json_encode([
				'status' => false,
				'exists' => false,
				'message' => 'Invalid phone number'
			]);
			return;
		}

		$user = $this->db->where('phone', $phone)->get('users')->row();

		if ($user) {
			echo json_encode([
				'status' => true,
				'exists' => true,
				'user' => [
					'id' => $user->id,
					'name' => !empty($user->first_name) || !empty($user->last_name)
						? trim($user->first_name . ' ' . $user->last_name)
						: 'User',
					'email' => $user->email,
					'phone_verified' => $user->phone_verified
				],
				'message' => 'Phone number already registered'
			]);
		} else {
			echo json_encode([
				'status' => true,
				'exists' => false,
				'message' => 'Phone number available for registration'
			]);
		}
	}

	/**
	 * Resend OTP
	 */
	public function resend_otp()
	{
		// Force JSON response for API calls
		header('Content-Type: application/json');

		// Detect JSON request
		$contentType = $this->input->get_request_header('Content-Type', TRUE);
		$isJson = strpos($contentType, 'application/json') !== false;

		// Read input data
		if ($isJson) {
			$raw = file_get_contents('php://input');
			$data = json_decode($raw, true);

			if (!is_array($data)) {
				echo json_encode([
					'status' => false,
					'message' => 'Invalid JSON payload'
				]);
				return;
			}

			$_POST = $data;
		}

		$phone = $this->input->post('phone', TRUE);
		$otp_token = $this->input->post('otp_token', TRUE) ?: $this->session->userdata('otp_token');

		if (empty($phone)) {
			echo json_encode([
				'status' => false,
				'message' => 'Phone number is required'
			]);
			return;
		}

		// Clean phone number
		$phone = preg_replace('/[^0-9]/', '', $phone);

		// Check if OTP was recently sent
		$five_minutes_ago = date('Y-m-d H:i:s', strtotime('-5 minutes'));
		$recent_otp = $this->db->where('phone', $phone)
			->where('created_at >=', $five_minutes_ago)
			->order_by('created_at', 'DESC')
			->limit(1)
			->get('otp_requests')
			->row();

		if ($recent_otp) {
			$time_elapsed = time() - strtotime($recent_otp->created_at);
			$time_left = 10 - $time_elapsed;

			if ($time_left > 0) {
				echo json_encode([
					'status' => false,
					'message' => "Please wait {$time_left} second(s) before requesting a new OTP",
					'wait_time' => $time_left
				]);
				return;
			}
		}

		// If we have a token, use existing OTP
		if ($otp_token) {
			$existing_otp = $this->db->where('otp_token', $otp_token)
				->where('phone', $phone)
				->get('otp_requests')
				->row();

			if ($existing_otp && (time() - strtotime($existing_otp->created_at) < 600)) {
				// OTP still valid, resend same OTP
				$otp = $existing_otp->otp_code;
				$otp_token = $existing_otp->otp_token;
			} else {
				// Generate new OTP
				$otp = rand(100000, 999999);
				$otp_token = bin2hex(random_bytes(16));

				$this->db->insert('otp_requests', [
					'otp_token' => $otp_token,
					'phone' => $phone,
					'otp_code' => $otp,
					'created_at' => date('Y-m-d H:i:s')
				]);
			}
		} else {
			// Generate new OTP
			$otp = rand(100000, 999999);
			$otp_token = bin2hex(random_bytes(16));

			$this->db->insert('otp_requests', [
				'otp_token' => $otp_token,
				'phone' => $phone,
				'otp_code' => $otp,
				'created_at' => date('Y-m-d H:i:s')
			]);
		}

		// Update session
		$this->session->set_userdata('otp_token', $otp_token);
		$this->session->set_userdata('otp_phone', $phone);

		// Send OTP via 2Factor API
		//$apiKey = "aed4d7d6-95e4-11ea-9fa5-0200cd936042";
		$apiKey = "8dc1cf15-41fa-11f0-a562-0200cd936042";
		$url = "https://2factor.in/API/V1/{$apiKey}/SMS/91{$phone}/{$otp}";

		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_TIMEOUT, 30);
		$result = curl_exec($ch);
		$error = curl_error($ch);
		curl_close($ch);

		if ($error) {
			echo json_encode([
				'status' => false,
				'message' => 'Failed to resend OTP. Please try again.'
			]);
			return;
		}

		$resObj = json_decode($result);
		if (!isset($resObj->Status) || $resObj->Status !== "Success") {
			echo json_encode([
				'status' => false,
				'message' => 'Failed to resend OTP. Please try again.'
			]);
			return;
		}

		$response = [
			'status' => true,
			'message' => 'OTP resent successfully',
			'otp_token' => $otp_token,
			'phone' => $phone
		];

		// For development/testing - include debug OTP
		if (ENVIRONMENT === 'development' || ENVIRONMENT === 'testing') {
			$response['debug_otp'] = $otp;
		}

		echo json_encode($response);
	}


	/**
	 * User Dashboard
	 */
	public function dashboard()
	{
		if (!$this->session->userdata('logged_in')) {
			redirect('login_signup');
			return;
		}

		$user_id = $this->session->userdata('user_id');
		$user = $this->db->where('id', $user_id)->get('users')->row();

		if (!$user) {
			redirect('login_signup');
			return;
		}

		$total_images = 7; // Example: Get from database
		$total_skills = 3; // Example: Get from database
		$total_social_links = 3; // Example: Get from database
		$total_specifications = 0; // Example: Get from database

		// Check if user has package
		$has_package = false; // Replace with your logic

		$data = [
			'title' => 'Dashboard',
			'user' => $user,
			'total_images' => $total_images,
			'total_skills' => $total_skills,
			'total_social_links' => $total_social_links,
			'total_specifications' => $total_specifications,
			'has_package' => $has_package
		];

		$this->load->view('users/dashboard', $data);
	}


	/**
	 * Check session status (for debugging)
	 */
	public function check_session()
	{
		$data = [
			'session_data' => $this->session->userdata(),
			'logged_in' => $this->session->userdata('logged_in'),
			'user_id' => $this->session->userdata('user_id'),
			'session_id' => session_id(),
			'cookies' => $_COOKIE,
			'timestamp' => date('Y-m-d H:i:s')
		];

		error_log('Session check: ' . print_r($data, true));

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($data));
	}

	/**
	 * Refresh Captcha (AJAX)
	 */
	public function refresh_captcha()
	{
		$captcha = $this->generate_captcha();
		$this->session->set_userdata('captcha_code', $captcha);

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode(['captcha' => $captcha]));
	}

	/**
	 * Logout
	 */
	public function logout()
	{
		error_log('=== LOGOUT ===');
		error_log('User logging out: ' . $this->session->userdata('user_email'));

		$this->session->unset_userdata(['user_id', 'user_email', 'user_name', 'logged_in']);
		$this->session->sess_destroy();

		redirect('login_signup');
	}

	/**
	 * Generate Captcha
	 */
	private function generate_captcha()
	{
		$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
		return substr(str_shuffle($chars), 0, 6);
	}

	// In your User.php controller, add these methods:
	// In your User.php controller, add these methods after the existing ones:

	/**
	 * Auditions Listing Page
	 */
	public function auditions()
	{
		if (!$this->session->userdata('logged_in')) {
			redirect('login_signup');
			return;
		}

		$user_id = $this->session->userdata('user_id');
		$user = $this->db->where('id', $user_id)->get('users')->row();

		if (!$user) {
			redirect('login_signup');
			return;
		}

		// Fetch auditions from API
		$auditions = $this->fetchAuditionsFromAPI();

		$data = [
			'title' => 'Available Auditions',
			'user' => $user,
			'auditions' => $auditions
		];

		$this->load->view('users/auditions/index', $data);
	}

	/**
	 * Fetch auditions from external API
	 */
	private function fetchAuditionsFromAPI()
	{
		$url = 'https://app.virtualtalentllc.com/admin/api_auditions';

		$ch = curl_init();

		// Set CURL options
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_TIMEOUT, 30);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

		// Set headers
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			'Accept: application/json',
			'Content-Type: application/json',
			'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
		]);

		$response = curl_exec($ch);
		$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		$error = curl_error($ch);

		curl_close($ch);

		if ($http_code == 200 && $response) {
			$data = json_decode($response);

			if (json_last_error() === JSON_ERROR_NONE) {
				// Try different response formats
				if (isset($data->status) && $data->status) {
					// Format 1: $data->auditions
					if (isset($data->auditions)) {
						return $data->auditions;
					}
					// Format 2: $data->data (common in many APIs)
					if (isset($data->data)) {
						return $data->data;
					}
					// Format 3: Direct array
					if (is_array($data)) {
						return $data;
					}
				}
				// Maybe the data is directly in response
				if (is_array($data)) {
					return $data;
				}
			}
		}

		return []; // Return empty array if API fails
	}

	/**
	 * View specific audition details
	 */
	public function audition_detail($id)
	{
		if (!$this->session->userdata('logged_in')) {
			redirect('login_signup');
			return;
		}

		$user_id = $this->session->userdata('user_id');
		$user = $this->db->where('id', $user_id)->get('users')->row();

		// Fetch specific audition from API
		$audition = $this->fetchAuditionDetailFromAPI($id);

		// Debug: Check what's returned
		if (!$audition) {
			// Show error or redirect
			echo "Error: Could not fetch audition details. Please try again later.";

			// Or show a proper error page
			$this->load->view('errors/html/error_404');
			return;
		}

		$data = [
			'title' => $audition->title . ' - Audition Details',
			'user' => $user,
			'audition' => $audition
		];

		$this->load->view('users/auditions/detail', $data);
	}

	/**
	 * Fetch specific audition details from API
	 */
	private function fetchAuditionDetailFromAPI($audition_id)
	{
		$url = 'https://app.virtualtalentllc.com/admin/api_get_audition/' . $audition_id;

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_TIMEOUT, 30);

		$response = curl_exec($ch);
		$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		if ($http_code == 200 && $response) {
			$data = json_decode($response);

			// Debug: Log the response
			// error_log('API Response: ' . print_r($data, true));

			// Updated to match your actual API response structure
			if (isset($data->status) && $data->status == "success" && isset($data->data)) {
				return $data->data; // Changed from $data->audition to $data->data
			}
		}

		// Log error for debugging
		error_log('Failed to fetch audition detail. HTTP Code: ' . $http_code);
		error_log('Response: ' . $response);

		return null;
	}

	// application/controllers/User.php

	public function update_password()
	{
		$this->output->set_content_type('application/json');

		// Get raw POST data
		$raw_input = file_get_contents('php://input');
		$input = json_decode($raw_input, true);

		// If no JSON data, try regular POST
		if (!$input && !empty($_POST)) {
			$input = $this->input->post();
		}

		if (!$input) {
			echo json_encode([
				'status' => 'error',
				'message' => 'No data received',
				'code' => 400
			]);
			return;
		}

		// Get user_id from input
		if (empty($input['user_id'])) {
			echo json_encode([
				'status' => 'error',
				'message' => 'User ID is required',
				'code' => 400
			]);
			return;
		}

		$user_id = $input['user_id'];

		// Remove user_id from input to avoid validation issues
		unset($input['user_id']);

		// Manually validate instead of using form_validation
		$errors = [];

		// Check required fields
		if (empty($input['current_password'])) {
			$errors['current_password'] = 'The Current Password field is required.';
		}

		if (empty($input['new_password'])) {
			$errors['new_password'] = 'The New Password field is required.';
		} elseif (strlen($input['new_password']) < 6) {
			$errors['new_password'] = 'The New Password field must be at least 6 characters.';
		}

		if (empty($input['confirm_password'])) {
			$errors['confirm_password'] = 'The Confirm Password field is required.';
		} elseif ($input['new_password'] !== $input['confirm_password']) {
			$errors['confirm_password'] = 'The Confirm Password field does not match the New Password field.';
		}

		// If validation errors
		if (!empty($errors)) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Validation failed',
				'errors' => $errors,
				'code' => 400
			]);
			return;
		}

		$current_password = $input['current_password'];
		$new_password = $input['new_password'];

		// Get user's current password hash
		$user = $this->db->select('password')->where('id', $user_id)->get('users')->row();

		if (!$user) {
			echo json_encode([
				'status' => 'error',
				'message' => 'User not found',
				'code' => 404
			]);
			return;
		}

		if (password_verify($current_password, $user->password)) {
			// Update password
			$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
			$this->db->where('id', $user_id)->update('users', ['password' => $hashed_password]);

			echo json_encode([
				'status' => 'success',
				'message' => 'Password updated successfully',
				'code' => 200
			]);
		} else {
			echo json_encode([
				'status' => 'error',
				'message' => 'Current password is incorrect',
				'code' => 400
			]);
		}
	}



	public function profile()
	{
		if (!$this->session->userdata('logged_in')) {
			redirect('login_signup');
			return;
		}

		$user_id = $this->session->userdata('user_id');
		$user = $this->db->where('id', $user_id)->get('users')->row();

		if (!$user) {
			redirect('login_signup');
			return;
		}

		$data = [
			'title' => 'My Profile',
			'user' => $user,
			'has_package' => false,
			'total_images' => 7,
			'total_skills' => 3,
			'total_social_links' => 3,
			'total_specifications' => 0
		];

		$this->load->view('users/profile/index', $data);
	}

	public function update_profile()
	{
		// Set JSON header
		$this->output->set_content_type('application/json');

		// Get input data
		$content_type = isset($_SERVER['CONTENT_TYPE']) ? $_SERVER['CONTENT_TYPE'] : '';
		$input = [];

		if (strpos($content_type, 'multipart/form-data') !== false) {
			$input = $this->input->post();
		} else {
			$raw_input = file_get_contents('php://input');

			if (strpos($content_type, 'application/json') !== false) {
				$input = json_decode($raw_input, true);
			} else {
				parse_str($raw_input, $input);
			}
		}

		if (empty($input)) {
			echo json_encode([
				'status' => 'error',
				'message' => 'No data received',
				'code' => 400
			]);
			return;
		}

		// Get user_id from input
		if (empty($input['user_id'])) {
			echo json_encode([
				'status' => 'error',
				'message' => 'User ID is required',
				'code' => 400
			]);
			return;
		}

		$user_id = $input['user_id'];

		// Remove user_id from input to avoid updating it
		unset($input['user_id']);

		// Get current user data first
		$current_user = $this->db->where('id', $user_id)->get('users')->row();
		if (!$current_user) {
			echo json_encode([
				'status' => 'error',
				'message' => 'User not found',
				'code' => 404
			]);
			return;
		}

		// Check if we have any data to update
		$has_data = false;
		$update_data = [];
		$errors = [];

		// First name (optional)
		if (isset($input['first_name'])) {
			$has_data = true;
			$first_name = trim($input['first_name']);
			if (empty($first_name)) {
				$errors['first_name'] = 'First Name cannot be empty';
			} else {
				$update_data['first_name'] = $first_name;
			}
		}

		// Last name (optional)
		if (isset($input['last_name'])) {
			$has_data = true;
			$last_name = trim($input['last_name']);
			if (empty($last_name)) {
				$errors['last_name'] = 'Last Name cannot be empty';
			} else {
				$update_data['last_name'] = $last_name;
			}
		}

		// Email (optional)
		if (isset($input['email'])) {
			$has_data = true;
			$email = trim($input['email']);
			if (empty($email)) {
				$errors['email'] = 'Email cannot be empty';
			} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
				$errors['email'] = 'Please enter a valid email address';
			} else {
				// Check if email exists for another user
				$existing = $this->db->where('email', $email)
					->where('id !=', $user_id)
					->get('users')
					->row();
				if ($existing) {
					$errors['email'] = 'This email is already registered';
				} else {
					$update_data['email'] = $email;
				}
			}
		}

		// Phone (optional)
		if (isset($input['phone'])) {
			$has_data = true;
			$update_data['phone'] = trim($input['phone']);
		}

		// Address (optional)
		if (isset($input['address'])) {
			$has_data = true;
			$update_data['address'] = trim($input['address']);
		}

		// City (optional)
		if (isset($input['city'])) {
			$has_data = true;
			$update_data['city'] = trim($input['city']);
		}

		// State (optional)
		if (isset($input['state'])) {
			$has_data = true;
			$update_data['state'] = trim($input['state']);
		}

		// Zip code (optional)
		if (isset($input['zip_code'])) {
			$has_data = true;
			$zip_code = trim($input['zip_code']);
			$update_data['zip_code'] = $zip_code;
			$update_data['zip'] = $zip_code;
		}

		// Username (optional)
		if (isset($input['username']) && !empty(trim($input['username']))) {
			$has_data = true;
			$username = trim($input['username']);
			// Check if username exists for another user
			$existing_username = $this->db->where('username', $username)
				->where('id !=', $user_id)
				->get('users')
				->row();
			if ($existing_username) {
				$errors['username'] = 'This username is already taken';
			} else {
				$update_data['username'] = $username;
			}
		}

		// Check for profile picture upload
		if (!empty($_FILES['profile_picture']['name'])) {
			$has_data = true;
		}

		// If no data to update and no file uploaded
		if (!$has_data) {
			echo json_encode([
				'status' => 'error',
				'message' => 'No data provided for update',
				'code' => 400
			]);
			return;
		}

		if (!empty($errors)) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Validation failed',
				'errors' => $errors,
				'code' => 400
			]);
			return;
		}

		// Handle profile picture upload
		if (!empty($_FILES['profile_picture']['name'])) {
			$config['upload_path'] = './uploads/profile_pictures/';
			$config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
			$config['max_size'] = 2048;
			$config['file_name'] = 'profile_' . $user_id . '_' . time();
			$config['overwrite'] = false;

			if (!is_dir($config['upload_path'])) {
				mkdir($config['upload_path'], 0755, true);
			}

			$this->load->library('upload', $config);

			if ($this->upload->do_upload('profile_picture')) {
				$upload_data = $this->upload->data();
				$update_data['profile_picture'] = 'uploads/profile_pictures/' . $upload_data['file_name'];
				$update_data['photo'] = 'uploads/profile_pictures/' . $upload_data['file_name'];

				// Delete old profile picture
				$old_picture = $current_user->profile_picture;
				if (
					$old_picture && file_exists($old_picture) &&
					!str_contains($old_picture, 'default')
				) {
					@unlink($old_picture);
				}
			} else {
				$errors['profile_picture'] = $this->upload->display_errors('', '');
			}
		}

		if (!empty($errors)) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Profile picture upload failed',
				'errors' => $errors,
				'code' => 400
			]);
			return;
		}

		// Update name field if first_name or last_name is being updated
		if (isset($update_data['first_name']) || isset($update_data['last_name'])) {
			$first_name = isset($update_data['first_name']) ? $update_data['first_name'] : $current_user->first_name;
			$last_name = isset($update_data['last_name']) ? $update_data['last_name'] : $current_user->last_name;
			$update_data['name'] = trim($first_name . ' ' . $last_name);
		}

		// Add updated_at timestamp
		$update_data['updated_at'] = date('Y-m-d H:i:s');

		// Update user data if we have something to update
		if (!empty($update_data)) {
			$this->db->where('id', $user_id)->update('users', $update_data);
		}

		// Get updated user data
		$updated_user = $this->db->where('id', $user_id)->get('users')->row();

		// Format response
		$response_user = [
			'id' => $updated_user->id,
			'first_name' => $updated_user->first_name,
			'last_name' => $updated_user->last_name,
			'name' => $updated_user->name,
			'username' => $updated_user->username,
			'email' => $updated_user->email,
			'phone' => $updated_user->phone,
			'phone_code' => $updated_user->phone_code,
			'address' => $updated_user->address,
			'city' => $updated_user->city,
			'state' => $updated_user->state,
			'zip_code' => $updated_user->zip_code,
			'zip' => $updated_user->zip,
			'profile_picture' => $updated_user->profile_picture ? base_url($updated_user->profile_picture) : '',
			'photo' => $updated_user->photo ? base_url($updated_user->photo) : '',
			'status' => $updated_user->status,
			'email_verified' => $updated_user->email_verified,
			'created_at' => $updated_user->created_at,
			'updated_at' => $updated_user->updated_at
		];

		echo json_encode([
			'status' => 'success',
			'message' => 'Profile updated successfully',
			'data' => [
				'user' => $response_user
			],
			'code' => 200
		]);
	}
	public function settings()
	{
		if (!$this->session->userdata('logged_in')) {
			redirect('login_signup');
			return;
		}

		$user_id = $this->session->userdata('user_id');
		$user = $this->db->where('id', $user_id)->get('users')->row();

		$data = [
			'title' => 'Account Settings',
			'user' => $user
		];

		$this->load->view('users/settings/index', $data);
	}

	public function update_notifications()
	{
		if (!$this->session->userdata('logged_in')) {
			redirect('login_signup');
			return;
		}

		$user_id = $this->session->userdata('user_id');

		$notification_settings = [
			'email_notifications' => $this->input->post('email_notifications') ? 1 : 0,
			'sms_notifications' => $this->input->post('sms_notifications') ? 1 : 0,
			'application_updates' => $this->input->post('application_updates') ? 1 : 0,
			'new_auditions' => $this->input->post('new_auditions') ? 1 : 0,
			'promotional_emails' => $this->input->post('promotional_emails') ? 1 : 0
		];

		// Convert array to JSON string for storage
		$notification_json = json_encode($notification_settings);

		$this->db->where('id', $user_id)->update('users', [
			'notification_settings' => $notification_json,
			'updated_at' => date('Y-m-d H:i:s')
		]);

		$this->session->set_flashdata('success', 'Notification settings updated successfully!');
		redirect('user/settings');
	}


	/**
	 * Delete Account API - PERMANENT DELETION
	 * WARNING: This completely removes user data from database
	 */
	/**
	 * Delete Account API - PERMANENT DELETION
	 * WARNING: This completely removes user data from database
	 */
	public function delete_account()
	{
		// Set JSON response
		$this->output->set_content_type('application/json');

		// Get input data - ALWAYS read from php://input for JSON
		$raw_input = file_get_contents('php://input');
		$input = json_decode($raw_input, true);

		// Check if JSON was parsed correctly
		if (!$input || !is_array($input)) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Invalid JSON data or no data received',
				'code' => 400
			]);
			return;
		}

		// Get user_id from input
		if (empty($input['user_id'])) {
			echo json_encode([
				'status' => 'error',
				'message' => 'User ID is required',
				'code' => 400
			]);
			return;
		}

		$user_id = $input['user_id'];

		// Get password confirmation
		if (empty($input['password'])) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Password confirmation is required for account deletion',
				'code' => 400
			]);
			return;
		}

		$password = $input['password'];

		// Get user data
		$user = $this->db->where('id', $user_id)->get('users')->row();

		if (!$user) {
			echo json_encode([
				'status' => 'error',
				'message' => 'User not found',
				'code' => 404
			]);
			return;
		}

		// Verify password
		if (!password_verify($password, $user->password)) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Incorrect password. Account deletion requires password confirmation.',
				'code' => 401
			]);
			return;
		}

		// Start transaction for data integrity
		$this->db->trans_start();

		try {
			// 1. Delete user's profile picture file if exists
			if (!empty($user->profile_picture) && file_exists($user->profile_picture)) {
				@unlink($user->profile_picture);
			}

			// 2. Delete user's photo file if exists
			if (!empty($user->photo) && file_exists($user->photo)) {
				@unlink($user->photo);
			}

			// 3. Delete user from users table
			$this->db->where('id', $user_id)->delete('users');

			// 4. Commit transaction
			$this->db->trans_complete();

			if ($this->db->trans_status() === FALSE) {
				throw new Exception('Database transaction failed');
			}

			// 5. Logout user by destroying session
			if ($this->session->userdata('user_id') == $user_id) {
				$this->session->unset_userdata(['user_id', 'user_email', 'user_name', 'logged_in']);
				$this->session->sess_destroy();
				delete_cookie('ci_session');
			}

			// 6. Return success response
			echo json_encode([
				'status' => 'success',
				'message' => 'Account permanently deleted',
				'code' => 200,
				'data' => [
					'user_id' => $user_id,
					'deleted_at' => date('Y-m-d H:i:s')
				]
			]);

		} catch (Exception $e) {
			$this->db->trans_rollback();

			error_log('Account deletion error: ' . $e->getMessage());

			echo json_encode([
				'status' => 'error',
				'message' => 'Account deletion failed. Please try again later.',
				'code' => 500
			]);
		}
	}
}

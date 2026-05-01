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

class Admin_dashboard extends CI_Controller
{
	// 	public function __construct()
// {
//     parent::__construct();

	//     $this->load->library('session');
//     $this->load->helper('url');
//     $this->load->database();

	//     // ✅ Allow API without admin session
//     if ($this->router->fetch_method() === 'api_auditions') {
//         return;
//     }

	//     // 🔐 Admin Auth Guard
//     if (!$this->session->userdata('admin_logged_in')) {
//         redirect('admin');
//         exit;
//     }
// }


	/* ================= DASHBOARD ================= */

	public function __construct()
	{
		parent::__construct();

		$this->load->library('session');
		$this->load->helper('url');
		$this->load->database();

		// ✅ API methods that should bypass admin login
		$public_api_methods = [
			'api_auditions',
			'api_get_audition',
			'api_social_links',
			'Pages',
			'api_update_audition',
		];

		if (in_array($this->router->fetch_method(), $public_api_methods)) {
			return;
		}
		if (
			$this->router->fetch_method() === 'plans' &&
			$this->input->get_request_header('Accept') === 'application/json'
		) {
			return;
		}
		$api_methods = ['getTerms', 'getPrivacy', 'getContact', 'getAbout', 'getFAQ'];

		if (in_array($this->router->fetch_method(), $api_methods)) {
			return;
		}


		// 🔐 Admin Auth Guard
		if (!$this->session->userdata('admin_logged_in')) {
			redirect('admin');
			exit;
		}
	}


	// public function __construct()
// {
//     parent::__construct();

	//     $this->load->library('session');
//     $this->load->helper('url');
//     $this->load->database();

	//     // ✅ Allow plans() as API when JSON is requested
	// if (
	//     $this->router->fetch_method() === 'plans' &&
	//     $this->input->get_request_header('Accept') === 'application/json'
	// ) {
	//     return;
	// }

	//     // 🔐 Admin Auth Guard
//     if (!$this->session->userdata('admin_logged_in')) {
//         redirect('admin');
//         exit;
//     }
// }


	public function index()
	{
		$data = [
			'title' => 'Admin Dashboard',
			'page' => 'dashboard',

			'total_users' => $this->db->count_all('users'),
			'total_auditions' => $this->db->count_all('music_audition_applications'),
			'total_plans' => $this->db->count_all('plans'),
			'total_blogs' => $this->db->count_all('blogs'),
			'total_categories' => $this->db->count_all('categories'),
			'total_testimonials' => $this->db->count_all('testimonials'),
			'total_application' => $this->db->count_all('auditions'),


		];

		$this->load->view('admin/layouts/dashboard', $data);
	}

	/* ================= USERS ================= */
	public function users()
	{
		$data = [
			'title' => 'Manage Users',
			'page' => 'users',
			'users' => $this->db->order_by('created_at', 'DESC')->get('users')->result()
		];

		$this->load->view('admin/layouts/dashboard', $data);
	}

	/* ================= APPLICATIONS ================= */
	// public function music_auditions()
	// {
	// 	$data = [
	// 		'title' => 'Audition Applications',
	// 		'page' => 'applications',
	// 		'applications' => $this->db
	// 			->order_by('created_at', 'DESC')
	// 			->get('music_audition_applications')
	// 			->result()
	// 	];
	// 	$this->load->view('admin/layouts/dashboard', $data);
	// }


	public function music_auditions()
	{
		// Get category from query string
		$category = $this->input->get('category') ?: 'all';

		// Define the fixed categories
		$fixed_categories = [
			'Acting',
			'Signing',
			'Music',
			'Dancing'
		];

		// Start building the all_categories array
		$all_categories = [
			'all' => 'All Applications',
		];

		// Add fixed categories
		foreach ($fixed_categories as $cat) {
			$all_categories[strtolower($cat)] = $cat;
		}

		// Add "other" category
		$all_categories['other'] = 'Other';

		// Start building query for applications
		$this->db->from('music_audition_applications');

		// Apply category filter if not 'all'
		if ($category !== 'all') {
			if ($category === 'other') {
				// For "other" category, show applications that are NOT in fixed categories
				$this->db->where_not_in('LOWER(category)', array_map('strtolower', $fixed_categories));
			} else {
				// For specific category, match exactly (case-insensitive)
				$this->db->where('LOWER(category)', strtolower($category));
			}
		}

		// Get applications
		$applications = $this->db->order_by('created_at', 'DESC')->get()->result();

		// Get category counts
		$category_counts = [];

		// Count for "all"
		$this->db->from('music_audition_applications');
		$category_counts['all'] = $this->db->count_all_results();

		// Count for fixed categories
		foreach ($fixed_categories as $cat) {
			$this->db->where('LOWER(category)', strtolower($cat));
			$category_counts[strtolower($cat)] = $this->db->count_all_results('music_audition_applications');
		}

		// Count for "other" category
		$this->db->from('music_audition_applications');
		$this->db->where_not_in('LOWER(category)', array_map('strtolower', $fixed_categories));
		$category_counts['other'] = $this->db->count_all_results();

		$data = [
			'title' => 'Audition Applications',
			'page' => 'applications',
			'applications' => $applications,
			'current_category' => $category,
			'all_categories' => $all_categories,
			'category_counts' => $category_counts,
			'fixed_categories' => $fixed_categories
		];

		$this->load->view('admin/layouts/dashboard', $data);
	}


	/**
	 * Simple category determination
	 */
	private function _determineCategory($app)
	{
		$audition_place = strtolower($app->audition_place ?? '');
		$experience = strtolower($app->singing_experience ?? '');

		// Check for Acting
		$acting_keywords = ['acting', 'actor', 'actress', 'film', 'movie', 'drama', 'theatre', 'stage'];
		foreach ($acting_keywords as $keyword) {
			if (strpos($audition_place, $keyword) !== false || strpos($experience, $keyword) !== false) {
				return 'Acting';
			}
		}

		// Check for Singing (default for city names)
		$singing_keywords = ['sing', 'song', 'vocal', 'music', 'singer', 'melody', 'voice', 'chorus'];
		$cities = ['mumbai', 'delhi', 'kolkata', 'chennai', 'bangalore', 'hyderabad', 'ahmedabad', 'pune'];

		foreach ($singing_keywords as $keyword) {
			if (strpos($audition_place, $keyword) !== false || strpos($experience, $keyword) !== false) {
				return 'Singing';
			}
		}

		// If it's a city, default to Singing
		if (in_array($audition_place, $cities)) {
			return 'Singing';
		}

		// Check for Dancing
		$dancing_keywords = ['danc', 'dancer', 'choreography', 'dance', 'movement', 'ballet'];
		foreach ($dancing_keywords as $keyword) {
			if (strpos($audition_place, $keyword) !== false || strpos($experience, $keyword) !== false) {
				return 'Dancing';
			}
		}

		return 'other';
	}




	// View Application Details
	public function view_application($id)
	{
		$this->load->helper('form');

		$application = $this->db->where('id', $id)->get('music_audition_applications')->row();

		if (!$application) {
			$this->session->set_flashdata('error', 'Application not found!');
			redirect('admin/music-auditions');
		}
		$all_fields = [];
		if ($application) {
			$all_fields = array_keys((array) $application);
		}

		$data = [
			'title' => 'View Application - ' . $application->full_name,
			'page' => 'view_application',
			'app' => $application,
			'all_fields' => $all_fields // Pass all field names to view
		];

		$this->load->view('admin/layouts/dashboard', $data);
	}


	// Edit Application Form
	public function edit_application($id)
	{
		$this->load->helper('form');

		$application = $this->db->where('id', $id)->get('music_audition_applications')->row();

		if (!$application) {
			$this->session->set_flashdata('error', 'Application not found!');
			redirect('admin/music-auditions');
		}

		$data = [
			'title' => 'Edit Application - ' . $application->full_name,
			'page' => 'edit_application',
			'app' => $application
		];

		$this->load->view('admin/layouts/dashboard', $data);
	}


	// Update Application (POST)
	public function update_application($id)
	{
		$this->load->helper('form');
		$this->load->library('form_validation');

		$current_app = $this->db->where('id', $id)->get('music_audition_applications')->row();

		if (!$current_app) {
			$this->session->set_flashdata('error', 'Application not found!');
			redirect('admin/music-auditions');
		}

		$this->form_validation->set_rules('application_status', 'Status', 'required|in_list[pending,reviewed,approved,rejected]');
		$this->form_validation->set_rules('admin_notes', 'Admin Notes', 'trim');

		if ($this->form_validation->run() == FALSE) {
			$data = [
				'title' => 'Edit Application - ' . $current_app->full_name,
				'page' => 'edit_application',
				'app' => $current_app
			];
			$this->load->view('admin/layouts/dashboard', $data);
			return;
		}

		$updateData = [
			'application_status' => $this->input->post('application_status', TRUE),
			'admin_notes' => $this->input->post('admin_notes', TRUE),
			'updated_at' => date('Y-m-d H:i:s')
		];

		$this->db->where('id', $id);

		if ($this->db->update('music_audition_applications', $updateData)) {
			$this->session->set_flashdata('success', '<div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 4px; border: 1px solid #c3e6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-check-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Application updated successfully!</div>
            </div>');
		} else {
			$this->session->set_flashdata('error', '<div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; border: 1px solid #f5c6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-times-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Failed to update application.</div>
            </div>');
		}

		redirect('admin/music-auditions');
	}

	// Delete Application
	public function delete_application($id)
	{
		$application = $this->db->where('id', $id)->get('music_audition_applications')->row();

		if (!$application) {
			$this->session->set_flashdata('error', 'Application not found!');
			redirect('admin/music-auditions');
		}

		if ($this->db->where('id', $id)->delete('music_audition_applications')) {
			$this->session->set_flashdata('success', '<div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 4px; border: 1px solid #c3e6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-check-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Application deleted successfully!</div>
            </div>');
		} else {
			$this->session->set_flashdata('error', '<div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; border: 1px solid #f5c6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-times-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Failed to delete application.</div>
            </div>');
		}

		redirect('admin/music-auditions');
	}


	/* ================= PLANS ================= */
	// public function plans()
	// {
	// 	$data = [
	// 		'title' => 'Manage Plans',
	// 		'page' => 'plans',
	// 		'plans' => $this->db->order_by('created_at', 'DESC')->get('plans')->result()
	// 	];

	// 	$this->load->view('admin/layouts/dashboard', $data);
	// }

	public function plans()
	{
		$plans = $this->db
			->order_by('created_at', 'DESC')
			->get('plans')
			->result();

		// JSON response for API
		if ($this->input->get_request_header('Accept') === 'application/json') {
			header('Content-Type: application/json');
			echo json_encode([
				'status' => 'success',
				'data' => $plans
			]);
			return;
		}

		// HTML response for browser
		$data = [
			'title' => 'Manage Plans',
			'page' => 'plans',
			'plans' => $plans
		];

		$this->load->view('admin/layouts/dashboard', $data);
	}


	// Plans List


	// Create Plan Form
	public function plan_create()
	{
		$this->load->helper('form');
		$data = [
			'title' => 'Create New Plan',
			'page' => 'plan_create'
		];
		$this->load->view('admin/layouts/dashboard', $data);
	}

	// Store Plan (POST)
	public function plan_store()
	{
		$this->load->helper('form');
		$this->load->library('form_validation');

		// Validation rules
		$this->form_validation->set_rules('title', 'Plan Title', 'required|trim|min_length[3]|max_length[100]');
		$this->form_validation->set_rules('currency', 'Currency Name', 'trim|max_length[50]');
		$this->form_validation->set_rules('currency_code', 'Currency Code', 'trim|max_length[10]');
		$this->form_validation->set_rules('price', 'Price', 'required|numeric|greater_than_equal_to[0]');
		$this->form_validation->set_rules('days', 'Days', 'integer|greater_than[0]');
		$this->form_validation->set_rules('duration_days', 'Duration Days', 'required|integer|greater_than[0]');
		$this->form_validation->set_rules('details', 'Details', 'trim');
		$this->form_validation->set_rules('description', 'Description', 'trim');
		$this->form_validation->set_rules('status', 'Status', 'required|in_list[active,inactive]');
		$this->form_validation->set_rules('type', 'Plan Type', 'trim|max_length[50]');

		if ($this->form_validation->run() == FALSE) {
			$data = [
				'title' => 'Create New Plan',
				'page' => 'plan_create'
			];
			$this->load->view('admin/layouts/dashboard', $data);
			return;
		}

		$insertData = [
			'title' => $this->input->post('title', TRUE),
			'currency' => $this->input->post('currency', TRUE),
			'currency_code' => $this->input->post('currency_code', TRUE),
			'price' => $this->input->post('price', TRUE),
			'days' => $this->input->post('days', TRUE) ?: 0,
			'duration_days' => $this->input->post('duration_days', TRUE),
			'details' => $this->input->post('details', TRUE),
			'description' => $this->input->post('description', TRUE),
			'status' => $this->input->post('status'),
			'type' => $this->input->post('type', TRUE),
			'created_at' => date('Y-m-d H:i:s')
		];

		if ($this->db->insert('plans', $insertData)) {
			$this->session->set_flashdata(
				'success',
				'<div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 4px; border: 1px solid #c3e6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-check-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Plan created successfully!</div>
            </div>'
			);
		} else {
			$this->session->set_flashdata(
				'error',
				'<div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; border: 1px solid #f5c6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-times-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Failed to create plan.</div>
            </div>'
			);
		}

		redirect('admin/plans');
	}

	// Edit Plan Form
	public function plan_edit($id)
	{
		$this->load->helper('form');
		$plan = $this->db->where('id', $id)->get('plans')->row();

		if (!$plan) {
			$this->session->set_flashdata('error', 'Plan not found!');
			redirect('admin/plans');
		}

		$data = [
			'title' => 'Edit Plan - ' . $plan->title,
			'page' => 'plan_edit',
			'plan' => $plan
		];
		$this->load->view('admin/layouts/dashboard', $data);
	}

	// Update Plan (POST)
	public function plan_update($id)
	{
		$this->load->helper('form');
		$this->load->library('form_validation');

		$plan = $this->db->where('id', $id)->get('plans')->row();

		if (!$plan) {
			$this->session->set_flashdata('error', 'Plan not found!');
			redirect('admin/plans');
		}

		// Validation rules
		$this->form_validation->set_rules('title', 'Plan Title', 'required|trim|min_length[3]|max_length[100]');
		$this->form_validation->set_rules('currency', 'Currency Name', 'trim|max_length[50]');
		$this->form_validation->set_rules('currency_code', 'Currency Code', 'trim|max_length[10]');
		$this->form_validation->set_rules('price', 'Price', 'required|numeric|greater_than_equal_to[0]');
		$this->form_validation->set_rules('days', 'Days', 'integer|greater_than[0]');
		$this->form_validation->set_rules('duration_days', 'Duration Days', 'required|integer|greater_than[0]');
		$this->form_validation->set_rules('details', 'Details', 'trim');
		$this->form_validation->set_rules('description', 'Description', 'trim');
		$this->form_validation->set_rules('status', 'Status', 'required|in_list[active,inactive]');
		$this->form_validation->set_rules('type', 'Plan Type', 'trim|max_length[50]');

		if ($this->form_validation->run() == FALSE) {
			$data = [
				'title' => 'Edit Plan - ' . $plan->title,
				'page' => 'plan_edit',
				'plan' => $plan
			];
			$this->load->view('admin/layouts/dashboard', $data);
			return;
		}

		$updateData = [
			'title' => $this->input->post('title', TRUE),
			'currency' => $this->input->post('currency', TRUE),
			'currency_code' => $this->input->post('currency_code', TRUE),
			'price' => $this->input->post('price', TRUE),
			'days' => $this->input->post('days', TRUE) ?: 0,
			'duration_days' => $this->input->post('duration_days', TRUE),
			'details' => $this->input->post('details', TRUE),
			'description' => $this->input->post('description', TRUE),
			'status' => $this->input->post('status'),
			'type' => $this->input->post('type', TRUE),
			'updated_at' => date('Y-m-d H:i:s')
		];

		$this->db->where('id', $id);

		if ($this->db->update('plans', $updateData)) {
			$this->session->set_flashdata(
				'success',
				'<div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 4px; border: 1px solid #c3e6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-check-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Plan updated successfully!</div>
            </div>'
			);
		} else {
			$this->session->set_flashdata(
				'error',
				'<div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; border: 1px solid #f5c6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-times-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Failed to update plan.</div>
            </div>'
			);
		}

		redirect('admin/plans');
	}

	// Delete Plan
	public function plan_delete($id)
	{
		$plan = $this->db->where('id', $id)->get('plans')->row();

		if (!$plan) {
			$this->session->set_flashdata('error', 'Plan not found!');
			redirect('admin/plans');
		}

		if ($this->db->where('id', $id)->delete('plans')) {
			$this->session->set_flashdata(
				'success',
				'<div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 4px; border: 1px solid #c3e6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-check-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Plan deleted successfully!</div>
            </div>'
			);
		} else {
			$this->session->set_flashdata(
				'error',
				'<div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; border: 1px solid #f5c6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-times-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Failed to delete plan.</div>
            </div>'
			);
		}

		redirect('admin/plans');
	}

	// Delete Plan

	/* ================= BLOGS ================= */
	public function blogs()
	{
		$data = [
			'title' => 'Manage Blogs',
			'page' => 'blogs',
			'blogs' => $this->db->order_by('created_at', 'DESC')->get('blogs')->result()
		];

		$this->load->view('admin/layouts/dashboard', $data);
	}


	// Create Blog Form
	public function blog_create()
	{
		$this->load->helper('form');

		// Get categories for dropdown
		$categories = $this->db->order_by('name')->get('blog_categories')->result();

		$data = [
			'title' => 'Create New Blog',
			'page' => 'blog_create',
			'categories' => $categories
		];
		$this->load->view('admin/layouts/dashboard', $data);
	}

	// Store Blog (POST)
	public function blog_store()
	{
		$this->load->helper(['form', 'text', 'url']);
		$this->load->library('form_validation');

		// Validation rules
		$this->form_validation->set_rules('title', 'Title', 'required|trim|min_length[3]|max_length[200]');
		$this->form_validation->set_rules('category_id', 'Category', 'required|integer');
		$this->form_validation->set_rules('details', 'Content', 'required|trim');
		$this->form_validation->set_rules('author', 'Author', 'trim|max_length[100]');
		$this->form_validation->set_rules('source', 'Source', 'trim|max_length[200]');
		$this->form_validation->set_rules('status', 'Status', 'required|in_list[draft,published]');
		$this->form_validation->set_rules('meta_tag', 'Meta Tags', 'trim');
		$this->form_validation->set_rules('meta_description', 'Meta Description', 'trim|max_length[300]');
		$this->form_validation->set_rules('tags', 'Tags', 'trim');
		$this->form_validation->set_rules('job_type', 'Job Type', 'trim|max_length[100]');
		$this->form_validation->set_rules('salary_range', 'Salary Range', 'trim|max_length[100]');
		$this->form_validation->set_rules('experience_level', 'Experience Level', 'trim|max_length[100]');
		$this->form_validation->set_rules('education_level', 'Education Level', 'trim|max_length[100]');
		$this->form_validation->set_rules('vacancies', 'Vacancies', 'integer|greater_than_equal_to[0]');
		$this->form_validation->set_rules('location', 'Location', 'trim|max_length[200]');
		$this->form_validation->set_rules('company_name', 'Company Name', 'trim|max_length[200]');
		$this->form_validation->set_rules('company_website', 'Company Website', 'trim|valid_url');
		$this->form_validation->set_rules('is_featured', 'Featured', 'in_list[0,1]');

		if ($this->form_validation->run() == FALSE) {
			// Get categories for dropdown
			$categories = $this->db->order_by('name')->get('blog_categories')->result();

			$data = [
				'title' => 'Create New Blog',
				'page' => 'blog_create',
				'categories' => $categories
			];
			$this->load->view('admin/layouts/dashboard', $data);
			return;
		}

		// Generate slug from title
		$slug = url_title($this->input->post('title', TRUE), '-', TRUE);

		// Handle file upload for photo
		$photo_name = '';
		if (isset($_FILES['photo']) && $_FILES['photo']['name']) {
			$config['upload_path'] = './uploads/blogs/';
			$config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
			$config['max_size'] = 2048; // 2MB
			$config['encrypt_name'] = TRUE;

			$this->load->library('upload', $config);

			if ($this->upload->do_upload('photo')) {
				$upload_data = $this->upload->data();
				$photo_name = $upload_data['file_name'];
			}
		}

		$insertData = [
			'title' => $this->input->post('title', TRUE),
			'slug' => $slug,
			'category_id' => $this->input->post('category_id', TRUE),
			'details' => $this->input->post('details', TRUE),
			'photo' => $photo_name,
			'author' => $this->input->post('author', TRUE),
			'source' => $this->input->post('source', TRUE),
			'status' => $this->input->post('status'),
			'meta_tag' => $this->input->post('meta_tag', TRUE),
			'meta_description' => $this->input->post('meta_description', TRUE),
			'tags' => $this->input->post('tags', TRUE),
			'job_type' => $this->input->post('job_type', TRUE),
			'salary_range' => $this->input->post('salary_range', TRUE),
			'experience_level' => $this->input->post('experience_level', TRUE),
			'education_level' => $this->input->post('education_level', TRUE),
			'application_deadline' => $this->input->post('application_deadline') ? date('Y-m-d', strtotime($this->input->post('application_deadline'))) : NULL,
			'vacancies' => $this->input->post('vacancies', TRUE) ?: 0,
			'location' => $this->input->post('location', TRUE),
			'company_name' => $this->input->post('company_name', TRUE),
			'company_website' => $this->input->post('company_website', TRUE),
			'is_featured' => $this->input->post('is_featured') ? 1 : 0,
			'created_at' => date('Y-m-d H:i:s')
		];

		if ($this->db->insert('blogs', $insertData)) {
			$this->session->set_flashdata(
				'success',
				'<div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 4px; border: 1px solid #c3e6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-check-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Blog created successfully!</div>
            </div>'
			);
		} else {
			$this->session->set_flashdata(
				'error',
				'<div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; border: 1px solid #f5c6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-times-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Failed to create blog.</div>
            </div>'
			);
		}

		redirect('admin/blogs');
	}

	// View Blog
	public function blog_view($id)
	{
		$this->load->helper('form');

		$blog = $this->db->where('id', $id)->get('blogs')->row();

		if (!$blog) {
			$this->session->set_flashdata('error', 'Blog not found!');
			redirect('admin/blogs');
		}

		// Get category name
		$category = $this->db->where('id', $blog->category_id)->get('blog_categories')->row();
		$blog->category_name = $category ? $category->name : 'Uncategorized';

		$data = [
			'title' => 'View Blog - ' . $blog->title,
			'page' => 'blog_view',
			'blog' => $blog
		];
		$this->load->view('admin/layouts/dashboard', $data);
	}

	// Edit Blog Form
	public function blog_edit($id)
	{

		$this->load->helper('form');

		$blog = $this->db->where('id', $id)->get('blogs')->row();

		if (!$blog) {
			$this->session->set_flashdata('error', 'Blog not found!');
			redirect('admin/blogs');
		}

		// Get categories for dropdown
		$categories = $this->db->order_by('name')->get('blog_categories')->result();

		$data = [
			'title' => 'Edit Blog - ' . $blog->title,
			'page' => 'blog_edit',
			'blog' => $blog,
			'categories' => $categories
		];
		$this->load->view('admin/layouts/dashboard', $data);
	}

	// Update Blog (POST)
	public function blog_update($id)
	{
		$this->load->helper(['form', 'text', 'url']);
		$this->load->library('form_validation');

		$blog = $this->db->where('id', $id)->get('blogs')->row();

		if (!$blog) {
			$this->session->set_flashdata('error', 'Blog not found!');
			redirect('admin/blogs');
		}

		// Validation rules
		$this->form_validation->set_rules('title', 'Title', 'required|trim|min_length[3]|max_length[200]');
		$this->form_validation->set_rules('category_id', 'Category', 'required|integer');
		$this->form_validation->set_rules('details', 'Content', 'required|trim');
		$this->form_validation->set_rules('author', 'Author', 'trim|max_length[100]');
		$this->form_validation->set_rules('source', 'Source', 'trim|max_length[200]');
		$this->form_validation->set_rules('status', 'Status', 'required|in_list[draft,published]');
		$this->form_validation->set_rules('meta_tag', 'Meta Tags', 'trim');
		$this->form_validation->set_rules('meta_description', 'Meta Description', 'trim|max_length[300]');
		$this->form_validation->set_rules('tags', 'Tags', 'trim');
		$this->form_validation->set_rules('job_type', 'Job Type', 'trim|max_length[100]');
		$this->form_validation->set_rules('salary_range', 'Salary Range', 'trim|max_length[100]');
		$this->form_validation->set_rules('experience_level', 'Experience Level', 'trim|max_length[100]');
		$this->form_validation->set_rules('education_level', 'Education Level', 'trim|max_length[100]');
		$this->form_validation->set_rules('vacancies', 'Vacancies', 'integer|greater_than_equal_to[0]');
		$this->form_validation->set_rules('location', 'Location', 'trim|max_length[200]');
		$this->form_validation->set_rules('company_name', 'Company Name', 'trim|max_length[200]');
		$this->form_validation->set_rules('company_website', 'Company Website', 'trim|valid_url');
		$this->form_validation->set_rules('is_featured', 'Featured', 'in_list[0,1]');

		if ($this->form_validation->run() == FALSE) {
			// Get categories for dropdown
			$categories = $this->db->order_by('name')->get('blog_categories')->result();

			$data = [
				'title' => 'Edit Blog - ' . $blog->title,
				'page' => 'blog_edit',
				'blog' => $blog,
				'categories' => $categories
			];
			$this->load->view('admin/layouts/dashboard', $data);
			return;
		}

		// Generate new slug if title changed
		$slug = $blog->slug;
		if ($this->input->post('title', TRUE) != $blog->title) {
			$slug = url_title($this->input->post('title', TRUE), '-', TRUE);
		}

		// Handle file upload for photo
		$photo_name = $blog->photo;
		if (isset($_FILES['photo']) && $_FILES['photo']['name']) {
			$config['upload_path'] = './uploads/blogs/';
			$config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
			$config['max_size'] = 2048; // 2MB
			$config['encrypt_name'] = TRUE;

			$this->load->library('upload', $config);

			if ($this->upload->do_upload('photo')) {
				// Delete old photo if exists
				if ($blog->photo && file_exists('./uploads/blogs/' . $blog->photo)) {
					unlink('./uploads/blogs/' . $blog->photo);
				}

				$upload_data = $this->upload->data();
				$photo_name = $upload_data['file_name'];
			}
		}

		$updateData = [
			'title' => $this->input->post('title', TRUE),
			'slug' => $slug,
			'category_id' => $this->input->post('category_id', TRUE),
			'details' => $this->input->post('details', TRUE),
			'photo' => $photo_name,
			'author' => $this->input->post('author', TRUE),
			'source' => $this->input->post('source', TRUE),
			'status' => $this->input->post('status'),
			'meta_tag' => $this->input->post('meta_tag', TRUE),
			'meta_description' => $this->input->post('meta_description', TRUE),
			'tags' => $this->input->post('tags', TRUE),
			'job_type' => $this->input->post('job_type', TRUE),
			'salary_range' => $this->input->post('salary_range', TRUE),
			'experience_level' => $this->input->post('experience_level', TRUE),
			'education_level' => $this->input->post('education_level', TRUE),
			'application_deadline' => $this->input->post('application_deadline') ? date('Y-m-d', strtotime($this->input->post('application_deadline'))) : NULL,
			'vacancies' => $this->input->post('vacancies', TRUE) ?: 0,
			'location' => $this->input->post('location', TRUE),
			'company_name' => $this->input->post('company_name', TRUE),
			'company_website' => $this->input->post('company_website', TRUE),
			'is_featured' => $this->input->post('is_featured') ? 1 : 0,
			'updated_at' => date('Y-m-d H:i:s')
		];

		$this->db->where('id', $id);

		if ($this->db->update('blogs', $updateData)) {
			$this->session->set_flashdata(
				'success',
				'<div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 4px; border: 1px solid #c3e6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-check-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Blog updated successfully!</div>
            </div>'
			);
		} else {
			$this->session->set_flashdata(
				'error',
				'<div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; border: 1px solid #f5c6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-times-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Failed to update blog.</div>
            </div>'
			);
		}

		redirect('admin/blogs');
	}

	// Delete Blog
	public function blog_delete($id)
	{
		$blog = $this->db->where('id', $id)->get('blogs')->row();

		if (!$blog) {
			$this->session->set_flashdata('error', 'Blog not found!');
			redirect('admin/blogs');
		}

		// Delete photo if exists
		if ($blog->photo && file_exists('./uploads/blogs/' . $blog->photo)) {
			unlink('./uploads/blogs/' . $blog->photo);
		}

		if ($this->db->where('id', $id)->delete('blogs')) {
			$this->session->set_flashdata(
				'success',
				'<div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 4px; border: 1px solid #c3e6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-check-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Blog deleted successfully!</div>
            </div>'
			);
		} else {
			$this->session->set_flashdata(
				'error',
				'<div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; border: 1px solid #f5c6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-times-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Failed to delete blog.</div>
            </div>'
			);
		}

		redirect('admin/blogs');
	}

	/* ================= CATEGORIES ================= */
	// Categories List
	public function categories()
	{
		$data = [
			'title' => 'Manage Categories',
			'page' => 'categories',
			'categories' => $this->db->order_by('created_at', 'DESC')->get('categories')->result()
		];
		$this->load->view('admin/layouts/dashboard', $data);
	}

	// Create Category Form
	public function category_create()
	{
		$this->load->helper('form');
		$data = [
			'title' => 'Create New Category',
			'page' => 'category_create'
		];
		$this->load->view('admin/layouts/dashboard', $data);
	}

	// Store Category (POST)
	public function category_store()
	{
		$this->load->helper(['form', 'text']);
		$this->load->library('form_validation');

		// Validation rules
		$this->form_validation->set_rules('name', 'Category Name', 'required|trim|min_length[2]|max_length[100]|is_unique[categories.name]');
		$this->form_validation->set_rules('description', 'Description', 'trim|max_length[500]');
		$this->form_validation->set_rules('status', 'Status', 'required|in_list[active,inactive]');
		$this->form_validation->set_rules('featured', 'Featured', 'in_list[0,1]');

		if ($this->form_validation->run() == FALSE) {
			$data = [
				'title' => 'Create New Category',
				'page' => 'category_create'
			];
			$this->load->view('admin/layouts/dashboard', $data);
			return;
		}

		// Handle file upload for photo
		$photo_name = '';
		if (isset($_FILES['photo']) && $_FILES['photo']['name']) {
			$config['upload_path'] = './uploads/categories/';
			$config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
			$config['max_size'] = 2048; // 2MB
			$config['encrypt_name'] = TRUE;

			$this->load->library('upload', $config);

			if ($this->upload->do_upload('photo')) {
				$upload_data = $this->upload->data();
				$photo_name = $upload_data['file_name'];
			}
		}

		$insertData = [
			'name' => $this->input->post('name', TRUE),
			'description' => $this->input->post('description', TRUE),
			'featured' => $this->input->post('featured') ? 1 : 0,
			'status' => $this->input->post('status'),
			'photo' => $photo_name,
			'created_at' => date('Y-m-d H:i:s')
		];

		if ($this->db->insert('categories', $insertData)) {
			$this->session->set_flashdata(
				'success',
				'<div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 4px; border: 1px solid #c3e6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-check-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Category created successfully!</div>
            </div>'
			);
		} else {
			$this->session->set_flashdata(
				'error',
				'<div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; border: 1px solid #f5c6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-times-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Failed to create category.</div>
            </div>'
			);
		}

		redirect('admin/categories');
	}

	// Edit Category Form
	public function category_edit($id)
	{
		$this->load->helper('form');
		$category = $this->db->where('id', $id)->get('categories')->row();

		if (!$category) {
			$this->session->set_flashdata('error', 'Category not found!');
			redirect('admin/categories');
		}

		$data = [
			'title' => 'Edit Category - ' . $category->name,
			'page' => 'category_edit',
			'category' => $category
		];
		$this->load->view('admin/layouts/dashboard', $data);
	}

	// Update Category (POST)
	public function category_update($id)
	{
		$this->load->helper(['form', 'text']);
		$this->load->library('form_validation');

		$category = $this->db->where('id', $id)->get('categories')->row();

		if (!$category) {
			$this->session->set_flashdata('error', 'Category not found!');
			redirect('admin/categories');
		}

		// Validation rules - check unique name only if changed
		$name_rule = 'required|trim|min_length[2]|max_length[100]';
		if ($this->input->post('name', TRUE) != $category->name) {
			$name_rule .= '|is_unique[categories.name]';
		}

		$this->form_validation->set_rules('name', 'Category Name', $name_rule);
		$this->form_validation->set_rules('description', 'Description', 'trim|max_length[500]');
		$this->form_validation->set_rules('status', 'Status', 'required|in_list[active,inactive]');
		$this->form_validation->set_rules('featured', 'Featured', 'in_list[0,1]');

		if ($this->form_validation->run() == FALSE) {
			$data = [
				'title' => 'Edit Category - ' . $category->name,
				'page' => 'category_edit',
				'category' => $category
			];
			$this->load->view('admin/layouts/dashboard', $data);
			return;
		}

		// Handle file upload for photo
		$photo_name = $category->photo;
		if (isset($_FILES['photo']) && $_FILES['photo']['name']) {
			$config['upload_path'] = './uploads/categories/';
			$config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
			$config['max_size'] = 2048; // 2MB
			$config['encrypt_name'] = TRUE;

			$this->load->library('upload', $config);

			if ($this->upload->do_upload('photo')) {
				// Delete old photo if exists
				if ($category->photo && file_exists('./uploads/categories/' . $category->photo)) {
					unlink('./uploads/categories/' . $category->photo);
				}

				$upload_data = $this->upload->data();
				$photo_name = $upload_data['file_name'];
			}
		}

		$updateData = [
			'name' => $this->input->post('name', TRUE),
			'description' => $this->input->post('description', TRUE),
			'featured' => $this->input->post('featured') ? 1 : 0,
			'status' => $this->input->post('status'),
			'photo' => $photo_name,
			'updated_at' => date('Y-m-d H:i:s')
		];

		$this->db->where('id', $id);

		if ($this->db->update('categories', $updateData)) {
			$this->session->set_flashdata(
				'success',
				'<div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 4px; border: 1px solid #c3e6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-check-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Category updated successfully!</div>
            </div>'
			);
		} else {
			$this->session->set_flashdata(
				'error',
				'<div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; border: 1px solid #f5c6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-times-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Failed to update category.</div>
            </div>'
			);
		}

		redirect('admin/categories');
	}

	// Delete Category
	public function category_delete($id)
	{
		$category = $this->db->where('id', $id)->get('categories')->row();

		if (!$category) {
			$this->session->set_flashdata('error', 'Category not found!');
			redirect('admin/categories');
		}

		// Check if category is being used in blogs
		$blog_count = $this->db->where('category_id', $id)->count_all_results('blogs');
		if ($blog_count > 0) {
			$this->session->set_flashdata(
				'error',
				'<div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; border: 1px solid #f5c6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-times-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Cannot delete category! It is being used by ' . $blog_count . ' blog(s).</div>
            </div>'
			);
			redirect('admin/categories');
		}

		// Delete photo if exists
		if ($category->photo && file_exists('./uploads/categories/' . $category->photo)) {
			unlink('./uploads/categories/' . $category->photo);
		}

		if ($this->db->where('id', $id)->delete('categories')) {
			$this->session->set_flashdata(
				'success',
				'<div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 4px; border: 1px solid #c3e6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-check-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Category deleted successfully!</div>
            </div>'
			);
		} else {
			$this->session->set_flashdata(
				'error',
				'<div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; border: 1px solid #f5c6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-times-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Failed to delete category.</div>
            </div>'
			);
		}

		redirect('admin/categories');
	}

	/* ================= TESTIMONIALS ================= */
	// Testimonials List
	public function testimonials()
	{
		$data = [
			'title' => 'Manage Testimonials',
			'page' => 'testimonials',
			'testimonials' => $this->db->order_by('rank')->order_by('created_at', 'DESC')->get('testimonials')->result()
		];
		$this->load->view('admin/layouts/dashboard', $data);
	}

	// Create Testimonial Form
	public function testimonial_create()
	{
		$this->load->helper('form');
		$data = [
			'title' => 'Create New Testimonial',
			'page' => 'testimonial_create'
		];
		$this->load->view('admin/layouts/dashboard', $data);
	}

	// Store Testimonial (POST)
	public function testimonial_store()
	{
		$this->load->helper('form');
		$this->load->library('form_validation');

		// Validation rules
		$this->form_validation->set_rules('name', 'Name', 'required|trim|min_length[2]|max_length[100]');
		$this->form_validation->set_rules('designation', 'Designation', 'trim|max_length[100]');
		$this->form_validation->set_rules('comment', 'Short Comment', 'trim|max_length[200]');
		$this->form_validation->set_rules('details', 'Details/Message', 'trim');
		$this->form_validation->set_rules('rank', 'Rank/Order', 'integer|greater_than_equal_to[0]');
		$this->form_validation->set_rules('status', 'Status', 'required|in_list[active,inactive]');

		if ($this->form_validation->run() == FALSE) {
			$data = [
				'title' => 'Create New Testimonial',
				'page' => 'testimonial_create'
			];
			$this->load->view('admin/layouts/dashboard', $data);
			return;
		}

		// Handle file upload for photo/image
		$photo_name = '';
		if (isset($_FILES['photo']) && $_FILES['photo']['name']) {
			$config['upload_path'] = './uploads/testimonials/';
			$config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
			$config['max_size'] = 2048; // 2MB
			$config['encrypt_name'] = TRUE;

			$this->load->library('upload', $config);

			if ($this->upload->do_upload('photo')) {
				$upload_data = $this->upload->data();
				$photo_name = $upload_data['file_name'];
			}
		}

		$insertData = [
			'name' => $this->input->post('name', TRUE),
			'designation' => $this->input->post('designation', TRUE),
			'photo' => $photo_name,
			'image' => $photo_name, // Using same photo for both fields
			'rank' => $this->input->post('rank', TRUE) ?: 0,
			'comment' => $this->input->post('comment', TRUE),
			'details' => $this->input->post('details', TRUE),
			'status' => $this->input->post('status'),
			'created_at' => date('Y-m-d H:i:s')
		];

		if ($this->db->insert('testimonials', $insertData)) {
			$this->session->set_flashdata(
				'success',
				'<div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 4px; border: 1px solid #c3e6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-check-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Testimonial created successfully!</div>
            </div>'
			);
		} else {
			$this->session->set_flashdata(
				'error',
				'<div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; border: 1px solid #f5c6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-times-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Failed to create testimonial.</div>
            </div>'
			);
		}

		redirect('admin/testimonials');
	}

	// Edit Testimonial Form
	public function testimonial_edit($id)
	{
		$this->load->helper('form');
		$testimonial = $this->db->where('id', $id)->get('testimonials')->row();

		if (!$testimonial) {
			$this->session->set_flashdata('error', 'Testimonial not found!');
			redirect('admin/testimonials');
		}

		$data = [
			'title' => 'Edit Testimonial - ' . $testimonial->name,
			'page' => 'testimonial_edit',
			'testimonial' => $testimonial
		];
		$this->load->view('admin/layouts/dashboard', $data);
	}

	// Update Testimonial (POST)
	public function testimonial_update($id)
	{
		$this->load->helper('form');
		$this->load->library('form_validation');

		$testimonial = $this->db->where('id', $id)->get('testimonials')->row();

		if (!$testimonial) {
			$this->session->set_flashdata('error', 'Testimonial not found!');
			redirect('admin/testimonials');
		}

		// Validation rules
		$this->form_validation->set_rules('name', 'Name', 'required|trim|min_length[2]|max_length[100]');
		$this->form_validation->set_rules('designation', 'Designation', 'trim|max_length[100]');
		$this->form_validation->set_rules('comment', 'Short Comment', 'trim|max_length[200]');
		$this->form_validation->set_rules('details', 'Details/Message', 'trim');
		$this->form_validation->set_rules('rank', 'Rank/Order', 'integer|greater_than_equal_to[0]');
		$this->form_validation->set_rules('status', 'Status', 'required|in_list[active,inactive]');

		if ($this->form_validation->run() == FALSE) {
			$data = [
				'title' => 'Edit Testimonial - ' . $testimonial->name,
				'page' => 'testimonial_edit',
				'testimonial' => $testimonial
			];
			$this->load->view('admin/layouts/dashboard', $data);
			return;
		}

		// Handle file upload for photo/image
		$photo_name = $testimonial->photo;
		if (isset($_FILES['photo']) && $_FILES['photo']['name']) {
			$config['upload_path'] = './uploads/testimonials/';
			$config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
			$config['max_size'] = 2048; // 2MB
			$config['encrypt_name'] = TRUE;

			$this->load->library('upload', $config);

			if ($this->upload->do_upload('photo')) {
				// Delete old photo if exists
				if ($testimonial->photo && file_exists('./uploads/testimonials/' . $testimonial->photo)) {
					unlink('./uploads/testimonials/' . $testimonial->photo);
				}

				$upload_data = $this->upload->data();
				$photo_name = $upload_data['file_name'];
			}
		}

		$updateData = [
			'name' => $this->input->post('name', TRUE),
			'designation' => $this->input->post('designation', TRUE),
			'photo' => $photo_name,
			'image' => $photo_name, // Using same photo for both fields
			'rank' => $this->input->post('rank', TRUE) ?: 0,
			'comment' => $this->input->post('comment', TRUE),
			'details' => $this->input->post('details', TRUE),
			'status' => $this->input->post('status'),
			'updated_at' => date('Y-m-d H:i:s')
		];

		$this->db->where('id', $id);

		if ($this->db->update('testimonials', $updateData)) {
			$this->session->set_flashdata(
				'success',
				'<div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 4px; border: 1px solid #c3e6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-check-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Testimonial updated successfully!</div>
            </div>'
			);
		} else {
			$this->session->set_flashdata(
				'error',
				'<div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; border: 1px solid #f5c6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-times-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Failed to update testimonial.</div>
            </div>'
			);
		}

		redirect('admin/testimonials');
	}

	// Delete Testimonial
	public function testimonial_delete($id)
	{
		$testimonial = $this->db->where('id', $id)->get('testimonials')->row();

		if (!$testimonial) {
			$this->session->set_flashdata('error', 'Testimonial not found!');
			redirect('admin/testimonials');
		}

		// Delete photo if exists
		if ($testimonial->photo && file_exists('./uploads/testimonials/' . $testimonial->photo)) {
			unlink('./uploads/testimonials/' . $testimonial->photo);
		}

		if ($this->db->where('id', $id)->delete('testimonials')) {
			$this->session->set_flashdata(
				'success',
				'<div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 4px; border: 1px solid #c3e6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-check-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Testimonial deleted successfully!</div>
            </div>'
			);
		} else {
			$this->session->set_flashdata(
				'error',
				'<div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; border: 1px solid #f5c6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-times-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Failed to delete testimonial.</div>
            </div>'
			);
		}

		redirect('admin/testimonials');
	}

	/* ================= SETTINGS ================= */


	// Social Links List & Form
	public function social_settings()
	{
		$data = [
			'title' => 'Social Media Settings',
			'page' => 'social_settings',
			'social_links' => $this->db->order_by('name')->get('social_links')->result()
		];
		$this->load->view('admin/layouts/dashboard', $data);
	}

	// Add Social Link Form
	public function social_link_create()
	{
		$this->load->helper('form');
		$data = [
			'title' => 'Add New Social Link',
			'page' => 'social_link_create'
		];
		$this->load->view('admin/layouts/dashboard', $data);
	}

	// Store Social Link (POST)
	public function social_link_store()
	{
		$this->load->helper('form');
		$this->load->library('form_validation');

		// Validation rules
		$this->form_validation->set_rules('name', 'Platform Name', 'required|trim|min_length[2]|max_length[50]');
		$this->form_validation->set_rules('icon', 'Icon Class', 'trim|max_length[100]');
		$this->form_validation->set_rules('link', 'URL/Link', 'required|trim|valid_url');
		$this->form_validation->set_rules('status', 'Status', 'required|in_list[active,inactive]');

		if ($this->form_validation->run() == FALSE) {
			$data = [
				'title' => 'Add New Social Link',
				'page' => 'social_link_create'
			];
			$this->load->view('admin/layouts/dashboard', $data);
			return;
		}

		$insertData = [
			'name' => $this->input->post('name', TRUE),
			'icon' => $this->input->post('icon', TRUE),
			'link' => $this->input->post('link', TRUE),
			'status' => $this->input->post('status'),
			'created_at' => date('Y-m-d H:i:s')
		];

		if ($this->db->insert('social_links', $insertData)) {
			$this->session->set_flashdata(
				'success',
				'<div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 4px; border: 1px solid #c3e6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-check-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Social link added successfully!</div>
            </div>'
			);
		} else {
			$this->session->set_flashdata(
				'error',
				'<div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; border: 1px solid #f5c6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-times-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Failed to add social link.</div>
            </div>'
			);
		}

		redirect('admin/social-settings');
	}

	// Edit Social Link Form
	public function social_link_edit($id)
	{
		$this->load->helper('form');
		$link = $this->db->where('id', $id)->get('social_links')->row();

		if (!$link) {
			$this->session->set_flashdata('error', 'Social link not found!');
			redirect('admin/social-settings');
		}

		$data = [
			'title' => 'Edit Social Link - ' . $link->name,
			'page' => 'social_link_edit',
			'link' => $link
		];
		$this->load->view('admin/layouts/dashboard', $data);
	}

	// Update Social Link (POST)
	public function social_link_update($id)
	{
		$this->load->helper('form');
		$this->load->library('form_validation');

		$link = $this->db->where('id', $id)->get('social_links')->row();

		if (!$link) {
			$this->session->set_flashdata('error', 'Social link not found!');
			redirect('admin/social-settings');
		}

		// Validation rules
		$this->form_validation->set_rules('name', 'Platform Name', 'required|trim|min_length[2]|max_length[50]');
		$this->form_validation->set_rules('icon', 'Icon Class', 'trim|max_length[100]');
		$this->form_validation->set_rules('link', 'URL/Link', 'required|trim|valid_url');
		$this->form_validation->set_rules('status', 'Status', 'required|in_list[active,inactive]');

		if ($this->form_validation->run() == FALSE) {
			$data = [
				'title' => 'Edit Social Link - ' . $link->name,
				'page' => 'social_link_edit',
				'link' => $link
			];
			$this->load->view('admin/layouts/dashboard', $data);
			return;
		}

		$updateData = [
			'name' => $this->input->post('name', TRUE),
			'icon' => $this->input->post('icon', TRUE),
			'link' => $this->input->post('link', TRUE),
			'status' => $this->input->post('status'),
			'updated_at' => date('Y-m-d H:i:s')
		];

		$this->db->where('id', $id);

		if ($this->db->update('social_links', $updateData)) {
			$this->session->set_flashdata(
				'success',
				'<div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 4px; border: 1px solid #c3e6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-check-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Social link updated successfully!</div>
            </div>'
			);
		} else {
			$this->session->set_flashdata(
				'error',
				'<div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; border: 1px solid #f5c6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-times-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Failed to update social link.</div>
            </div>'
			);
		}

		redirect('admin/social-settings');
	}

	// Delete Social Link
	public function social_link_delete($id)
	{
		$link = $this->db->where('id', $id)->get('social_links')->row();

		if (!$link) {
			$this->session->set_flashdata('error', 'Social link not found!');
			redirect('admin/social-settings');
		}

		if ($this->db->where('id', $id)->delete('social_links')) {
			$this->session->set_flashdata(
				'success',
				'<div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 4px; border: 1px solid #c3e6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-check-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Social link deleted successfully!</div>
            </div>'
			);
		} else {
			$this->session->set_flashdata(
				'error',
				'<div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; border: 1px solid #f5c6cb; display: flex; align-items: center; margin-bottom: 20px;">
                <i class="fas fa-times-circle" style="margin-right: 10px; font-size: 18px;"></i>
                <div>Failed to delete social link.</div>
            </div>'
			);
		}

		redirect('admin/social-settings');
	}

	/// fetech data

	/**
	 * API: Get all active social links
	 */
	public function api_social_links()
	{
		header('Content-Type: application/json');
		header('Access-Control-Allow-Origin: *');

		// Get only active social links
		$social_links = $this->db->where('status', 'active')
			->order_by('name', 'ASC')
			->get('social_links')
			->result_array();

		echo json_encode([
			'status' => true,
			'message' => 'Social links fetched successfully',
			'total' => count($social_links),
			'data' => $social_links
		], JSON_PRETTY_PRINT);
		exit;
	}

	/**
	 * API: Get social link by ID
	 */
	public function api_social_link($id)
	{
		header('Content-Type: application/json');
		header('Access-Control-Allow-Origin: *');
		header('Access-Control-Allow-Methods: GET, OPTIONS');
		header('Access-Control-Allow-Headers: Content-Type, Authorization');

		if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
			http_response_code(200);
			exit();
		}

		if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
			echo json_encode([
				'status' => false,
				'message' => 'Method not allowed. Only GET is accepted.'
			]);
			exit;
		}

		$social_link = $this->db->where('id', $id)
			->where('status', 'active')
			->get('social_links')
			->row_array();

		if (!$social_link) {
			echo json_encode([
				'status' => false,
				'message' => 'Social link not found or inactive'
			]);
			exit;
		}

		echo json_encode([
			'status' => true,
			'message' => 'Social link fetched successfully',
			'data' => $social_link
		], JSON_PRETTY_PRINT);
		exit;
	}
	/* ================= AUDITIONS MANAGEMENT ================= */

	// Auditions List Page


	public function auditions()
	{
		$data = [
			'title' => 'Manage Auditions',
			'page' => 'auditions'
		];
		$this->load->view('admin/layouts/dashboard', $data);
	}

	// Create Audition Page
	public function audition_create()
	{
		$this->load->helper('form');
		$data = [
			'title' => 'Create New Audition',
			'page' => 'audition_create'
		];
		$this->load->view('admin/layouts/dashboard', $data);
	}

	// View Single Audition
	public function audition_view($id)
	{
		$this->load->helper('form');
		$audition = $this->db->where('id', $id)->get('auditions')->row();

		if (!$audition) {
			$this->session->set_flashdata('error', 'Audition not found!');
			redirect('admin/auditions');
		}

		$data = [
			'title' => 'View Audition - ' . $audition->title,
			'page' => 'audition_view',
			'audition' => $audition
		];
		$this->load->view('admin/layouts/dashboard', $data);
	}

	/* ================= CREATE AUDITIONS TABLE ================= */
	private function create_auditions_table()
	{
		$sql = "
        CREATE TABLE IF NOT EXISTS `auditions` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `title` VARCHAR(200) NOT NULL,
            `description` TEXT NOT NULL,
            `instrument` VARCHAR(100) NOT NULL,
            `location` VARCHAR(200) NOT NULL,
            `audition_date` DATE NOT NULL,
            `deadline` DATE NOT NULL,
            `requirements` TEXT NOT NULL,
            `max_participants` INT(11) DEFAULT NULL,
            `status` ENUM('active','inactive','completed','cancelled') DEFAULT 'active',
            `created_by` INT(11) DEFAULT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        ";

		$this->db->query($sql);
	}

	/* ================= AUDITIONS API - GET ALL ================= */


	// updated 
	public function api_auditions()
	{
		header('Content-Type: application/json');

		try {
			// Check if auditions table exists
			$query = $this->db->query("SHOW TABLES LIKE 'auditions'");
			if ($query->num_rows() == 0) {
				// Table doesn't exist, create it
				$this->create_auditions_table();
				echo json_encode([
					'status' => 'success',
					'data' => []
				]);
				return;
			}

			// Get auditions with optional filters
			$status = $this->input->get('status');
			$search = $this->input->get('search');
			$type = $this->input->get('type');
			$instrument = $this->input->get('instrument');

			$this->db->from('auditions');

			if ($status && $status !== 'all') {
				$this->db->where('status', $status);
			}

			if ($type && $type !== 'all') {
				$this->db->where('audition_type', $type);
			}

			if ($instrument && $instrument !== 'all') {
				$this->db->where('instrument', $instrument);
			}

			if ($search) {
				$this->db->group_start();
				$this->db->like('title', $search);
				$this->db->or_like('Category', $search);
				$this->db->or_like('location', $search);
				$this->db->or_like('description', $search);
				$this->db->group_end();
			}

			$this->db->order_by('created_at', 'DESC');
			$auditions = $this->db->get()->result();

			// Format dates
			$formatted_auditions = [];
			foreach ($auditions as $audition) {
				// Check if deadline has passed
				$deadline_datetime = $audition->deadline . ($audition->deadline_time ? ' ' . $audition->deadline_time : ' 23:59:59');
				$audition_datetime = $audition->audition_date . ($audition->audition_time ? ' ' . $audition->audition_time : ' 09:00:00');

				$deadline_passed = strtotime($deadline_datetime) < time();
				$effective_status = $deadline_passed ? 'expired' : $audition->status;

				$formatted_auditions[] = [
					'id' => $audition->id,
					'title' => $audition->title,
					'category' => $audition->instrument,
					'location' => $audition->location,
					'audition_date' => date('d M Y', strtotime($audition->audition_date)),
					'audition_datetime' => $audition_datetime,
					'deadline' => date('d M Y', strtotime($audition->deadline)),
					'deadline_datetime' => $deadline_datetime,
					'status' => ucfirst($audition->status),
					'effective_status' => ucfirst($effective_status),
					'deadline_passed' => $deadline_passed,
					'description' => $audition->description,
					'requirements' => $audition->requirements,
					'instructions' => $audition->instructions,
					'additional_info' => $audition->additional_info,
					'max_participants' => $audition->max_participants,
					'current_participants' => $audition->current_participants,
					'audition_type' => $audition->audition_type,
					'price' => $audition->price,
					'currency' => $audition->currency,
					'contact_person' => $audition->contact_person,
					'contact_email' => $audition->contact_email,
					'contact_phone' => $audition->contact_phone,
					'registration_link' => $audition->registration_link,
					'visibility' => $audition->visibility,
					'created_at' => $audition->created_at,
					'updated_at' => $audition->updated_at,
					'days_until_deadline' => max(0, ceil((strtotime($deadline_datetime) - time()) / (60 * 60 * 24)))
				];
			}

			echo json_encode([
				'status' => 'success',
				'data' => $formatted_auditions
			]);

		} catch (Exception $e) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Error: ' . $e->getMessage()
			]);
		}
	}


	/* ================= GET SINGLE AUDITION ================= */

	// updated 
	public function api_get_audition($id)
	{
		header('Content-Type: application/json');

		$audition = $this->db->where('id', $id)->get('auditions')->row();

		if ($audition) {
			// Combine date and time for datetime-local input
			$audition_datetime = $audition->audition_date;
			$deadline_datetime = $audition->deadline;

			if ($audition->audition_time) {
				$audition_datetime .= 'T' . substr($audition->audition_time, 0, 5);
			} else {
				$audition_datetime .= 'T09:00';
			}

			if ($audition->deadline_time) {
				$deadline_datetime .= 'T' . substr($audition->deadline_time, 0, 5);
			} else {
				$deadline_datetime .= 'T23:59';
			}

			$audition->audition_datetime = $audition_datetime;
			$audition->deadline_datetime = $deadline_datetime;
			$audition->deadline_passed = strtotime($deadline_datetime) < time();
			$audition->days_until_deadline = max(0, ceil((strtotime($deadline_datetime) - time()) / (60 * 60 * 24)));

			echo json_encode([
				'status' => 'success',
				'data' => $audition
			]);
		} else {
			echo json_encode([
				'status' => 'error',
				'message' => 'Audition not found'
			]);
		}
	}


	/* ================= STORE AUDITION (API) ================= */
	// updated 
	public function api_audition_store()
	{
		header('Content-Type: application/json');

		$this->load->library('form_validation');

		// Validation rules
		$this->form_validation->set_rules('title', 'Title', 'required|trim|min_length[5]|max_length[200]');
		$this->form_validation->set_rules('instrument', 'Instrument', 'required|trim');
		$this->form_validation->set_rules('location', 'Location', 'required|trim');
		$this->form_validation->set_rules('audition_date', 'Audition Date', 'required');
		$this->form_validation->set_rules('deadline', 'Deadline', 'required');
		$this->form_validation->set_rules('requirements', 'Requirements', 'required|trim');
		$this->form_validation->set_rules('description', 'Description', 'required|trim');
		$this->form_validation->set_rules('audition_type', 'Audition Type', 'required|in_list[free,paid]');

		if ($this->input->post('audition_type') === 'paid') {
			$this->form_validation->set_rules('price', 'Price', 'required|numeric|greater_than[0]');
		}

		if ($this->form_validation->run() == FALSE) {
			echo json_encode([
				'status' => 'error',
				'message' => validation_errors()
			]);
			return;
		}

		// Parse datetime-local inputs
		$audition_datetime = $this->input->post('audition_date');
		$deadline_datetime = $this->input->post('deadline');

		$audition_date = date('Y-m-d', strtotime($audition_datetime));
		$audition_time = date('H:i:s', strtotime($audition_datetime));
		$deadline_date = date('Y-m-d', strtotime($deadline_datetime));
		$deadline_time = date('H:i:s', strtotime($deadline_datetime));

		// Validate dates
		$audition_timestamp = strtotime($audition_datetime);
		$deadline_timestamp = strtotime($deadline_datetime);
		$today = time();

		if ($audition_timestamp < $today) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Audition date cannot be in the past!'
			]);
			return;
		}

		if ($deadline_timestamp < $today) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Deadline cannot be in the past!'
			]);
			return;
		}

		if ($deadline_timestamp > $audition_timestamp) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Deadline cannot be after the audition date!'
			]);
			return;
		}

		$data = [
			'title' => $this->input->post('title'),
			'description' => $this->input->post('description'),
			'instrument' => $this->input->post('instrument'),
			'location' => $this->input->post('location'),
			'audition_date' => $audition_date,
			'audition_time' => $audition_time,
			'deadline' => $deadline_date,
			'deadline_time' => $deadline_time,
			'requirements' => $this->input->post('requirements'),
			'instructions' => $this->input->post('instructions'),
			'additional_info' => $this->input->post('additional_info'),
			'max_participants' => $this->input->post('max_participants') ?: null,
			'current_participants' => 0,
			'audition_type' => $this->input->post('audition_type'),
			'price' => $this->input->post('price') ?: 0.00,
			'currency' => $this->input->post('currency') ?: 'INR',
			'contact_person' => $this->input->post('contact_person'),
			'contact_email' => $this->input->post('contact_email'),
			'contact_phone' => $this->input->post('contact_phone'),
			'registration_link' => $this->input->post('registration_link'),
			'status' => $this->input->post('status') ?: 'active',
			'visibility' => $this->input->post('visibility') ?: 'public',
			'created_by' => $this->session->userdata('admin_id') ?: 1,
			'created_at' => date('Y-m-d H:i:s'),
			'updated_at' => date('Y-m-d H:i:s')
		];

		// Check if table exists, create if not
		$query = $this->db->query("SHOW TABLES LIKE 'auditions'");
		if ($query->num_rows() == 0) {
			$this->create_auditions_table();
		}

		if ($this->db->insert('auditions', $data)) {
			echo json_encode([
				'status' => 'success',
				'message' => 'Audition created successfully!',
				'audition_id' => $this->db->insert_id()
			]);
		} else {
			echo json_encode([
				'status' => 'error',
				'message' => 'Failed to create audition'
			]);
		}
	}


	/* ================= UPDATE AUDITION ================= */
	// update 
// 	public function api_update_audition($id){
//     header('Content-Type: application/json');

	//     $this->load->library('form_validation');

	//     // Validation rules
//     $this->form_validation->set_rules('title', 'Title', 'required|trim');
//     $this->form_validation->set_rules('instrument', 'Instrument', 'required|trim');
//     $this->form_validation->set_rules('location', 'Location', 'required|trim');
//     $this->form_validation->set_rules('audition_date', 'Audition Date', 'required');
//     $this->form_validation->set_rules('deadline', 'Deadline', 'required');
//     $this->form_validation->set_rules('requirements', 'Requirements', 'required|trim');
//     $this->form_validation->set_rules('description', 'Description', 'required|trim');
//     $this->form_validation->set_rules('audition_type', 'Audition Type', 'required|in_list[free,paid]');

	//     if ($this->input->post('audition_type') === 'paid') {
//         $this->form_validation->set_rules('price', 'Price', 'required|numeric|greater_than[0]');
//     }

	//     if ($this->form_validation->run() == FALSE) {
//         echo json_encode([
//             'status' => 'error',
//             'message' => validation_errors()
//         ]);
//         return;
//     }

	//     // Get existing audition
//     $existing_audition = $this->db->where('id', $id)->get('auditions')->row();
//     if (!$existing_audition) {
//         echo json_encode([
//             'status' => 'error',
//             'message' => 'Audition not found'
//         ]);
//         return;
//     }

	//     // Parse datetime-local inputs
//     $audition_datetime = $this->input->post('audition_date');
//     $deadline_datetime = $this->input->post('deadline');

	//     $audition_date = date('Y-m-d', strtotime($audition_datetime));
//     $audition_time = date('H:i:s', strtotime($audition_datetime));
//     $deadline_date = date('Y-m-d', strtotime($deadline_datetime));
//     $deadline_time = date('H:i:s', strtotime($deadline_datetime));

	//     // Validate dates
//     $audition_timestamp = strtotime($audition_datetime);
//     $deadline_timestamp = strtotime($deadline_datetime);
//     $today = time();

	//     if ($audition_timestamp < $today) {
//         echo json_encode([
//             'status' => 'error',
//             'message' => 'Audition date cannot be in the past!'
//         ]);
//         return;
//     }

	//     if ($deadline_timestamp < $today) {
//         echo json_encode([
//             'status' => 'error',
//             'message' => 'Deadline cannot be in the past!'
//         ]);
//         return;
//     }

	//     if ($deadline_timestamp > $audition_timestamp) {
//         echo json_encode([
//             'status' => 'error',
//             'message' => 'Deadline cannot be after the audition date!'
//         ]);
//         return;
//     }

	//     $data = [
//         'title' => $this->input->post('title'),
//         'description' => $this->input->post('description'),
//         'instrument' => $this->input->post('instrument'),
//         'location' => $this->input->post('location'),
//         'audition_date' => $audition_date,
//         'audition_time' => $audition_time,
//         'deadline' => $deadline_date,
//         'deadline_time' => $deadline_time,
//         'requirements' => $this->input->post('requirements'),
//         'instructions' => $this->input->post('instructions'),
//         'additional_info' => $this->input->post('additional_info'),
//         'max_participants' => $this->input->post('max_participants') ?: null,
//         'audition_type' => $this->input->post('audition_type'),
//         'price' => $this->input->post('price') ?: 0.00,
//         'currency' => $this->input->post('currency') ?: 'INR',
//         'contact_person' => $this->input->post('contact_person'),
//         'contact_email' => $this->input->post('contact_email'),
//         'contact_phone' => $this->input->post('contact_phone'),
//         'registration_link' => $this->input->post('registration_link'),
//         'status' => $this->input->post('status') ?: 'active',
//         'visibility' => $this->input->post('visibility') ?: 'public',
//         'updated_at' => date('Y-m-d H:i:s')
//     ];

	//     $this->db->where('id', $id);

	//     if ($this->db->update('auditions', $data)) {
//         echo json_encode([
//             'status' => 'success',
//             'message' => 'Audition updated successfully!'
//         ]);
//     } else {
//         echo json_encode([
//             'status' => 'error',
//             'message' => 'Failed to update audition'
//         ]);
//     }
// }

	/* ================= DELETE AUDITION ================= */

	public function api_update_audition($application_id)
	{
		header('Content-Type: application/json');

		// Log for debugging
		log_message('info', 'Update application called with ID: ' . $application_id);

		// Get raw JSON input
		$json_input = file_get_contents('php://input');
		log_message('info', 'Raw JSON input: ' . $json_input);

		// Decode JSON
		$data = json_decode($json_input, true);

		if (!$data || empty($data)) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Invalid or empty JSON data received'
			]);
			return;
		}

		// Log decoded data
		log_message('info', 'Decoded data: ' . json_encode($data));

		// Manually set POST data for form validation
		foreach ($data as $key => $value) {
			$_POST[$key] = $value;
		}

		$this->load->library('form_validation');

		// Validation rules - set the data to validate
		$this->form_validation->set_data($data); // IMPORTANT: Set the data to validate

		$this->form_validation->set_rules('full_name', 'Full Name', 'required|trim|max_length[100]');
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|max_length[100]');
		$this->form_validation->set_rules('mobile_number', 'Mobile Number', 'required|trim|max_length[20]');
		$this->form_validation->set_rules('category', 'Category', 'required|trim|max_length[50]');
		$this->form_validation->set_rules('audition_place', 'Audition Place', 'required|trim|max_length[100]');
		$this->form_validation->set_rules('singing_experience', 'Experience', 'required|trim');
		$this->form_validation->set_rules('permanent_address', 'Permanent Address', 'required|trim');

		// Optional fields validation
		$this->form_validation->set_rules('instagram_url', 'Instagram URL', 'trim|valid_url|max_length[255]');
		$this->form_validation->set_rules('linkedin_url', 'LinkedIn URL', 'trim|valid_url|max_length[255]');
		$this->form_validation->set_rules('twitter_url', 'Twitter URL', 'trim|valid_url|max_length[255]');
		$this->form_validation->set_rules('snapchat_url', 'Snapchat URL', 'trim|valid_url|max_length[255]');
		$this->form_validation->set_rules('youtube_url', 'YouTube URL', 'trim|valid_url|max_length[255]');
		$this->form_validation->set_rules('facebook_url', 'Facebook URL', 'trim|valid_url|max_length[255]');
		$this->form_validation->set_rules('other_social_url', 'Other Social URL', 'trim|valid_url|max_length[255]');
		$this->form_validation->set_rules('video_link_1', 'Video Link 1', 'trim|valid_url|max_length[255]');

		// Run validation
		if ($this->form_validation->run() == FALSE) {
			$errors = validation_errors();
			log_message('error', 'Validation errors: ' . $errors);

			echo json_encode([
				'status' => 'error',
				'message' => $errors ? $errors : 'Validation failed without specific errors'
			]);
			return;
		}

		// Get existing application by application_id
		$this->db->where('application_id', $application_id);
		$existing_application = $this->db->get('music_audition_applications')->row();

		if (!$existing_application) {
			log_message('error', 'Application not found: ' . $application_id);
			echo json_encode([
				'status' => 'error',
				'message' => 'Application not found with ID: ' . $application_id
			]);
			return;
		}

		// Check user_id - this is important for authorization
		if (!isset($data['user_id']) || empty($data['user_id'])) {
			echo json_encode([
				'status' => 'error',
				'message' => 'User ID is required'
			]);
			return;
		}

		// Optional: Check if user owns this application
		if ($existing_application->user_id != $data['user_id']) {
			// For now, log warning but allow update
			log_message('warning', 'User ID mismatch. Application user_id: ' . $existing_application->user_id . ', Request user_id: ' . $data['user_id']);
		}

		// Prepare update data
		$update_data = [
			'user_id' => isset($data['user_id']) ? $data['user_id'] : $existing_application->user_id,
			'category' => $data['category'],
			'full_name' => $data['full_name'],
			'email' => $data['email'],
			'mobile_number' => $data['mobile_number'],
			'audition_place' => $data['audition_place'],
			'singing_experience' => $data['singing_experience'],
			'permanent_address' => $data['permanent_address'],

			// Social media URLs
			'instagram_url' => isset($data['instagram_url']) ? $data['instagram_url'] : null,
			'linkedin_url' => isset($data['linkedin_url']) ? $data['linkedin_url'] : null,
			'twitter_url' => isset($data['twitter_url']) ? $data['twitter_url'] : null,
			'snapchat_url' => isset($data['snapchat_url']) ? $data['snapchat_url'] : null,
			'youtube_url' => isset($data['youtube_url']) ? $data['youtube_url'] : null,
			'facebook_url' => isset($data['facebook_url']) ? $data['facebook_url'] : null,
			'other_social_url' => isset($data['other_social_url']) ? $data['other_social_url'] : null,

			// Video links
			'video_link_1' => isset($data['video_link_1']) ? $data['video_link_1'] : null,



			'updated_at' => date('Y-m-d H:i:s')
		];

		// Log the update data
		log_message('info', 'Update data: ' . json_encode($update_data));

		// Update the application
		$this->db->where('application_id', $application_id);

		if ($this->db->update('music_audition_applications', $update_data)) {
			// Get updated record
			$this->db->where('application_id', $application_id);
			$updated_application = $this->db->get('music_audition_applications')->row();

			log_message('info', 'Application updated successfully: ' . $application_id);

			echo json_encode([
				'status' => 'success',
				'message' => 'Application updated successfully!',
				'data' => [
					'application_id' => $application_id,
					'updated_fields' => array_keys($update_data),
					'application' => $updated_application
				]
			]);
		} else {
			$error = $this->db->error();
			log_message('error', 'Database error: ' . $error['message']);

			echo json_encode([
				'status' => 'error',
				'message' => 'Failed to update application. Database error: ' . $error['message']
			]);
		}
	}


	public function api_delete_audition($id)
	{
		header('Content-Type: application/json');

		// First check if audition exists
		$audition = $this->db->where('id', $id)->get('auditions')->row();

		if (!$audition) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Audition not found'
			]);
			return;
		}

		// Delete the audition
		$this->db->where('id', $id);

		if ($this->db->delete('auditions')) {
			echo json_encode([
				'status' => 'success',
				'message' => 'Audition deleted successfully!'
			]);
		} else {
			echo json_encode([
				'status' => 'error',
				'message' => 'Failed to delete audition'
			]);
		}
	}

	/* ================= UPDATE AUDITION STATUS ================= */
	public function api_update_status($id)
	{
		header('Content-Type: application/json');

		$this->load->library('form_validation');
		$this->form_validation->set_rules('status', 'Status', 'required|in_list[active,inactive,completed,cancelled]');

		if ($this->form_validation->run() == FALSE) {
			echo json_encode([
				'status' => 'error',
				'message' => validation_errors()
			]);
			return;
		}

		// Check if audition exists
		$audition = $this->db->where('id', $id)->get('auditions')->row();
		if (!$audition) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Audition not found'
			]);
			return;
		}

		$data = [
			'status' => $this->input->post('status'),
			'updated_at' => date('Y-m-d H:i:s')
		];

		$this->db->where('id', $id);

		if ($this->db->update('auditions', $data)) {
			echo json_encode([
				'status' => 'success',
				'message' => 'Audition status updated successfully!'
			]);
		} else {
			echo json_encode([
				'status' => 'error',
				'message' => 'Failed to update audition status'
			]);
		}
	}

	/* ================= STORE AUDITION (FORM SUBMISSION) ================= */
	// public function audition_store()
	// {
	// 	$this->load->helper('form');
	// 	$this->load->library('form_validation');

	// 	// Validation rules
	// 	$this->form_validation->set_rules('title', 'Title', 'required|trim|min_length[5]|max_length[200]');
	// 	$this->form_validation->set_rules('description', 'Description', 'required|trim');
	// 	$this->form_validation->set_rules('instrument', 'Instrument', 'required|trim');
	// 	$this->form_validation->set_rules('location', 'Location', 'required|trim');
	// 	$this->form_validation->set_rules('audition_date', 'Audition Date', 'required');
	// 	$this->form_validation->set_rules('deadline', 'Application Deadline', 'required');
	// 	$this->form_validation->set_rules('requirements', 'Requirements', 'required|trim');

	// 	if ($this->form_validation->run() == FALSE) {
	// 		$data = [
	// 			'title' => 'Create New Audition',
	// 			'page' => 'audition_create'
	// 		];
	// 		$this->load->view('admin/layouts/dashboard', $data);
	// 		return;
	// 	}

	// 	// Validate dates
	// 	$audition_date = strtotime($this->input->post('audition_date'));
	// 	$deadline = strtotime($this->input->post('deadline'));
	// 	$today = time();

	// 	if ($audition_date < $today) {
	// 		$this->session->set_flashdata('error', 'Audition date cannot be in the past!');
	// 		redirect('admin/audition-create');
	// 	}

	// 	if ($deadline < $today) {
	// 		$this->session->set_flashdata('error', 'Deadline cannot be in the past!');
	// 		redirect('admin/audition-create');
	// 	}

	// 	if ($deadline > $audition_date) {
	// 		$this->session->set_flashdata('error', 'Deadline cannot be after the audition date!');
	// 		redirect('admin/audition-create');
	// 	}

	// 	// Prepare data
	// 	$data = [
	// 		'title' => $this->input->post('title', TRUE),
	// 		'description' => $this->input->post('description', TRUE),
	// 		'instrument' => $this->input->post('instrument', TRUE),
	// 		'location' => $this->input->post('location', TRUE),
	// 		'audition_date' => $this->input->post('audition_date'),
	// 		'deadline' => $this->input->post('deadline'),
	// 		'requirements' => $this->input->post('requirements', TRUE),
	// 		'max_participants' => $this->input->post('max_participants') ?: NULL,
	// 		'status' => $this->input->post('status') ?: 'active',
	// 		'created_by' => $this->session->userdata('admin_id') ?: 1,
	// 		'created_at' => date('Y-m-d H:i:s'),
	// 		'updated_at' => date('Y-m-d H:i:s')
	// 	];

	// 	// Check if table exists, create if not
	// 	if (!$this->db->table_exists('auditions')) {
	// 		$this->create_auditions_table();
	// 	}

	// 	// Insert data
	// 	if ($this->db->insert('auditions', $data)) {
	// 		$this->session->set_flashdata('success', '<div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 4px; border: 1px solid #c3e6cb; display: flex; align-items: center; margin-bottom: 20px;">
	// 			<i class="fas fa-check-circle" style="margin-right: 10px; font-size: 18px;"></i>
	// 			<div>Audition created successfully!</div>
	// 		</div>');
	// 	} else {
	// 		$this->session->set_flashdata('error', '<div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; border: 1px solid #f5c6cb; display: flex; align-items: center; margin-bottom: 20px;">
	// 			<i class="fas fa-times-circle" style="margin-right: 10px; font-size: 18px;"></i>
	// 			<div>Failed to create audition.</div>
	// 		</div>');
	// 	}

	// 	redirect('admin/auditions');
	// }

	public function audition_store()
	{
		$this->load->helper('form');
		$this->load->library('form_validation');

		// Validation rules
		$this->form_validation->set_rules('title', 'Title', 'required|trim|min_length[5]|max_length[200]');
		$this->form_validation->set_rules('description', 'Description', 'required|trim');
		$this->form_validation->set_rules('instrument', 'Instrument', 'required|trim');
		$this->form_validation->set_rules('location', 'Location', 'required|trim');
		$this->form_validation->set_rules('audition_date', 'Audition Date', 'required');
		$this->form_validation->set_rules('deadline', 'Application Deadline', 'required');
		$this->form_validation->set_rules('requirements', 'Requirements', 'required|trim');

		if ($this->form_validation->run() == FALSE) {
			// Handle validation errors
			$this->session->set_flashdata('error', validation_errors());
			redirect('admin/auditions');
			return;
		}

		// Parse datetime-local inputs
		$audition_datetime = $this->input->post('audition_date');
		$deadline_datetime = $this->input->post('deadline');

		$audition_date = date('Y-m-d', strtotime($audition_datetime));
		$audition_time = date('H:i:s', strtotime($audition_datetime));
		$deadline_date = date('Y-m-d', strtotime($deadline_datetime));
		$deadline_time = date('H:i:s', strtotime($deadline_datetime));

		// Validate dates
		$audition_timestamp = strtotime($audition_datetime);
		$deadline_timestamp = strtotime($deadline_datetime);
		$today = time();

		if ($audition_timestamp < $today) {
			$this->session->set_flashdata('error', 'Audition date cannot be in the past!');
			redirect('admin/auditions');
		}

		if ($deadline_timestamp < $today) {
			$this->session->set_flashdata('error', 'Deadline cannot be in the past!');
			redirect('admin/auditions');
		}

		if ($deadline_timestamp > $audition_timestamp) {
			$this->session->set_flashdata('error', 'Deadline cannot be after the audition date!');
			redirect('admin/auditions');
		}

		// Prepare data
		$data = [
			'title' => $this->input->post('title', TRUE),
			'description' => $this->input->post('description', TRUE),
			'instrument' => $this->input->post('instrument', TRUE),
			'location' => $this->input->post('location', TRUE),
			'audition_date' => $audition_date,
			'audition_time' => $audition_time,
			'deadline' => $deadline_date,
			'deadline_time' => $deadline_time,
			'requirements' => $this->input->post('requirements', TRUE),
			'instructions' => $this->input->post('instructions', TRUE),
			'additional_info' => $this->input->post('additional_info', TRUE),
			'max_participants' => $this->input->post('max_participants') ?: NULL,
			'audition_type' => $this->input->post('audition_type') ?: 'free',
			'price' => $this->input->post('price') ?: 0.00,
			'currency' => $this->input->post('currency') ?: 'USD',
			'contact_person' => $this->input->post('contact_person', TRUE),
			'contact_email' => $this->input->post('contact_email', TRUE),
			'contact_phone' => $this->input->post('contact_phone', TRUE),
			'registration_link' => $this->input->post('registration_link', TRUE),
			'status' => $this->input->post('status') ?: 'active',
			'visibility' => $this->input->post('visibility') ?: 'public',
			'updated_at' => date('Y-m-d H:i:s')
		];

		$audition_id = $this->input->post('audition_id');

		if ($audition_id) {
			// Update existing audition
			$this->db->where('id', $audition_id);
			if ($this->db->update('auditions', $data)) {
				$this->session->set_flashdata('success', 'Audition updated successfully!');
			} else {
				$this->session->set_flashdata('error', 'Failed to update audition.');
			}
		} else {
			// Create new audition
			$data['created_by'] = $this->session->userdata('admin_id') ?: 1;
			$data['created_at'] = date('Y-m-d H:i:s');
			$data['current_participants'] = 0;

			if ($this->db->insert('auditions', $data)) {
				$this->session->set_flashdata('success', 'Audition created successfully!');
			} else {
				$this->session->set_flashdata('error', 'Failed to create audition.');
			}
		}

		redirect('admin/auditions');
	}

	/* ================= TEST JSON ENDPOINT ================= */
	public function test_json()
	{
		header('Content-Type: application/json; charset=utf-8');

		echo json_encode([
			'status' => 'success',
			'message' => 'Test JSON is working',
			'timestamp' => date('Y-m-d H:i:s')
		]);

		exit;
	}

	/* ================= API FOR MOBILE APP ================= */
	public function api_mobile_auditions()
	{
		header('Content-Type: application/json');

		try {
			// Check if auditions table exists
			if (!$this->db->table_exists('auditions')) {
				$this->create_auditions_table();
			}

			// Get parameters
			$page = $this->input->get('page') ? (int) $this->input->get('page') : 1;
			$limit = $this->input->get('limit') ? (int) $this->input->get('limit') : 10;
			$status = $this->input->get('status');
			$instrument = $this->input->get('instrument');
			$search = $this->input->get('search');

			$offset = ($page - 1) * $limit;

			$this->db->from('auditions');

			// Apply filters
			if ($status && $status !== 'all') {
				$this->db->where('status', $status);
			}

			if ($instrument && $instrument !== 'all') {
				$this->db->where('instrument', $instrument);
			}

			if ($search) {
				$this->db->group_start();
				$this->db->like('title', $search);
				$this->db->or_like('description', $search);
				$this->db->or_like('location', $search);
				$this->db->or_like('instrument', $search);
				$this->db->group_end();
			}

			// Get total count
			$total_count = $this->db->count_all_results('', FALSE);

			// Get data with pagination
			$this->db->limit($limit, $offset);
			$this->db->order_by('created_at', 'DESC');
			$auditions = $this->db->get()->result();

			// Format response for mobile app
			$formatted_auditions = [];
			foreach ($auditions as $audition) {
				$deadline_passed = strtotime($audition->deadline) < time();
				$effective_status = $deadline_passed ? 'expired' : $audition->status;

				$formatted_auditions[] = [
					'id' => (int) $audition->id,
					'title' => $audition->title,
					'description' => $audition->description,
					'instrument' => $audition->instrument,
					'location' => $audition->location,
					'audition_date' => $audition->audition_date,
					'deadline' => $audition->deadline,
					'requirements' => $audition->requirements,
					'max_participants' => $audition->max_participants ? (int) $audition->max_participants : null,
					'status' => $audition->status,
					'effective_status' => $effective_status,
					'deadline_passed' => $deadline_passed,
					'created_at' => $audition->created_at,
					'updated_at' => $audition->updated_at,
					// Formatted dates for display
					'formatted_audition_date' => date('F j, Y', strtotime($audition->audition_date)),
					'formatted_deadline' => date('F j, Y', strtotime($audition->deadline)),
					'days_until_deadline' => max(0, ceil((strtotime($audition->deadline) - time()) / (60 * 60 * 24)))
				];
			}

			echo json_encode([
				'status' => 'success',
				'page' => $page,
				'limit' => $limit,
				'total' => $total_count,
				'total_pages' => ceil($total_count / $limit),
				'has_more' => ($page * $limit) < $total_count,
				'data' => $formatted_auditions
			]);

		} catch (Exception $e) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Error fetching auditions: ' . $e->getMessage()
			]);
		}
	}

	/* ================= API: GET SINGLE AUDITION FOR MOBILE ================= */
	public function api_mobile_audition_detail($id)
	{
		header('Content-Type: application/json');

		try {
			$audition = $this->db->where('id', $id)->get('auditions')->row();

			if (!$audition) {
				echo json_encode([
					'status' => 'error',
					'message' => 'Audition not found'
				]);
				return;
			}

			$deadline_passed = strtotime($audition->deadline) < time();
			$effective_status = $deadline_passed ? 'expired' : $audition->status;

			// Format requirements as array
			$requirements_array = array_map('trim', explode(',', $audition->requirements));

			$formatted_audition = [
				'id' => (int) $audition->id,
				'title' => $audition->title,
				'description' => $audition->description,
				'instrument' => $audition->instrument,
				'location' => $audition->location,
				'audition_date' => $audition->audition_date,
				'deadline' => $audition->deadline,
				'requirements' => $requirements_array,
				'requirements_text' => $audition->requirements,
				'max_participants' => $audition->max_participants ? (int) $audition->max_participants : null,
				'status' => $audition->status,
				'effective_status' => $effective_status,
				'deadline_passed' => $deadline_passed,
				'created_at' => $audition->created_at,
				'updated_at' => $audition->updated_at,
				// Formatted dates
				'formatted_audition_date' => date('F j, Y', strtotime($audition->audition_date)),
				'formatted_deadline' => date('F j, Y', strtotime($audition->deadline)),
				'days_until_deadline' => max(0, ceil((strtotime($audition->deadline) - time()) / (60 * 60 * 24))),
				// Time remaining
				'time_remaining' => $this->get_time_remaining($audition->deadline)
			];

			echo json_encode([
				'status' => 'success',
				'data' => $formatted_audition
			]);

		} catch (Exception $e) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Error fetching audition details: ' . $e->getMessage()
			]);
		}
	}

	/* ================= HELPER: GET TIME REMAINING ================= */
	private function get_time_remaining($deadline)
	{
		$now = time();
		$deadline_time = strtotime($deadline);
		$diff = $deadline_time - $now;

		if ($diff <= 0) {
			return 'Deadline passed';
		}

		$days = floor($diff / (60 * 60 * 24));
		$hours = floor(($diff % (60 * 60 * 24)) / (60 * 60));

		if ($days > 0) {
			return $days . ' day' . ($days > 1 ? 's' : '') . ' remaining';
		} elseif ($hours > 0) {
			return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' remaining';
		} else {
			return 'Less than an hour remaining';
		}
	}

	/* ================= API: GET INSTRUMENTS FOR FILTER ================= */
	public function api_instruments()
	{
		header('Content-Type: application/json');

		try {
			if (!$this->db->table_exists('auditions')) {
				$this->create_auditions_table();
			}

			$this->db->select('instrument, COUNT(*) as count');
			$this->db->from('auditions');
			$this->db->where('status', 'active');
			$this->db->group_by('instrument');
			$this->db->order_by('instrument', 'ASC');

			$instruments = $this->db->get()->result();

			$formatted_instruments = [];
			foreach ($instruments as $instrument) {
				$formatted_instruments[] = [
					'name' => $instrument->instrument,
					'count' => (int) $instrument->count
				];
			}

			echo json_encode([
				'status' => 'success',
				'data' => $formatted_instruments
			]);

		} catch (Exception $e) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Error fetching instruments: ' . $e->getMessage()
			]);
		}
	}

	/* ================= USER CREATE PAGE ================= */
	public function user_create()
	{
		$this->load->helper('form'); // ← THIS IS CRITICAL
		$data = [
			'title' => 'Create New User',
			'page' => 'user_create'
		];

		$this->load->view('admin/layouts/dashboard', $data);
	}

	/* ================= USER STORE ================= */
	public function user_store()
	{
		// Enable error reporting to debug
		error_reporting(E_ALL);
		ini_set('display_errors', 1);

		// Load required helpers/libraries
		$this->load->helper('form');
		$this->load->library('form_validation');
		$this->load->library('session');

		// Debug: Show POST data
		echo "<pre>POST Data: ";
		print_r($this->input->post());
		echo "</pre>";

		// Set validation rules
		$this->form_validation->set_rules(
			'first_name',
			'Full Name',
			'required|trim|min_length[2]|max_length[100]'
		);

		$this->form_validation->set_rules(
			'email',
			'Email',
			'required|trim|valid_email|is_unique[users.email]'
		);

		$this->form_validation->set_rules(
			'phone',
			'Phone',
			'trim|max_length[20]'
		);

		$this->form_validation->set_rules(
			'password',
			'Password',
			'required|min_length[6]'
		);

		$this->form_validation->set_rules(
			'confirm_password',
			'Confirm Password',
			'required|matches[password]'
		);

		$this->form_validation->set_rules(
			'status',
			'Status',
			'required|in_list[active,inactive]'
		);

		// Run validation
		if ($this->form_validation->run() === FALSE) {
			echo "<h3>Validation Failed!</h3>";
			echo "<pre>Errors: ";
			print_r($this->form_validation->error_array());
			echo "</pre>";

			// Load the create form with errors
			$data = [
				'title' => 'Create New User',
				'page' => 'user_create'
			];

			$this->load->view('admin/layouts/dashboard', $data);
			return;
		}

		// All validation passed - Insert data
		$insertData = [
			'first_name' => $this->input->post('first_name', TRUE),
			'email' => $this->input->post('email', TRUE),
			'phone' => $this->input->post('phone', TRUE),
			'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
			'status' => $this->input->post('status'),
			'created_at' => date('Y-m-d H:i:s')
		];

		echo "<pre>Insert Data: ";
		print_r($insertData);
		echo "</pre>";

		// Attempt database insert
		$insert_result = $this->db->insert('users', $insertData);

		if ($insert_result) {
			echo "<h3 style='color:green;'>User created successfully!</h3>";

			// Set success flash message
			$this->session->set_flashdata(
				'success',
				'<div class="alert alert-success d-flex align-items-center">
                <i class="fas fa-check-circle me-2 fs-4"></i>
                <div>
                    <strong>Success!</strong> User created successfully.
                </div>
            </div>'
			);

			// Redirect to users list
			redirect('admin/user-index');

		} else {
			echo "<h3 style='color:red;'>Database Error!</h3>";
			echo "Error: " . $this->db->error()['message'];

			// Set error flash message
			$this->session->set_flashdata(
				'error',
				'<div class="alert alert-danger d-flex align-items-center">
                <i class="fas fa-times-circle me-2 fs-4"></i>
                <div>
                    <strong>Error!</strong> Failed to create user. Please try again.
                </div>
            </div>'
			);

			// Redirect back to create form
			redirect('admin/user-create');
		}
	}

	/* ================= USER VIEW DETAILS ================= */
	public function user_view($id)
	{
		$user = $this->db->where('id', $id)->get('users')->row();

		if (!$user) {
			show_404();
		}

		$data = [
			'title' => 'User Details - ' . $user->first_name,
			'page' => 'user_view',
			'user' => $user
		];

		$this->load->view('admin/layouts/dashboard', $data);
	}

	/* ================= USER EDIT PAGE ================= */
	public function user_edit($id)
	{
		$this->load->helper('form');
		$user = $this->db->where('id', $id)->get('users')->row();

		if (!$user) {
			show_404();
		}

		$data = [
			'title' => 'Edit User - ' . $user->first_name,
			'page' => 'user_edit',
			'user' => $user
		];

		$this->load->view('admin/layouts/dashboard', $data);
	}

	/* ================= USER UPDATE ================= */
	public function user_update($id)
	{
		// Load form helper for set_value() to work
		$this->load->helper('form');
		$this->load->library('form_validation');

		// Get current user data
		$current_user = $this->db->where('id', $id)->get('users')->row();

		// If user doesn't exist
		if (!$current_user) {
			$this->session->set_flashdata('error', 'User not found!');
			redirect('admin/user-index');
		}

		// Email validation (only check if changed)
		if ($this->input->post('email') != $current_user->email) {
			$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[users.email]');
		} else {
			$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
		}

		// Use 'first_name' instead of 'name'
		$this->form_validation->set_rules('first_name', 'Full Name', 'required|trim|min_length[2]|max_length[100]');
		$this->form_validation->set_rules('phone', 'Phone', 'trim|max_length[20]');
		$this->form_validation->set_rules('status', 'Status', 'required|in_list[active,inactive]');

		// Password is optional on update
		if ($this->input->post('password')) {
			$this->form_validation->set_rules('password', 'Password', 'min_length[6]');
			$this->form_validation->set_rules('confirm_password', 'Confirm Password', 'matches[password]');
		}

		if ($this->form_validation->run() == FALSE) {
			// VALIDATION FAILED - Load the edit view WITH form data
			// Don't redirect, load the view directly

			$data = [
				'title' => 'Edit User - ' . $current_user->first_name,
				'page' => 'user_edit',
				'user' => $current_user // Pass user data to view
			];

			$this->load->view('admin/layouts/dashboard', $data);
			return; // Important: Stop execution here
		} else {
			// VALIDATION PASSED - Update user
			$updateData = [
				'first_name' => $this->input->post('first_name', TRUE),
				'email' => $this->input->post('email', TRUE),
				'phone' => $this->input->post('phone', TRUE),
				'status' => $this->input->post('status'),
				'updated_at' => date('Y-m-d H:i:s')
			];

			// Update password only if provided
			if ($this->input->post('password')) {
				$updateData['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
			}

			$this->db->where('id', $id);

			if ($this->db->update('users', $updateData)) {
				$this->session->set_flashdata(
					'success',
					'<div class="alert alert-success d-flex align-items-center">
                    <i class="fas fa-check-circle me-2"></i>
                    <div><strong>Success!</strong> User updated successfully!</div>
                </div>'
				);
			} else {
				$this->session->set_flashdata(
					'error',
					'<div class="alert alert-danger d-flex align-items-center">
                    <i class="fas fa-times-circle me-2"></i>
                    <div><strong>Error!</strong> Failed to update user.</div>
                </div>'
				);
			}

			redirect('admin/user-index');
		}
	}

	/* ================= USER DELETE ================= */
	public function user_delete($id)
	{
		// Prevent deleting yourself
		$current_admin_id = $this->session->userdata('admin_id');
		if ($current_admin_id == $id) {
			$this->session->set_flashdata('error', 'You cannot delete your own account!');
			redirect('admin/user-index');
		}

		// Check if user exists
		$user = $this->db->where('id', $id)->get('users')->row();

		if (!$user) {
			$this->session->set_flashdata('error', 'User not found!');
			redirect('admin/user-index');
		}

		// Delete the user
		$this->db->where('id', $id);

		if ($this->db->delete('users')) {
			$this->session->set_flashdata('success', 'User deleted successfully!');
		} else {
			$this->session->set_flashdata('error', 'Failed to delete user. Please try again.');
		}

		redirect('admin/user-index');
	}

	/* ================= USER BULK ACTIONS ================= */
	public function user_bulk_action()
	{
		$action = $this->input->post('action');
		$user_ids = $this->input->post('user_ids');

		if (empty($user_ids)) {
			$this->session->set_flashdata('error', 'No users selected!');
			redirect('admin/user-index');
		}

		switch ($action) {
			case 'activate':
				$this->db->where_in('id', $user_ids)->update('users', ['status' => 'active']);
				$this->session->set_flashdata('success', 'Selected users activated successfully!');
				break;

			case 'deactivate':
				$this->db->where_in('id', $user_ids)->update('users', ['status' => 'inactive']);
				$this->session->set_flashdata('success', 'Selected users deactivated successfully!');
				break;

			case 'delete':
				// Prevent deleting yourself
				$current_admin_id = $this->session->userdata('admin_id');
				if (in_array($current_admin_id, $user_ids)) {
					$this->session->set_flashdata('error', 'You cannot delete your own account!');
					redirect('admin/user-index');
				}

				$this->db->where_in('id', $user_ids)->delete('users');
				$this->session->set_flashdata('success', 'Selected users deleted successfully!');
				break;

			default:
				$this->session->set_flashdata('error', 'Invalid action selected!');
				break;
		}

		redirect('admin/user-index');
	}

	/* Terms and Condtions */
	private function pageResponse($slug, $title)
	{
		$this->output->set_content_type('application/json');

		$page = $this->db
			->where('slug', $slug)
			->get('static_pages')
			->row();

		if (!$page) {
			echo json_encode([
				'status' => 'error',
				'message' => $title . ' not found',
				'code' => 404
			]);
			return;
		}

		echo json_encode([
			'status' => 'success',
			'data' => [
				'title' => $page->title,
				'content' => $page->content,
				'updated_at' => $page->updated_at
			],
			'code' => 200
		]);
	}

	/* =========================
	   GET PAGES
	========================== */

	// In your Admin_dashboard controller, add these methods:
	public function Pages()
	{
		$pages = $this->db
			->order_by('updated_at', 'DESC')
			->get('static_pages')
			->result();

		$data = [
			'title' => 'Static Pages Management',
			'page' => 'static_pages',
			'pages' => $pages
		];

		$this->load->view('admin/layouts/dashboard', $data);
	}


	public function edit_page($id)
	{
		// Add authentication check
		if (!$this->session->userdata('admin_logged_in')) {
			redirect('admin/login');
		}

		$this->load->helper('form');

		$page = $this->db->where('id', $id)->get('static_pages')->row();

		if (!$page) {
			$this->session->set_flashdata('error', 'Page not found!');
			redirect('admin/static-pages');
		}

		$data = [
			'title' => 'Edit Page - ' . $page->title,
			'page' => 'edit_static_page',
			'page_data' => $page
		];

		$this->load->view('admin/layouts/dashboard', $data);
	}

	public function update_page($id)
	{
		// Add authentication check
		if (!$this->session->userdata('admin_logged_in')) {
			redirect('admin/login');
		}

		$this->load->library('form_validation');

		$this->form_validation->set_rules('title', 'Title', 'required|trim');
		$this->form_validation->set_rules('content', 'Content', 'required|trim');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('admin/edit-page/' . $id);
		}

		$update_data = [
			'title' => $this->input->post('title'),
			'content' => $this->input->post('content'),
			'updated_at' => date('Y-m-d H:i:s')
		];

		$this->db->where('id', $id)->update('static_pages', $update_data);

		$this->session->set_flashdata('success', 'Page updated successfully!');
		redirect('admin/static-pages');
	}

	public function create_page()
	{
		// Add authentication check
		if (!$this->session->userdata('admin_logged_in')) {
			redirect('admin/login');
		}

		$this->load->helper('form');

		$data = [
			'title' => 'Create New Page',
			'page' => 'create_static_page'
		];

		$this->load->view('admin/layouts/dashboard', $data);
	}

	public function save_page()
	{
		$this->form_validation->set_rules('title', 'Title', 'required');
		$this->form_validation->set_rules('slug', 'Slug', 'required|is_unique[static_pages.slug]');
		$this->form_validation->set_rules('content', 'Content', 'required');

		if ($this->form_validation->run() === FALSE) {
			redirect('admin/create-page');
		}

		$this->db->insert('static_pages', [
			'title' => $this->input->post('title'),
			'slug' => $this->input->post('slug'),
			'content' => $this->input->post('content'),
			'created_at' => date('Y-m-d H:i:s'),
			'updated_at' => date('Y-m-d H:i:s')
		]);

		redirect('admin/static-pages');
	}


	public function delete_page($id)
	{
		// Add authentication check
		if (!$this->session->userdata('admin_logged_in')) {
			redirect('admin/login');
		}

		$page = $this->db->where('id', $id)->get('static_pages')->row();

		if (!$page) {
			$this->session->set_flashdata('error', 'Page not found!');
			redirect('admin/static-pages');
		}

		// Prevent deletion of core pages
		$core_pages = ['terms', 'privacy', 'faq', 'contact', 'about'];
		if (in_array($page->slug, $core_pages)) {
			$this->session->set_flashdata('error', 'Cannot delete core pages!');
			redirect('admin/static-pages');
		}

		$this->db->where('id', $id)->delete('static_pages');

		$this->session->set_flashdata('success', 'Page deleted successfully!');
		redirect('admin/static-pages');
	}

	// Add this private method if missing
	private function getStaticPage($slug)
	{
		return $this->db
			->select('title, content, updated_at')
			->where('slug', $slug)
			->get('static_pages')
			->row();
	}


	public function getTerms()
	{
		$this->output->set_content_type('application/json');

		$page = $this->getStaticPage('terms');

		if (!$page) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Terms & Conditions not found',
				'code' => 404
			]);
			exit;
		}

		echo json_encode([
			'status' => 'success',
			'data' => $page,
			'code' => 200
		]);
		exit;
	}


	public function getPrivacy()
	{
		$this->output->set_content_type('application/json');

		$page = $this->getStaticPage('privacy');

		if (!$page) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Privacy Policy not found',
				'code' => 404
			]);
			exit;
		}

		echo json_encode([
			'status' => 'success',
			'data' => $page,
			'code' => 200
		]);
		exit;
	}

	public function getFAQ()
	{
		$this->output->set_content_type('application/json');

		$page = $this->getStaticPage('faq');

		if (!$page) {
			echo json_encode([
				'status' => 'error',
				'message' => 'FAqs not found',
				'code' => 404
			]);
			exit;
		}

		echo json_encode([
			'status' => 'success',
			'data' => $page,
			'code' => 200
		]);
		exit;
	}


	public function getContact()
	{
		$this->output->set_content_type('application/json');

		$page = $this->getStaticPage('contact');

		if (!$page) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Contact page not found',
				'code' => 404
			]);
			exit;
		}

		echo json_encode([
			'status' => 'success',
			'data' => $page,
			'code' => 200
		]);
		exit;
	}


	public function getAbout()
	{
		$this->output->set_content_type('application/json');

		$page = $this->getStaticPage('about');

		if (!$page) {
			echo json_encode([
				'status' => 'error',
				'message' => 'About Us page not found',
				'code' => 404
			]);
			exit;
		}

		echo json_encode([
			'status' => 'success',
			'data' => $page,
			'code' => 200
		]);
		exit;
	}

	// ================= PORTFOLIO CATEGORIES =================
	public function portfolio_categories()
	{
		$this->load->model('Portfolio_model');
		$data = [
			'title' => 'Portfolio Categories',
			'page' => 'portfolio_categories',
			'categories' => $this->Portfolio_model->get_categories()
		];
		$this->load->view('admin/layouts/dashboard', $data);
	}

	public function portfolio_category_save()
	{
		$this->load->model('Portfolio_model');
		$name = $this->input->post('name');

		if (empty($name)) {
			$this->session->set_flashdata('error', 'Category name is required');
			redirect('admin/portfolio_categories');
		}

		$data = ['name' => $name, 'created_at' => date('Y-m-d H:i:s')];
		if ($this->Portfolio_model->add_category($data)) {
			$this->session->set_flashdata('success', 'Category created successfully');
		} else {
			$this->session->set_flashdata('error', 'Failed to create category');
		}
		redirect('admin/portfolio_categories');
	}

	public function portfolio_category_delete($id)
	{
		$this->load->model('Portfolio_model');
		if ($this->Portfolio_model->delete_category($id)) {
			$this->session->set_flashdata('success', 'Category deleted successfully');
		} else {
			$this->session->set_flashdata('error', 'Failed to delete category');
		}
		redirect('admin/portfolio_categories');
	}

	// ================= PORTFOLIO MEDIA =================
	public function portfolio_media()
	{
		$this->load->model('Portfolio_model');
		$data = [
			'title' => 'Portfolio Media',
			'page' => 'portfolio_media',
			'media' => $this->Portfolio_model->get_media(),
			'categories' => $this->Portfolio_model->get_categories()
		];
		$this->load->view('admin/layouts/dashboard', $data);
	}

	public function portfolio_media_save()
	{
		$this->load->model('Portfolio_model');

		$category_id = $this->input->post('category_id');
		$title = $this->input->post('title');
		$sub_category = $this->input->post('sub_category');
		$type = $this->input->post('type');
		$source_type = $this->input->post('source_type');
		$link_url = $this->input->post('link_url');

		if (empty($category_id) || empty($type) || empty($source_type)) {
			$this->session->set_flashdata('error', 'Missing required fields');
			redirect('admin/portfolio_media');
		}

		$upload_path = './assets/uploads/portfolio/';
		if (!is_dir($upload_path))
			mkdir($upload_path, 0777, true);

		$config['upload_path'] = $upload_path;
		$config['allowed_types'] = 'gif|jpg|jpeg|png|mp4|avi|mov|wmv';
		$config['max_size'] = 50000;
		$config['encrypt_name'] = TRUE;
		$this->load->library('upload', $config);

		$file_path = null;
		$thumbnail_path = null;

		if ($source_type == 'local') {
			if (isset($_FILES['media_file']) && !empty($_FILES['media_file']['name'])) {
				if ($this->upload->do_upload('media_file')) {
					$file_path = 'assets/uploads/portfolio/' . $this->upload->data('file_name');
				} else {
					$this->session->set_flashdata('error', 'Upload failed: ' . $this->upload->display_errors('', ''));
					redirect('admin/portfolio_media');
				}
			}
		} else {
			$file_path = $link_url;
		}

		if (isset($_FILES['thumbnail']) && !empty($_FILES['thumbnail']['name'])) {
			if ($this->upload->do_upload('thumbnail')) {
				$thumbnail_path = 'assets/uploads/portfolio/' . $this->upload->data('file_name');
			}
		}

		// Auto-fetch YouTube thumbnail if it's a link and no manual thumbnail was uploaded
		if ($source_type == 'link' && $type == 'video' && empty($thumbnail_path)) {
			$video_id = $this->_get_youtube_id($file_path);
			if ($video_id) {
				$thumbnail_path = "https://img.youtube.com/vi/{$video_id}/maxresdefault.jpg";
			}
		}

		$data = [
			'category_id' => $category_id,
			'title' => $title,
			'sub_category' => empty($sub_category) ? null : $sub_category,
			'type' => $type,
			'source_type' => $source_type,
			'file_path' => $file_path,
			'thumbnail_path' => $thumbnail_path,
			'created_at' => date('Y-m-d H:i:s')
		];

		if ($this->Portfolio_model->add_media($data)) {
			$this->session->set_flashdata('success', 'Media saved successfully');
		} else {
			$this->session->set_flashdata('error', 'Failed to save media');
		}
		redirect('admin/portfolio_media');
	}

	public function portfolio_media_delete($id)
	{
		$this->load->model('Portfolio_model');
		if ($this->Portfolio_model->delete_media($id)) {
			$this->session->set_flashdata('success', 'Media deleted successfully');
		} else {
			$this->session->set_flashdata('error', 'Failed to delete media');
		}
		redirect('admin/portfolio_media');
	}

	public function portfolio_media_bulk_save()
	{
		$this->load->model('Portfolio_model');
		$category_id = $this->input->post('category_id');
		$sub_category = $this->input->post('sub_category');
		$type = $this->input->post('type');
		$links_text = $this->input->post('links');

		if (empty($category_id) || empty($type) || empty($links_text)) {
			echo json_encode(['status' => false, 'message' => 'Missing required fields']);
			return;
		}

		$links = explode("\n", $links_text);
		$count = 0;
		foreach ($links as $link) {
			$link = trim($link);
			if (empty($link))
				continue;

			$thumbnail_path = null;
			if ($type == 'video') {
				$video_id = $this->_get_youtube_id($link);
				if ($video_id) {
					$thumbnail_path = "https://img.youtube.com/vi/{$video_id}/maxresdefault.jpg";
				}
			}

			$data = [
				'category_id' => $category_id,
				'title' => null, // Bulk usually doesn't have individual titles
				'sub_category' => empty($sub_category) ? null : $sub_category,
				'type' => $type,
				'source_type' => 'link',
				'file_path' => $link,
				'thumbnail_path' => $thumbnail_path,
				'created_at' => date('Y-m-d H:i:s')
			];

			if ($this->Portfolio_model->add_media($data)) {
				$count++;
			}
		}

		if ($count > 0) {
			echo json_encode(['status' => true, 'message' => "$count items imported successfully"]);
		} else {
			echo json_encode(['status' => false, 'message' => 'No valid links found']);
		}
	}

	public function update_media_order()
	{
		$this->load->model('Portfolio_model');
		$order = $this->input->post('order');
		if ($order) {
			$this->Portfolio_model->update_media_order($order);
			echo json_encode(['status' => true, 'message' => 'Order updated successfully']);
		} else {
			echo json_encode(['status' => false, 'message' => 'Invalid data']);
		}
	}

	private function _get_youtube_id($url)
	{
		$pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?|shorts)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i';
		if (preg_match($pattern, $url, $matches)) {
			return $matches[1];
		}
		return false;
	}
}


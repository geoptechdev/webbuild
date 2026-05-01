<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Portfolio_api extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Portfolio_model');
        $this->load->helper(array('form', 'url'));
        
        // Disable CORS for API (optional, can be modified as per needs)
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, DELETE, PUT, OPTIONS');
        header('Access-Control-Allow-Headers: Origin, Content-Type, Accept, Authorization');
        
        if ($this->input->server('REQUEST_METHOD') == 'OPTIONS') {
            exit();
        }
    }

    private function json_response($status, $message, $data = null) {
        $response = array('status' => $status, 'message' => $message);
        if ($data !== null) {
            $response['data'] = $data;
        }
        echo json_encode($response);
        exit;
    }

    // ==========================================
    // CATEGORY APIS
    // ==========================================

    // Get all categories
    public function get_categories() {
        $categories = $this->Portfolio_model->get_categories();
        $this->json_response(true, 'Categories fetched successfully', $categories);
    }

    // Create a new category (POST)
    public function create_category() {
        $name = $this->input->post('name');
        if (empty($name)) {
            // Also try to read JSON body
            $json = json_decode(file_get_contents("php://input"), true);
            if(isset($json['name'])) {
                $name = $json['name'];
            }
        }

        if (empty($name)) {
            $this->json_response(false, 'Category name is required');
        }

        $data = array(
            'name' => $name,
            'created_at' => date('Y-m-d H:i:s')
        );

        if ($this->Portfolio_model->add_category($data)) {
            $this->json_response(true, 'Category created successfully');
        } else {
            $this->json_response(false, 'Failed to create category');
        }
    }

    // Delete a category (POST or DELETE)
    public function delete_category($id = null) {
        if (!$id) {
            $id = $this->input->post('id');
        }
        if (!$id) {
            $this->json_response(false, 'Category ID is required');
        }

        if ($this->Portfolio_model->delete_category($id)) {
            $this->json_response(true, 'Category deleted successfully');
        } else {
            $this->json_response(false, 'Failed to delete category');
        }
    }


    // ==========================================
    // MEDIA UPLOAD APIS
    // ==========================================

    // Get media
    public function get_media($category_id = null) {
        $media = $this->Portfolio_model->get_media($category_id);
        
        // Append base url to local files
        foreach ($media as $m) {
            if ($m->source_type == 'local') {
                if ($m->file_path) $m->file_path = base_url($m->file_path);
            }
            if ($m->thumbnail_path && strpos($m->thumbnail_path, 'http') === false) {
                $m->thumbnail_path = base_url($m->thumbnail_path);
            }
        }
        
        $this->json_response(true, 'Media fetched successfully', $media);
    }

    // Upload / Add new media (POST)
    public function upload_media() {
        $category_id = $this->input->post('category_id');
        $title = $this->input->post('title');
        $sub_category = $this->input->post('sub_category'); // Optional sub-category
        $type = $this->input->post('type'); // "photo" or "video"
        $source_type = $this->input->post('source_type'); // "local" or "link"
        $link_url = $this->input->post('link_url'); // Used if source_type is link

        if (empty($category_id) || empty($type) || empty($source_type)) {
            $this->json_response(false, 'Missing required fields: category_id, type, source_type');
        }

        // Configuration for file upload
        $upload_path = './assets/uploads/portfolio/';
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, true);
        }

        $config['upload_path']   = $upload_path;
        $config['allowed_types'] = 'gif|jpg|jpeg|png|mp4|avi|mov|wmv';
        $config['max_size']      = 50000; // 50MB
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload', $config);

        $file_path = null;
        $thumbnail_path = null;

        // Process file upload if local
        if ($source_type == 'local') {
            if (isset($_FILES['media_file']) && !empty($_FILES['media_file']['name'])) {
                if ($this->upload->do_upload('media_file')) {
                    $upload_data = $this->upload->data();
                    $file_path = 'assets/uploads/portfolio/' . $upload_data['file_name'];
                } else {
                    $this->json_response(false, 'Media file upload failed: ' . $this->upload->display_errors('',''));
                }
            } else {
                $this->json_response(false, 'media_file is required when source_type is local');
            }
        } else {
            // It's a drive link or youtube link
            if (empty($link_url)) {
                $this->json_response(false, 'link_url is required when source_type is link');
            }
            $file_path = $link_url;

            // Auto-fetch YouTube thumbnail if it's a youtube link and no thumbnail is uploaded
            if ((strpos($link_url, 'youtube.com') !== false || strpos($link_url, 'youtu.be') !== false) && (!isset($_FILES['thumbnail']) || empty($_FILES['thumbnail']['name']))) {
                $video_id = '';
                // Improved Regex to catch various YouTube formats (shorts, watch?v=, youtu.be/, etc.)
                $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?|shorts)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i';
                if (preg_match($pattern, $link_url, $matches)) {
                    $video_id = $matches[1];
                }

                if (!empty($video_id)) {
                    $thumbnail_path = "https://img.youtube.com/vi/{$video_id}/maxresdefault.jpg";
                }
            }
        }

        // Process thumbnail if user provides one (overrides auto-fetch)
        if (isset($_FILES['thumbnail']) && !empty($_FILES['thumbnail']['name'])) {
            if ($this->upload->do_upload('thumbnail')) {
                $thumb_data = $this->upload->data();
                $thumbnail_path = 'assets/uploads/portfolio/' . $thumb_data['file_name'];
            }
        }

        $data = array(
            'category_id' => $category_id,
            'title' => $title,
            'sub_category' => empty($sub_category) ? null : $sub_category,
            'type' => $type,
            'source_type' => $source_type,
            'file_path' => $file_path,
            'thumbnail_path' => $thumbnail_path,
            'created_at' => date('Y-m-d H:i:s')
        );

        if ($this->Portfolio_model->add_media($data)) {
            $this->json_response(true, 'Media uploaded successfully', $data);
        } else {
            $this->json_response(false, 'Failed to save media to database');
        }
    }

    // Delete media
    public function delete_media($id = null) {
        if (!$id) {
            $id = $this->input->post('id');
        }
        if (!$id) {
            $this->json_response(false, 'Media ID is required');
        }

        $media = $this->Portfolio_model->get_media_by_id($id);
        if (!$media) {
            $this->json_response(false, 'Media not found');
        }

        // Delete files if local
        if ($media->source_type == 'local' && !empty($media->file_path)) {
            if (file_exists(FCPATH . $media->file_path)) {
                unlink(FCPATH . $media->file_path);
            }
        }
        if (!empty($media->thumbnail_path)) {
            if (file_exists(FCPATH . $media->thumbnail_path)) {
                unlink(FCPATH . $media->thumbnail_path);
            }
        }

        if ($this->Portfolio_model->delete_media($id)) {
            $this->json_response(true, 'Media deleted successfully');
        } else {
            $this->json_response(false, 'Failed to delete media');
        }
    }
}

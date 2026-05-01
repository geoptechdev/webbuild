<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Portfolio_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        // Check if tables exist, if not create them
        $this->init_tables();
    }

    private function init_tables() {
        if (!$this->db->table_exists('portfolio_categories')) {
            $this->load->dbforge();
            $fields = array(
                'id' => array('type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE, 'auto_increment' => TRUE),
                'name' => array('type' => 'VARCHAR', 'constraint' => '255'),
                'created_at' => array('type' => 'DATETIME', 'null' => TRUE),
            );
            $this->dbforge->add_field($fields);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->create_table('portfolio_categories');
        }

        if (!$this->db->table_exists('portfolio_media')) {
            $this->load->dbforge();
            $fields = array(
                'id' => array('type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE, 'auto_increment' => TRUE),
                'category_id' => array('type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE),
                'title' => array('type' => 'VARCHAR', 'constraint' => '255', 'null' => TRUE),
                'sub_category' => array('type' => 'VARCHAR', 'constraint' => '255', 'null' => TRUE),
                'type' => array('type' => 'ENUM("photo","video")', 'default' => 'photo'),
                'source_type' => array('type' => 'ENUM("local","link")', 'default' => 'local'),
                'file_path' => array('type' => 'TEXT', 'null' => TRUE),
                'thumbnail_path' => array('type' => 'TEXT', 'null' => TRUE),
                'sort_order' => array('type' => 'INT', 'constraint' => 11, 'default' => 0),
                'created_at' => array('type' => 'DATETIME', 'null' => TRUE),
            );
            $this->dbforge->add_field($fields);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->create_table('portfolio_media');
        } else {
            $this->load->dbforge();
            // Check if sub_category exists, if not add it
            if (!$this->db->field_exists('sub_category', 'portfolio_media')) {
                $column = array(
                    'sub_category' => array('type' => 'VARCHAR', 'constraint' => '255', 'null' => TRUE, 'after' => 'title')
                );
                $this->dbforge->add_column('portfolio_media', $column);
            }
            // Check if sort_order exists, if not add it
            if (!$this->db->field_exists('sort_order', 'portfolio_media')) {
                $column = array(
                    'sort_order' => array('type' => 'INT', 'constraint' => 11, 'default' => 0, 'after' => 'thumbnail_path')
                );
                $this->dbforge->add_column('portfolio_media', $column);
            }
            // Ensure title is nullable (modify if needed)
            $column_info = $this->db->query("SHOW COLUMNS FROM portfolio_media LIKE 'title'")->row();
            if ($column_info && $column_info->Null == 'NO') {
                $modify = array(
                    'title' => array('name' => 'title', 'type' => 'VARCHAR', 'constraint' => '255', 'null' => TRUE)
                );
                $this->dbforge->modify_column('portfolio_media', $modify);
            }
        }
    }

    public function get_categories() {
        $this->db->select('portfolio_categories.*, 
            COALESCE(SUM(CASE WHEN portfolio_media.type = "photo" THEN 1 ELSE 0 END), 0) as photo_count,
            COALESCE(SUM(CASE WHEN portfolio_media.type = "video" THEN 1 ELSE 0 END), 0) as video_count'
        );
        $this->db->from('portfolio_categories');
        $this->db->join('portfolio_media', 'portfolio_media.category_id = portfolio_categories.id', 'left');
        $this->db->group_by('portfolio_categories.id');
        $this->db->order_by('portfolio_categories.id', 'DESC');
        return $this->db->get()->result();
    }

    public function add_category($data) {
        return $this->db->insert('portfolio_categories', $data);
    }

    public function update_category($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('portfolio_categories', $data);
    }

    public function delete_category($id) {
        $this->db->where('id', $id);
        return $this->db->delete('portfolio_categories');
    }

    // --- MEDIA METHODS ---
    public function get_media($category_id = null) {
        $this->db->select('portfolio_media.*, portfolio_categories.name as category_name');
        $this->db->from('portfolio_media');
        $this->db->join('portfolio_categories', 'portfolio_categories.id = portfolio_media.category_id', 'left');
        if ($category_id) {
            $this->db->where('category_id', $category_id);
        }
        $this->db->order_by('portfolio_media.sort_order', 'ASC');
        $this->db->order_by('portfolio_media.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_media_by_id($id) {
        $this->db->where('id', $id);
        return $this->db->get('portfolio_media')->row();
    }

    public function add_media($data) {
        // Set sort_order as the next available number in the category
        $this->db->select_max('sort_order');
        $this->db->where('category_id', $data['category_id']);
        $max = $this->db->get('portfolio_media')->row()->sort_order;
        $data['sort_order'] = (int)$max + 1;

        return $this->db->insert('portfolio_media', $data);
    }

    public function update_media_order($order_data) {
        foreach ($order_data as $id => $order) {
            $this->db->where('id', $id);
            $this->db->update('portfolio_media', array('sort_order' => $order));
        }
        return true;
    }

    public function update_media($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('portfolio_media', $data);
    }

    public function delete_media($id) {
        $this->db->where('id', $id);
        return $this->db->delete('portfolio_media');
    }
}

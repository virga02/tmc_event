<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Circle_master extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function index()
    {
        $data['circle_list'] = $this->db->get('circle')->result_array();
        $this->load->view('circle_master', $data);
    }

    public function store()
    {
        $data = [
            'circle_group' => $this->input->post('circle_group'),
            'company_id'   => $this->input->post('company_id'),
            'company_name' => $this->input->post('company_name'),
            'circle_name'  => $this->input->post('circle_name'),
            'stream_code'  => $this->input->post('stream_code'),
            'seq'          => $this->input->post('seq'),
            'created_date' => date('Y-m-d H:i:s')
        ];

        $this->db->insert('circle', $data);
        redirect('admin/circle_master');
    }

    public function delete($id)
    {
        $this->db->delete('circle', ['id' => $id]);
        redirect('admin/circle_master');
    }
}

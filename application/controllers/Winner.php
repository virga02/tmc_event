<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Winner extends CI_Controller {

	function __construct()
	{
		parent::__construct();
		$this->load->helper(array('form', 'url')); 
		$this->load->library('email');	
		$this->load->model('generalmodel');
		date_default_timezone_set("Asia/Bangkok");
	}
	

	public function index()
	{
		$kodetiket = $this->input->post('tiket');
        
        $data = array();

        if ($this->input->post()) {
            $data['cek_tiket'] = $this->db->query("SELECT * FROM doorprize_winner WHERE ticket_code = '$kodetiket' ")->row_array();
        }


        $this->load->view('admin/winner',$data);
	}

	

}

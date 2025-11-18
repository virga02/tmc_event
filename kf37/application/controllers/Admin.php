<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

	function __construct() 
	{
		parent::__construct();
		$this->load->helper(array('form', 'url'));
		$this->load->library('email');	
		$this->load->model('generalmodel');
		$this->load->model('kaizenmodel');
		
		$this->sess  = $this->session->userdata('ses_kaizen_festival');
		date_default_timezone_set("Asia/Bangkok");
		$sessrole = $this->sess['role'];
		if (!empty($this->sess['id'])) {
			if ($sessrole == 2) {
				redirect('');
			}
		}else{
			redirect('');
		}		
	}

	public function index()
	{
		$this->dashboard();
	}

	public function dashboard()
	{
		$data['sess'] 	= $this->sess;
		$data['_menu']	= 'menu-1';
		$data['header']	= 'Kaizen Festival';
		$data['list_participant']		= $this->kaizenmodel->get_percent_regis_company();
		$this->load->view('admin/dashboard',$data);
	}	

	public function scanlunch($param)
	{
		$data['sess'] 			= $this->sess;
		$data['_menu']			= 'menu-1';
		$data['header']			= 'Kaizen Festival';
		$data['stream']			= !empty($_GET['is_stream']) ? $_GET['is_stream'] : '';
		$data['list_stream'] 	= $this->kaizenmodel->get_list_stream();

		$data['list_data_1'] 	= $this->kaizenmodel->get_data_regis_vs_present_1($data['stream']);
		$data['list_data_2'] 	= $this->kaizenmodel->get_data_regis_vs_present_2();	
		
		$data['riwayat_1'] 		= $this->kaizenmodel->get_data_regis_vs_riwayat($data['stream']);
		$data['riwayat_2'] 		= $this->kaizenmodel->get_data_regis_vs_riwayat();

		if ($param == 1) {
			$this->load->view('admin/scan_lunch_1',$data);
		}else{
			$this->load->view('admin/scan_lunch_2',$data);
		}
		
	}

	public function generate_doorprize(Type $var = null)
	{
		$data['sess'] 			= $this->sess;
		$data['_menu']			= 'menu-1';
		$data['header']			= 'Kaizen Festival';
		$data['datalist']		= $this->db->query("SELECT * FROM winner where category = 'DOORPRIZES' ORDER BY guest_code, doorprize ASC")->result_array();
		$this->load->view('admin/generate_doorprize',$data);
	}


	
	public function pickup_doorprize()
	{
		$data['sess'] 			= $this->sess;
		$data['_menu']			= 'menu-1';
		$data['header']			= 'Kaizen Festival';

		if ($_POST) {

			$code = $this->input->post('txt_id');
			$config['upload_path']   = './upload/';
			$config['allowed_types'] = '*';
			$config['encrypt_name']  = true;
			$this->load->library('upload', $config);
			$this->upload->initialize($config);    
	  
			if ( ! $this->upload->do_upload('attach')){
				$this->session->set_flashdata('message_display_error', $this->upload->display_errors());		 
			}else{
				$fileupload = array('upload_data' => $this->upload->data());
				$fileName 	= $fileupload['upload_data']['file_name'];
				$fileLocate = "upload/".$fileName;	
				$_update 	= array('att1'	=> 1,'attach' => $fileLocate, 'pickup_time' => date('Y-m-d H:i:s'));
				$this->generalmodel->updatedata(array('id' => $code),$_update,'winner');
				$this->session->set_flashdata('message_display', 'Data berhasil di tambahkan');		        
			}      
			
			redirect('admin/pickup_doorprize',$data);
		}

		$data['datalist']		= $this->db->query("SELECT * FROM winner where category = 'DOORPRIZES' AND att1 IS NULL ORDER BY guest_code, doorprize ASC")->result_array();
		$data['datalisthistory']= $this->db->query("SELECT * FROM winner where category = 'DOORPRIZES' AND att1 IS NOT NULL ORDER BY guest_code, doorprize ASC")->result_array();
		$this->load->view('admin/pickup_doorprize',$data);
	}


	public function generate_now()
	{
		$data = $this->db->query("SELECT * FROM doorprize")->result_array();

		$ar_temp = array();
		foreach ($data as $key => $value) {

			$doorprize 	= $value['doorprize'];
			$qty 		= $value['qty'];

			for ($i=1; $i <= $qty ; $i++) { 
				array_push(
					$ar_temp,
					array(
						'num' => $key+1,
						'dooprize' => $doorprize
					)
				);
			}
		}

		$this->db->query("DELETE FROM winner where category = 'DOORPRIZES'");

		foreach ($ar_temp as $key => $value) {

			$guest = $this->db->query("SELECT * FROM guests where att1 is not null and ticket_code not in (SELECT guest_code from winner) order by RAND() LIMIT 1")->row();
			
			if (!empty($guest)) {
				$insert = array(
					'category' 		=> 'DOORPRIZES',
					'guest_code'	=> $guest->ticket_code,
					'guest_name' 	=> $guest->guest_name,
					'guest_company' => $guest->company_name,
					'doorprize' 	=> $value['dooprize']
				);

				$this->generalmodel->insertdata($insert,'winner');
			}
			
		}

		$data['messageIcon'] = "success";
		$this->session->set_flashdata('success','Data berhasil di generate !');		
		redirect('admin/generate_doorprize');
	}


	public function confirmlunch_1($stream = null)
	{

		if ($_POST) {
			// var_dump($_POST);
			// return false;
			$list = $this->kaizenmodel->get_detail_present_for_lunch($_POST['txt_id']);
			foreach ($list as $key => $value) {
				$this->generalmodel->updatedata(array('id' => $value['id']),array('att2' => date('Y-m-d H:i:s'), 'att3' => $_POST['txt_pic']),'guests');
			}
		}

		$data['messageIcon'] = "success";
		$this->session->set_flashdata('success','Data berhasil di konfirmasi !');		
		redirect('admin/scanlunch/1?is_stream='.$stream.'');
	}

	public function confirmlunch_2($key = null)
	{

		if ($_POST) {
			// var_dump($_POST);
			// return false;
			$list = $this->kaizenmodel->get_detail_present_for_lunch_supporting($_POST['txt_id']);
			foreach ($list as $key => $value) {
				$this->generalmodel->updatedata(array('id' => $value['id']),array('att2' => date('Y-m-d H:i:s'), 'att3' => $_POST['txt_pic']),'guests');
			}
		}

		$data['messageIcon'] = "success";
		$this->session->set_flashdata('success','Data berhasil di konfirmasi !');		
		redirect('admin/scanlunch/2');
	}


	public function fetch_detail_company()
	{
		$key 				= $this->input->post('key');
		$data_list 	= $this->kaizenmodel->fetch_participant_company($key);
		echo json_encode($data_list);	
	}

	public function fetch_detail_circle()
	{
		$key 				= $this->input->post('key');
		$data_list 	= $this->kaizenmodel->get_detail_present_for_lunch($key);
		echo json_encode($data_list);	
	}
	
	public function fetch_detail_supproting()
	{
		$key 				= $this->input->post('key');
		$data_list 	= $this->kaizenmodel->get_detail_present_for_lunch_supporting($key);
		echo json_encode($data_list);	
	}
	
	public function manual_checkin() {
	    $id = $this->input->post('id');
	    $update = $this->kaizenmodel->manual_checkin($id);
		echo json_encode($update);
	}
		

}

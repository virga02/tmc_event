<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

	function __construct(){
		parent::__construct();

		$this->load->library('session');
		$this->load->library('form_validation');		
		$this->load->model('authmodel');
		date_default_timezone_set("Asia/Bangkok");
	}


	public function index() 
	{

		// $data  = $this->db->query("SELECT * FROM users")->result_array();
		// foreach ($data as $key => $value) {
		// 	$user = $value['username'];
		// 	$pass = md5($value['rand_user']);
		// 	$this->db->query("
		// 		UPDATE users
		// 		SET password = '$pass'
		// 		WHERE username = '$user'
		// 	");
		// }

		if (!empty($this->session->userdata('ses_kaizen_festival')['role'])) {
			$this->base_page_by_role();
		}
		
		$this->load->view('login-page');
	}


	public function login()
	{ 
		$data = array(
			'message_display' => '',
			'message_logout' 	=> ''
		);

		$username	= htmlspecialchars($this->input->post('o_userlogin'),ENT_QUOTES);
		$password	= md5($this->input->post('o_password'));

		$cek_login=$this->authmodel->auth_login($username,$password);
		if($cek_login->num_rows() > 0){ // cek data 
			$data=$cek_login->row_array();
			//make session
			$this->session->set_userdata('ses_kaizen_festival',$data);
			$this->base_page_by_role();	
		}else{ 
			$this->session->set_flashdata('message_display', 'Upps, Username / Password anda salah !');
			redirect('');
		}  
	}		


	private function base_page_by_role() 
	{
		$role 		= $this->session->userdata('ses_kaizen_festival')['role'];
		$curpass 	= $this->session->userdata('ses_kaizen_festival')['password'];
		$ispass 	= $this->session->userdata('ses_kaizen_festival')['is_update'];
		$stdpass	= md5('kaizenfes');
		
		if ($role == 1) {
			redirect('admin');
		}else{
			if ($ispass != 'Y'){
				$this->changepass_page();
			}else{
				redirect('users');
			}					
			
		}
	}	

	public function changepass_page()
	{
		$this->load->view('change-password');
	}

	public function changepwsd()
	{
		$this->sess  = $this->session->userdata('ses_kaizen_festival');
		if (!empty($_POST)) {
			$username 			= $this->sess['username'];
			$passwordold		=	md5($this->input->post('old'));
			$passwordnew		=	md5($this->input->post('new'));
			$passwordrenew	=	md5($this->input->post('renew'));
			if($passwordnew == $passwordrenew){
				$authcheck = $this->authmodel->auth_logon($username)->row();
				if($authcheck->password == $passwordold){
					$this->db->query("UPDATE users SET password = '$passwordrenew', is_update = 'Y' WHERE username = '$username'");
					$data['messageText'] = "Berhasil merubah password";
					$data['messageIcon'] = "success";
					$this->session->set_flashdata('message_display','Berhasil merubah password');
				}else{
					$data['messageText'] = "Password lama yang anda masukan tidak sesuai";
					$data['messageIcon'] = "error";
					$this->session->set_flashdata('message_display','Password lama yang anda masukan tidak sesuai');						
				}
				redirect('auth',$data);	
			}else{
				$data['messageText'] = "Re-type password tidak sesuai";
				$data['messageIcon'] = "error";
				$this->session->set_flashdata('message_display','Re-type password tidak sesuai');
				redirect('auth',$data);				
			}			
		}			
	} 	
		


	public function logout() 
	{
		$this->session->unset_userdata('ses_kaizen_festival');
		redirect('');
	}
	

	// public function generate_password()
	// {
	// 	$result 	= $this->db->query("
	// 		SELECT * FROM users
	// 	")->result_array();

	// 	foreach ($result as $key => $value) {
	// 		$pass = substr(md5($value['username']),0,6);
	// 		$pass2 = md5($value['rand_user']);
	// 		$username = $value['username'];
	// 		$this->db->query("UPDATE users SET password = '$pass2' WHERE username = '$username'");
	// 	}
	// }


}

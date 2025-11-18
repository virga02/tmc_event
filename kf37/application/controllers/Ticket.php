<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ticket extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->helper(array('form', 'url'));
		$this->load->library('email');
		// $this->load->library('fpdf');	
		$this->load->model('generalmodel');
		$this->load->model('kaizenmodel');
		$this->sess  = $this->session->userdata('ses_kaizen_festival');
		date_default_timezone_set("Asia/Bangkok");
	}

	public function index($param = null)
	{
		$this->ticket_page();
	}

	public function ticket_page($param = null)
	{
		$data['param'] = $param;
		$data['content'] = $this->kaizenmodel->get_ticket_information($param);
		if(!empty($data['content'])){
			$this->load->view('output/ticket_page', $data);
		}else{
			$this->session->set_flashdata('error', 'E-Ticket tidak ditemukan !');
			redirect('');
		}
	}

	public function download_ticket($code)
	{
		$data = array();
		$this->load->view('output/ticket_pdf', $data);
	}


	// ------------------------------------------------------------------------ Blasting Ticket

	public function blast_ticket()
	{
		$data = $this->db->query("SELECT a.* FROM users a, company b WHERE 
									a.company_id = b.id 
									and a.is_update is null 
									and b.id >= 72")->result_array();
		foreach ($data as $key => $value) {
			$this->send_email($value['username'], $value['rand_user'], $value['company_id']);
		}
	}

	public function send_email($param2, $param3, $key)
	{
		$config = array(
			'protocol'  => 'smtp',
			'smtp_host' => 'ssl://smtp.hostinger.com',
			'smtp_port' => 465,
			// 'smtp_user' => 'admin@kaizen-festival.com',
			'smtp_user' => 'KF38@tmc-event.com',
			'smtp_pass' => '*Calief321',
			// 'smtp_pass' => 'Special.123',
			'mailtype'  => 'html',
			'charset'   => 'utf-8'
		);

		// Query untuk mengambil data perusahaan berdasarkan ID
		$content = $this->db->query("SELECT * FROM company WHERE id = '$key'")->row();

		// Cek apakah data perusahaan ditemukan
		if ($content) {
			// var_dump($content);
			// return false;
			// Jika data ditemukan, lanjutkan mengirimkan email
			$data['p2'] = $param2;
			$data['p3'] = $param3;
			$mesg = $this->load->view('output/send_auth_by_mail', $data, TRUE);

			$this->email->initialize($config);
			$this->email->set_mailtype("html");
			$this->email->set_newline("\r\n");
			$this->email->to($content->pic_email);
			$this->email->from('KF38@tmc-event.com', 'Undangan Kaizen Festival 38 - TMC');
			$this->email->subject('Undangan Kaizen Festival 38 - TMC');
			$this->email->message($mesg);
			// $this->email->attach(base_url('assets/undangan-kf35.pdf'));
			$this->email->send();
		} else {
			// Jika data tidak ditemukan, tampilkan pesan error atau log
			log_message('error', 'Company data not found for company_id: ' . $key);
			// Bisa juga memberikan feedback atau error handling lainnya sesuai kebutuhan
		}
		var_dump($content);
	}


	public function view_mail($param = null)
	{
		$data['content'] = array();
		$this->load->view('output/send_auth_by_mail', $data);
	}
}

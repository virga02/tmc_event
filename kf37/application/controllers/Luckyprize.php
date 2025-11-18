<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Luckyprize extends CI_Controller {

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
		$this->doorprize();
	}

	public function doorprize($param = null)
	{
		$data['_menu']	= 'menu-1';
		$data['header']	= 'EVENT | PAKO GROUP';
		$data['param']	= $param;		
		$this->load->view('output/doorprize_KF38',$data);		
	}

	public function get_winner_doorprize(){
		$result = $this->db->query("
			SELECT 
			CASE WHEN LENGTH(ticket_code) = 5 THEN CONCAT('0',ticket_code) ELSE ticket_code END ticket_code_new,
			CASE WHEN a.position = 'Peserta Circle' THEN CONCAT(b.circle_group,' - ',b.circle_name) ELSE a.`position`END circles,
			a.*
			FROM guests a
			LEFT JOIN circle b ON b.id = a.circle_id
			WHERE ticket_code not in (SELECT guest_code from winner) 
			AND a.position NOT IN ('Manager','Top Management','Committee')
			AND a.circle_group NOT IN ('Manager')
			AND att1 IS NOT NULL
			ORDER BY RAND() 
			LIMIT 1
		")->result();
		foreach ($result as $key => $value) {
			$this->generalmodel->insertdata(array('guest_code' => $value->ticket_code),'winner');		
			$temp = str_split($value->ticket_code_new);
			array_push($temp, $value->guest_name);
			array_push($temp, $value->company_name);
			array_push($temp, $value->circles);
			echo json_encode($temp);
		}
	}	

}

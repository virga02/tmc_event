<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wsvc extends CI_Controller {

	function __construct()
	{
		parent::__construct();
		$this->load->helper(array('form', 'url'));
		$this->load->library('email');	
		$this->load->model('generalmodel');
		$this->load->model('kaizenmodel');
	}
	
	public function get_faktur(){
	    $url_faktur = $this->input->get('url_faktur');

        $content = file_get_contents($url_faktur);

        header('Content-type: text/xml');

        echo $content;

	    
	}
	
	
	

}

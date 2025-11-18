<?php
class Authmodel extends CI_Model{

	public function __construct()
	{
		$this->load->database();
	}    

	function auth_login($username,$password){
		return $this->db->query("
			SELECT users.* FROM users 
			WHERE username='$username' AND password='$password' 
			LIMIT 1"
		);
	}	

	function auth_login_pakoku($param){
		return $this->db->query("
			SELECT users.* FROM users 
			WHERE username='$param'
			LIMIT 1"
		);
	}		

	public function auth_logon($username)
	{
		return $this->db->query("SELECT * FROM users WHERE username='$username' LIMIT 1");
	}	
}

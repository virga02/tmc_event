<?php
class Generalmodel extends CI_Model{
	public function __construct(){
		$this->load->database();
	}    

  public function insertdata($data,$table)
  {
    $this->db->insert($table,$data);
    return true;
  }

  public function updatedata($id,$data,$table)
  {
    $this->db->where($id);
    $this->db->update($table, $data);
    return true;
  }   

  public function deletedata($id,$table)
  {
    $this->db->where($id);
    $this->db->delete($table);
    return true;
  }	

}

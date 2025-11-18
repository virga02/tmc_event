<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Doorprize_model extends CI_Model {

    protected $table = 'doorprize';

    public function get_all() {
        return $this->db->get($this->table)->result_array();
    }
}

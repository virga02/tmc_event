<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Doorprize extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->helper(array('form', 'url'));
        $this->load->library('email');
        $this->load->model('generalmodel');
        $this->load->model('kaizenmodel');
        date_default_timezone_set("Asia/Bangkok");
    }

    public function list_doorprize()
    {
        $result = $this->db->query("SELECT * FROM guests WHERE ticket_code not in (SELECT guest_code from winner) and att1 is not null")->result_array();

        $result = $this->db->query("
	        SELECT * FROM guests 
            WHERE UPPER(company_name) not in (
            	SELECT swin.guest_company from (
            		SELECT    guest_code,
                              guest_name,
                              UPPER(guest_company) guest_company,
                              created_date,
                              @curRank := @curRank + 1 AS rank
                    FROM      winner p, (SELECT @curRank := 0) r
                    ORDER BY  created_date DESC
                ) swin
                WHERE swin.rank < 6
            )
            AND ticket_code not in (SELECT guest_code from winner) 
            and att1 is not null
	    ")->result_array();

        foreach ($result as $key => $value) {
            echo $value['id'] . ';' . $value['ticket_code'] . ';' . $value['guest_name'] . ';' . $value['company_name'] . ';'  . PHP_EOL;
        }
    }


    public function submit_winner()
    {
        $ticket_id         = !empty($this->input->get('ticket_id')) ? $this->input->get('ticket_id') : '';
        $ticket_code     = !empty($this->input->get('ticket_code')) ? $this->input->get('ticket_code') : '';
        $winner_name     = !empty($this->input->get('winner_name')) ? $this->input->get('winner_name') : '';
        $company         = !empty($this->input->get('company')) ? $this->input->get('company') : '';

        $this->db->query("
            INSERT INTO winner(id, guest_code, guest_name, guest_company, created_date)
            VALUES(
                '$ticket_id',
                '$ticket_code',
                '$winner_name',
                '$company',
                now()
            )
        ");
    }
}

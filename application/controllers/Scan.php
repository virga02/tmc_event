<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Scan extends CI_Controller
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

	public function scanpage($barcode = 999999)
	{
		$data['_menu']	= 'menu-1';
		$data['header']	= 'Kaizen Festival';
		$this->load->view('output/scan_page', $data);
	}

	public function doorprize($barcode = 999999)
	{
		$data['_menu']	= 'menu-1';
		$data['header']	= 'Kaizen Festival';
		$this->load->view('output/doorprize_page', $data);
	}

	public function welcomelist($barcode = 999999)
	{
		$data['_menu']	= 'menu-1';
		$data['header']	= 'Kaizen Festival';
		$this->load->view('output/welcomse_list', $data);
	}


	public function fetch_scan()
	{
		$ticket 	= $this->input->post('key');
		$content 	= $this->kaizenmodel->get_ticket_information($ticket);
		$data['user_ticket_data'] = array();

		if ($content  == null) {
			$flag 	= 3;
		} else {
			if (!empty($content)) {
				if ($content->status == 1) {
					$ar_update = array(
						'status' 	=> 2,
						'att1'		=> date('Y-m-d H:i:s'),
					);
					$this->generalmodel->updatedata(array('id' => $content->id), $ar_update, 'guests');
					$flag 	= 1;
				} else if ($content->status == 2) {
					$flag 	= 2;
				} else {
					$flag 	= 0;
				}
			} else {
				$flag 	= 0;
			}
		}

		$data = array(
			'key'			=> $ticket,
			'flag'			=> $flag,
			'ticket_data'	=> $content
		);

		echo json_encode($data);
	}


	public function fetch_scan_doorprize()
	{
		$ticket 	= $this->input->post('key');
		$content 	= $this->db->query("
			SELECT * FROM winner a
			LEFT JOIN guests b ON b.ticket_code = a.guest_code
			WHERE b.ticket_encypt = '$ticket'
		");

		if ($content->num_rows() > 0) {
			$data 	= $content->row();
			$flag 	= 1;
		} else {
			$data	= array();
			$flag 	= 0;
		}

		$data = array(
			'key'			=> $ticket,
			'flag'			=> $flag,
			'ticket_data'	=> $data
		);

		echo json_encode($data);
	}


	public function fetchDashboard()
	{
		$datalist = $this->db->query("SELECT * FROM guests WHERE att1 IS NOT NULL ORDER BY att1 DESC LIMIT 10")->result_array();
		$data = array('datalist'	=> $datalist);
		echo json_encode($data);
	}


	// gak di pake
	public function checkdp($param = null)
	{
		$data['_menu']	= 'menu-1';
		$data['header']	= 'Kaizen Festival';
		$data['param']	= $param;
		$this->load->view('output/doorprize_self_check', $data);
	}

	//gak dipake
	public function getdoorprizeold($param = null)
	{
		$data['_menu']	= 'menu-1';
		$data['header']	= 'Kaizen Festival';
		$data['param']	= $param;
		$this->load->view('output/doorprize_pickup', $data);
	}

public function getdoorprize()
{
    $ticket = $this->input->get('ticket');

    if (empty($ticket)) {
        $data['error'] = "Kode tiket harus diisi.";
        $this->load->view('output/doorprize_pickup', $data);
        return;
    }

    $winner = $this->db
        ->select('a.*, b.guest_name, b.company_name, b.position,
                  CONCAT(a.doorprize, " - ", a.category) AS doorprize_item')
        ->from('winner a')
        ->join('guests b', 'b.ticket_code = a.guest_code', 'left')
        ->where('a.guest_code', $ticket)
        ->get()
        ->row();

    if (!$winner) {
        $data['error'] = "Ticket tidak ditemukan atau belum memenangkan doorprize.";
        $this->load->view('output/doorprize_pickup', $data);
        return;
    }

    $data['winner'] = $winner;
    $data['error'] = "";

    $this->load->view('output/doorprize_pickup', $data);
}



public function save_attachment()
{
    $winner_id = $this->input->post('winner_id');
    $ticket    = $this->input->post('ticket');

    // Pastikan folder upload ada
    $upload_path = FCPATH . 'upload/winners/';

    if (!is_dir($upload_path)) {
        mkdir($upload_path, 0777, true);
    }

    // Konfigurasi upload
    $config['upload_path']   = $upload_path;
    $config['allowed_types'] = 'jpg|jpeg|png';
    $config['max_size']      = 2048;
    $config['encrypt_name']  = TRUE;

    $this->load->library('upload', $config);

    $filename = null;

    // Jika user meng-upload file
    if (!empty($_FILES['attach']['name'])) {

        if (!$this->upload->do_upload('attach')) {
            $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
            return redirect('scan/getdoorprize?ticket=' . $ticket);
        }

        // Upload berhasil → ambil nama file
        $upload_data = $this->upload->data();
        $filename = $upload_data['file_name'];
    }

    // Data yang mau disimpan
    $updateData = [
        'pickup_time'  => date('Y-m-d H:i:s'),
        'created_date' => date('Y-m-d H:i:s'),
        'att1'         => '1'
    ];

    // Jika ada file baru → tambahkan ke update
    if ($filename !== null) {
        $updateData['attach'] = $filename;
    }

    // Simpan
    $this->db->where('id', $winner_id)->update('winner', $updateData);

    $this->session->set_flashdata('success', "Pickup berhasil disimpan.");

    // Kembali ke halaman form tanpa parameter
    return redirect('scan/getdoorprize');
}












}

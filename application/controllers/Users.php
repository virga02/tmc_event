<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Users extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->helper(array('form', 'url'));
		$this->load->library('email');
		$this->load->library('Ciqrcode');
		$this->load->model('generalmodel');
		$this->load->model('kaizenmodel');
		$this->sess  = $this->session->userdata('ses_kaizen_festival');
		date_default_timezone_set("Asia/Bangkok");
		if (empty($this->sess['id'])) {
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
		$data['current_ticket']			= $this->ticket_code();
		$data['list_position']			= $this->kaizenmodel->get_list_position();
		$data['list_group_circle']		= $this->kaizenmodel->get_list_group_circle($data['sess']['company_id']);
		$data['list_participant']		= $this->kaizenmodel->get_list_participant($data['sess']['company_id']);
		$data['dashboard_info']			= $this->kaizenmodel->dashboard_information($data['sess']['company_id']);
		$this->load->view('user/dashboard', $data);
	}


public function register_new_participant()
{
    $data['sess'] = $this->sess;
    $company_code = $this->input->post('txt_code');
    $ticket = trim(strval($this->input->post('txt_ticket')));
    $ticket_encypt = md5($ticket);
    $company_name = $this->input->post('txt_company');
    $name_participant = $this->input->post('txt_name');
    $status = $this->input->post('opt_status');
    $category = $this->input->post('opt_cat');
    $category1 = $this->input->post('opt_cat1');
    $circle = $this->input->post('opt_circle');
    $phone = $this->input->post('txt_phone');
    $mail = $this->input->post('txt_mail');

    $check_qouta = $this->kaizenmodel->dashboard_information($data['sess']['company_id']);
    if ($check_qouta->available_ticket != 0) {
        $check_data = $this->kaizenmodel->check_available_ticket($ticket);

        if ($check_data->num_rows() == 0) {
            if ($status == 'Peserta Circle') {
                $get_stream = $this->kaizenmodel->get_stream_info($circle);

                $_insert = array(
                    'ticket_code'   => strval($ticket),
                    'ticket_encypt' => md5($ticket),
                    'guest_name'    => $name_participant,
                    'guest_mail'    => $mail,
                    'guest_phone'   => $phone,
                    'company_id'    => $company_code,
                    'company_name'  => $company_name,
                    'position'      => $status,
                    'circle_group'  => $category,
                    'circle_id'     => $circle,
                    'stream_code'   => $get_stream->stream_code,
                    'status'        => 1,
                    'att0'          => date('Y-m-d H:i:s'),
                );
            } else {
                $_insert = array(
                    'ticket_code'   => strval($ticket),
                    'ticket_encypt' => md5($ticket),
                    'guest_name'    => $name_participant,
                    'guest_mail'    => $mail,
                    'guest_phone'   => $phone,
                    'company_id'    => $company_code,
                    'company_name'  => $company_name,
                    'position'      => $status,
                    'circle_group'  => $category1,
                    'circle_id'     => '',
                    'stream_code'   => '',
                    'status'        => 1,
                    'att0'          => date('Y-m-d H:i:s'),
                );
            }

            // === Generate QR Code ===
            $filename = md5($ticket) . '.png';
            $params = array(
                'data'     => $ticket,
                'level'    => 'H',
                'size'     => 10,
                'savename' => FCPATH . 'assets/images/qrcode/' . $filename,
            );
            $this->ciqrcode->generate($params);
            $_insert['qrcode_path'] = 'assets/images/qrcode/' . $filename;

            // === Simpan ke database ===
            $this->generalmodel->insertdata($_insert, 'guests');
            $key = $this->db->insert_id();

            // === Kirim email dan update status_send ===
            $isSent = $this->send_email($key);

            if ($isSent) {
                $this->db->where('id', $key);
                $this->db->update('guests', ['status_send' => 1]);
            }

            $this->session->set_flashdata('success', 'Registrasi berhasil');
        } else {
            $this->session->set_flashdata('error', 'Registrasi Gagal, data sudah pernah diinput!');
        }
    } else {
        $this->session->set_flashdata('error', 'Registrasi Gagal, kuota registrasi habis!');
    }

    redirect('users/dashboard', $data);
}



public function delparticipant($key = null)
{
    // Ambil data peserta
    $guest = $this->db->get_where('guests', ['id' => $key])->row_array();

    if (!$guest) {
        $this->session->set_flashdata('error', 'Data tidak ditemukan.');
        redirect('users/dashboard');
        return;
    }

    // Cek status dan status_send
    if ($guest['status'] == 2 || $guest['status_send'] == 1) {
        $this->session->set_flashdata('error', 'Peserta tidak dapat dihapus karena telah melakukan scanning atau email telah terkirim.');
        redirect('users/dashboard');
        return;
    }

	 // Cek status dan status_send
    if ($guest['status_send'] == 1) {
        $this->session->set_flashdata('error', 'Peserta tidak dapat dihapus karena email telah terkirim.');
        redirect('users/dashboard');
        return;
    }

    // Hapus peserta jika aman
    $this->db->where('id', $key);
    $this->db->delete('guests');

    $this->session->set_flashdata('success', 'Data berhasil dihapus.');
    redirect('users/dashboard');
}



public function post_api_guest($data)
{
	$data = array(
		'ticket_code'   => $data['ticket_code'],
		'ticket_encypt' => $data['ticket_encypt'],
		'guest_name'    => $data['guest_name'],
		'guest_mail'    => $data['guest_mail'],
		'guest_phone'   => $data['guest_phone'],
		'company_id'    => $data['company_id'],
		'company_name'  => $data['company_name'],
		'position'      => $data['position'],
		'circle_group'  => $data['circle_group'],
		'circle_id'     => $data['circle_id'],
		'stream_code'   => $data['stream_code'],
		'status'        => $data['status'],
		'att0'          => $data['att0'],
	);

	$data_string = json_encode($data);

	$curl = curl_init('http://43.249.143.180/restserver-kaizen/rest_guest');
	curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
	curl_setopt($curl, CURLOPT_HTTPHEADER, [
		'Content-Type: application/json',
		'Content-Length: ' . strlen($data_string)
	]);
	curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($curl, CURLOPT_POSTFIELDS, $data_string);
	$result = curl_exec($curl);
	curl_close($curl);

	// 🟢 return response ke pemanggil
	return $result;
}



	public function post_api_whatsapp($data)
	{

		$message = 'Hello, ' . $data['guest_name'] . ' |Tiketmu Untuk event Kaizen Festival 38 Telah Terbit! Yuk, cek tiketmu sekarang! |Tiket dapat langsung dilihat dengan link berikut, Jangan sebar link ini kepada siapapun. |Klik disini untuk download tiket anda |https://tmc.kaizen-festival.com/ticket/ticket_page/' . $data['ticket_encypt'] . ' |Sampai bertemu di venue yah | | |Terima kasih |Semoga harimu menyenangkan!';

		$data = array(
			'dest'	    		=> $data['guest_phone'],
			'message'				=> $message,
			'qrcode'				=> $data['ticket_encypt']
		);

		$data_string = json_encode($data);
		$curl = curl_init('http://43.249.143.180/restserver-kaizen/rest_wa');
		curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
		curl_setopt(
			$curl,
			CURLOPT_HTTPHEADER,
			array(
				'Content-Type: application/json',
				'Content-Length: ' . strlen($data_string)
			)
		);

		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($curl, CURLOPT_POSTFIELDS, $data_string);
		$result = curl_exec($curl);
		curl_close($curl);
	}


	public function fetch_circle_company()
	{
		$key 				= $this->input->post('key');
		$company 		= $this->input->post('company');
		$data_list 	= $this->kaizenmodel->fetch_circle_company_data($key, $company);
		echo json_encode($data_list);
	}

	public function ticket_code()
	{
		$company_id    = $this->sess['company_id'];
		$company_info  = $this->kaizenmodel->get_information_company($company_id);

		if ($company_info && isset($company_info->code_initial)) {
			$digits        = 4;
			$ticket        = $company_info->code_initial . str_pad(rand(0, pow(10, $digits) - 1), $digits, '0', STR_PAD_LEFT);
			return $ticket;
		} else {
			// Log error or return a default value
			log_message('error', 'Company info not found or code_initial is missing for company_id: ' . $company_id);
			return 'ERROR'; // Or handle error gracefully
		}
	}


	public function fetch_detail_registration()
	{
		$key 				= $this->input->post('key');
		$detial			= $this->kaizenmodel->detail_participant($key);
		echo json_encode($detial);
	}


	public function generate_ticket()
	{
		$this->load->library('pdfgenerator');

		$data['title_pdf'] = 'KF38 Ticket';

		$file_pdf = 'ticket KF38';
		$paper = 'A5';
		$orientation = "potrait";

		$html = $this->load->view('output/generate_ticket', $data, true);
		$this->pdfgenerator->generate($html, $file_pdf, $paper, $orientation);
	}


	public function generate_ticket_pdf($param = null)
	{
		ob_start();

		$this->load->view('output/generate_ticket', $data);
		$html = ob_get_contents();
		ob_end_clean();
		require './assets/html2pdf/autoload.php';

		$pdf = new Spipu\Html2Pdf\Html2Pdf('L', 'A5', 'en');
		$pdf->WriteHTML($html);
		$pdf->Output('Ticket.pdf');
		// $pdf->Output('PAKOCC-'.$param.'.pdf', 'D'); // for download
	}


public function send_email($param = null)
{
    $content = $this->kaizenmodel->detail_participant($param);

    $config = array(
        'protocol'  => 'smtp',
        'smtp_host' => 'ssl://smtp.hostinger.com',
        'smtp_port' => 465,
        'smtp_user' => 'KF38@tmc-event.com',
        'smtp_pass' => '*Calief321',
        'mailtype'  => 'html',
        'charset'   => 'utf-8'
    );

    $data['content'] = $content;
    $mesg  = $this->load->view('output/send_mail', $data, TRUE);

    $this->email->initialize($config);
    $this->email->set_mailtype("html");
    $this->email->set_newline("\r\n");
    $this->email->to($content->guest_mail);
    $this->email->from('KF38@tmc-event.com', 'Kaizen Festival 38 #' . $content->ticket_code);
    $this->email->subject('ELEKTRONIK TIKET#' . $content->ticket_code);
    $this->email->message($mesg);

    if ($this->email->send()) {
        return true; // email berhasil
    } else {
        log_message('error', $this->email->print_debugger());
        return false; // email gagal
    }
}


	public function view_mail($param = null)
	{
		$data['content'] = $this->kaizenmodel->detail_participant($param);
		$this->load->view('output/send_mail', $data);
	}
}

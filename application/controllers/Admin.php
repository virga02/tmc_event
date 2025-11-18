<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

	function __construct() 
	{
		parent::__construct();
		$this->load->helper(array('form', 'url'));
		$this->load->library('email');	
		$this->load->model('generalmodel');
		$this->load->model('kaizenmodel');
			$this->load->model('Doorprize_model'); // <== pastikan model ini ada

		$this->sess  = $this->session->userdata('ses_kaizen_festival');
		date_default_timezone_set("Asia/Bangkok");
		$sessrole = $this->sess['role'];
		if (!empty($this->sess['id'])) {
			if ($sessrole == 2) {
				redirect('');
			}
		}else{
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
		$data['list_participant']		= $this->kaizenmodel->get_percent_regis_company();
		$this->load->view('admin/dashboard',$data);
	}	

	public function scanlunch($param)
	{
		$data['sess'] 			= $this->sess;
		$data['_menu']			= 'menu-1';
		$data['header']			= 'Kaizen Festival';
		$data['stream']			= !empty($_GET['is_stream']) ? $_GET['is_stream'] : '';
		$data['list_stream'] 	= $this->kaizenmodel->get_list_stream();

		$data['list_data_1'] 	= $this->kaizenmodel->get_data_regis_vs_present_1($data['stream']);
		$data['list_data_2'] 	= $this->kaizenmodel->get_data_regis_vs_present_2();	
		
		$data['riwayat_1'] 		= $this->kaizenmodel->get_data_regis_vs_riwayat($data['stream']);
		$data['riwayat_2'] 		= $this->kaizenmodel->get_data_regis_vs_riwayat();

		if ($param == 1) {
			$this->load->view('admin/scan_lunch_1',$data);
		}else{
			$this->load->view('admin/scan_lunch_2',$data);
		}
		
	}

	public function generate_doorprize(Type $var = null)
	{
		$data['sess'] 			= $this->sess;
		$data['_menu']			= 'menu-1';
		$data['header']			= 'Kaizen Festival';
		$data['datalist']		= $this->db->query("SELECT * FROM winner where category = 'DOORPRIZES' ORDER BY guest_code, doorprize ASC")->result_array();
		$this->load->view('admin/generate_doorprize',$data);
	}

public function doorprize_generate() {
    $data['sess'] = $this->sess;
    $this->load->view('admin/doorprize_generate', $data);
}

// Generate Excel template (XLS)
public function doorprize_genexcel() {
    $list = $this->Doorprize_model->get_all();

    $filename = 'doorprize_KF38_' . date('Ymd_His') . '.xlsx';

    // Load PHPExcel
    require_once APPPATH.'third_party/PHPExcel/Classes/PHPExcel.php';
    require_once APPPATH.'third_party/PHPExcel/Classes/PHPExcel/IOFactory.php';

    try {
        $objPHPExcel = new PHPExcel();
        $sheet = $objPHPExcel->getActiveSheet();
        $sheet->setTitle('Doorprize KF38');

        // Header
        $headers = ['No','Company','Nama Doorprize','Qty','Price','Jenis','Category','Urutan'];
        $col = 'A';
        foreach($headers as $header){
            $sheet->setCellValue($col.'1', $header);
            $sheet->getStyle($col.'1')->getFont()->setBold(true);
            $sheet->getStyle($col.'1')->getFill()->setFillType(\PHPExcel_Style_Fill::FILL_SOLID)
                  ->getStartColor()->setRGB('D9E1F2'); // light blue
            $sheet->getStyle($col.'1')->getAlignment()->setHorizontal(\PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $col++;
        }

        // Data
        $rowNum = 2;
        foreach($list as $index => $item){
            $sheet->setCellValue('A'.$rowNum, $index + 1)
                  ->setCellValue('B'.$rowNum, $item['company'])
                  ->setCellValue('C'.$rowNum, $item['doorprize'])
                  ->setCellValue('D'.$rowNum, $item['qty'])
                  ->setCellValue('E'.$rowNum, $item['price'])
                  ->setCellValue('F'.$rowNum, $item['att1'])
                  ->setCellValue('G'.$rowNum, $item['att2'])
                  ->setCellValue('H'.$rowNum, $item['att3']);

            // Alignment
            $sheet->getStyle('A'.$rowNum.':H'.$rowNum)
                  ->getAlignment()->setVertical(\PHPExcel_Style_Alignment::VERTICAL_CENTER);

            $rowNum++;
        }

        // Auto size kolom
        foreach(range('A','H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Border
        $styleArray = [
            'borders' => [
                'allborders' => [
                    'style' => \PHPExcel_Style_Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ];
        $sheet->getStyle('A1:H'.($rowNum-1))->applyFromArray($styleArray);

        // Set header untuk download
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="'.$filename.'"');
        header('Cache-Control: max-age=0');

        $writer = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $writer->save('php://output');
        exit;

    } catch(Exception $e){
        show_error("Error generate Excel: " . $e->getMessage());
    }
}



// Upload Excel/CSV

    // ================= UPLOAD EXCEL/CSV =================
   
public function doorprize_upload() {
    if (!isset($_FILES['file_excel']['tmp_name'])) {
        $this->session->set_flashdata('msg', 'File tidak ditemukan!');
        redirect('admin/doorprize_generate');
    }

    $file = $_FILES['file_excel']['tmp_name'];
    $ext  = strtolower(pathinfo($_FILES['file_excel']['name'], PATHINFO_EXTENSION));
    $data_insert = [];

    // Ambil ID terakhir dari database untuk urutan (att3)
    $lastId = $this->db->select_max('id')->get('doorprize')->row()->id ?? 0;
    $currentIndex = $lastId + 1;

    try {
        if ($ext === 'csv') {
            // ===== Baca CSV =====
            if (($handle = fopen($file, "r")) !== FALSE) {
                $row = 0;
                while (($line = fgetcsv($handle, 1000, ",")) !== FALSE) {
                    if ($row++ == 0) continue; // skip header
                    $company   = $line[1] ?? '';
                    $doorprize = $line[2] ?? '';
                    $qty       = $line[3] ?? '';
                    $price     = $line[4] ?? '';
                    $att1      = $line[5] ?? '';
                    $att2      = $line[6] ?? '';
                    // att3 diisi otomatis berdasarkan urutan
                    $att3      = $currentIndex++;
                    if (empty($company) && empty($doorprize)) continue;

                    $data_insert[] = compact('company','doorprize','qty','price','att1','att2','att3');
                }
                fclose($handle);
            } else {
                throw new Exception("Tidak bisa membuka file CSV.");
            }

        } elseif (in_array($ext, ['xls','xlsx'])) {
            // ===== Baca Excel =====
            require_once APPPATH.'third_party/PHPExcel/Classes/PHPExcel.php';
            require_once APPPATH.'third_party/PHPExcel/Classes/PHPExcel/IOFactory.php';

            $objReader = ($ext === 'xlsx') 
                ? PHPExcel_IOFactory::createReader('Excel2007') 
                : PHPExcel_IOFactory::createReader('Excel5');

            $objReader->setReadDataOnly(true);

            try {
                $objPHPExcel = $objReader->load($file);
            } catch (PHPExcel_Reader_Exception $e) {
                throw new Exception("File Excel corrupt atau format tidak sesuai: ".$e->getMessage());
            }

            $sheetData = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);

            foreach ($sheetData as $i => $row) {
                if ($i == 1) continue; // skip header
                $company   = $row['B'] ?? '';
                $doorprize = $row['C'] ?? '';
                $qty       = $row['D'] ?? '';
                $price     = $row['E'] ?? '';
                $att1      = $row['F'] ?? '';
                $att2      = $row['G'] ?? '';
                // att3 diisi otomatis berdasarkan urutan
                $att3      = $currentIndex++;
                if (empty($company) && empty($doorprize)) continue;

                $data_insert[] = compact('company','doorprize','qty','price','att1','att2','att3');
            }

        } else {
            throw new Exception("Format file harus CSV, XLS, atau XLSX!");
        }

        if (!empty($data_insert)) {
            $this->db->insert_batch('doorprize', $data_insert);
            $this->session->set_flashdata('msg','Upload berhasil!');
        } else {
            $this->session->set_flashdata('msg','Tidak ada data untuk diimport!');
        }

    } catch (Exception $e) {
        $this->session->set_flashdata('msg','Error membaca file: '.$e->getMessage());
    }

    redirect('admin/doorprize_generate');
}





	
public function pickup_doorprize()
{
    $data['sess']  = $this->sess;
    $data['_menu'] = 'menu-1';
    $data['header']= 'Kaizen Festival';

    if ($_POST) {

        $code = $this->input->post('txt_id');

        // Cek apakah user upload file atau tidak
        if (!empty($_FILES['attach']['name'])) {

            // Konfigurasi upload
            $config['upload_path']   = './upload/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['encrypt_name']  = true;

            $this->load->library('upload', $config);
            $this->upload->initialize($config);    

            // Coba upload
            if ($this->upload->do_upload('attach')) {

                $fileupload = $this->upload->data();
                $fileName   = $fileupload['file_name'];
                $fileLocate = "upload/".$fileName;

                // Update dengan file
                $_update = [
                    'att1'        => 1,
                    'attach'      => $fileLocate,
                    'pickup_time' => date('Y-m-d H:i:s')
                ];

            } else {
                // Upload gagal → tetap lanjut tanpa file
                $this->session->set_flashdata('message_display_error', $this->upload->display_errors('', ''));
                
                $_update = [
                    'att1'        => 1,
                    'pickup_time' => date('Y-m-d H:i:s')
                ];
            }

        } else {

            // ❗ Tidak upload file → tetap simpan pickup
            $_update = [
                'att1'        => 1,
                'pickup_time' => date('Y-m-d H:i:s')
            ];
        }

        // Simpan ke database
        $this->generalmodel->updatedata(['id' => $code], $_update, 'winner');

        $this->session->set_flashdata('message_display', 'Pickup berjasil disimpan');
        redirect('admin/pickup_doorprize');
    }

    $data['datalist'] = $this->db->query("SELECT * FROM winner where category = 'DOORPRIZES' AND att1 IS NULL ORDER BY guest_code, doorprize ASC")->result_array();
    $data['datalisthistory'] = $this->db->query("SELECT * FROM winner where category = 'DOORPRIZES' AND att1 IS NOT NULL ORDER BY guest_code, doorprize ASC")->result_array();
    $this->load->view('admin/pickup_doorprize', $data);
}



	public function generate_now()
	{
		$data = $this->db->query("SELECT * FROM doorprize")->result_array();

		$ar_temp = array();
		foreach ($data as $key => $value) {

			$doorprize 	= $value['doorprize'];
			$qty 		= $value['qty'];

			for ($i=1; $i <= $qty ; $i++) { 
				array_push(
					$ar_temp,
					array(
						'num' => $key+1,
						'dooprize' => $doorprize
					)
				);
			}
		}

		$this->db->query("DELETE FROM winner where category = 'DOORPRIZES'");

		foreach ($ar_temp as $key => $value) {

			$guest = $this->db->query("SELECT *
FROM guests
WHERE att1 IS NOT NULL
  AND ticket_code NOT IN (SELECT guest_code FROM winner)
  AND position NOT IN ('Top Management', 'Committee')
ORDER BY RAND()
LIMIT 1;
")->row();
			
			if (!empty($guest)) {
				$insert = array(
					'category' 		=> 'DOORPRIZES',
					'guest_code'	=> $guest->ticket_code,
					'guest_name' 	=> $guest->guest_name,
					'guest_company' => $guest->company_name,
					'doorprize' 	=> $value['dooprize']
				);

				$this->generalmodel->insertdata($insert,'winner');
			}
			
		}

		$data['messageIcon'] = "success";
		$this->session->set_flashdata('success','Data berhasil di generate !');		
		redirect('admin/generate_doorprize');
	}


	public function confirmlunch_1($stream = null)
	{

		if ($_POST) {
			// var_dump($_POST);
			// return false;
			$list = $this->kaizenmodel->get_detail_present_for_lunch($_POST['txt_id']);
			foreach ($list as $key => $value) {
				$this->generalmodel->updatedata(array('id' => $value['id']),array('att2' => date('Y-m-d H:i:s'), 'att3' => $_POST['txt_pic']),'guests');
			}
		}

		$data['messageIcon'] = "success";
		$this->session->set_flashdata('success','Data berhasil di konfirmasi !');		
		redirect('admin/scanlunch/1?is_stream='.$stream.'');
	}

	public function confirmlunch_2($key = null)
	{

		if ($_POST) {
			// var_dump($_POST);
			// return false;
			$list = $this->kaizenmodel->get_detail_present_for_lunch_supporting($_POST['txt_id']);
			foreach ($list as $key => $value) {
				$this->generalmodel->updatedata(array('id' => $value['id']),array('att2' => date('Y-m-d H:i:s'), 'att3' => $_POST['txt_pic']),'guests');
			}
		}

		$data['messageIcon'] = "success";
		$this->session->set_flashdata('success','Data berhasil di konfirmasi !');		
		redirect('admin/scanlunch/2');
	}


	public function fetch_detail_company()
	{
		$key 				= $this->input->post('key');
		$data_list 	= $this->kaizenmodel->fetch_participant_company($key);
		echo json_encode($data_list);	
	}

	public function fetch_detail_circle()
	{
		$key 				= $this->input->post('key');
		$data_list 	= $this->kaizenmodel->get_detail_present_for_lunch($key);
		echo json_encode($data_list);	
	}
	
	public function fetch_detail_supproting()
	{
		$key 				= $this->input->post('key');
		$data_list 	= $this->kaizenmodel->get_detail_present_for_lunch_supporting($key);
		echo json_encode($data_list);	
	}
	
	public function manual_checkin() {
	    $id = $this->input->post('id');
	    $update = $this->kaizenmodel->manual_checkin($id);
		echo json_encode($update);
	}
		
public function circle_master()
{
    $data['sess'] = $this->sess;
    $data['_menu'] = 'menu-circle';
    $data['header'] = 'Circle Master';

    // Ambil data master
    $data['circle_list']   = $this->db->get('circle')->result_array();
    $data['category_list'] = $this->db->get('category_circle')->result_array();
    $data['company_list']  = $this->db->get('company')->result_array();
    $data['stream_list']   = $this->db->get('stream')->result_array(); // ✅ ambil stream

    $this->load->view('admin/circle_master', $data);
}


public function circle_store()
{
    $code_initial = $this->input->post('company_id');
    $company = $this->db->get_where('company', ['code_initial' => $code_initial])->row();

    $data = [
        'circle_group' => $this->input->post('circle_group'),
        'company_id'   => $code_initial,
        'company_name' => $company ? $company->company_name : '',
        'circle_name'  => $this->input->post('circle_name'),
        'stream_code'  => $this->input->post('stream_code'), // ✅ otomatis dari dropdown
        'seq'          => $this->input->post('seq'),
        'created_date' => date('Y-m-d H:i:s')
    ];

    $this->db->insert('circle', $data);
    redirect('admin/circle_master');
}



    public function circle_delete($id)
    {
        $this->db->delete('circle', ['id' => $id]);
        redirect('admin/circle_master');
    }
}

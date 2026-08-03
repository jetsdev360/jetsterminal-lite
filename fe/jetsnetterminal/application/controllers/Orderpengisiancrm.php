<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Orderpengisiancrm extends CI_Controller {
public function __construct()
	{
        parent::__construct();
        date_default_timezone_set("Asia/Bangkok");
        $this->load->library('curl');
         $this->load->library('JalinApi');
		 $this->load->library('session');
		 $this->load->helper('url');
		 if (!$this->session->userdata('user_id')) {
			$this->session->set_flashdata('msg', 'Session Expired Or No Session Existed!');
			redirect(base_url('Auth'));
		}
	}

    public function index()
	{
        
        $user_id = $this->session->userdata('user_id');
        $user_type = $this->session->userdata('user_type');

       
		

		$var = array();

		if(isset($_GET['mesin_id']))
        {
            $var['mesin_id'] = $_GET['mesin_id'];
        }
		 
		$url = '/api/v1/com/master_order_crm/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['list'] = $result;
		
		$url = '/api/v1/com/master_mesin_crmnew/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		
		$data['mesin'] = $result;
		// var_dump($result);
		// exit;

		$var['depot_id'] = $this->session->userdata('depot_atm');
	 	$url = '/api/v1/com/master_mesin_crmnew/listLock';
		$result = $this->jalinapi->postDataFromApi($url, $var ,$this->session->userdata('access_token'));
		$data['tid'] = $result;



		// $table = 'tbl_master_order_atm';
		// $field = 'id';
		// $generateref = $this->jalinapi->getLastRef($table, $field);
		// $lr = preg_replace('/[^0-9]/', '', $generateref);

		// $lt = (intval($lr) + 1);
		// $lr = str_pad($lt, 5, "0", STR_PAD_LEFT);
		// $dep= $this->session->userdata('depot_comm');
		// $dt = new DateTime();
		// $year = $dt->format('y'); // Last two digits of the year
		// $month = $dt->format('m'); // Month (2-digit)
		// $data['generateref'] = "JN-OPA-" .$dep."-".$year.$month. $lr;


		$table = 'tbl_master_order_crm';
		$field = 'ref_order';

		// Ambil data terakhir berdasarkan depot
		$dep = $this->session->userdata('depot_comm');
		$depid = $this->session->userdata('depot_atm');
		$generateref = $this->jalinapi->getLastRef_Order_CRM($table, $field, $depid);

		$lr = preg_replace('/[^0-9]/', '', $generateref);
		$lastFiveDigits = substr($lr, -5); // Mengambil 5 angka terakhir

		// Jika depot berubah, reset nomor urut
		if ($generateref == '') {
		$lt = 1;
		} else {
		$lt = (intval($lastFiveDigits) + 1);
		}

		$lastFiveDigits = str_pad($lt, 5, "0", STR_PAD_LEFT);

		$dt = new DateTime();
		$year = $dt->format('y'); // Last two digits of the year
		$month = $dt->format('m'); // Month (2-digit)

		$data['generateref'] = "JN-OPC-" .$dep."-".$year.$month. $lastFiveDigits;
		
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('orderpengisiancrm',$data);	
        $this->load->view('templates/page_footer');	

		if(isset($_POST['delete']))
        {
			$data = array(
				'id'=>$_POST['id']
			);
			
			$url = '/api/v1/com/master_order_atm/delete';
			$result = $this->jalinapi->postDataFromApi($url, $data);	
			
			$dt = json_decode($result);
			if($dt->status=='success')
			{
			    redirect('orderpengisiancrm', 'refresh');
			   
			}
        }

    }


  public function add()
	{
		// Data yang akan dikirimkan dalam bentuk array
		if ($this->input->post('nominal_order2') == 0) {
			$sts = 1;
		}else {
			$sts = 0;
		}
		 $data = array(
            'mesin_id'=>$this->input->post('mesin_id'), 
            'order_date'=>$this->input->post('order_date'),
            'due_date'=>$this->input->post('due_date'),
            'ref_order'=>$this->input->post('ref_order'),
            'nama_bank'=>$this->input->post('nama_bank'),
            'jenis'=>$this->input->post('jenis'),
            'alamat1'=>$this->input->post('alamat1'),   
            'alamat2'=>$this->input->post('alamat2'),
            'alamat3'=>$this->input->post('alamat3'),
			'kode_pos'=>$this->input->post('kode_pos'),
			'mata_uang'=>$this->input->post('mata_uang'),
			'denom1'=>str_replace('.', '', $this->input->post('denom1')),
			'denom2'=>str_replace('.', '', $this->input->post('denom2')),
			'denom3'=>str_replace('.', '', $this->input->post('denom3')),
			'denom4'=>str_replace('.', '', $this->input->post('denom4')),
			//'denom'=>$this->input->post('denom'),
			'depot_id'=>$this->input->post('depot_id'),
			'nama_pjpur'=>$this->input->post('nama_pjpur'),
			'rekomendasi'=>str_replace('.', '', $this->input->post('rekomendasi')),
			'alasan'=>$this->input->post('alasan'),
			//'nominal_order'=>$this->input->post('nominal_order'),
			'nominal_order1'=>str_replace('.', '', $this->input->post('nominal_order1')),
			'nominal_order2'=>str_replace('.', '', $this->input->post('nominal_order2')),
			'nominal_order3'=>str_replace('.', '', $this->input->post('nominal_order3')),
			'nominal_order4'=>str_replace('.', '', $this->input->post('nominal_order4')),
			'nominal_setuju1'=>$this->input->post('nominal_order1'),
			'nominal_setuju2'=>$this->input->post('nominal_order2'),
			'nominal_setuju3'=>$this->input->post('nominal_order3'),
			'nominal_setuju4'=>$this->input->post('nominal_order4'),
			//'nominal_setuju'=>$this->input->post('nominal_setuju'),
			'kode_rcc'=>$this->input->post('kode_rcc'),
			'kode_depo'=>$this->input->post('kode_depo'),
			'status_order'=>$this->input->post('status_order'),
			'status'=>$this->input->post('status'),
			'userid'=>$this->input->post('userid'),
			'bank_approved'=>$this->input->post('bank_approved'),
			'pjpur_approved'=>$this->input->post('pjpur_approved'),
			'keterangan'=>$this->input->post('keterangan'),
			'lembar1'=>$this->input->post('lembar1'),
			'lembar2'=>$this->input->post('lembar2'),
			'lembar3'=>$this->input->post('lembar3'),
			'lembar4'=>$this->input->post('lembar4'),
			//'lembar'=>$this->input->post('lembar'),
			'lembar_setuju1'=>$this->input->post('lembar1'),
			'lembar_setuju2'=>$this->input->post('lembar2'),
			'lembar_setuju3'=>$this->input->post('lembar3'),
			'lembar_setuju4'=>$this->input->post('lembar4'),
			'sumber_dana'=>$this->input->post('sumber_dana'),
			'status_isi'=>$sts,
			'keterangan_batal'=>$this->input->post('keterangan_batal'),
			'servicer'=>$this->input->post('servicer'),
			'rekomendasi'=>$this->input->post('rekomendasi'),
        );
		// var_dump($data);
		//  exit;
		$url = '/api/v1/com/master_order_crm/insert';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		 
		redirect('Orderpengisiancrm');
        }

	 public function edit()
	{
		
		$data = array();
		
		
        $user_id = $this->session->userdata('user_id');
        $user_type = $this->session->userdata('user_type');

        if(isset($_POST['update']))
        {
			// echo "<BR><BR><BR><BR>RESULT:";
            //$url = 'http://203.194.113.231:8000/api/v1/atm/pemeliharaan_kaset_update';

			// Data yang akan dikirimkan dalam bentuk array
			$data = array(
			'mesin_id'=>$_POST['mesin_id'], 
            'order_date'=>$_POST['order_date'],
            'due_date'=>$_POST['due_date'],
            'ref_order'=>$_POST['ref_order'],
            'nama_bank'=>$_POST['nama_bank'],
            'jenis'=>$_POST['jenis'],
            'alamat1'=>$_POST['alamat1'],   
            'alamat2'=>$_POST['alamat2'],
            'alamat3'=>$_POST['alamat3'],
			'kode_pos'=>$_POST['kode_pos'],
			'mata_uang'=>$_POST['mata_uang'],
			'denom'=>str_replace('.','', $_POST['denom']),
			'depot_id'=>$_POST['depot_id'],
			'nama_pjpur'=>$_POST['nama_pjpur'],
			'rekomendasi'=>str_replace('.','', $_POST['rekomendasi']),
			'alasan'=>$_POST['alasan'],
			'nominal_order'=>str_replace('.','', $_POST['nominal_order']),
			'nominal_setuju'=>str_replace('.','', $_POST['nominal_setuju']),
			'kode_rcc'=>$_POST['kode_rcc'],
			'kode_depo'=>$_POST['kode_depo'],
			'status_order'=>$_POST['status_order'],
			'status'=>$_POST['status'],
			'userid'=>$_POST['userid'],
			'bank_approved'=>$_POST['bank_approved'],
			'pjpur_approved'=>$_POST['pjpur_approved'],
			'keterangan'=>$_POST['keterangan'],
			'lembar'=>str_replace('.','', $_POST['lembar']),
			'lembar_setuju'=>str_replace('.','', $_POST['lembar_setuju']),
			'sumber_dana'=>$_POST['sumber_dana'],
			'status_isi'=>$_POST['status_isi'],
			'keterangan_batal'=>$_POST['keterangan_batal'],
			'servicer'=>$_POST['servicer'],
			// $denom_id = (int)str_replace('.','', $denom_ids[$i]) ;
 
			);
			
			$url = '/api/v1/com/master_order_atm/update';
			$result = $this->jalinapi->postDataFromApi($url, $data);	


			redirect('Orderpengisiancrm');

        }

		$data['ref_order'] = $_GET['ref_order'];
		$url = '/api/v1/com/master_order_crm/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		$data['mesin'] = $result;
		
		
		
		if(isset($_GET['ref_order']))
        {
            $data['ref_order'] = $_GET['ref_order'];
        }

		$url = '/api/v1/com/master_order_crm/delete';
		$result = $this->jalinapi->getDataFromApi($url, $data);	
		$data['depot'] = $result;

		$url = '/api/v1/com/master_order_crm/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);	
		$data['detail']= $result;

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('orderpengisiancrm_edit',$data);	
        $this->load->view('templates/page_footer');	

    }

	public function view()
	{
		
		$data = array();
		
        $user_id = $this->session->userdata('user_id');
        $user_type = $this->session->userdata('user_type');

		if(isset($_GET['ref_order']))
        {
            $data['ref_order'] = $_GET['ref_order'];
        }

		$url = '/api/v1/com/master_order_crm/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);	
		$data['detail']= $result;

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('orderpengisiancrm_view',$data);	
        $this->load->view('templates/page_footer');	

    }



    
}

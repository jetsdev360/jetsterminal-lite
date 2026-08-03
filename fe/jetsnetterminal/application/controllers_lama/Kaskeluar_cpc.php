<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Kaskeluar_cpc extends CI_Controller {
public function __construct()
	{
        parent::__construct();
        date_default_timezone_set("Asia/Bangkok");
        $this->load->library('curl');
         $this->load->library('JalinApi');
		 $this->load->library('session');
		 $this->load->helper('url');
	}

    public function index()
	{

        $user_id = $this->session->userdata('user_id');
        $user_type = $this->session->userdata('user_type');
        
		
		
		
		$data = array(
			'kd_rcc'=>$this->session->userdata('kd_rcc'),
			'kode_bank'=>$this->session->userdata('kode_bank')
		);
		
        $dd = $this->input->get('due_date');
if(isset($dd))
        {
            $data['&due_date']=$this->input->get('due_date');
        }
		
		$url = '/api/v1/pjpur';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$data['depot'] = $result;
		
		$url = '/api/v1/atm/kas_keluar';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$data['list'] = $result;
		
        //var_dump($result);

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('kaskeluar_cpc',$data);	
        $this->load->view('templates/page_footer');	

    }


    public function add()
	{
        $user_id = $this->session->userdata('user_id');
        $user_type = $this->session->userdata('user_type');

        $adds = $this->input->post('add');
if(isset($adds))
        {
			$data = array(
			   
				'tanggal'=>strval($this->input->post('tanggal')),
				'userid'=>$user_id,
				'ref_keluar'=>$this->input->post('ref_keluar'),
				'bank'=>$this->input->post('bank'),
				'pjpur'=>$this->input->post('pjpur'),
				'vault'=>$this->input->post('vault'),
				'tujuan,'=>$this->input->post('tujuan'),
				'denom'=>strval($this->input->post('denom')),
				'kualitas'=>$this->input->post('kualitas'),
				'emisi'=>$this->input->post('emisi'),
				'lembar'=>$this->input->post('lembar'),
				'nominal'=>strval($this->input->post('nominal')),
				'sts_kas'=>'1'
			);
			
			$url = '/api/v1/atm/kas_keluar_insert';
			$result = $this->jalinapi->postDataFromApi($url, $data);	
			
			//var_dump($result);
			$dt = json_decode($result);
			if($dt->status=='success')
			{
			   // redirect('/atm/Rincian_transaksi', 'refresh');
			}
        }

		$data = array(
			'kd_rcc'=>$this->session->userdata('kd_rcc'),
			'kode_bank'=>$this->session->userdata('kode_bank')
		);
		
		$url = '/api/v1/pjpur';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$data['depot'] = $result;

		$url = '/api/v1/master_vault';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$data['vault'] = $result;

		$url = '/api/v1/master_ccy';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$data['ccy'] = $result;

		// $url = '/api/v1/master_denom';
		// $result = $this->jalinapi->getDataFromApi($url, $data);
		// $data['denom'] = $result;

		

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('kaskeluar_cpc_add',$data);	
        $this->load->view('templates/page_footer');	
    }


    
}

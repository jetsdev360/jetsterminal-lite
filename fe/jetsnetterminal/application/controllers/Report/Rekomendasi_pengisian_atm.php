<?php
defined('BASEPATH') or exit('No direct script access allowed');
class rekomendasi_pengisian_atm extends CI_Controller
{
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
        // $user_id = $this->session->userdata('user_id');
        // $user_type = $this->session->userdata('user_type');
        $s_kd_rcc   = '';
        $s_servicer ='';
        $s_depot    ='';

        $ssr    = $this->input->post('Search');
        $posisi = $this->session->userdata('posisi');
        
        if ($posisi != "PJPUR"){
            
            //tambahan filter servicer, pjpur, sentra kas
            $s_kd_rcc   = isset($_POST['s_kd_rcc']) ? $_POST['s_kd_rcc'] : '';
            $s_servicer = isset($_POST['s_servicer']) ? $_POST['s_servicer'] : '';
            $s_depot    = isset($_POST['s_depot']) ? $_POST['s_depot'] : '';
            
            $f_servicer = $this->session->userdata('kd_depo');
            $f_rcc      = $this->session->userdata('kd_rcc');
            $f_depot    = $this->session->userdata('depot_atm');
            
            $url        = '/api/v1/get_servicer';
            $var = array(
                    'f_servicer'=>$f_servicer
                );
            $result = $this->jalinapi->getDataFromApi($url, $var);
            $data['data_servicer']  = $result;
            
            $url    = '/api/v1/get_rcc';
            $var = array(
                    'f_rcc'=>$f_rcc
                );
            $result = $this->jalinapi->getDataFromApi($url, $var);

            $data['data_rcc']   = $result;

            $url    = '/api/v1/get_depot';
            $var = array(
                    'f_servicer'=>$f_servicer,
                    'f_depot'=>'-'
            );
            $result = $this->jalinapi->getDataFromApi($url, $var);

            $data['data_depot'] = $result;
        
        }
        
        $url   = '/api/v1/report/get_tid';
        $var = array(
                'kd_rcc'=>$this->session->userdata('kd_rcc'),
                'servicer'=>$this->session->userdata('kd_depo')
        );
        $result = $this->jalinapi->getDataFromApi($url, $var);
        $data['list_tid']= $result;
    

            

        if(isset($ssr))
        {
            $var = array(
                'kd_rcc'=>$this->session->userdata('kd_rcc'),
                'kode_bank'=>$this->session->userdata('kode_bank'),
                'pjpur'=>$this->session->userdata('depot_atm'),
                
                'from_date'=>$this->input->post('from_date'),
                'to_date'=>$this->input->post('to_date'),
                'tid'=>$this->input->post('tid'),
				
                'posisi'=> $posisi,
				
				's_kd_rcc' => $s_kd_rcc,
				's_servicer' => $s_servicer,
				's_depot' => $s_depot,
            );
            
            
        }else{
            $var = array(
                'kd_rcc'=>$this->session->userdata('kd_rcc'),
                'kode_bank'=>$this->session->userdata('kode_bank'),
                'pjpur'=>$this->session->userdata('depot_atm'),
				
                'tid'=>$this->input->post('tid'),
                'posisi'=> $posisi,
            );
        }
		


		$url = '/api/v1/report/rekomendasi_pengisian_atm';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['list'] = $result;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('Report/rekomendasi_pengisian_atm', $data);
		$this->load->view('templates/page_footer');
	}

}

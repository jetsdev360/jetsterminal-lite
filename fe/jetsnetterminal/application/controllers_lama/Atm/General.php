<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class General extends CI_Controller {
public function __construct()
	{
        parent::__construct();
        date_default_timezone_set("Asia/Bangkok");
         $this->load->library('curl');
         $this->load->library('JalinApi');
		 $this->load->library('session');
		 $this->load->helper('url');
	}

    public function kaset_ok()
    {
		// Data yang akan dikirimkan dalam bentuk array
		$data = array(
			'pjpur'=>$this->session->userdata('depot_atm')
			,'merk'=>$_GET['merk']
			,'tipe_merk'=>$_GET['tipe_merk']
			 
		);

		// Membuat query string dari array data
		$queryString = http_build_query($data);		 
		$url = '/api/v1/atm/pemeliharaan_kaset_ok';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		
        $dt= json_decode($result);
        $mydata = $dt->data;
        echo(json_encode($mydata));
    }

    public function kaset_info()
    {
		// Data yang akan dikirimkan dalam bentuk array
		$data = array(
			'kode_cassette'=>$_GET['kode_cassette']
		);

		// Membuat query string dari array data
		$queryString = http_build_query($data);		 
		$url = '/api/v1/atm/pemeliharaan_kaset_detail';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		
		$dt= json_decode($result);
        $mydata = $dt->data;
        echo(json_encode($mydata));
    }

    public function kaset_lembar()
    {	
		// Data yang akan dikirimkan dalam bentuk array
		$data = array(
			'kode_cassette'=>$_GET['kode_cassette']
			,'pjpur'=>$_GET['pjpur']
		);

		// Membuat query string dari array data
		$queryString = http_build_query($data);		 
		$url = '/api/v1/pengisian_atm_lembar_kaset_total';
		$result = $this->jalinapi->getDataFromApi($url, $data);

		$dt= json_decode($result);
        $mydata = $dt->data;
        echo(json_encode($mydata));
    
    }


    public function kaset_total()
    {
		// Data yang akan dikirimkan dalam bentuk array
		$data = array(
			'referenc_master'=>$_GET['referenc_master']
			,'pjpur'=>$_GET['pjpur']
		);

		// Membuat query string dari array data
		$queryString = http_build_query($data);		 
		$url = '/api/v1/pengisian_atm_kaset_total';
		$result = $this->jalinapi->getDataFromApi($url, $data);

		$dt= json_decode($result);
        $mydata = $dt->data;
        echo(json_encode($mydata));
    
    }



    public function denom_emisi()
    {
		// Data yang akan dikirimkan dalam bentuk array
		$data = array(
			'denom'=>$_GET['denom']
			,'type'=>$_GET['type']
		);

		// Membuat query string dari array data
		$queryString = http_build_query($data);		 
		$url = '/api/v1/denom_emisi';
		$result = $this->jalinapi->getDataFromApi($url, $data);

	    $dt= json_decode($result);
        $mydata = $dt->data;
        echo(json_encode($mydata));
    
    }

    //http://203.194.113.231:8000/api/v1/check_reject?reference_master=2452264791110T0900049
    public function check_reject()
    {

		// Data yang akan dikirimkan dalam bentuk array
		$data = array(
			'reference_master'=>$_GET['referenc_master']
		);

		// Membuat query string dari array data
		$queryString = http_build_query($data);		 
		$url = '/api/v1/check_reject';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		
		$dt= json_decode($result);
        $mydata = $dt->data;
        echo(json_encode($mydata));
    }

    public function vault_sorted_denom()
    {	
		// Data yang akan dikirimkan dalam bentuk array
		$data = array(
			'denom_id'=>$_GET['denom']
			,'fs_depot_id'=>$_GET['pjpur']
			,'vault'=>$_GET['vault']
		);

		// Membuat query string dari array data
		$queryString = http_build_query($data);		 
		$url = '/api/v1/vault_sorted_denom';
		$result = $this->jalinapi->getDataFromApi($url, $data);

		$dt= json_decode($result);
        $mydata = $dt->data;
        echo(json_encode($mydata));
    }


    public function vault_sorted_denom_kancako()
    {
		// Data yang akan dikirimkan dalam bentuk array
		$data = array(
			'denom_id'=>$_GET['denom']
			,'fs_depot_id'=>$_GET['pjpur']
			,'vault'=>$_GET['vault']
		);

		// Membuat query string dari array data
		$queryString = http_build_query($data);		 
		$url = '/api/v1/vault_sorted_denom_kancako';
		$result = $this->jalinapi->getDataFromApi($url, $data);

		$dt= json_decode($result);
        $mydata = $dt->data;
        echo(json_encode($mydata));
    }


    public function vault_sorted_denom_emisi()
    {
		
		// Data yang akan dikirimkan dalam bentuk array
		$data = array(
			'denom_id'=>$_GET['denom']
			,'fs_depot_id'=>$_GET['pjpur']
			,'emisi'=>$_GET['emisi']
			,'kualitas'=>$_GET['kualitas']
		);

		// Membuat query string dari array data
		$queryString = http_build_query($data);		 
		$url = '/api/v1/vault_sorted_denom_emisi';
		$result = $this->jalinapi->getDataFromApi($url, $data);

		$dt= json_decode($result);
        $mydata = $dt->data;
        echo(json_encode($mydata));
    }
	
	
	public function vault_sisa_kas_denom_emisi()
    {
		
		// Data yang akan dikirimkan dalam bentuk array
		$data = array(
			'denom_id'=>$_GET['denom']
			,'fs_depot_id'=>$_GET['pjpur']
			,'emisi'=>$_GET['emisi']
			,'kualitas'=>$_GET['kualitas']
		);

		// Membuat query string dari array data
		$queryString = http_build_query($data);		 
		$url = '/api/v1/vault_sisa_kas_denom_emisi';
		$result = $this->jalinapi->getDataFromApi($url, $data);

		$dt= json_decode($result);
        $mydata = $dt->data;
        echo(json_encode($mydata));
    }
	
	

    public function vault_sorted_denom_emisi_kancako()
    {
       
		// Data yang akan dikirimkan dalam bentuk array
		$data = array(
			'denom_id'=>$_GET['denom']
			,'fs_depot_id'=>$_GET['pjpur']
			,'emisi'=>$_GET['emisi']
			,'kualitas'=>$_GET['kualitas']
			,'bank'=>$_GET['bank']
			,'vault'=>$_GET['vault']
		);

		// Membuat query string dari array data
		$queryString = http_build_query($data);		 
		$url = '/api/v1/vault_sorted_denom_emisi_kancako';
		$result = $this->jalinapi->getDataFromApi($url, $data);

		$dt= json_decode($result);
        $mydata = $dt->data;
        echo(json_encode($mydata));
    }

    public function get_last_or()
    {
		// Data yang akan dikirimkan dalam bentuk array
		$data = array(
			'ref_atm'=>$_GET['ref_atm']
		);

		// Membuat query string dari array data
		$queryString = http_build_query($data);		 
		$url = '/api/v1/atm/sortasi_get_last_or';
		$result = $this->jalinapi->getDataFromApi($url, $data);

		$dt= json_decode($result);
        $mydata = $dt->data;
        echo(json_encode($mydata));
    }

	public function rekomendasi()
    {
		// Data yang akan dikirimkan dalam bentuk array
		$data = array(
			'cashp_id'=>$_GET['cashp_id']
			,'due_date'=>$_GET['due_date']
		);

		// Membuat query string dari array data
		$queryString = http_build_query($data);		 
		$url = '/api/v1/rekomendasi';
		$result = $this->jalinapi->getDataFromApi($url, $data);

		$dt= json_decode($result);
        $mydata = $dt->data;
        echo(json_encode($mydata));
    }
    
}

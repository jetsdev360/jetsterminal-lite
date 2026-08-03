<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Persetujuanordermanagementcashdelivery extends CI_Controller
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

		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$var = array();

		$kit = $this->input->get('cashp_id');
		if (isset($kit)) {
			$var['cashp_id'] = $this->input->get('cashp_id');
		}

		$url = '/api/v1/com/order_delivery/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['list'] = $result;

		$url = '/api/v1/com/master_mesin/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		//var_dump($result);
		$data['mesin'] = $result;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('persetujuanordermanagementcashdelivery', $data);
		$this->load->view('templates/page_footer');



		$kit = $this->input->post('status');
		if (isset($kit)) {
			$cmcdData = $this->input->post("cashp_id");
			$cmcd = explode("__JETS__", base64url_decode($cmcdData));
			$data['cashp_id'] = $cmcd[0];
			$data['ref_order'] = $cmcd[1];
			$data['status'] = $this->input->post('status');

			$url = '/api/v1/com/order_delivery/done';
			$result = $this->jalinapi->postDataFromApi($url, $data);

			//var_dump($result);
			$dt = json_decode($result);
			if ($dt->status == 'success') {
				redirect('persetujuanordermanagementcashdelivery', 'refresh');

			}
		}

	}

	public function view()
	{

		$data = array();

		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$cmcdData = $this->input->post("cashp_id");
		$cmcd = explode("__JETS__", base64url_decode($cmcdData));
		//var_dump($cmcd);
		//exit;
		$data['cashp_id'] = $cmcd[0];
		$data['ref_order'] = $cmcd[1];

		$url = '/api/v1/com/order_delivery/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		//var_dump($result);
		$data['detail'] = $result;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('persetujuanordermanagementcashdelivery_view', $data);
		$this->load->view('templates/page_footer');

	}

}

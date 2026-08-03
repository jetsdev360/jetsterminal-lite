<?php

defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'controllers/Report/Order_pengisian_atm.php';

class sisa_kas_atm extends order_pengisian_atm
{
	protected function _get_report_api_url()
	{
		return '/api/v1/report/sisa_kas_atm';
	}

	public function index()
	{
		$this->_report_index('Report/sisa_kas_atm', 'Report/sisa_kas_atm_select2');
	}
}

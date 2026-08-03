<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Sync extends CI_Controller {
public function __construct()
	{
        parent::__construct();
        date_default_timezone_set("Asia/Bangkok");
        $this->load->model('auth/Auth_Mdl');
        $this->load->model('Model_permission');
        $this->load->model('Model_setting');
	}
    public function index()
	{
       echo "Sync Data";
                    
    }











}
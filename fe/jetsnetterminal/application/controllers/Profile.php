<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Profile extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		date_default_timezone_set("Asia/Bangkok");
		$this->load->library('curl');
		$this->load->library('JalinApi');
		$this->load->library('session');
		$this->load->helper('url');

		if (!$this->session->userdata('user_id')) {
			redirect('Auth');
		}
	}

	private function _fetchProfile()
	{
		$result = $this->jalinapi->getDataFromApi('/api/v3/user/profile', array(), $this->session->userdata('access_token'));
		$dt = json_decode($result);
		if (!is_object($dt) || $dt->status !== 'success' || empty($dt->data)) {
			return null;
		}
		return $dt->data;
	}

	public function change_password()
	{
		$submit = $this->input->post('submit');
		if (isset($submit)) {
			$data = array(
				'current_password' => trim($this->input->post('current_password')),
				'new_password' => trim($this->input->post('new_password')),
				'confirm_password' => trim($this->input->post('confirm_password')),
			);

			$result = $this->jalinapi->postDataFromApi('/api/v3/user/change-password', $data, $this->session->userdata('access_token'));
			$dt = json_decode($result);

			if (is_object($dt) && $dt->status === 'success') {
				$this->session->set_userdata('xpassword', $data['new_password']);
				setcookie('xpassword', $data['new_password'], time() + 360000, '/');
				$this->jalinapi->audit('CHANGE PASSWORD SUCCESS', 'PROFILE', $this->session->userdata('user_id'));
				$this->session->set_flashdata('message', '<div class="alert alert-success">Password berhasil diubah.</div>');
				redirect('Profile/change_password');
			}

			$msg = (is_object($dt) && !empty($dt->message)) ? $dt->message : 'Gagal mengubah password.';
			$this->jalinapi->audit('CHANGE PASSWORD FAILED', 'PROFILE', $this->session->userdata('user_id'));
			$this->session->set_flashdata('message', '<div class="alert alert-danger">' . htmlspecialchars($msg) . '</div>');
			redirect('Profile/change_password');
		}

		$data['profile'] = $this->_fetchProfile();
		$this->load->view('templates/page_header');
		$this->load->view('Profile/change_password', $data);
		$this->load->view('templates/page_footer');
	}

	public function change_email()
	{
		$submit = $this->input->post('submit');
		if (isset($submit)) {
			$data = array(
				'current_password' => trim($this->input->post('current_password')),
				'new_email' => trim($this->input->post('new_email')),
			);

			$result = $this->jalinapi->postDataFromApi('/api/v3/user/change-email', $data, $this->session->userdata('access_token'));
			$dt = json_decode($result);

			if (is_object($dt) && $dt->status === 'success') {
				$this->jalinapi->audit('CHANGE EMAIL SUCCESS', 'PROFILE', $this->session->userdata('user_id'));
				$this->session->set_flashdata('message', '<div class="alert alert-success">' . htmlspecialchars($dt->message) . '</div>');
				redirect('Profile/change_email');
			}

			$msg = (is_object($dt) && !empty($dt->message)) ? $dt->message : 'Gagal mengubah email.';
			$this->jalinapi->audit('CHANGE EMAIL FAILED', 'PROFILE', $this->session->userdata('user_id'));
			$this->session->set_flashdata('message', '<div class="alert alert-danger">' . htmlspecialchars($msg) . '</div>');
			redirect('Profile/change_email');
		}

		$data['profile'] = $this->_fetchProfile();
		$this->load->view('templates/page_header');
		$this->load->view('Profile/change_email', $data);
		$this->load->view('templates/page_footer');
	}
}

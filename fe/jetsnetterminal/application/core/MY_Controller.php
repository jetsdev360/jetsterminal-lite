<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {
    public function __construct() {
        parent::__construct();

        // Periksa waktu aktivitas terakhir
        $last_activity = $this->session->userdata('last_activity');
        $sess_expiration = $this->session->userdata('last_activity') + $this->config->item('sess_expiration');

        if ($last_activity) {
            $current_time = time();
            $time_elapsed = $current_time - $last_activity;
            $timeout_duration = 25; // Timeout dalam detik

            if ($time_elapsed > $timeout_duration) {
                redirect('Auth/Logout', 'refresh'); // Redirect ke logout
            }
        }

        // Perbarui aktivitas terakhir
        $this->session->set_userdata('last_activity', time());

        // Header refresh (opsional)
        header("Refresh: 27");
    }
}

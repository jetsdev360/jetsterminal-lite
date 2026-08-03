<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DocumentBast extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->helper('url'); // Pastikan URL helper dimuat
        $this->load->library('curl'); // Load library curl untuk melakukan request ke API
    }

    public function index() {
		$rf = $this->input->get('ref_mnf_order');
		$rt = $this->input->get('type_dokumen');
        $ref_mnf_order = isset($rf) ? $this->input->get('ref_mnf_order') : '';
        $type_dokumen = isset($rt) ? $this->input->get('type_dokumen') : 'custody';
    

        $api_url_client = 'https://203.194.113.144:5443/api/v1/com/custody/job/sign/client/view/bast?ref_mnf_order='.$ref_mnf_order.'&type_dokumen='.$type_dokumen ;
        $headers = array(
            'Content-Type: application/json',
            'Accept: */*',
            'User-Agent: PostmanRuntime/7.42.0',
            'Accept-Encoding: gzip, deflate, br',
            'Connection: keep-alive'
        );
        $response_client = $this->curl->simple_get($api_url_client, array(), array(CURLOPT_HTTPHEADER => $headers, CURLOPT_SSL_VERIFYHOST => 0, CURLOPT_SSL_VERIFYPEER => 0));
        if ($response_client === FALSE) {
            echo 'Error: ' . $this->curl->error_string;
            die();
        }
        $data_json_client = json_decode($response_client, true);
        $sign_base64_client = '';
        if (isset($data_json_client['data']) && !empty($data_json_client['data'])) {
            $sign_data_client = $data_json_client['data'][array_key_last($data_json_client['data'])];
            $sign_base64_client = isset($sign_data_client['sign']) ? $sign_data_client['sign'] : '';  
            $sign_base64_client = preg_replace("/^b'|'$/", '', $sign_base64_client);
            $nama_petugas_client = isset($sign_data_client['nama_petugas']) ? $sign_data_client['nama_petugas'] : ''; 
        }

        $api_url_custody = 'https://203.194.113.144:5443/api/v1/com/custody/job/sign/custody/view/bast?ref_mnf_order='.$ref_mnf_order;
        $response_custody = $this->curl->simple_get($api_url_custody, array(), array(CURLOPT_HTTPHEADER => $headers, CURLOPT_SSL_VERIFYHOST => 0, CURLOPT_SSL_VERIFYPEER => 0));
        if ($response_custody === FALSE) {
            echo 'Error: ' . $this->curl->error_string;
            die();
        }
        $data_json_custody = json_decode($response_custody, true);
        $sign_base64_custody = '';
        if (isset($data_json_custody['data']) && !empty($data_json_custody['data'])) {
            $sign_data_custody = $data_json_custody['data'][array_key_last($data_json_custody['data'])];
            $sign_base64_custody = isset($sign_data_custody['sign']) ? $sign_data_custody['sign'] : '';  
            $sign_base64_custody = preg_replace("/^b'|'$/", '', $sign_base64_custody);
            $nama_petugas_custody = isset($sign_data_custody['nama_petugas']) ? $sign_data_custody['nama_petugas'] : '';
        }

        $api_url_bast = 'https://203.194.113.144:5443/api/v1/com/custody/job/view/bast?ref_mnf_order='.$ref_mnf_order;
        $response_bast = $this->curl->simple_get($api_url_bast, array(), array(CURLOPT_HTTPHEADER => $headers, CURLOPT_SSL_VERIFYHOST => 0, CURLOPT_SSL_VERIFYPEER => 0));
        if ($response_bast === FALSE) {
            echo 'Error: ' . $this->curl->error_string;
            die();
        }
        $data_json_bast = json_decode($response_bast, true);

        $table_rows = '';
        $total_nominal = 0;
        if (isset($data_json_bast['data']) && !empty($data_json_bast['data'])) {
            foreach ($data_json_bast['data'] as $item) {
                $crncy = isset($item['crncy']) ? $item['crncy'] : 'IDR';
                $denom = isset($item['denom']) ? $item['denom'] : 0;
                $qty = isset($item['qty']) ? $item['qty'] : 0;
                $nominal = $denom * $qty;
                $total_nominal += $nominal;

                $table_rows .= '<tr>
                    <td>'.$crncy.'</td>
                    <td>Notes</td>
                    <td style="text-align:right;">'.number_format($denom, 0, ',', '.').'</td>
                    <td style="text-align:right;">'.number_format($qty, 0, ',', '.').'</td>
                    <td style="text-align:right;">'.number_format($nominal, 0, ',', '.').'</td>
                </tr>';
            }
        }

            // Tentukan posisi tanda tangan dan nama berdasarkan type_dokumen
        if ($type_dokumen == 'custody') {
            $left_sign = $sign_base64_client;
            $right_sign = $sign_base64_custody;
            $left_name = $nama_petugas_client; // Sesuaikan dengan data yang sebenarnya
            $left_title = 'Petugas';
            $right_name = $nama_petugas_custody;
            $right_title = 'Custody';
            $right_nip = '[123456002]';
        } else { // type_dokumen == 'client'
            $left_sign = $sign_base64_custody;
            $right_sign = $sign_base64_client;
            $left_name = $nama_petugas_custody;
            $left_title = 'Custody';
            $right_name = $nama_petugas_client; // Sesuaikan dengan data yang sebenarnya
            $right_title = 'Petugas';
            $right_nip = '[123456002]';
        }

        $table_rows .= '<tr>
            <td colspan="4">Total</td>
            <td style="text-align:right;">'.number_format($total_nominal, 0, ',', '.').'</td>
        </tr>';

        $terbilang_nominal = $this->terbilang($total_nominal);

        // Konten HTML untuk ditampilkan di editor
        $data['content'] = '
            <p>LOGO</p>
            <hr /><hr />
            <p>&nbsp;</p>
       
            <h2 style="text-align: center; margin: 20px 0;"><strong>BERITA ACARA SERAH TERIMA UANG TUNAI</strong></h2>

            
            <p>&nbsp;</p>
            <p>Pada hari ini, tanggal '.$today = date('d F Y').' Telah diserahterimakan uang tunai dengan rincian 
            sebagai berikut:</p>
            <p>Mata uang: <b>IDR</b></p>
            <table align="left" border="1" cellpadding="10" cellspacing="0" style="width:100%">
                <tbody>
                    <tr>
                        <th>CCY</th>
                        <th>Jenis</th>
                        <th>Denominasi</th>
                        <th>Lembar</th>
                        <th>Nominal</th>
                    </tr>
                    '.$table_rows.'
                </tbody>
            </table>
            <p>&nbsp;</p>
            <p>&nbsp;</p>
            <p>&nbsp;</p>
            <br />
            <p><i>Terbilang: '.$terbilang_nominal.' rupiah </i></p>
            <p><br /></p>
            <table align="left" border="1" cellpadding="10" cellspacing="0" style="width:100%">
            <tbody>
                    <tr>
                        <td>Yang Menyerahkan</td>
                        <td>Yang Menerima</td>
                    </tr>
                    <tr>
                        <td>
                            <img width="40%" src="'.$left_sign.'">
                        </td>
                        <td> 
                            <img width="40%" src="'.$right_sign.'">
                        </td>
                    </tr>
                    <tr>
                        <td>['.$left_name.']<br />
                        '.$right_title.'</td>
                        <td>['.$right_name.']<br />
                        '.$left_title.'<br />'.$right_nip.'</td>
                    </tr>
                </tbody>
            </table>
            <p>&nbsp;</p>
        ';

        $this->load->view('dokumen_bast', $data);
    }

    public function terbilang($number) {
        $number_words = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
        if ($number < 12) {
            return $number_words[$number];
        } elseif ($number < 20) {
            return $this->terbilang($number - 10) . ' belas';
        } elseif ($number < 100) {
            return $this->terbilang(floor($number / 10)) . ' puluh ' . $this->terbilang($number % 10);
        } elseif ($number < 200) {
            return 'seratus ' . $this->terbilang($number - 100);
        } elseif ($number < 1000) {
            return $this->terbilang(floor($number / 100)) . ' ratus ' . $this->terbilang($number % 100);
        } elseif ($number < 2000) {
            return 'seribu ' . $this->terbilang($number - 1000);
        } elseif ($number < 1000000) {
            return $this->terbilang(floor($number / 1000)) . ' ribu ' . $this->terbilang($number % 1000);
        } elseif ($number < 1000000000) {
            return $this->terbilang(floor($number / 1000000)) . ' juta ' . $this->terbilang($number % 1000000);
        } elseif ($number < 1000000000000) {
            return $this->terbilang(floor($number / 1000000000)) . ' milyar ' . $this->terbilang($number % 1000000000);
        } elseif ($number < 1000000000000000) {
            return $this->terbilang(floor($number / 1000000000000)) . ' triliun ' . $this->terbilang($number % 1000000000000);
        } else {
            return 'Angka terlalu besar';
        }
    }
} ?>

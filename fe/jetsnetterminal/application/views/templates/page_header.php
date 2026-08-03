<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <title>JetsNet</title>
  <!-- Load Favicon-->
  <link href="<?= base_url() ?>assets/img/360.ico" rel="icon" type="image/x-icon" />
  <link href="<?= base_url() ?>assets/img/favicon-32x32.png" rel="icon" type="image/png" sizes="32x32" />
  <link href="<?= base_url() ?>assets/img/favicon-180x180.png" rel="apple-touch-icon" sizes="180x180" />
  <!-- Roboto and Roboto Mono fonts from Google Fonts-->
  <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css?family=Roboto+Mono:400,500" rel="stylesheet" />
  <!-- Load main stylesheet-->


  <!-- TEMPLATE BHE -->
  <link
    href="https://fonts.googleapis.com/css?family=Material+Icons|Material+Icons+Outlined|Material+Icons+Two+Tone|Material+Icons+Round|Material+Icons+Sharp"
    rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css?family=Roboto+Mono:400,500" rel="stylesheet" />
  <link href="<?= base_url('assets/'); ?>vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <!-- SAMPAI SINI -->


  <link href="<?= base_url('assets/css/styles.css') ?>" rel="stylesheet" />
  <link href="<?= base_url('assets/css/select2.min.css') ?>" rel="stylesheet" />
  <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">


</head>
<style>
  td {
    font-size: 14px;
  }

  th {
    font-size: 14px;
  }

  .kotak {
    /* 
  border-left: 10px solid #F7AF2E;
  border-right: 10px solid #F7AF2E; */
    padding: 8px;
    width: 400px;
    height: 50px;
    border-bottom: 5px solid #000010;
    text-align: center;
    text-transform: capitalize;
  }

  .pr {
    position: fixed;
    width: 100%;
    height: 100%;
    z-index: 9999;
    background-color: rgba(0, 0, 0, 0.5);
  }

  .pr .load_ing1 {
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
    font: 14px arial;
  }

  .load_er1 {
    margin: auto;
    border: 5px solid #EAF0F6;
    border-radius: 50%;
    border-top: 5px solid #009E9B;
    width: 50px;
    height: 50px;
    animation: spinner 1s linear infinite;
    position: absolute;
    background-color: linear-gradient(to right, #000046, #000046);
  }

  @keyframes spinner {
    0% {
      transform: rotate(0deg);
    }

    100% {
      transform: rotate(360deg);
    }
  }

  /* Chrome, Safari, Edge, Opera */
  input::-webkit-outer-spin-button,
  input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }

  /* Firefox */
  input[type=number] {
    -moz-appearance: textfield;
  }
</style>

<?php
$notif_unread = [
    (object)[
        'id' => 1,
        'title' => 'Approval',
        'message' => 'Permintaan approval baru'
    ],
    (object)[
        'id' => 2,
        'title' => 'Update Sistem',
        'message' => 'Sistem berhasil diperbarui'
    ],
    (object)[
        'id' => 3,
        'title' => 'Reminder',
        'message' => 'Jangan lupa submit laporan'
    ],
];

$notif_count = count($notif_unread);
?>


<body class="nav-fixed bg-white">

  <!-- Top app bar navigation menu-->
  <nav class="top-app-bar navbar navbar-expand navbar-dark bg-dark">
    <div class="container-fluid px-4">
      <!-- Drawer toggle button-->
      <button class="btn btn-lg btn-icon order-1 order-lg-0" id="drawerToggle" href="javascript:void(0);"><i
          class="material-icons">menu</i></button>
      <!-- Navbar brand-->
      <a class="navbar-brand me-auto" href="<?= base_url('Home'); ?>"> <img
          style='height:25px;filter: brightness(0) invert(1);' src='<?= base_url('assets/img/jetsbalance.png') ?>'></a>
      <!-- Navbar items-->
      <div class="d-flex align-items-center mx-3 me-lg-0">
	  
	  <!-- NOTIFICATION BELL -->
		<!--<div class="dropdown me-3" id="notif_area">
		  <button class="btn btn-lg btn-icon position-relative" type="button"
		  data-bs-toggle="dropdown" aria-expanded="false">

		  <i class="material-icons text-white">notifications</i>

		  <?php if ($notif_count > 0): ?>
			<span class="badge bg-danger position-relative"
				  style="top:0; right:0; transform: translate(5%, -50%); font-size:8px;">
			  <?= $notif_count ?>
			</span>
		  <?php endif; ?>

		</button>


		  <ul class="dropdown-menu dropdown-menu-end mt-3" style="width:300px">
			<li class="dropdown-header text-center">
			  <?= $notif_count ?> Notifikasi
			</li>

			<?php foreach ($notif_unread as $n): ?>
			  <li>
				<a class="dropdown-item" href="javascript:void(0)">
				  <strong><?= $n->title ?></strong><br>
				  <small class="text-muted"><?= $n->message ?></small>
				</a>
			  </li>
			  <li><hr class="dropdown-divider"></li>
			<?php endforeach; ?>
		  </ul>
		</div>-->
	 <!-- END NOTIFICATION BELL -->




        <!-- Navbar buttons-->
        <div class="d-flex">

          <!-- User profile dropdown-->
          <div class="dropdown">

            <a style='color:white'>
              <?php echo 'USER:' . $this->session->userdata('nama'); ?>
            </a>
            <button class="btn btn-lg btn-icon dropdown-toggle" id="dropdownMenuProfile" type="button"
              data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">person</i> </button>
            <ul class="dropdown-menu dropdown-menu-end mt-3" aria-labelledby="dropdownMenuProfile">

              <li>
                <a class="dropdown-item" style="height: max-content !important; padding:1.5rem">

                  <?php
                  //  echo $this->session->userdata('user_id'); 
                  //  echo "<br>ROLE: ".$this->session->userdata('posisi'); 
                  //  echo "<br>LEVEL: ".$this->session->userdata('status_ps'); 
                  //  echo "<br>POSISI: ".$this->session->userdata('posisi_user'); 
                  ?>
                  <div>
                    <p><strong><?= $this->session->userdata('user_id') ?></strong></p>
                    <table>
                      <tr>
                        <td>ROLE</td>
                        <td><?= ": " . $this->session->userdata('posisi') ?></td>
                      </tr>
                      <tr>
                        <td>LEVEL</td>
                        <td><?= ": " . $this->session->userdata('status_ps') ?></td>
                      </tr>
                      <tr>
                        <td>POSISI</td>
                        <td><?= ": " . $this->session->userdata('posisi_user') ?></td>
                      </tr>
                    </table>
                  </div>
                </a>
              </li>


              <li>
                <hr class="dropdown-divider">
              </li>
              <li>
                <a class="dropdown-item" href="<?= base_url('Profile/change_password') ?>">
                  <i class="material-icons leading-icon">lock</i>
                  <div class="me-3">Ubah Password</div>
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="<?= base_url('Profile/change_email') ?>">
                  <i class="material-icons leading-icon">email</i>
                  <div class="me-3">Ubah Email</div>
                </a>
              </li>
              <li>
                <hr class="dropdown-divider">
              </li>
              <li>


                <a class="dropdown-item" href="<?= base_url('Auth/logout') ?>">
                  <i class="material-icons leading-icon">logout</i>
                  <div class="me-3">Logout</div>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </nav>


  <!-- Layout wrapper-->
  <div id="layoutDrawer">
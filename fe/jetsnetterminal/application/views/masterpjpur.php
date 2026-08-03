<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<meta http-equiv="refresh" content="<?= config_item('sess_expiration') ?>">
<link href="<?= base_url(''); ?>/assets/css/validate.css" rel="stylesheet" />


<style>
  table.search {
    border-spacing: 3px;
  }

  table.search td.bg {
    font-family: tahoma;
    font-size: 12px;
    padding: 0.3em;
    background-color: #e8ecef;
    color: #2f4052;
    border: 4px solid white;
  }

  td {
    font-family: tahoma;
    font-size: 12px;
  }

  th {
    font-family: tahoma;
    font-size: 12px;
    font-weight: bold;
  }

  #datatablesSimple thead th {
    text-align: center !important;

  }

  #datatablesSimple tbody td {
    text-align: center !important;

  }

  #datatablesSimple tbody td div {
    text-align: right !important;
  }
</style>
<?php

$dt = json_decode($list);
$table_data = $dt->data;

?>


<div id="layoutDrawer_content">

  <?= $this->session->flashdata('message'); ?>

  <main>

    <div class="container-xl p-1">

      <div class="card card-raised mb-5">
        <div class="card-header bg-transparent px-4">
          <div class="d-flex justify-content-between align-items-center">
            <div class="me-4">
              <h2 class="display-6 mb-0">Master PJPUR</h2>

            </div>
            <div class="d-flex gap-2">

              <button class='btn btn-block btn-success btn-sm' title='Add' data-toggle="modal"
                data-target="#modal_modem">Add
                <i class='fa fa-plus'></i>
              </button>


            </div>
          </div>
        </div>
        <div class="card-body p-4">

        </div>

        <table id="datatablesSimple">
          <thead>
            <tr>

              <th>SERVICER</th>
              <th>DEPOT</th>
              <th>DEPOT NAME</th>
              <th>ALAMAT</th>
              <th>
                <center>ACTION<center>
              </th>
            </tr>
          </thead>

          <tbody>

            <?php
            foreach ($table_data as $d) {
              $id = base64url_encode($d->id);
              echo "<tr>        
                      <td>$d->servicer-$d->servicer_name</td>
                      <td>$d->depot</td>
                      <td>$d->depot_name</td>
                      <td>$d->alamat</td>
                      <td>
                          <center>
                          <table>
                          <tr>
                          <td> 
                          <form action='Masterpjpur/view' method='POST' onsubmit='' style='display: inline;'>
                          <input name='id' type='hidden' value='$id'>
                          <button class='btn btn-block btn-info btn-sm' title='Detail'><i class='fa fa-eye'></i></button>
                          </form>
                          </td>
                          <td> 
                          <form action='Masterpjpur/edit' method='POST' onsubmit='return confirmEdit(event, this)' style='display: inline;'>
                          <input name='id' type='hidden' value='$id'>
                          <button class='btn btn-block btn-primary btn-sm' title='Edit'><i class='fa fa-edit'></i></button>
                          </form>
                          </td>
                          <td>	
                          <form action='' method='POST' onsubmit='return confirmDelete(event, this)' style='display: inline;'>
                          <input name='delete' type='hidden' value='true'>
                          <input name='id' type='hidden' value='$id'>
                          <button class='btn btn-block btn-danger btn-sm' title='Delete'><i class='fa fa-trash'></i></button>
                          </form>
                          </td>
                          </tr>
                          </table>
                        </center>
                      </td>
                      </tr>";
            }
            ?>

          </tbody>
        </table>
      </div>
  </main>

  <div class="modal" id="modal_modem">
    <div class="modal-dialog">
      <div class="modal-content">

        <!-- Header Modal -->
        <div class="modal-header">
          <h4 class="modal-title">Tambah PJPUR</h4>
          <button class="btn btn-block btn-danger btn-sm" type="button" class="close" data-dismiss="modal">
            <i class="fa fa-times"></i>
          </button>
        </div>

        <form action='' id='submitForm' method='POST' enctype="multipart/form-data">
          <input type='hidden' name='add' value='true'>
          <div class="modal-body">
            <table class='search' style='width:100%'>

              <tr>
                <td style='width:40%' class='bg'> <b> Servicer : </b> </td>
                <td> <input name='servicer' id='servicer' type='' style='width:100%'></td>
              </tr>
              <tr>
                <td style='width:40%' class='bg'> <b> Servicer Name : </b> </td>
                <td> <input name='servicer_name' id='servicer_name' type='' style='width:100%'></td>
              </tr>
              <tr>
                <td style='width:40%' class='bg'> <b> Depot : </b> </td>
                <td> <input name='depot' id='depot' type='' oninput='valDepot();' style='width:100%'></td>
              </tr>

              <tr>
                <td style='width:40%' class='bg'> <b> Depot Name : </b> </td>
                <td> <input name='depot_name' id='depot_name' type='' style='width:100%'></td>
              </tr>
              <tr>
                <td style='width:40%' class='bg'> <b> Alamat : </b> </td>
                <td> <input name='alamat' id='alamat' type='' style='width:100%'></td>
              </tr>
              <tr>
                <td>

                </td>
                <td style='text-align:right'>
                  <button class="btn btn-block btn-success btn-sm" type="submit">
                    <i class="fa fa-save mx-1"></i> Save
                  </button>
                </td>
              </tr>
            </table>

        </form>

      </div>


      <div class="modal-footer">


      </div>

    </div>
  </div>
</div>




<div class="modal" id="modal_router1">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Header Modal -->
      <div class="modal-header">
        <h4 class="modal-title">Tambah Sensor Router</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">
        <div class="form-group">
          <label for="exampleFormControlInput1">Tag Sensor</label>
          <select class="form-control" id="tag_add_router" name="tag_add_router" required>
            <option Value="">Pilih</option>
            <?php foreach ($Tag_router as $tr) { ?>
              <option value="<?= $tr->tag ?>"><?php echo ($tr->tag); ?></option>
            <?php } ?>
          </select>
        </div>

        <div class="form-group">
          <label for="exampleFormControlInput1"> Nama Sensor</label>
          <input class='form-control' type='text' id="sensor_name_add_router" name="sensor_name_add_router" required>
        </div>

        <div class="form-group">
          <label for="exampleFormControlInput1"> OID</label>
          <input class='form-control' type='text' id="oid_add_router" name="oid_add_router" required>
        </div>

      </div>


      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
        <button type="button" onclick="onrouter()" class="btn btn-primary">Simpan</button>
      </div>

    </div>
  </div>
</div>



<script>
  /*
function showModal() {
var tagSensor = document.getElementById('tag_add_modem').value=''; 
var nilaiNamaSensor = document.getElementById('sensor_name_add_modem').value=''; 
var nilaiOID = document.getElementById('oid_add_modem').value=''; 
$('#modal_modem').modal('show');
}
function showModal1() {
var tagSensor = document.getElementById('tag_add_router').value=''; 
var nilaiNamaSensor = document.getElementById('sensor_name_add_router').value=''; 
var nilaiOID = document.getElementById('oid_add_router').value=''; 
$('#modal_router1').modal('show');
}*/
</script>


<script>
  function onmodem() {
    $('#modal_modem').modal('hide');
    var tagSensor = document.getElementById('tag_add_modem').value;
    var nilaiNamaSensor = document.getElementById('sensor_name_add_modem').value;
    var nilaiOID = document.getElementById('oid_add_modem').value;
    var tbody = $('#b');
    event.preventDefault();
    $('<tr class="added-container1">' +
      '<td>' +
      '<input type="text" class="form-control" name="tag_sensorm[]" value="' + tagSensor + '" hidden>' +
      '' + tagSensor + '</td>' +
      '<td>' +
      '<input type="text" class="form-control" name="nsensorm[]" value="' + nilaiNamaSensor + '" hidden>' +
      '' + nilaiNamaSensor + '</td>' +
      '<td>' +
      '<input type="text" class="form-control" name="oidm[]" value="' + nilaiOID + '" hidden>' +
      '' + nilaiOID + '</td>' +
      '<td>' +
      '<button class="btn btn-danger remove-button">x</button>' +
      '</td>' +
      '</tr>').appendTo(tbody);

    var tagSensor = document.getElementById('tag_add_modem').value = '';
    var nilaiNamaSensor = document.getElementById('sensor_name_add_modem').value = '';
    var nilaiOID = document.getElementById('oid_add_modem').value = '';
  }

  $('body').on('click', '.remove-button', function () {
    $(this).closest('.added-container1').remove();
  });


  function onrouter() {
    $('#modal_router1').modal('hide');
    var tagSensor = document.getElementById('tag_add_router').value;
    var nilaiNamaSensor = document.getElementById('sensor_name_add_router').value;
    var nilaiOID = document.getElementById('oid_add_router').value;
    var tbody = $('#c');
    event.preventDefault();
    $('<tr class="added-container">' +
      '<td>' +
      '<input type="text" class="form-control" name="tag_sensorr[]" value="' + tagSensor + '" hidden>' +
      '' + tagSensor + '</td>' +
      '<td>' +
      '<input type="text" class="form-control" name="nsensorr[]" value="' + nilaiNamaSensor + '" hidden>' +
      '' + nilaiNamaSensor + '</td>' +
      '<td>' +
      '<input type="text" class="form-control" name="oidr[]" value="' + nilaiOID + '" hidden>' +
      '' + nilaiOID + '</td>' +
      '<td>' +
      '<button class="btn btn-danger remove-button1">x</button>' +
      '</td>' +
      '</tr>').appendTo(tbody);

    var tagSensor = document.getElementById('tag_add_router').value = '';
    var nilaiNamaSensor = document.getElementById('sensor_name_add_router').value = '';
    var nilaiOID = document.getElementById('oid_add_router').value = '';
  }

  $('body').on('click', '.remove-button1', function () {
    $(this).closest('.added-container').remove();
  });
  /*
    function onrouter1() {
      var tambahkotak1 = $('#c');
      event.preventDefault();

      $('<div id="e" class="added-container">' +
          '<div class="form-group col-md-3">' +
          '<label for="exampleFormControlInput1">Tag Sensor</label>' +
          '<select  class="form-control" id="tag_sensorr[]" name="tag_sensorr[]"  required>'+
        '<option Value = "">Pilih</option>'+
        '<?php foreach ($Tag_router as $tr) { ?>'+
    '<option value="<?= $tr->tag ?>"><?php echo ($tr->tag); ?></option>' +
      '<?php } ?>' +
    '</select>' +
    '</div>' +
    '<div class="form-group col-md-3">' +
    '<label for="exampleFormControlInput1">Nama Sensor</label>' +
    '<input type="text" class="form-control" id="nsensorr[]" name="nsensorr[]">' +
    '</div>' +
    '<div class="form-group col-md-3">' +
    '<label for="exampleFormControlInput1">OID</label>' +
    '<input type="text" class="form-control" id="oidr[]" name="oidr[]">' +
    '</div>' +
    '<div class="form-group col-md-3">' +
    '<button class="btn btn-danger remove-button1" style="height:35px; width:35px; float:right;">x</button>' +
    '</div>' +
    '</div>').appendTo(tambahkotak1);
  }

  $('body').on('click', '.remove-button1', function () {
    $(this).closest('.added-container').remove();
  });*/
</script>
<script type="text/javascript">
  function confirmDelete(e, form) {
    e.preventDefault();
    Swal.fire({
      title: "Apakah Anda Yakin Ingin Menghapus Ini?",
      // showDenyButton: true,
      showCancelButton: true,
      confirmButtonText: "Yes",
      cancelButtonText: "No",
      icon: "question"
    }).then((result) => {
      if (result.isConfirmed) {
        form.submit();
      } else {
        return false;
      }
    });
  }

  function confirmEdit(e, form) {
    e.preventDefault();
    Swal.fire({
      title: "Apakah Anda Yakin Ingin Mengedit Ini?",
      // showDenyButton: true,
      showCancelButton: true,
      confirmButtonText: "Yes",
      cancelButtonText: "No",
      icon: "question"
    }).then((result) => {
      if (result.isConfirmed) {
        form.submit();
      } else {
        return false;
      }
    });
  }

  function confirmInsert(e, form) {
    e.preventDefault();
    Swal.fire({
      title: "Apakah Anda Yakin Ingin Menambahkan Data Ini?",
      // showDenyButton: true,
      showCancelButton: true,
      confirmButtonText: "Yes",
      cancelButtonText: "No",
      icon: "question"
    }).then((result) => {
      if (result.isConfirmed) {
        form.submit();
      } else {
        return false;
      }
    });
  }
</script>
<script src="<?= base_url('assets/'); ?>js/jquery.validate.js"></script>
<script>
  $(document).ready(function ($) {
    $('#submitForm').validate({ // initialize the plugin
      errorClass: "invalid",
      rules: {
        servicer: {
          required: true,
        },
        servicer_name: {
          required: true,
        },
        depot: {
          required: true,
        },
        depot_name: {
          required: true,
        },
        alamat: {
          required: true,
        }
      },
      messages: {
        servicer: {
          required: "Mohon isi Servicer!",
        },
        servicer_name: {
          required: "Mohon Isi Servicer Name!",

        },
        depot: {
          required: "Mohon Isi Kode Depot!",
        },
        depot_name: {
          required: "Mohon Isi Depot Name!",
        },
        alamat: {
          required: "Mohon isi Alamat!",
        }
      },
      submitHandler: function (form) {
        confirmInsertJQ(form);
        return false;
      }
    });
  });

  var tableData = <?= json_encode($table_data) ?>;

  function valDepot() {
    const dep = document.getElementById('depot').value.trim();

    // Jika nilai kosong, tidak perlu validasi
    if (!dep) {
      return;
    }

    // Jika tableData kosong, lewati validasi
    if (!tableData || tableData.length === 0) {
      return;
    }

    // Validasi tanpa membedakan besar-kecil huruf
    const isExist = tableData.some(item =>
      item.depot && item.depot.toLowerCase() === dep.toLowerCase()
    );

    if (isExist) {
      Swal.fire({
        title: "Validasi gagal",
        text: "Data yang diinput sudah ada di tabel (huruf besar/kecil dianggap sama)!",
        icon: "warning",
        confirmButtonText: "Close",
      }).then((result) => {
        if (result.isConfirmed) {
          document.getElementById('depot').value = "";
        }
      });
    }
  }

</script>




</body>
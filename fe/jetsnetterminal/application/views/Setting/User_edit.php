<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>


<style>
table.search
{
    border-spacing: 3px;
}
table.search td.bg
{
    font-family:tahoma;
    font-size:12px;
    padding:0.3em;
    background-color:#e8ecef;
    color: #2f4052;
    border:4px solid white;
}
td
{
    font-family:tahoma;
    font-size:12px;
}
th
{
    font-family:tahoma;
    font-size:12px;
    font-weight:bold;
}
</style>



<?php
$detailObj = json_decode($detail);
$row = is_object($detailObj) && !empty($detailObj->data) ? $detailObj->data[0] : null;
if (!$row) { echo "<div class='alert alert-danger m-3'>Data user tidak ditemukan.</div>"; return; }
?>
<div id="layoutDrawer_content">
<?= $this->session->flashdata('message'); ?>


        <main>
                 
                    <div class="container-xl p-1">
                       
                        <div class="card card-raised mb-5">
                            <div class="card-header bg-transparent px-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-4">
                                        <h2 class="display-6 mb-0">User Edit</h2>
                                       
                                    </div>
                                    <div class="d-flex gap-2">
     <form action="" id="submitForm" method="POST" onsubmit="return onSubmitEdit();">
<input type="hidden" name="update" value="true">
		
				<button class="btn btn-block btn-success btn-sm" type="submit">
								<i class="fa fa-save"></i> Save
								</button>
			<button class="btn btn-block btn-secondary btn-sm" type="button" onclick="history.back()">
								<i class="fa fa-arrow-left"></i> Back
								</button>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-2">
                               

            




                           


                        </div>
                       
                
                
                
                
                
                
                
                
                    
                
                
                
                
       
<table style='width:800px'>
    <tr>

    <td valign='TOP'>




    <table class='search' style='width:400px'>
                
               


 <!-- POSISI -->
            <tr>
              <td style="width:40%" class="bg"><b>Posisi:</b><b style="color:red;"> *</b></td>
              <td>
                <select id="posisi" name="posisi" style="width:100%" onchange="handleDisableFields(this.value);">
                  <option value="">PILIH POSISI</option>
                  <?php
                    $posisiOptions = ['JALIN','BANK','CABANG_POOLING','CABANG','PJPUR_PUSAT','PJPUR'];
                    foreach ($posisiOptions as $opt) {
                      $sel = (isset($row->posisi) && strtoupper($row->posisi) === $opt) ? 'selected' : '';
                      echo "<option value='{$opt}' {$sel}>{$opt}</option>";
                    }
                  ?>
                </select>
              </td>
            </tr>

            <!-- SENTRA KAS (kd_rcc) -->
            <tr>
              <td class="bg"><b>Sentra Kas:</b></td>
              <td>
                <select id="kd_rcc" name="kd_rcc" style="width:100%">
                  <option value="">PILIH SENTRA KAS</option>
                  <?php foreach (($bank ?? []) as $b): 
                    if (strtolower($b->tipe) != 'cabang_pooling') continue;
                    $sel = (!empty($row->kd_rcc) && $row->kd_rcc == $b->kode_cabang) ? 'selected' : '';
                  ?>
                    <option value="<?= htmlspecialchars($b->kode_cabang) ?>"
                            data-singkatan="<?= htmlspecialchars($b->singkatan) ?>"
                            data-kd_cabang="<?= htmlspecialchars($b->kode_cabang) ?>"
                            <?= $sel ?>>
                      <?= htmlspecialchars($b->kode_cabang) . " - " . htmlspecialchars($b->nama_cabang) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </td>
            </tr>

            <!-- Pengelola ATM (depo) -->
            <tr>
              <td class="bg"><b>Pengelola ATM:</b></td>
              <td>
                <select id="pengelola_atm" name="pengelola_atm" style="width:100%">
                  <option value="">PILIH PENGELOLA ATM</option>
                  <?php foreach (($bank ?? []) as $b): 
                    if (strtolower($b->tipe) != 'cabang') continue;
                    $sel = (!empty($row->depo) && $row->depo == $b->kode_cabang) ? 'selected' : '';
                  ?>
                    <option value="<?= htmlspecialchars($b->kode_cabang) ?>"
                            data-singkatan="<?= htmlspecialchars($b->singkatan) ?>"
                            data-pengelola_atm="<?= htmlspecialchars($b->kode_cabang) ?>"
                            <?= $sel ?>>
                      <?= htmlspecialchars($b->kode_cabang) . " - " . htmlspecialchars($b->nama_cabang) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </td>
            </tr>

            <!-- Depot (depot_comm) -->
            <tr>
              <td class="bg"><b>Depot:</b></td>
              <td>
                <select id="depot_comm" name="depot_comm" style="width:100%" onchange="filterDepotId();getServicer();">
                  <option value="">PILIH DEPOT</option>
                  <?php foreach (($pjpur_pusat ?? []) as $p): 
                    $sel = (!empty($row->depot_comm) && $row->depot_comm == $p->depot) ? 'selected' : '';
                  ?>
                    <option value="<?= htmlspecialchars($p->depot) ?>"
                            data-depot="<?= htmlspecialchars($p->depot) ?>"
                            data-servicer="<?= htmlspecialchars($p->servicer) ?>"
                            <?= $sel ?>>
                      <?= htmlspecialchars($p->depot) . " - " . htmlspecialchars($p->depot_name) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </td>
            </tr>

            <!-- Depot Id (depot_atm) -->
            <tr>
              <td class="bg"><b>Depot Id:</b></td>
              <td>
                <select id="depot_atm" name="depot_atm" style="width:100%">
                  <option value="">PILIH DEPOT ID</option>
                  <?php foreach (($pjpur ?? []) as $p): 
                    $sel = (!empty($row->depot_atm) && $row->depot_atm == $p->depot_id) ? 'selected' : '';
                  ?>
                    <option value="<?= htmlspecialchars($p->depot_id) ?>"
                            data-depot_id="<?= htmlspecialchars($p->depot_id) ?>"
                            data-depot_parent="<?= htmlspecialchars($p->depot) ?>"
                            <?= $sel ?>>
                      <?= htmlspecialchars($p->depot_id) . " - " . htmlspecialchars($p->nama_pjpur) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </td>
            </tr>

            <!-- Akses Level -->
            <tr>
              <td class="bg"><b>Akses Level:</b><b style="color:red;"> *</b></td>
              <td>
                <select id="status_ps" name="status_ps" style="width:100%">
                  <option value="">PILIH AKSES LEVEL</option>
                  <?php
                    $akses = ['OPERATOR','SUPERVISOR','MONITORING'];
                    foreach ($akses as $opt) {
                      $sel = (!empty($row->status_ps) && strtoupper($row->status_ps) === $opt) ? 'selected' : '';
                      echo "<option value='{$opt}' {$sel}>{$opt}</option>";
                    }
                  ?>
                </select>
              </td>
            </tr>

            <!-- Status -->
            <tr>
              <td class="bg"><b>Status:</b><b style="color:red;"> *</b></td>
              <td>
                <select id="aktif_ps" name="aktif_ps" style="width:100%">
                  <option value="">PILIH STATUS</option>
                  <option value="ACTIVE"   <?= (isset($row->aktif_ps) && strtoupper($row->aktif_ps)==='ACTIVE')?'selected':''; ?>>ACTIVE</option>
                  <option value="INACTIVE" <?= (isset($row->aktif_ps) && strtoupper($row->aktif_ps)==='INACTIVE')?'selected':''; ?>>INACTIVE</option>
                </select>
              </td>
            </tr>

            <!-- Tanggal Efektif -->
            <tr>
              <td class="bg"><b>Tanggal Efektif:</b><b style="color:red;"> *</b></td>
              <td>
                <input id="tgl_aktif" name="Tgl_aktif" type="date" style="width:100%"
                       value="<?= !empty($row->tgl_aktif) ? htmlspecialchars(substr($row->tgl_aktif,0,10)) : '' ?>">
              </td>
            </tr>

            <!-- UserID (readonly) -->
            <tr>
              <td class="bg"><b>User ID:</b><b style="color:red;"> *</b></td>
              <td>
                <input id="userid" name="Userid" type="text" style="width:100%" maxlength="21"
                       value="<?= htmlspecialchars($row->userid) ?>" readonly>
              </td>
            </tr>

            <!-- Nama -->
            <tr>
              <td class="bg"><b>Nama:</b><b style="color:red;"> *</b></td>
              <td><input id="nama" name="Nama" type="text" style="width:100%" value="<?= htmlspecialchars($row->nama ?? '') ?>"></td>
            </tr>

            <!-- Password + Confirm -->
            <tr>
              <td class="bg"><b>Password:</b><b style="color:red;"> *</b></td>
              <td style="position:relative;">
                <input id="pass" name="XPassword" type="password" style="width:100%;padding-right:30px;" maxlength="12" value="<?= htmlspecialchars($row->xpassword ?? '') ?>">
                <span id="toggle-pass" style="position:absolute;right:8px;top:8px;cursor:pointer;color:gray;">👁️</span>
                <span id="pass-error" style="color:red;display:none;">Password harus 12 karakter</span>
              </td>
            </tr>
            <tr>
              <td class="bg"><b>Confirm Password:</b><b style="color:red;"> *</b></td>
              <td style="position:relative;">
                <input id="pass2" name="XPassword2" type="password" style="width:100%;padding-right:30px;" maxlength="12" value="<?= htmlspecialchars($row->xpassword ?? '') ?>">
                <span id="toggle-pass2" style="position:absolute;right:8px;top:8px;cursor:pointer;color:gray;">👁️</span>
                <span id="pass2-error" style="color:red;display:none;">Password harus 12 karakter</span>
              </td>
            </tr>

            <!-- Kode Depo (hidden) -->
            <tr hidden="true">
              <td class="bg"><b>Kode Depo:</b></td>
              <td><input id="kd_depo" name="kd_depo" type="text" style="width:100%" value="<?= htmlspecialchars($row->kd_depo ?? '') ?>"></td>
            </tr>

            <!-- Limit -->
            <tr>
              <td class="bg"><b>Limit:</b><b style="color:red;"> *</b></td>
              <td>
                <input id="limit" name="limit" type="text" style="width:100%"
                       value="<?= htmlspecialchars(number_format((float)($row->limmit ?? 0),0,',','.')) ?>"
                       oninput="this.value = formatNumber(this.value);">
              </td>
            </tr>

            <!-- Email -->
            <tr>
              <td class="bg"><b>Email:</b></td>
              <td><input id="email" name="email" type="email" style="width:100%" value="<?= htmlspecialchars($row->email ?? '') ?>"></td>
            </tr>

            <!-- Email Verified -->
            <tr>
              <td class="bg"><b>Email Verified:</b></td>
              <td>
                <?php $emailVerified = strtoupper((string)($row->email_verified ?? 'N')); ?>
                <select id="email_verified" name="email_verified" style="width:100%">
                  <option value="N" <?= $emailVerified !== 'Y' ? 'selected' : '' ?>>N</option>
                  <option value="Y" <?= $emailVerified === 'Y' ? 'selected' : '' ?>>Y</option>
                </select>
              </td>
            </tr>
			
			  <tr>
              <td class="bg"><b>Last Session:</b></td>
              <td><input id="last_session" name="last_session" type="text" style="width:100%" value="<?= htmlspecialchars($row->last_session ?? '') ?>"></td>
            </tr>

            <!-- Actions -->
            <tr>
              <td></td>
              <td style="text-align:right">
               
              </td>
            </tr>
                        
                
                
                
                
                
                
                
                
                
                
                
                
                        
                        
</table>
                        
                        
                   
</td>

</tr>
</table>
                        
                       
          
                        
                        
</form>
 




                        
                       
                    </div>
                    
                    
                    
                    







                </main>
                
          

                
                
                
                
                
                
              
                
    
    
    
    
    
    
    
    

    






         


 </body>



<script>
// Enable/disable fields by posisi (sama seperti add)
function handleDisableFields(posisi){
  const selRcc = document.getElementById('kd_rcc');
  const selPengelola = document.getElementById('pengelola_atm');
  const selDepot = document.getElementById('depot_comm');
  const selDepotId = document.getElementById('depot_atm');
  const resetDisable = (els)=>els.forEach(el=>{el.disabled=false;});
  const disableAndClear = (els)=>els.forEach(el=>{el.value=''; el.disabled=true; if (window.$ && $(el).hasClass('select2-hidden-accessible')) $(el).val('').trigger('change');});
  resetDisable([selRcc, selPengelola, selDepot, selDepotId]);

  if(!posisi || posisi==='PILIH POSISI'){ disableAndClear([selRcc, selPengelola, selDepot, selDepotId]); return; }

  switch(posisi){
    case 'JALIN':
    case 'BANK': disableAndClear([selRcc, selPengelola, selDepot, selDepotId]); break;
    case 'CABANG_POOLING': disableAndClear([selPengelola, selDepot, selDepotId]); break;
    case 'CABANG': disableAndClear([selDepot, selDepotId]); break;
    case 'PJPUR_PUSAT': disableAndClear([selRcc, selPengelola, selDepotId]); break;
    case 'PJPUR': disableAndClear([selRcc, selPengelola]); break;
  }
}

// Pre-init disable/enable based on current value
window.addEventListener('load', function(){
  handleDisableFields(document.getElementById('posisi').value);
  // Jalankan filterDepotId sekali agar opsi Depot Id tersaring sesuai depot awal
  filterDepotId();
});

// Show/Hide password
document.getElementById('toggle-pass').addEventListener('click', function(){
  const i = document.getElementById('pass'); i.type = (i.type==='password')?'text':'password'; this.textContent = (i.type==='password')?'👁️':'🙈';
});
document.getElementById('toggle-pass2').addEventListener('click', function(){
  const i = document.getElementById('pass2'); i.type = (i.type==='password')?'text':'password'; this.textContent = (i.type==='password')?'👁️':'🙈';
});

// Formatter angka
function formatNumber(num){
  if(!num) return "";
  num = num.toString().replace(/\./g,'');
  return num.replace(/(\d)(?=(\d{3})+(?!\d))/g,"$1.");
}

// Ambil servicer -> isi kd_depo (hidden)
function getServicer(){
  var select = document.getElementById('depot_comm');
  var kd_depoInput = document.getElementById('kd_depo');
  var opt = select.options[select.selectedIndex];
  if(!opt) return;
  kd_depoInput.value = opt.getAttribute('data-servicer') || '';
}

// Filter depot_atm berdasarkan depot_comm (depot_parent)
function filterDepotId(){
  const selectedDepot = document.getElementById('depot_comm').value;
  const depotAtmSelect = document.getElementById('depot_atm');
  if(!depotAtmSelect) return;

  if(!depotAtmSelect.dataset.initialized){
    depotAtmSelect.dataset.initialized = true;
    depotAtmSelect.dataset.allOptions = depotAtmSelect.innerHTML;
  }
  const allOptions = depotAtmSelect.dataset.allOptions;
  depotAtmSelect.innerHTML = allOptions;

  if(!selectedDepot) return;
  const options = depotAtmSelect.querySelectorAll('option');
  options.forEach(o=>{
    if(o.value==='') return;
    const parent = o.getAttribute('data-depot_parent');
    if(parent !== selectedDepot){ o.remove(); }
  });
}

// Validasi & submit
function isValidUserEmail(email) {
  var em = (email || '').trim();
  if (!em) {
    alert('Mohon isi Email!');
    return false;
  }
  if (!/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/.test(em)) {
    alert('Format email tidak valid!');
    return false;
  }
  return true;
}

function onSubmitEdit(){
  const userId   = document.getElementById('userid').value.trim();
  const pass     = document.getElementById('pass').value;
  const pass2    = document.getElementById('pass2').value;
  const nama     = document.getElementById('nama').value.trim();
  const tgl      = document.getElementById('tgl_aktif').value;
  const aktif    = document.getElementById('aktif_ps').value;
  const akses    = document.getElementById('status_ps').value;
  const posisi   = document.getElementById('posisi').value;
  const limit    = document.getElementById('limit').value;
  const email    = document.getElementById('email').value;

  if(!userId){ alert("User ID harus diisi!"); return; }
  if(userId.length > 21){ alert("User ID maksimal 21 Karakter"); return; }
//  if(pass.length !== "" && pass.length !== 12){ alert("Password harus 12 Karakter"); return; }
//  if(!pass2){ alert("Confirm Password harus diisi!"); return; }
  if(pass !== pass2){ alert("Password dan Confirm Password tidak cocok!"); return; }
  if(!nama){ alert("Nama harus diisi!"); return; }
  if(!tgl){ alert("Tanggal Aktif harus diisi!"); return; }
  if(!aktif){ alert("Aktif/Inaktif harus diisi!"); return; }
  if(!akses){ alert("Akses Level harus diisi!"); return; }
  if(!posisi){ alert("Posisi harus diisi!"); return; }
  if(!limit){ alert("Limit harus diisi!"); return; }
  if(!isValidUserEmail(email)){ return false; }

  return true;
}
</script>
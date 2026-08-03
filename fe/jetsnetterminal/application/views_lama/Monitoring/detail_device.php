<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
      
.card_dash {
    position: relative;
    width: 45%;
    height:100px;
   /* background:#009E9B !important; */
    border-radius:10px;
    padding:5px; 
    margin:5px;
    display : inline-block;
    color:#f8f9fc;
    text-align:left;
    cursor:pointer;
    border-left: 10px solid #000040;
}

.card_dash p {
   font-size:16px;
   font-weight:600;
   bottom:5px;
   left:10px;
   position:absolute;
   
}

.card_dash span{
   font-size:18px;
   font-weight:600;
   top:10px;
   left:10px;
   position:absolute;
}
td a{
    text-decoration: none !important;
}
td i{
    cursor:pointer;
}




::-webkit-scrollbar {
  width: 1px;
}

/* Track */
::-webkit-scrollbar-track {
  box-shadow: inset 0 0 5px grey;
  border-radius: 1px;
}

/* Handle */
::-webkit-scrollbar-thumb {
  background: transparent;
}



*::-webkit-media-controls-panel {
  display: none!important;
  -webkit-appearance: none;
}
 
    #map {
            height: 400px;
            width: 100%;
        }
    </style>
    
    <?php //echo json_encode($track); ?>
    
    
   <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCMhs89utNpSjWK4mUsJJ9wfTsTgdIb6P8&callback=initMap">
    </script>
    <script>
function initMap() {
    // Menggunakan data dari PHP untuk menghasilkan jalur
    const trackData = <?php echo json_encode($track); ?>;
    const pathCoordinates = parseTrackData(trackData);

    // Mengambil koordinat titik terakhir
    const lastCoordinate = pathCoordinates[pathCoordinates.length - 1];

    // Inisialisasi peta setelah mendapatkan pusat dari koordinat terakhir
    const map = new google.maps.Map(document.getElementById("map"), {
        center: lastCoordinate,
        zoom: 10,
    });

    const path = new google.maps.Polyline({
        path: pathCoordinates,
        geodesic: true,
        strokeColor: "#0000FF",
        strokeOpacity: 1.0,
        strokeWeight: 2,
        icons: [{
            icon: {
                path: 'M -2 10 L 0 -5 L 2 10 Z',
                fillColor: 'transparent',
                fillOpacity: 2,
                strokeColor: 'red',
                strokeWeight: 2,
                scale: 1,
            },
            offset: '0',
            repeat: '100px',
        }],
    });

    path.setMap(map);

    let infoWindow = new google.maps.InfoWindow(); // Inisialisasi infoWindow di awal fungsi

    // Menambahkan marker di setiap titik koordinat
    for (let i = 0; i < pathCoordinates.length - 1; i++) {

        const marker = new google.maps.Marker({
            position: pathCoordinates[i],
            map: map,
            icon: {
                path: 'M -2 10 L 0 -5 L 2 10 Z',
                fillColor: 'red',
                fillOpacity: 2,
                strokeColor: 'red',
                strokeWeight: 2,
                scale: 1,
            },
        });

        // Menambahkan event listener untuk menampilkan informasi ketika mouseover
        google.maps.event.addListener(marker, 'mouseover', function () {
            infoWindow.setContent('Latitude: ' + pathCoordinates[i].lat + '<br>Longitude: ' + pathCoordinates[i].lng);
            infoWindow.open(map, marker);
        });

        // Menambahkan event listener untuk menyembunyikan informasi ketika mouseout
        google.maps.event.addListener(marker, 'mouseout', function () {
            infoWindow.close();
        });

        // Jika ini adalah titik terakhir, tambahkan ikon khusus
        if (i === pathCoordinates.length - 2) {
            const lastMarker = new google.maps.Marker({
                position: pathCoordinates[i + 1],
                map: map,
                icon: {
                    path: 'M -2 10 Q -2 0, 0 -5 Q 2 0, 2 10 L -2 10 Z',
                    fillColor: 'black',
                    fillOpacity: 2,
                    strokeColor: 'red',
                    strokeWeight: 2,
                    scale: 2,
                },
            });

            // Menambahkan event listener untuk menampilkan informasi ketika mouseover
            google.maps.event.addListener(lastMarker, 'mouseover', function () {
                infoWindow.setContent('Latitude: ' + pathCoordinates[i + 1].lat + '<br>Longitude: ' + pathCoordinates[i + 1].lng);
                infoWindow.open(map, lastMarker);
            });

            // Menambahkan event listener untuk menyembunyikan informasi ketika mouseout
            google.maps.event.addListener(lastMarker, 'mouseout', function () {
                infoWindow.close();
            });
        }
    }
}

function parseTrackData(trackData) {
    // Membuat array koordinat dari data track
    const pathCoordinates = [];

    for (let i = 0; i < trackData.length; i++) {
        const coordinates = trackData[i].val.split(',').map(parseFloat);
        pathCoordinates.push({ lat: coordinates[0], lng: coordinates[1] });
    }

    return pathCoordinates;
}
</script>

</head>
<body>
    
    
    
    
    
    
 <!-- Layout content-->
            <div id="layoutDrawer_content">
                <!-- Main page content-->
                <main>
                    <!-- Main dashboard content-->
                    <div class="container-xl p-5">
                        
                        <!-- Colored status cards-->
                        
                        
                        
                        
                        
                        
                        
                        
                          <div class="card card-raised">
                            
                            <div class="card-body p-4">
                                <!-- Simple DataTables example-->
                                 <table id="datatablesSimple">
                                    <thead>
                                        <tr>
           <th>Site Name</th>
           <th>Status</th>
           <th>Latency Ping</th>
           <th>Traffic Upload</th>
           <th>Traffic Download</th>
           <th>TX Power</th>
           <th>SNR</th>
           <th>TX Capability</th>
           <th>Es/No</th>
          </tr>
                                    </thead>
                                          <tbody>
        <?php foreach($data as $a) {?>
          <tr>
          <td> <?php echo $a->site_name; ?></td>
            <td> <?php echo $a->stat . ' ' . $a->stat_unit; ?></td>
            <td> <?php echo $a->ping. ' ' . $a->ping_unit; ?></td>
            <td> <?php echo $a->up. ' ' . $a->up_unit; ?></td>
            <td> <?php echo $a->dl. ' ' . $a->dl_unit; ?></td>
            <td> <?php echo $a->txpow. ' ' . $a->txpow_unit; ?></td>
            <td> <?php echo $a->snr. ' ' . $a->snr_unit; ?></td>
            <td> <?php echo $a->txcap. ' ' . $a->txcap_unit; ?></td>
            <td> <?php echo $a->esno. ' ' . $a->esno_unit; ?></td>
          </tr>
          <?php } ?>
        </tbody>
                                </table>
                            </div>
                        </div>
                        
                        
                        
                         <div class="row gx-5">
                             
                             
                             
                           
                           
                         
                        </div>
                       
                       
                        <div class="row gx-5">
                           
                            <!-- Segments pie chart example-->
                            <div class="col-lg-6 mb-6">
                                <div class="card card-raised h-100">
                                    <div class="card-header bg-dark text-white px-4">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="me-4">
                                                <h2 class="card-title text-white mb-0">TX Power</h2>
                                         
                                            </div>
                                           
                                        </div>
                                    </div>
                                    <div class="card-body p-4">
                                        <div class="d-flex h-100 w-100 align-items-center justify-content-center">
                                            <canvas id="myChart" width="200px" height="100px"></canvas>
                                        </div>
                                    </div>
                                 
                                </div>
                            </div>
                            
                            
                            
                            
                            
                              <!-- Segments pie chart example-->
                            <div class="col-lg-6 mb-6">
                                <div class="card card-raised h-100">
                                    <div class="card-header bg-dark text-white px-4">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="me-4">
                                                <h2 class="card-title text-white mb-0">TX Power</h2>
                                         
                                            </div>
                                           
                                        </div>
                                    </div>
                                    <div class="card-body p-4">
                                        <div class="d-flex h-100 w-100 align-items-center justify-content-center">
                                            <canvas id="myChart1" width="200px" height="100px"></canvas>
                                        </div>
                                    </div>
                                 
                                </div>
                            </div>
                            
                            
                            
                            
                            
                             <!-- Segments pie chart example-->
                            <div class="col-lg-6 mb-6">
                                <div class="card card-raised h-100">
                                    <div class="card-header bg-dark text-white px-4">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="me-4">
                                                <h2 class="card-title text-white mb-0">TX Power</h2>
                                         
                                            </div>
                                           
                                        </div>
                                    </div>
                                    <div class="card-body p-4">
                                        <div class="d-flex h-100 w-100 align-items-center justify-content-center">
                                            <canvas id="myChart2" width="200px" height="100px"></canvas>
                                        </div>
                                    </div>
                                 
                                </div>
                            </div>
                            
                            
                            
                            
                            
                            
                             <!-- Segments pie chart example-->
                            <div class="col-lg-6 mb-6">
                                <div class="card card-raised h-100">
                                    <div class="card-header bg-dark text-white px-4">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="me-4">
                                                <h2 class="card-title text-white mb-0">TX Power</h2>
                                         
                                            </div>
                                           
                                        </div>
                                    </div>
                                    <div class="card-body p-4">
                                        <div class="d-flex h-100 w-100 align-items-center justify-content-center">
                                            <canvas id="myChart3" width="200px" height="100px"></canvas>
                                        </div>
                                    </div>
                                 
                                </div>
                            </div>
                            
                            
                            
                            
                             <!-- Segments pie chart example-->
                            <div class="col-lg-21 mb-12">
                                <div class="card card-raised h-100">
                                    <div class="card-header bg-dark text-white px-4">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="me-4">
                                                <h2 class="card-title text-white mb-0">Coordinate</h2>
                                         
                                            </div>
                                           
                                        </div>
                                    </div>
                                    <div class="card-body p-4">
                                        <div class="d-flex h-100 w-100 align-items-center justify-content-center">
                                            <div id="map"></div>
                                        </div>
                                    </div>
                                  
                                </div>
                            </div>
                            
                           
                        </div>
                       
                    </div>
                    
                    
                    
                    
              

<script src="<?=base_url('assets/');?>vendor/chart.js/Chart.min.js"></script>
<script>
  // Sample data for the chart
  var data = {
    labels: ["Label 1"],
    datasets: [
      {
        label: "Dataset 1",
        data: [10, 20, 30],
        backgroundColor: "rgba(75, 192, 192, 0.2)",
        borderColor: "rgba(75, 192, 192, 1)",
        borderWidth: 1,
        fill: true,
      }
    ],
  };
  // Get the canvas element
  var ctx = document.getElementById("myChart").getContext("2d");

  // Create a new chart and pass the configuration
  var myChart = new Chart(ctx, {
    type: "line", // Specify the type of chart (bar, line, etc.)
    data: data,
    options: {
      // Additional options (title, legend, scales, etc.)
    }
  });
</script>

<script>
  // Sample data for the chart
  var data = {
    labels: [ "Label 2"],
    datasets: [
   
            {
        label: "Dataset 1",
        data: [10, 20, 30],
        backgroundColor: "rgba(75, 192, 192, 0.2)",
        borderColor: "rgba(75, 192, 192, 1)",
        borderWidth: 1,
        fill: true,
      }
      
    ],
  };
  // Get the canvas element
  var ctx = document.getElementById("myChart1").getContext("2d");

  // Create a new chart and pass the configuration
  var myChart = new Chart(ctx, {
    type: "line", // Specify the type of chart (bar, line, etc.)
    data: data,
    options: {
      // Additional options (title, legend, scales, etc.)
    }
  });
</script>


<script>
  // Sample data for the chart
  var data = {
    labels: ["Label 3"],
    datasets: [
     
      {
 label: "Dataset 1",
        data: [10, 20, 30],
        backgroundColor: "rgba(75, 192, 192, 0.2)",
        borderColor: "rgba(75, 192, 192, 1)",
        borderWidth: 1,
        fill: true,
      }
      
    ],
  };
  // Get the canvas element
  var ctx = document.getElementById("myChart2").getContext("2d");

  // Create a new chart and pass the configuration
  var myChart = new Chart(ctx, {
    type: "line", // Specify the type of chart (bar, line, etc.)
    data: data,
    options: {
      // Additional options (title, legend, scales, etc.)
    }
  });
</script>


<script>
  // Sample data for the chart
  var data = {
    labels: ["Label 1"],
    datasets: [
      {
        label: "Dataset 1",
        data: [10, 20, 30],
        backgroundColor: "rgba(75, 192, 192, 0.2)",
        borderColor: "rgba(75, 192, 192, 1)",
        borderWidth: 1,
        fill: true,
      }
    ],
  };
  // Get the canvas element
  var ctx = document.getElementById("myChart3").getContext("2d");

  // Create a new chart and pass the configuration
  var myChart = new Chart(ctx, {
    type: "line", // Specify the type of chart (bar, line, etc.)
    data: data,
    options: {
      // Additional options (title, legend, scales, etc.)
    }
  });
</script>


                    
                    
                    
                    
                    
                    
                    
                </main>
             
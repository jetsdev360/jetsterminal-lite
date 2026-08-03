<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking</title>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>






			
            <!-- Layout content-->
            <div id="layoutDrawer_content">
			
			
			
			
          
                    <div class="container-xl px-5">
                        <h2 class="page-header mt-5 mb-4">Tracking</h2>
                        <!-- Static layout example card-->
                        
            
            
            
            
            
            
            
            
            
            <div class="container">
        <div class="row">
            <div class="column col">
                <div id="googleMap" style="width:100%;height:400px;"></div>
            </div>
            <div class="column col">
                <select class="form-select" multiple aria-label="Multiple select example">
                    <option selected>--- Menu ---</option>
                    <option value="1">One</option>
                    <option value="2">Two</option>
                    <option value="3">Three</option>
                </select>
                <hr>
           <!--     <a class="btn_tmp" href="<?=base_url('Tracking/Tracking_data/History?id=')?><?php echo encrypt_url(12) ?>">Cek History</a>-->
            </div>
        </div>
        <br>
    

    </div>
   
    <script>
 
 function initMap() {
    const trackData = <?php echo json_encode($track); ?>;
    const mapProp = {
        center: new google.maps.LatLng(6.194, 105.803),
        zoom: 5,
    };

    const map = new google.maps.Map(document.getElementById("googleMap"), mapProp);

    trackData.forEach(data => {
        const marker = new google.maps.Marker({
            position: new google.maps.LatLng(data.lat, data.lon),
            map: map,
            title: 'ID Device: ' + data.id_device,
            icon: {
                path: 'M -2 10 L 0 -5 L 2 10 Z',
                fillColor: 'red',
                fillOpacity: 0.8,
                strokeColor: 'blue',
                strokeWeight: 2,
                scale: 1,
            },
        });

        const infoWindow = new google.maps.InfoWindow({
            content: `
                <div>
                    ID Device: ${data.id_device}<br>
                    Site Name: ${data.site_name}<br>
                    Lat: ${data.lat}<br>
                    Lon: ${data.lon}<br>
                    <button onclick="viewHistory('${data.id_device}')">View History</button>
                </div>
            `
        });

        marker.addListener('click', () => {
            infoWindow.open(map, marker);
            marker.setIcon({
                path: 'M -2 10 L 0 -5 L 2 10 Z',
                fillColor: 'yellow',
                fillOpacity: 0.8,
                strokeColor: 'blue',
                strokeWeight: 2,
                scale: 1.2,
            });
        });
    });
}

function viewHistory(idDevice) {
    window.location.href = '<?= base_url("Tracking/Tracking_data/History?id=") ?>' + idDevice;
}


    </script>

    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCMhs89utNpSjWK4mUsJJ9wfTsTgdIb6P8&callback=initMap">
    </script>
    
    
    
    
    
            
            
            

                        </div>
                   
          
				
				
				
				




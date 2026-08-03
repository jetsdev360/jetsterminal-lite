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
            width: 300px;
        }
    </style>
</head>
<body>
    <div id="map"></div>

    <script>
        // Replace these coordinates with your actual route coordinates
        var waypoints = [
            { lat: 37.7749, lng: -122.4194 },  // San Francisco, CA
            { lat: 34.0522, lng: -118.2437 },  // Los Angeles, CA
            { lat: 41.8781, lng: -87.6298 },   // Chicago, IL
            { lat: 40.7128, lng: -74.0060 },   // New York, NY
            { lat: 29.7604, lng: -95.3698 },   // Houston, TX
            { lat: 33.7490, lng: -84.3880 }    // Atlanta, GA
            // Add more waypoints as needed
        ];

        function initMap() {
            var map = new google.maps.Map(document.getElementById('map'), {
                center: waypoints[0],
                zoom: 5
            });

            // Add markers with numbers
            for (var i = 0; i < waypoints.length; i++) {
                var marker = new google.maps.Marker({
                    position: waypoints[i],
                    map: map,
                    label: (i + 1).toString(), // Display numbers on markers
                });
            }

            // Create polyline
            var polyline = new google.maps.Polyline({
                path: waypoints,
                geodesic: true,
                strokeColor: '#FF0000',
                strokeOpacity: 1.0,
                strokeWeight: 2
            });

            polyline.setMap(map);
        }
    </script>

  <script async defer
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCMhs89utNpSjWK4mUsJJ9wfTsTgdIb6P8&callback=initMap">
  </script>


<script src="<?=base_url('assets/');?>vendor/chart.js/Chart.min.js"></script>

</body>
</html>
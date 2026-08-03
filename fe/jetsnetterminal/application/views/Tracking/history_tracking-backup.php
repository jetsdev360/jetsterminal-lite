<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jejak Perjalanan dengan Ikon Perahu</title>
    <style>
        #map {
            height: 600px;
            width: 100%;
        }
    </style>
    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCMhs89utNpSjWK4mUsJJ9wfTsTgdIb6P8&callback=initMap">
    </script>
   <script>
function initMap() {
    const trackData = <?php echo json_encode($track); ?>;
    const pathCoordinates = parseTrackData(trackData);

    const lastCoordinate = pathCoordinates[pathCoordinates.length - 1];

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

    let infoWindow = new google.maps.InfoWindow();

    for (let i = 0; i < pathCoordinates.length - 1; i++) {
        const angle = calculateAngle(pathCoordinates[i], pathCoordinates[i + 1]);
        const marker = new google.maps.Marker({
            position: pathCoordinates[i],
            map: map,
            icon: {
                path: 'M -2 10 L 0 -5 L 2 10 Z',
                fillColor: 'red',
                fillOpacity: 2,
                strokeColor: 'blue',
                strokeWeight: 2,
                scale: 1,
                rotation: angle,
            },
        });

        addMarkerEventListener(marker, infoWindow, pathCoordinates[i]);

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
            rotation: calculateAngle(pathCoordinates[i], pathCoordinates[i + 1]),
        },
    });

    addMarkerEventListener(lastMarker, infoWindow, pathCoordinates[i + 1]);
}

    }
}

function calculateAngle(point1, point2) {
    return (Math.atan2(point2.lat - point1.lat, point2.lng - point1.lng) * 180) / Math.PI + 90;
}

function addMarkerEventListener(marker, infoWindow, coordinates) {
    google.maps.event.addListener(marker, 'mouseover', function () {
        infoWindow.setContent('Latitude: ' + coordinates.lat + '<br>Longitude: ' + coordinates.lng);
        infoWindow.open(marker.getMap(), marker);
    });

    google.maps.event.addListener(marker, 'mouseout', function () {
        infoWindow.close();
    });
}

function parseTrackData(trackData) {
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
<div id="layoutDrawer_content">
<div class="container-fluid">
    <br>
    <div id="map"></div>
</div>
</body>
</html>

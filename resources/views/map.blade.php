<!DOCTYPE html>
<html>
<head>
    <title>Tree Monitoring Map</title>
    <style>
        #map {
            height: 600px;
            width: 100%;
        }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }
        h1 {
            text-align: center;
            padding: 20px;
            background: #2d3748;
            color: white;
            margin: 0;
        }
    </style>
</head>
<body>
    <h1>🌳 Tree Monitoring Map</h1>
    <div id="map"></div>

    <script>
        function initMap() {
            // Pwede mong palitan ang location na 'to
            const defaultLocation = { lat: 14.5995, lng: 120.9842 }; // Manila

            const map = new google.maps.Map(document.getElementById("map"), {
                zoom: 12,
                center: defaultLocation,
            });

            // Sample marker
            new google.maps.Marker({
                position: defaultLocation,
                map: map,
                title: "Sample Tree Location",
            });
        }
    </script>

    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&callback=initMap" async defer>
    </script>
</body>
</html>

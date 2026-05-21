<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search and Select Location</title>

    <!-- Include Google Maps API -->
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GMAPS_API_KEY') }}&libraries=places"></script>

    <!-- Include Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body class="bg-light">

    <div class="container mt-5">
        <h1 class="text-center mb-4">Update Winch</h1>

        <!-- Success message -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form to submit the location -->
        <form method="POST" action="{{ route('winch.update', ['id' => $winch['id']]) }}" class="shadow-sm p-4 bg-white rounded" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nameFromUser" class="form-label">Enter Name</label>
                    <input type="text" name="nameFromUser" id="nameFromUserEn" class="form-control"
                        placeholder="Enter Name" required value="{{$winch['name']}}">
                </div>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Enter Phone</label>
                <input type="text" name="phone" id="phone" class="form-control" placeholder="Enter Phone" required value="{{ $winch['phone'] }}">
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Upload Image</label>
                <input type="file" name="image" id="image" class="form-control">
            </div>
            <div class="mb-3">
                <label for="place" class="form-label">Enter a location</label>
                <input type="text" id="place" name="name" class="form-control"
                    placeholder="Enter a location or select from the map">
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="latitude" class="form-label">Latitude</label>
                    <input type="text" id="latitude" name="latitude" value="{{ $winch['lat'] }}"
                        class="form-control" placeholder="Latitude or click on the map" required readonly>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="longitude" class="form-label">Longitude</label>
                    <input type="text" id="longitude" name="longitude"
                        class="form-control" placeholder="Longitude or click on the map" required readonly value="{{ $winch['lon'] }}">
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100">Submit Location</button>
        </form>

        <!-- Display the map -->
        <div id="map" style="width: 100%; height: 400px; margin-top: 20px;"></div>
    </div>

    <script>
        let map, marker, autocomplete, geocoder;

        // Initialize the map with a default location
        function initMap() {
            const initialLatLng = {
                lat: 30.080470100982165,
                lng: 31.1730591288012
            }; // Default location
            map = new google.maps.Map(document.getElementById('map'), {
                center: initialLatLng,
                zoom: 12,
            });

            // Create a draggable marker at the initial location
            marker = new google.maps.Marker({
                position: initialLatLng,
                map: map,
                draggable: true,
            });

            // Initialize the geocoder
            geocoder = new google.maps.Geocoder();

            // Update inputs and reverse geocode when marker is dragged
            marker.addListener('dragend', function () {
                const latLng = marker.getPosition();
                updateLocationFields(latLng.lat(), latLng.lng());
                reverseGeocode(latLng.lat(), latLng.lng());
            });

            // Update inputs and reverse geocode when map is clicked
            google.maps.event.addListener(map, 'click', function (event) {
                const latLng = event.latLng;
                marker.setPosition(latLng);
                updateLocationFields(latLng.lat(), latLng.lng());
                reverseGeocode(latLng.lat(), latLng.lng());
            });

            // Add autocomplete to the search input
            const input = document.getElementById('place');
            autocomplete = new google.maps.places.Autocomplete(input);
            autocomplete.addListener('place_changed', function () {
                const place = autocomplete.getPlace();
                if (place.geometry) {
                    const location = place.geometry.location;
                    map.setCenter(location);
                    marker.setPosition(location);
                    updateLocationFields(location.lat(), location.lng());
                }
            });
        }

        // Update latitude and longitude input fields
        function updateLocationFields(lat, lng) {
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;
        }

        // Reverse geocode to get the address for given lat/lng
        function reverseGeocode(lat, lng) {
            const latLng = {
                lat,
                lng
            };
            geocoder.geocode({
                location: latLng
            }, function (results, status) {
                if (status === 'OK') {
                    if (results[0]) {
                        document.getElementById('place').value = results[0].formatted_address;
                    } else {
                        console.error('No results found');
                    }
                } else {
                    console.error('Geocoder failed due to: ' + status);
                }
            });
        }

        // Initialize the map
        initMap();
    </script>

    <!-- Include Bootstrap JS (optional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

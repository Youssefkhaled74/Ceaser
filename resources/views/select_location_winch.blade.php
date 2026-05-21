<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Winch Location</title>

    <!-- Include Google Maps API -->
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GMAPS_API_KEY') }}&libraries=places"></script>

    <!-- Include Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background-color: #f8f9fa;
        }

        .form-container {
            background-color: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .map-container {
            width: 100%;
            height: 400px;
            margin-top: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .form-header {
            font-size: 1.75rem;
            font-weight: bold;
            margin-bottom: 30px;
            color: #007bff;
        }

        .footer {
            margin-top: 30px;
            font-size: 0.875rem;
            color: #6c757d;
        }

        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }
    </style>
</head>

<body class="bg-light">

    <div class="container mt-5">
        <h1 class="text-center form-header">Create Winch Location</h1>

        <!-- Success message -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form to submit the location -->
        <div class="form-container">
            <form method="POST" action="{{ route('submit.location') }}" enctype="multipart/form-data">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="nameFromUser" class="form-label">Enter Name</label>
                        <input type="text" name="nameFromUser" id="nameFromUser" class="form-control" placeholder="Enter Name of Winch" required>
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label">Enter Phone</label>
                        <input type="text" name="phone" id="phone" class="form-control" placeholder="Enter Phone" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">Upload Image</label>
                    <input type="file" name="image" id="image" class="form-control" >
                </div>
                <div class="mb-3">
                    <label for="place" class="form-label">Enter a Location</label>
                    <input type="text" id="place" name="name" class="form-control" placeholder="Enter a location or select from the map" required>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="latitude" class="form-label">Latitude</label>
                        <input type="text" id="latitude" name="latitude" class="form-control" placeholder="Latitude" required readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="longitude" class="form-label">Longitude</label>
                        <input type="text" id="longitude" name="longitude" class="form-control" placeholder="Longitude" required readonly>
                    </div>
                </div>
                <div class="d-flex justify-content-end m-4">
                    <button type="submit" class="btn btn-primary btn-sm ">Submit Location</button>
                </div>
            </form>
        </div>

        <!-- Display the map -->
        <div id="map" class="map-container mt-4"></div>

        <!-- Footer-like section -->
        <div class="text-center footer">
            <p>Made by <strong>Evyx</strong></p>
        </div>
    </div>

   <script>
    let map, marker, autocomplete, geocoder;

    // Initialize the map with a default location
    function initMap() {
        const initialLatLng = {
            lat: 30.06211730569414,
            lng: 31.335290776881738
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

        // Add autocomplete to the search input with country restriction to Egypt
        const input = document.getElementById('place');
        autocomplete = new google.maps.places.Autocomplete(input, {
            componentRestrictions: { country: 'eg' }
        });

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
        const latLng = { lat, lng };
        geocoder.geocode({ location: latLng }, function (results, status) {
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

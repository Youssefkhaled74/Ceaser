<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Maintenance Center</title>

    <!-- Include Google Maps API -->
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GMAPS_API_KEY') }}&libraries=places"></script>

    <!-- Include Nova CSS -->
    <link href="{{ asset('vendor/nova/app.css') }}" rel="stylesheet" />
    <!-- Include Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #4f46e5;
            --secondary-color: #818cf8;
            --success-color: #10b981;
            --background-color: #f3f4f6;
            --card-background: #ffffff;
            --text-primary: #1f2937;
            --text-secondary: #6b7280;
        }

        body {
            background-color: var(--background-color);
            font-family: 'Inter', sans-serif;
            color: var(--text-primary);
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .form-container {
            background-color: var(--card-background);
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            margin-bottom: 2rem;
        }

        .form-header {
            font-size: 1.875rem;
            font-weight: 700;
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 2rem;
            position: relative;
            padding-bottom: 1rem;
        }

        .form-header:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: var(--primary-color);
            border-radius: 2px;
        }

        .form-label {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            display: block;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            outline: none;
        }

        .map-container {
            width: 100%;
            height: 450px;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            margin-top: 2rem;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            border: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
            transform: translateY(-1px);
        }

        .alert-success {
            background-color: #ecfdf5;
            border-left: 4px solid var(--success-color);
            color: #065f46;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .alert-danger {
            background-color: #fef2f2;
            border-left: 4px solid #ef4444;
            color: #991b1b;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .alert-danger ul {
            margin: 0;
            padding-left: 1.5rem;
        }

        .input-group {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .input-group i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
        }

        .input-with-icon {
            padding-left: 2.5rem;
        }

        .footer {
            text-align: center;
            color: var(--text-secondary);
            padding: 2rem 0;
            font-size: 0.875rem;
        }

        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }

            .form-container {
                padding: 1.5rem;
            }

            .map-container {
                height: 350px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h1 class="form-header">Create Maintenance Center</h1>

        @if (session('success'))
            <div class="alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-container">
            <form method="POST" action="{{ route('submit.location.mc') }}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="input-group">
                            <i class="fas fa-building"></i>
                            <input type="text" name="name" id="name" class="form-control input-with-icon" 
                                placeholder="Enter Name of Maintenance Center" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input-group">
                            <i class="fas fa-phone"></i>
                            <input type="text" name="mobile" id="mobile" class="form-control input-with-icon" 
                                placeholder="Enter Phone" required>
                        </div>
                    </div>
                </div>

                <div class="input-group">
                    <i class="fas fa-map-marker-alt"></i>
                    <input type="text" id="place" name="place" class="form-control input-with-icon" 
                        placeholder="Enter a location or select from the map" required>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="input-group">
                            <i class="fas fa-latitude"></i>
                            <input type="text" id="latitude" name="latitude" class="form-control input-with-icon" 
                                placeholder="Latitude" required readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input-group">
                            <i class="fas fa-longitude"></i>
                            <input type="text" id="longitude" name="longitude" class="form-control input-with-icon" 
                                placeholder="Longitude" required readonly>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Submit Location
                    </button>
                </div>
            </form>
        </div>

        <div id="map" class="map-container"></div>

        <div class="footer">
            <p>© 2024 Ceaser. All rights reserved.</p>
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
</body>

</html>
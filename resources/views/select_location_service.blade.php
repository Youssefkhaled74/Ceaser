<!DOCTYPE html>
<html lang="en" dir="auto">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Service</title>

    <!-- Include Google Maps API -->
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GMAPS_API_KEY') }}&libraries=places"></script>

    <!-- Include Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
    
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .form-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .form-label {
            font-weight: 600;
            color: #344767;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #e9ecef;
            padding: 0.75rem;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 0 0.2rem rgba(76, 175, 80, 0.25);
        }

        .btn-primary {
            background-color: #4CAF50;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #388E3C;
            transform: translateY(-1px);
        }

        #map {
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            margin-top: 2rem;
        }

        .page-title {
            color: #344767;
            font-weight: 700;
            margin-bottom: 2rem;
        }

        .select2-container {
            width: 100% !important;
        }
    </style>

    <!-- Include Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
</head>

<body>
    <div class="container mt-5">
        <h1 class="text-center page-title">Create Service</h1>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form method="POST" action="{{ route('submit.location.s') }}" class="form-container" enctype="multipart/form-data">
            @csrf
            
            <!-- Service Type Selection -->
            <div class="mb-4">
                <label for="service_type_id" class="form-label">Service Type</label>
                <select name="service_type_id" id="service_type_id" class="form-select" required>
                    <option value="">Select Service Type</option>
                    @foreach(\App\Models\ServiceType::all() as $type)
                        <option value="{{ $type->id }}">{{ $type->getTranslation('name', 'ar') }} - {{ $type->getTranslation('name', 'en') }}</option>
                    @endforeach
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="nameFromUserAr" class="form-label">Name (Arabic)</label>
                    <input type="text" name="nameFromUserAr" id="nameFromUserAr" class="form-control"
                        placeholder="أدخل الاسم بالعربية" required dir="rtl">
                </div>
                <div class="col-md-6 mb-4">
                    <label for="nameFromUserEn" class="form-label">Name (English)</label>
                    <input type="text" name="nameFromUserEn" id="nameFromUserEn" class="form-control"
                        placeholder="Enter Name in English" required>
                </div>
            </div>

            <div class="mb-4">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control" rows="4"
                    placeholder="Enter a detailed description of the service" required></textarea>
            </div>

            <div class="mb-4">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="tel" name="phone" id="phone" class="form-control" 
                    placeholder="Enter phone number" required>
            </div>

            <div class="mb-4">
                <label for="image" class="form-label">Service Image</label>
                <input type="file" name="image" id="image" class="form-control" 
                    accept="image/*">
            </div>

            <div class="mb-4">
                <label for="place" class="form-label">Location</label>
                <input type="text" id="place" name="address" class="form-control"
                    placeholder="Search for a location or select from the map" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="latitude" class="form-label">Latitude</label>
                    <input type="text" id="latitude" name="latitude" class="form-control" 
                        placeholder="Will be set automatically" required readonly>
                </div>
                <div class="col-md-6 mb-4">
                    <label for="longitude" class="form-label">Longitude</label>
                    <input type="text" id="longitude" name="longitude" class="form-control" 
                        placeholder="Will be set automatically" required readonly>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Create Service</button>
        </form>

        <div id="map" style="width: 100%; height: 400px;"></div>

        <div class="text-center mt-4 mb-5">
            <p class="text-muted">© 2024 Evyx. All rights reserved.</p>
        </div>
    </div>

    <!-- Include jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Include Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- Include Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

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

        // Initialize Select2
        $(document).ready(function() {
            $('#service_type_id').select2({
                theme: 'classic',
                placeholder: 'Select Service Type',
                allowClear: true
            });
        });
    </script>
</body>
</html>

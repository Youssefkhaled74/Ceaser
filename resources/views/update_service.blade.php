<!DOCTYPE html>
<html lang="en" dir="auto">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Service | Dashboard</title>

    <!-- Include Google Maps API -->
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GMAPS_API_KEY') }}&libraries=places"></script>

    <!-- Include Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
    
    <!-- Include Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <style>
        :root {
            --primary-color: #2196f3;
            --secondary-color: #1976d2;
            --success-color: #4caf50;
            --background-color: #f8f9fa;
            --card-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
        }

        body {
            background-color: var(--background-color);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        .page-header {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: var(--card-shadow);
            margin-bottom: 2rem;
        }

        .page-title {
            color: var(--secondary-color);
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
        }

        .form-card {
            background: white;
            border-radius: 10px;
            box-shadow: var(--card-shadow);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .form-section {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }

        .section-title {
            font-size: 1.1rem;
            color: var(--secondary-color);
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .form-label {
            font-weight: 500;
            color: #555;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border-radius: 8px;
            padding: 0.75rem;
            border: 1px solid #e0e0e0;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(33, 150, 243, 0.15);
        }

        .btn-update {
            background: var(--primary-color);
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 8px;
            border: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-update:hover {
            background: var(--secondary-color);
            transform: translateY(-1px);
        }

        #map {
            border-radius: 10px;
            box-shadow: var(--card-shadow);
            margin-top: 1rem;
        }

        .alert {
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }

        .input-group-text {
            background-color: #f8f9fa;
            border: 1px solid #e0e0e0;
            border-radius: 8px 0 0 8px;
        }

        .rtl-input {
            direction: rtl;
        }
    </style>
</head>

<body>
    <div class="container mt-4 mb-5">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-edit me-2"></i>Update Service
            </h1>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('service.update', ['id' => $service['id']]) }}" 
              class="form-card" enctype="multipart/form-data">
            @csrf
            
            <!-- Basic Information Section -->
            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-info-circle me-2"></i>Basic Information
                </h3>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nameFromUserAr" class="form-label">Name (Arabic)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-font"></i></span>
                            <input type="text" name="nameFromUserAr" id="nameFromUserAr" 
                                   class="form-control rtl-input"
                                   value="{{$service['name']['ar']}}" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="nameFromUserEn" class="form-label">Name (English)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-font"></i></span>
                            <input type="text" name="nameFromUserEn" id="nameFromUserEn" 
                                   class="form-control"
                                   value="{{$service['name']['en']}}" required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-align-left"></i></span>
                        <textarea name="description" id="description" class="form-control" 
                                rows="3" required>{{ $service['description']['en'] }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-phone me-2"></i>Contact Information
                </h3>
                
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone Number</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                        <input type="text" name="phone" id="phone" class="form-control" 
                               value="{{ $service['phone'] }}" required>
                    </div>
                </div>
            </div>

            <!-- Media Section -->
            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-image me-2"></i>Media
                </h3>
                
                <div class="mb-3">
                    <label for="image" class="form-label">Update Image</label>
                    <input type="file" name="image" id="image" class="form-control">
                </div>
            </div>

            <!-- Location Section -->
            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-map-marker-alt me-2"></i>Location Details
                </h3>
                
                <div class="mb-3">
                    <label for="place" class="form-label">Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" id="place" name="name" class="form-control"
                               value="{{ $service['address'] }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="latitude" class="form-label">Latitude</label>
                        <input type="text" id="latitude" name="latitude" 
                               class="form-control" value="{{ $service['lat'] }}" readonly>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="longitude" class="form-label">Longitude</label>
                        <input type="text" id="longitude" name="longitude" 
                               class="form-control" value="{{ $service['lon'] }}" readonly>
                    </div>
                </div>

                <div id="map" style="width: 100%; height: 400px;"></div>
            </div>

            <button type="submit" class="btn btn-update w-100">
                <i class="fas fa-save me-2"></i>Update Service
            </button>
        </form>
    </div>

    <!-- Keep your existing map script -->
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

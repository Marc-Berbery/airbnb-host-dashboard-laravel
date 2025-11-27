@extends('layouts.app')

@section('content')
<style>
    #create-property-step2 {
        font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
        color: #333;
        margin: 0;
        padding: 0;
    }

    #create-property-step2 .container {
        max-width: 600px;
        margin: 40px auto;
        background: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        font-size: 14px;
        line-height: 1.4;
        position: relative;
    }

    #create-property-step2 h2 {
        margin-top: 0;
        margin-bottom: 15px;
        font-size: 1.2rem;
        color: #333;
        font-weight: normal;
        text-align: center;
    }

    #create-property-step2 .map-wrapper {
        position: relative;
        width: 100%;
        height: 300px;
        margin-bottom: 15px;
        border-radius: 6px;
        overflow: hidden;
        box-shadow: 0 1px 6px rgba(0,0,0,0.1);
    }

    #create-property-step2 #map {
        width: 100%;
        height: 100%;
        border-radius: 6px;
    }

    #create-property-step2 .search-wrapper {
        position: absolute;
        top: 5px;
        left: 50%;
        transform: translateX(-50%);
        width: 90%;
        z-index: 5;
    }

    #create-property-step2 .search-container {
        position: relative;
        display: flex;
        align-items: center;
        background: #fff;
        border-radius: 6px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.15);
        padding: 4px 8px; /* Adjusted for smaller height */
    }

    #create-property-step2 .search-input {
        width: 100%;
        padding: 6px 35px 6px 8px; /* Smaller padding */
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 0.8rem; /* Reduced font size */
        outline: none;
        border:none;
        transition: border-color 0.2s ease;
    }

    #create-property-step2 .search-input:focus {
        border-color: #FF5A5F;
    }

    #create-property-step2 .search-icon {
        position: absolute;
        right: 10px;
        font-size: 0.9rem; /* Adjusted font size for the smaller input */
        color: #666;
    }

    #create-property-step2 .form-label {
        display: block;
        margin-bottom: 5px;
        font-weight: 600;
        color: #333;
        font-size: 0.95rem;
    }

    #create-property-step2 .form-control {
        width: 100%;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 0.9rem;
        outline: none;
        transition: border-color 0.2s ease;
        margin-bottom: 15px;
    }

    #create-property-step2 .form-control:focus {
        border-color: #FF5A5F;
    }

    #create-property-step2 .btn {
        display: block;
        width: 100%;
        padding: 10px;
        background-color: #FF5A5F;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: background-color 0.3s ease;
        margin-top: 5px;
        text-align: center;
    }

    #create-property-step2 .btn:hover {
        background-color: #e04e53;
    }

    #create-property-step2 .alert {
        margin-bottom: 15px;
        padding: 10px;
        border-radius: 6px;
        font-weight: 500;
        font-size: 0.85rem;
        line-height: 1.4;
        background-color: #ffe5e5;
        color: #c62828;
        border: 1px solid #ffcdd2;
    }
</style>

<div id="create-property-step2">
    <div class="container">
        <h2>Step 2: Select Property Location</h2>
        @if ($errors->any())
            <div class="alert">
                <ul style="list-style:none;padding:0;margin:0;">
                    @foreach ($errors->all() as $error)
                        <li style="color:#c62828;">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('properties.store.location') }}" method="POST">
            @csrf
            <input type="hidden" name="latitude" id="latitude">
            <input type="hidden" name="longitude" id="longitude">

            <div class="map-wrapper">
                <div class="search-wrapper">
                    <div class="search-container">
                        <input id="location-search" class="search-input" type="text" placeholder="Search for a location...">
                        <span class="search-icon">🔍</span>
                    </div>
                </div>
                <div id="map"></div>
            </div>

            <label for="location" class="form-label">Select Location Type</label>
            <select name="location" id="location" class="form-control" required>
                <option value="urban">Urban</option>
                <option value="suburban">Suburban</option>
                <option value="rural">Rural</option>
            </select>

            <button type="submit" class="btn">Next</button>
        </form>
    </div>
</div>

<script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.api_key') }}&libraries=places&callback=initMap" async defer></script>
<script>
    let map, marker, autocomplete;
    const defaultPosition = { lat: 33.8938, lng: 35.5018 };

    function initMap() {
        // Initialize the map
        map = new google.maps.Map(document.getElementById("map"), {
            center: defaultPosition,
            zoom: 8,
            disableDefaultUI: true,
            gestureHandling: "greedy", // Allow free scrolling and zooming
        });

        // Create a draggable marker at the default position
        marker = new google.maps.Marker({
            position: defaultPosition,
            map,
            draggable: true,
        });

        // Update hidden latitude/longitude fields when marker is dragged
        marker.addListener("dragend", function (event) {
            document.getElementById("latitude").value = event.latLng.lat();
            document.getElementById("longitude").value = event.latLng.lng();
        });

        // Add a double-click event listener to move the marker
        map.addListener("dblclick", function (event) {
            const clickedLocation = event.latLng;

            // Update the marker's position
            marker.setPosition(clickedLocation);

            // Update hidden latitude/longitude fields
            document.getElementById("latitude").value = clickedLocation.lat();
            document.getElementById("longitude").value = clickedLocation.lng();
        });

        // Setup the autocomplete search box
        const input = document.getElementById("location-search");
        autocomplete = new google.maps.places.Autocomplete(input);

        // When a place is selected in the search bar, update the marker and map center
        autocomplete.addListener("place_changed", function () {
            const place = autocomplete.getPlace();
            if (place.geometry) {
                const newPosition = place.geometry.location;
                map.setCenter(newPosition);
                marker.setPosition(newPosition);
                document.getElementById("latitude").value = newPosition.lat();
                document.getElementById("longitude").value = newPosition.lng();
            }
        });

        // Initialize hidden fields with the default position
        document.getElementById("latitude").value = defaultPosition.lat;
        document.getElementById("longitude").value = defaultPosition.lng;
    }
</script>
@endsection

@extends('layouts.app')

@section('content')
<style>
    /* Scoped Styling */
    #edit-property-location {
        font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
        color: #333;
        margin: 0;
        padding: 0;
    }

    #edit-property-location .container {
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

    #edit-property-location h2 {
        text-align: center;
        font-size: 1.2rem;
        margin-bottom: 15px;
    }

    #edit-property-location .map-wrapper {
        position: relative;
        width: 100%;
        height: 300px;
        margin-bottom: 15px;
        border-radius: 6px;
        overflow: hidden;
        box-shadow: 0 1px 6px rgba(0,0,0,0.1);
    }

    #edit-property-location #map {
        width: 100%;
        height: 100%;
        border-radius: 6px;
    }

    #edit-property-location .search-wrapper {
        position: absolute;
        top: 5px;
        left: 50%;
        transform: translateX(-50%);
        width: 90%;
        z-index: 5;
    }

    #edit-property-location .search-container {
        display: flex;
        align-items: center;
        background: #fff;
        border-radius: 6px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.15);
        padding: 4px 8px;
    }

    #edit-property-location .search-input {
        width: 100%;
        padding: 6px 35px 6px 8px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 0.8rem;
        outline: none;
        border: none;
        transition: border-color 0.2s;
    }

    #edit-property-location .search-input:focus {
        border-color: #FF5A5F;
    }

    #edit-property-location .search-icon {
        position: absolute;
        right: 10px;
        font-size: 0.9rem;
        color: #666;
    }

    #edit-property-location .form-label {
        font-weight: 600;
        margin-bottom: 5px;
        font-size: 0.95rem;
    }

    #edit-property-location .form-control {
        width: 100%;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 6px;
        margin-bottom: 15px;
    }

    #edit-property-location .form-control:focus {
        border-color: #FF5A5F;
    }

    #edit-property-location .btn {
        display: block;
        width: 100%;
        padding: 10px;
        background-color: #FF5A5F;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 0.9rem;
        font-weight: 600;
        text-align: center;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    #edit-property-location .btn:hover {
        background-color: #e04e53;
    }
</style>

<div id="edit-property-location">
    <div class="container">
        <h2>Edit Property Location</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('properties.update.location', $property->id) }}" method="POST">
            @csrf
            <input type="hidden" name="latitude" id="latitude" value="{{ $property->latitude }}">
            <input type="hidden" name="longitude" id="longitude" value="{{ $property->longitude }}">

            <div class="map-wrapper">
                <div class="search-wrapper">
                    <div class="search-container">
                        <input id="location-search" class="search-input" type="text" placeholder="Search for a location...">
                        <span class="search-icon">🔍</span>
                    </div>
                </div>
                <div id="map"></div>
            </div>

            <!-- Dropdown Location Type -->
            <label for="location" class="form-label">Select Location Type</label>
            <select name="location" id="location" class="form-control" required>
                <option value="urban" {{ $property->location == 'urban' ? 'selected' : '' }}>Urban</option>
                <option value="suburban" {{ $property->location == 'suburban' ? 'selected' : '' }}>Suburban</option>
                <option value="rural" {{ $property->location == 'rural' ? 'selected' : '' }}>Rural</option>
            </select>

            <button type="submit" class="btn">Save Location</button>
        </form>
    </div>
</div>

<!-- Google Maps API -->
<script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.api_key') }}&libraries=places&callback=initMap" async defer></script>
<script>
    let map, marker, autocomplete;
    const initialPosition = {
        lat: parseFloat(document.getElementById('latitude').value) || 33.8938,
        lng: parseFloat(document.getElementById('longitude').value) || 35.5018
    };

    function initMap() {
        map = new google.maps.Map(document.getElementById("map"), {
            center: initialPosition,
            zoom: 8,
            disableDefaultUI: true,
            gestureHandling: "greedy"
        });

        marker = new google.maps.Marker({
            position: initialPosition,
            map,
            draggable: true
        });

        marker.addListener("dragend", function(event) {
            document.getElementById("latitude").value = event.latLng.lat();
            document.getElementById("longitude").value = event.latLng.lng();
        });

        // Autocomplete Search Bar
        const input = document.getElementById("location-search");
        autocomplete = new google.maps.places.Autocomplete(input);
        autocomplete.addListener("place_changed", function() {
            const place = autocomplete.getPlace();
            if (place.geometry) {
                const newPosition = place.geometry.location;
                map.setCenter(newPosition);
                marker.setPosition(newPosition);
                document.getElementById("latitude").value = newPosition.lat();
                document.getElementById("longitude").value = newPosition.lng();
            }
        });

        // Double-click to update marker
        map.addListener("dblclick", function(event) {
            const clickedPosition = event.latLng;
            marker.setPosition(clickedPosition);
            document.getElementById("latitude").value = clickedPosition.lat();
            document.getElementById("longitude").value = clickedPosition.lng();
        });
    }
</script>
@endsection

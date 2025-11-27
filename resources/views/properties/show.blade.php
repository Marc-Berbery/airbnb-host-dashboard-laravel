@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $property->name }}</title>

    <!-- Google Maps API -->
    <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.api_key') }}"></script>


    <!-- CSRF Token for AJAX -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2ecc71;
            --text-color: #2c3e50;
            --background-color: #f4f6f7;
            --card-background: #ffffff;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--background-color);
            color: var(--text-color);
            line-height: 1.6;
        }

        #container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 1rem;
        }

        #back-button {
            display: inline-block;
            padding: 10px 15px;
            background-color: var(--primary-color);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 1rem;
            transition: background-color 0.3s ease;
        }

        #back-button:hover {
            background-color: #2980b9;
        }

        #header-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-bottom: 1rem;
        }

        #header-buttons .action-button {
            padding: 10px 15px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        #header-buttons .action-button:hover {
            background-color: #2980b9;
        }

        #images-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        #images-grid img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 10px;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        #images-grid img:hover {
            transform: scale(1.05);
            box-shadow: var(--shadow);
        }

        #property-overview {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        #property-details, 
        #calendar-reviews-section {
            background-color: var(--card-background);
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
        }

        #stat-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-item {
            background-color: var(--card-background);
            border-radius: 10px;
            padding: 1rem;
            text-align: center;
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
        }

        .stat-item i {
            font-size: 2rem;
            color: var(--primary-color);
        }

        #calendar-reviews-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        #comments-section {
            max-height: 500px;
            overflow-y: auto;
            width: 85%;
            height: auto;
            margin-left: auto;
        }

        .comment {
            background-color: var(--background-color);
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            #property-overview,
            #calendar-reviews-section,
            #stat-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div id="container">
        <a href="{{ route('properties.index') }}" id="back-button">Back</a>

        <!-- Edit and Delete Buttons -->
        <div id="header-buttons">
            <a href="{{ route('properties.edit.info', $property->id) }}" class="action-button">Edit</a>
            <form action="{{ route('properties.destroy', $property->id) }}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="action-button" style="background-color: #e74c3c;">Delete</button>
            </form>
        </div>

        <!-- Images Grid -->
        <div id="images-grid">
            @forelse ($property->images as $image)
                <img src="{{ asset('storage/' . $image->path) }}" alt="Property Image" onclick="showImageModal('{{ asset('storage/' . $image->path) }}')">
            @empty
                <p>No images available for this property.</p>
            @endforelse
        </div>

        <!-- Property Overview -->
        <div id="property-overview">
            <div id="property-details">
                <h1>{{ $property->name }}</h1>
                <p>{{ $property->description }}</p>
                <hr style="margin: 1rem 0;">
                <p><strong>Type:</strong> {{ $property->type }}</p>
                <p><strong>Space:</strong> {{ $property->space }} m²</p>
                <p><strong>Price:</strong> ${{ number_format($property->price, 2) }}</p>
                <p><strong>Maximum Guests:</strong> {{ $property->max_guests }}</p>
                <p><strong>Pet Friendly:</strong> {{ $property->pet_friendly ? 'Yes' : 'No' }}</p>
            </div>

            <!-- Google Map -->
            <div id="map-container" style="height: 400px; border-radius: 10px;"></div>
        </div>

        <!-- Stats Grid -->
        <div id="stat-grid">
            @php

                $averageReview = $property->reviews->avg('rating');
            @endphp
            <div class="stat-item">
                <i class="ri-money-dollar-circle-line" style="color: #ff5a5f;"></i>
                <h3>Total Earnings</h3>
                <p>${{ number_format($totalEarnings, 2) }}</p>
            </div>
            <div class="stat-item">
                <i class="ri-star-line" style="color: #ff5a5f;"></i>
                <h3>Average Review</h3>
                <p>{{ number_format($averageReview, 1) }} / 5</p>
            </div>
            <div class="stat-item">
                <i class="ri-calendar-check-line" style="color: #ff5a5f;"></i>
                <h3>Total Bookings</h3>
                <p>{{ $property->bookings->count() }}</p>
            </div>
        </div>

        <!-- Calendar and Reviews Section -->
        <div id="calendar-reviews-section">
            <div>
                <h2>Manage Availability</h2>
                <div id="calendar" style="width: 110%; height: auto;" data-property-id="{{ $property->id }}"></div>
            </div>
            
            <div>
                <h2 style= "margin-left: 80px;">Guest Comments</h2>
                <div id="comments-section">
                    @forelse ($property->reviews as $review)
                        <div class="comment">
                            <h3>{{ $review->client->name }}</h3>
                            <p><strong>Rating:</strong> {{ $review->rating }} / 5</p>
                            <p>{{ $review->comment }}</p>
                        </div>
                    @empty
                        <p>No comments available for this property.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Existing Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        function initMap() {
            const location = { lat: {{ $property->latitude }}, lng: {{ $property->longitude }} };
            const map = new google.maps.Map(document.getElementById('map-container'), {
                center: location,
                zoom: 12,
                disableDefaultUI: true,
            });
            new google.maps.Marker({ position: location, map: map });
        }
        window.onload = initMap;
    </script>
</body>
</html>
@endsection

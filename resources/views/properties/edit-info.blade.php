@extends('layouts.app')

@section('content')
<style>
    /* Scoped styling */
    #edit-property-step1 {
        font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
        color: #333;
    }

    #edit-property-step1 .container {
        max-width: 600px;
        margin: 40px auto;
        background: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        font-size: 14px;
        line-height: 1.4;
    }

    #edit-property-step1 h2 {
        text-align: center;
        font-size: 1.2rem;
        margin-bottom: 15px;
    }

    #edit-property-step1 .form-label {
        display: block;
        font-weight: 600;
        margin-bottom: 5px;
    }

    #edit-property-step1 .form-control {
        width: 100%;
        padding: 8px;
        margin-bottom: 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 0.9rem;
    }

    #edit-property-step1 .form-control:focus {
        border-color: #FF5A5F;
    }

    #edit-property-step1 .price-input-container {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
    }

    #edit-property-step1 .btn-suggest-inline {
        background-color: #FF5A5F;
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 8px 12px;
        margin-left: 5px;
        margin-bottom: 15px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
    }

    #edit-property-step1 .btn-suggest-inline:hover {
        background-color: #e04e53;
    }

    #edit-property-step1 .btn {
        display: block;
        width: 100%;
        padding: 10px;
        background-color: #FF5A5F;
        color: white;
        border: none;
        border-radius: 6px;
        font-weight: bold;
        cursor: pointer;
        margin-top: 5px;
    }

    #edit-property-step1 .btn:hover {
        background-color: #e04e53;
    }

    .checkbox-group {
        background: #fafafa;
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 15px;
        border: 1px solid #ddd;
    }

    .checkbox-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: normal;
        color: #333;
        cursor: pointer;
        font-size: 0.9rem;
    }

    .checkbox-group input[type="checkbox"] {
        margin-right: 5px;
    }

    .toggle-switch {
        display: inline-block;
        width: 50px;
        height: 24px;
        position: relative;
    }

    .toggle-switch input {
        display: none;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ddd;
        border-radius: 24px;
        transition: 0.4s;
    }

    .slider:before {
        content: "";
        position: absolute;
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        border-radius: 50%;
        transition: 0.4s;
    }

    input:checked + .slider {
        background-color: #FF5A5F;
    }

    input:checked + .slider:before {
        transform: translateX(26px);
    }
</style>

<div id="edit-property-step1">
    <div class="container">
        <h2>Edit Property Information</h2>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul style="list-style: none; padding: 0;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('properties.update.info', $property->id) }}" method="POST">
            @csrf

            <!-- Property Name -->
            <label class="form-label" for="name">Property Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ $property->name }}" required>

            <!-- Property Type -->
            <label class="form-label" for="type">Property Type</label>
            <input type="text" name="type" id="type" class="form-control" value="{{ $property->type }}" required>

            <!-- Description -->
            <label class="form-label" for="description">Description</label>
            <textarea name="description" id="description" class="form-control" rows="3" required>{{ $property->description }}</textarea>

            <!-- Price -->
            <label for="price" class="form-label">Price</label>
            <div class="price-input-container">
                <input type="number" step="0.01" name="price" id="price" class="form-control" value="{{ $property->price }}" required>
                <button type="button" id="suggest-price" class="btn-suggest-inline">Suggest</button>
            </div>

            <!-- Cleaning Fee -->
            <label class="form-label" for="cleaning_fee">Cleaning Fee</label>
            <input type="number" step="0.01" name="cleaning_fee" id="cleaning_fee" class="form-control" value="{{ $property->cleaning_fee }}">

            <!-- Security Deposit -->
            <label class="form-label" for="security_deposit">Security Deposit</label>
            <input type="number" step="0.01" name="security_deposit" id="security_deposit" class="form-control" value="{{ $property->security_deposit }}">

            <!-- Space -->
            <label class="form-label" for="space">Space (sq. m.)</label>
            <input type="number" name="space" id="space" class="form-control" value="{{ $property->space }}" required>

            <!-- Max Guests -->
            <label class="form-label" for="max_guests">Max Guests</label>
            <input type="number" name="max_guests" id="max_guests" class="form-control" value="{{ $property->max_guests }}" min="1" required>

            <!-- Pet Friendly -->
            <div class="form-label">Pet Friendly?</div>
            <label class="toggle-switch">
                <input type="checkbox" name="pet_friendly" value="1" {{ $property->pet_friendly ? 'checked' : '' }}>
                <span class="slider"></span>
            </label>

            <!-- Smoking Allowed -->
            <div class="form-label">Smoking Allowed?</div>
            <label class="toggle-switch">
                <input type="checkbox" name="smoking_allowed" value="1" {{ $property->smoking_allowed ? 'checked' : '' }}>
                <span class="slider"></span>
            </label>

            <!-- Amenities -->
            <label class="form-label">Amenities</label>
            <div class="checkbox-group">
                @php
                    $amenities = json_decode($property->amenities, true) ?? [];
                @endphp
                <label><input type="checkbox" name="amenities[]" value="wifi" {{ in_array('wifi', $amenities) ? 'checked' : '' }}> Wi-Fi</label>
                <label><input type="checkbox" name="amenities[]" value="parking" {{ in_array('parking', $amenities) ? 'checked' : '' }}> Parking</label>
                <label><input type="checkbox" name="amenities[]" value="pool" {{ in_array('pool', $amenities) ? 'checked' : '' }}> Pool</label>
                <label><input type="checkbox" name="amenities[]" value="kitchen" {{ in_array('kitchen', $amenities) ? 'checked' : '' }}> Kitchen</label>
                <label><input type="checkbox" name="amenities[]" value="air_conditioning" {{ in_array('air_conditioning', $amenities) ? 'checked' : '' }}> Air Conditioning</label>
                <label><input type="checkbox" name="amenities[]" value="tv" {{ in_array('tv', $amenities) ? 'checked' : '' }}> Television</label>
            </div>

            <!-- Cancellation Policy -->
            <label class="form-label" for="cancellation_policy">Cancellation Policy</label>
            <select name="cancellation_policy" id="cancellation_policy" class="form-control" required>
                <option value="flexible" {{ $property->cancellation_policy == 'flexible' ? 'selected' : '' }}>Flexible</option>
                <option value="moderate" {{ $property->cancellation_policy == 'moderate' ? 'selected' : '' }}>Moderate</option>
                <option value="strict" {{ $property->cancellation_policy == 'strict' ? 'selected' : '' }}>Strict</option>
            </select>

            <!-- Submit -->
            <button type="submit" class="btn">Next</button>
        </form>
    </div>
</div>

<script>
    document.getElementById('suggest-price').addEventListener('click', function() {
        const location = '{{ $property->location }}';
        const space = parseFloat(document.getElementById('space').value);

        if (location && !isNaN(space)) {
            const basePrice = getLocationBasePrice(location);
            const suggestedPrice = calculateSuggestedPrice(basePrice, space);
            document.getElementById('price').value = suggestedPrice.toFixed(2);
        } else {
            alert('Please ensure the location and space fields are filled.');
        }
    });

    function getLocationBasePrice(location) {
        switch (location.toLowerCase()) {
            case 'urban': return 100;
            case 'suburban': return 75;
            case 'rural': return 50;
            default: return 60;
        }
    }

    function calculateSuggestedPrice(basePrice, space) {
        return basePrice + (space * 0.3);
    }
</script>
@endsection

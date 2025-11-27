@extends('layouts.app')

@section('content')
<style>
    /* Scope all styling under the #create-property-step1 ID to avoid affecting header/footer */
    #create-property-step1 {
        font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
        color: #333;
        margin: 0;
        padding: 0;
    }

    #create-property-step1 .container {
        max-width: 600px;
        margin: 40px auto;
        background: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        font-size: 14px; /* Smaller base font size */
        line-height: 1.4;
    }

    #create-property-step1 h2 {
        margin-top: 0;
        margin-bottom: 15px;
        font-size: 1.2rem;
        color: #333;
        font-weight: normal;
        text-align: center;
    }

    #create-property-step1 .form-label {
        display: block;
        margin-bottom: 5px;
        font-weight: 600;
        color: #333;
        font-size: 0.95rem; /* Smaller labels */
    }

    #create-property-step1 .form-control {
        width: 100%;
        padding: 8px;
        margin-bottom: 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 0.9rem;
        outline: none;
        transition: border-color 0.2s;
    }

    #create-property-step1 .form-control:focus {
        border-color: #FF5A5F;
    }

    #create-property-step1 textarea.form-control {
        resize: vertical;
    }

    #create-property-step1 select.form-control {
        background: #fff url("data:image/svg+xml,%3Csvg width='12' height='8' viewBox='0 0 12 8' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.41 0.294998L6 4.87499L10.59 0.294998L12 1.70499L6 7.70499L0 1.70499L1.41 0.294998Z' fill='%23FF5A5F'/%3E%3C/svg%3E") no-repeat right 1rem center/12px 8px;
        appearance: none;
    }

    #create-property-step1 .checkbox-group {
        background: #fafafa;
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 15px;
        border: 1px solid #ddd;
    }

    #create-property-step1 .checkbox-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: normal;
        color: #333;
        cursor: pointer;
        font-size: 0.9rem;
    }

    #create-property-step1 .checkbox-group input[type="checkbox"] {
        margin-right: 5px;
    }

    #create-property-step1 .btn-container {
        text-align: center;
    }

    #create-property-step1 .btn {
        display: inline-block;
        padding: 8px 16px;
        background-color: #FF5A5F;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.3s ease;
        margin-top: 5px;
    }

    #create-property-step1 .btn:hover {
        background-color: #e04e53;
    }

    #create-property-step1 .alert {
        margin-bottom: 15px;
        padding: 10px;
        border-radius: 6px;
        font-weight: 500;
        font-size: 0.85rem;
        line-height: 1.4;
    }

    #create-property-step1 .alert-danger {
        background-color: #ffe5e5;
        color: #c62828;
        border: 1px solid #ffcdd2;
    }

    #create-property-step1 input[type="file"] {
        padding: 0;
        font-size: 0.9rem;
    }

    /* Toggle Switch Styles */
    #create-property-step1 .toggle-switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 24px;
        margin-bottom: 15px;
    }

    #create-property-step1 .toggle-switch input {
        display: none;
    }

    #create-property-step1 .slider {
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

    #create-property-step1 .slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        border-radius: 50%;
        transition: 0.4s;
    }

    #create-property-step1 input:checked + .slider {
        background-color: #FF5A5F;
    }

    #create-property-step1 input:checked + .slider:before {
        transform: translateX(26px);
    }

    #create-property-step1 .toggle-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 5px;
        font-size: 0.95rem;
    }

    #create-property-step1 .toggle-wrapper {
        margin-bottom: 15px;
    }

    #create-property-step1 .toggle-wrapper p {
        font-size: 0.8rem;
        color: #777;
        margin: 0;
    }
</style>

<div id="create-property-step1">
    <div class="container">
        <h2>Step 1: Basic Information</h2>

        @if($errors->any())
    <div class="alert alert-danger">
        <ul style="list-style:none;padding:0;margin:0;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


        <form action="/properties/create/info" method="POST" enctype="multipart/form-data">
            @csrf

            <label class="form-label" for="name">Property Name</label>
            <input type="text" name="name" id="name" class="form-control" required>

            <label class="form-label" for="description">Description</label>
            <textarea name="description" id="description" class="form-control" rows="3" required></textarea>

            <label class="form-label" for="type">Property Type</label>
            <input type="text" name="type" id="type" class="form-control" required>

            <label class="form-label" for="space">Space (sq. m.)</label>
            <input type="number" name="space" id="space" class="form-control" required>

            <div class="toggle-wrapper">
                <div class="toggle-label">Pet Friendly?</div>
                <label class="toggle-switch">
                    <input type="checkbox" name="pet_friendly" value="1">
                    <span class="slider"></span>
                </label>
                <p>Toggle on for Yes, off for No</p>
            </div>

            <div class="toggle-wrapper">
                <div class="toggle-label">Smoking Allowed?</div>
                <label class="toggle-switch">
                    <input type="checkbox" name="smoking_allowed" value="1">
                    <span class="slider"></span>
                </label>
                <p>Toggle on for Yes, off for No</p>
            </div>

            <label class="form-label" for="cancellation_policy">Cancellation Policy</label>
            <select name="cancellation_policy" id="cancellation_policy" class="form-control" required>
                <option value="">Select a policy</option>
                <option value="flexible">Flexible</option>
                <option value="moderate">Moderate</option>
                <option value="strict">Strict</option>
            </select>

            <label class="form-label">Amenities</label>
            <div class="checkbox-group">
                <label><input type="checkbox" name="amenities[]" value="wifi"> Wi-Fi</label>
                <label><input type="checkbox" name="amenities[]" value="parking"> Parking</label>
                <label><input type="checkbox" name="amenities[]" value="pool"> Pool</label>
                <label><input type="checkbox" name="amenities[]" value="kitchen"> Kitchen</label>
                <label><input type="checkbox" name="amenities[]" value="air_conditioning"> Air Conditioning</label>
                <label><input type="checkbox" name="amenities[]" value="tv"> Television</label>
            </div>

            <label class="form-label" for="max_guests">Max Guests</label>
            <input type="number" name="max_guests" id="max_guests" class="form-control" min="1" required>

            <label class="form-label">Images (optional)</label>
            <input type="file" name="images[]" multiple class="form-control" style="border:none; margin-bottom:15px;">

            <div class="btn-container">
                <button type="submit" class="btn">Next</button>
            </div>
        </form>
    </div>
</div>
@endsection

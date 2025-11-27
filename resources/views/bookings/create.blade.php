@extends('layouts.app')

@section('content')
<style>
    body {
        font-family: "Inter", "Helvetica Neue", Helvetica, Arial, sans-serif;
    }

    h1 {
        font-size: 1.8rem;
        font-weight: 600;
        text-align: center;
        margin-bottom: 2rem;
        color: #333;
    }

    form {
        max-width: 500px;
        margin: 0 auto;
        background: #fff;
        padding: 2rem;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
    }

    input[type="date"],
    select,
    input[type="number"] {
        width: 100%;
        padding: 0.5rem;
        margin-bottom: 1rem;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    button[type="submit"] {
        background: #2e7d32;
        color: #fff;
        border: none;
        border-radius: 4px;
        padding: 0.7rem 1.2rem;
        cursor: pointer;
        font-weight: 500;
        transition: background 0.3s ease;
    }

    button[type="submit"]:hover {
        background: #1b5e20;
    }

    .alert {
        max-width: 500px;
        margin: 1rem auto;
        padding: 1rem;
        border-radius: 4px;
        text-align: center;
        font-weight: 500;
    }

    .alert-success {
        background: #e8f5e9;
        color: #2e7d32;
    }

    .alert-danger {
        background: #ffebee;
        color: #c62828;
    }
</style>

<h1>Create a New Booking</h1>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul style="list-style: none; padding: 0;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('bookings.store') }}" method="POST">
    @csrf
    <label for="property_id">Property:</label>
    <select name="property_id" id="property_id" required>
        <option value="">Select a Property</option>
        @foreach($properties as $property)
            <option value="{{ $property->id }}">{{ $property->name }}</option>
        @endforeach
    </select>

    <label for="client_id">Client ID:</label>
    <input type="number" name="client_id" id="client_id" required>

    <label for="start_date">Start Date:</label>
    <input type="date" name="start_date" id="start_date" required>

    <label for="end_date">End Date:</label>
    <input type="date" name="end_date" id="end_date" required>

    <button type="submit">Create Booking</button>
</form>
@endsection

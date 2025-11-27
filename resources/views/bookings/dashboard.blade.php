@extends('layouts.app')

@section('content')
<style>
    /* General Layout */
    #body {
        font-family: 'Arial', sans-serif;
        background-color: #f9f9f9;
        color: #333;
    }

    #container {
        max-width: 1300px; /* Increased width for better readability */
        margin: 30px auto;
        padding: 15px;
    }

    #header-title {
        font-weight: bold;
        color: #222;
        margin-bottom: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* Manage Bookings Button */
    #manage-bookings {
        background-color: #e63946; /* Light red color */
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        text-decoration: none;
        font-size: 1rem;
        font-weight: bold;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    #manage-bookings:hover {
        background-color: #d62828;
        text-decoration: none;
    }

    /* Grid Layout */
    #grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        grid-gap: 20px;
        margin-bottom: 30px;
    }

    #grid-full {
        grid-template-columns: 1fr;
    }

    /* Cards */
    #card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: transform 0.3s;
    }

    #card:hover {
        transform: translateY(-3px);
    }

    #card-header {
        padding: 15px;
        background-color: #fff;
        border-bottom: 1px solid #f1f1f1;
        font-weight: bold;
        color: #e63946; /* Light red color */
        font-size: 1.2rem;
    }

    #card-content {
        padding: 15px;
    }

    /* Table Styling */
    #table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    #table th, #table td {
        text-align: left;
        padding: 8px 12px;
    }

    #table th {
        background-color: #f8f9fa;
        color: #555;
        font-weight: bold;
    }

    #table tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    #no-data {
        text-align: center;
        padding: 10px 0;
        color: #777;
    }

    /* Properties Section */
    #property-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
    }

    #property-name {
        margin: 0;
        font-weight: bold;
        font-size: 0.95rem; /* Smaller font for property name */
    }

    #property-controls {
        text-align: center;
    }

    #property-label {
        font-size: 0.9rem;
        color: #555;
        display: block;
        margin-bottom: 5px;
    }

    #switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 24px;
    }

    #switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    #slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 24px;
    }

    #slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }

    #switch input:checked + #slider {
        background-color: #e63946;
    }

    #switch input:checked + #slider:before {
        transform: translateX(26px);
    }
</style>

<div id="container">
    <h1 id="header-title">
        Booking Dashboard
        <a href="http://127.0.0.1:8000/bookings" id="manage-bookings">Manage Bookings</a>
    </h1>

    {{-- Dashboard Grid --}}
    <div id="grid">
        {{-- Upcoming Bookings --}}
        <div id="card">
            <div id="card-header">Upcoming Bookings</div>
            <div id="card-content">
                @if($bookings['accepted']['upcoming']->count() > 0)
                    <table id="table">
                        <thead>
                            <tr>
                                <th>Property</th>
                                <th>Client</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings['accepted']['upcoming'] as $booking)
                                <tr>
                                    <td>{{ $booking->property->name }}</td>
                                    <td>{{ $booking->client->name }}</td>
                                    <td>{{ $booking->start_date }}</td>
                                    <td>{{ $booking->end_date }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p id="no-data">No upcoming bookings available.</p>
                @endif
            </div>
        </div>

        {{-- Properties --}}
        <div id="card">
            <div id="card-header">Your Properties</div>
            <div id="card-content">
                @foreach($properties as $property)
                    <div id="property-item">
                        <h4 id="property-name">{{ $property->name }}</h4>
                        <div id="property-controls">
                            <span id="property-label">Auto-Approve</span>
                            <form action="{{ route('properties.toggleAutoApprove', $property->id) }}" method="POST">
                                @csrf
                                <label id="switch">
                                    <input type="checkbox" onchange="this.form.submit()" {{ $property->auto_approve ? 'checked' : '' }}>
                                    <span id="slider"></span>
                                </label>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Current Bookings --}}
        <div id="card">
            <div id="card-header">Current Bookings</div>
            <div id="card-content">
                @if($bookings['accepted']['current']->count() > 0)
                    <table id="table">
                        <thead>
                            <tr>
                                <th>Property</th>
                                <th>Client</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings['accepted']['current'] as $booking)
                                <tr>
                                    <td>{{ $booking->property->name }}</td>
                                    <td>{{ $booking->client->name }}</td>
                                    <td>{{ $booking->start_date }}</td>
                                    <td>{{ $booking->end_date }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p id="no-data">No current bookings available.</p>
                @endif
            </div>
        </div>

        {{-- Past Bookings --}}
        <div id="card">
            <div id="card-header">Past Bookings</div>
            <div id="card-content">
                @if($bookings['accepted']['past']->count() > 0)
                    <table id="table">
                        <thead>
                            <tr>
                                <th>Property</th>
                                <th>Client</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings['accepted']['past'] as $booking)
                                <tr>
                                    <td>{{ $booking->property->name }}</td>
                                    <td>{{ $booking->client->name }}</td>
                                    <td>{{ $booking->start_date }}</td>
                                    <td>{{ $booking->end_date }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p id="no-data">No past bookings available.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Rejected Bookings --}}
    <div id="card">
        <div id="card-header">Rejected Bookings</div>
        <div id="card-content">
            @if($bookings['rejected']->count() > 0)
                <table id="table">
                    <thead>
                        <tr>
                            <th>Property</th>
                            <th>Client</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings['rejected'] as $booking)
                            <tr>
                                <td>{{ $booking->property->name }}</td>
                                <td>{{ $booking->client->name }}</td>
                                <td>{{ $booking->start_date }}</td>
                                <td>{{ $booking->end_date }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p id="no-data">No rejected bookings available.</p>
            @endif
        </div>
    </div>
</div>
@endsection

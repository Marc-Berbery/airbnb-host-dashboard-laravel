@extends('layouts.app')
    <link rel="stylesheet" href="{{ asset('css/new_dashboard.css') }}">
@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Host Dashboard</h1>
    <div class="row">
        <!-- Total Bookings Section -->
        <div class="col-xl-6 col-md-6">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <select id="bookingDropdown" class="form-select form-select-sm w-auto">
                        <option value="all">Total Bookings</option>
                        @foreach ($properties as $property)
                            <option value="{{ $property->id }}">{{ $property->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="card-body">
                    <h3 id="bookingCount">{{ $totalBookings }}</h3>
                </div>
            </div>
        </div>

        <!-- Earnings Section -->
        <div class="col-xl-6 col-md-6">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <select id="earningsDropdown" class="form-select form-select-sm w-auto">
                        <option value="all">Total Earnings</option>
                        @foreach ($properties as $property)
                            <option value="{{ $property->id }}">{{ $property->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="card-body">
                    <h3 id="earningsAmount">${{ $totalEarnings }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('bookingDropdown').addEventListener('change', function () {
        fetch(`/dashboard/bookings/${this.value}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('bookingCount').innerText = data.total;
            });
    });

    document.getElementById('earningsDropdown').addEventListener('change', function () {
        fetch(`/dashboard/earnings/${this.value}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('earningsAmount').innerText = `$${data.total}`;
            });
    });
</script>
@endsection

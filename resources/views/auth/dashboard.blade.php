@extends('layouts.app')

<!-- Include Bootstrap and Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

@section('content')
<div class="container-fluid my-4">
    <div class="row g-4">
        <!-- Total Earnings (Clickable Card) -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center" style="cursor: pointer;" data-bs-toggle="modal"
                data-bs-target="#revenueModal">
                <div class="card-body">
                    <h5 class="card-title fw-bold">
                        <i class="bi bi-cash-coin text-success"></i> Total Earnings
                    </h5>
                    <h2 class="display-6 text-success">${{ number_format($totalEarnings, 2) }}</h2>
                </div>
            </div>
        </div>
        <!-- Modal for Revenue Breakdown -->
<div class="modal fade" id="revenueModal" tabindex="-1" aria-labelledby="revenueModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center">
                <h5 class="card-title fw-bold">
                    <i class="bi bi-cash-coin text-success"></i> Revenue Breakdown
                </h5>
                <div class="row g-4 mt-4">
                    <!-- Completed Booking Card -->
                    <div class="col-6 d-flex">
                        <div class="card shadow-sm border-0 w-100 d-flex flex-column">
                            <div class="card-body flex-grow-1">
                                <h6 class="card-title text-success fw-semibold fs-5">Gross Revenue (Including Deposit)</h6>
                                <h3 class="display-6 text-success">${{ number_format($completedRevenue, 2) }}</h3>
                            </div>
                        </div>
                    </div>
                    <!-- Confirmed Booking (Safety Deposit) Card -->
                    <div class="col-6 d-flex">
                        <div class="card shadow-sm border-0 w-100 d-flex flex-column">
                            <div class="card-body flex-grow-1">
                                <h6 class="card-title text-primary fw-semibold fs-5">Confirmed Booking (Safety Deposit)</h6>
                                <h3 class="display-6 text-primary">${{ number_format($safetyDeposit, 2) }}</h3>
                            </div>
                        </div>
                    </div>
                    <!-- Cleaning Fee Expense Card -->
                    <div class="col-6 d-flex">
                        <div class="card shadow-sm border-0 w-100 d-flex flex-column">
                            <div class="card-body flex-grow-1">
                                <h6 class="card-title text-danger fw-semibold fs-5">Cleaning Fee Expense</h6>
                                <h3 class="display-6 text-danger">${{ number_format($cleaningFee, 2) }}</h3>
                            </div>
                        </div>
                    </div>
                    <!-- AirBnB Commission Card -->
                    <div class="col-6 d-flex">
                        <div class="card shadow-sm border-0 w-100 d-flex flex-column">
                            <div class="card-body flex-grow-1">
                                <h6 class="card-title text-danger fw-semibold fs-5">AirBnB Commission</h6>
                                <h3 class="display-6 text-danger">${{ number_format($totalCommission, 2) }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-secondary mt-4" style="color: white;" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>



        <!-- Total Bookings -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <h5 class="card-title fw-bold">
                        <i class="bi bi-calendar-check text-primary"></i> Total Bookings
                    </h5>
                    <h2 class="display-6 text-primary">{{ $totalBookings }}</h2>
                </div>
            </div>
        </div>

        <!-- Upcoming Bookings -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <h5 class="card-title fw-bold">
                        <i class="bi bi-clock text-warning"></i> Upcoming Bookings
                    </h5>
                    <h2 class="display-6 text-warning">{{ $upcomingBookings }}</h2>
                </div>
            </div>
        </div>
        <!-- ID Verification / Face Verification Card -->
        <div class="col-md-3">
            @if (!$faceVerified)
                <a href="{{ route('id_verification') }}" style="text-decoration: none;">
            @endif
                <div class="card shadow-sm border-0 text-center">
                    <div class="card-body" style="padding-bottom: 0 !important;padding-top: 8 !important;">
                        <h5 class="card-title fw-bold">
                            <i class="bi bi-person-check text-success"></i> ID / Face Verification
                        </h5>
                        <div>
                            @if ($faceVerified)
                                <!-- Green check icon if face is verified -->
                                <i class="bi bi-check-circle text-success" style="font-size: 2rem;"></i>
                                <p class="text-success mt-2">Verified</p>
                            @else
                                <!-- Red "X" and a link to verification page if not verified -->
                                <i class="bi bi-x-circle text-danger" style="font-size: 2rem;"></i>
                                <p class="text-danger mt-2">Not Verified</p>
                            @endif
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="row g-4 mt-4">
        <!-- Recent Bookings -->
        <div class="col-md-4">
            <a href=# style="text-decoration: none;">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">
                            <i class="bi bi-list-task"></i> Recent Bookings
                        </h5>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Date</th>
                                        <th>Property</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recentBookings as $booking)
                                        <tr>
                                            <td>{{ $booking->start_date->format('Y-m-d') }}</td>
                                            <td>{{ $booking->property->name }}</td>
                                            <td>{{ ucfirst($booking->status) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </a>
        </div>

<!-- Messages -->
<div class="col-md-4">
            <div class="card shadow-sm border-0">
            <a href="{{ route('messages.index') }}" class="text-decoration-none">
                <div class="card-body ">
                    
                    <h5 class="card-title fw-bold " style="color:black !important;">
                        <i class="bi bi-chat-left-text "></i> Messages
                    </h5>
                    @if($latestMessages->isEmpty())
                        <p class="text-muted">No new messages</p>
                    @else
                        <ul class="list-group">
                            @foreach ($latestMessages as $conversation)
                                                @php
                                                    $latestMessage = $conversation->messages->first(); // Get the latest message
                                                @endphp
                                                <li class="list-group-item d-flex justify-content-between align-items-start">
                                                    <div class="ms-2 me-auto">
                                                        <div class="fw-bold">{{ $conversation->client->name }}</div>
                                                        <small class="text-muted">
                                                            {{ $latestMessage ? $latestMessage->message : 'No message available' }}
                                                        </small>
                                                    </div>
                                                    @if($latestMessage)
                                                        <span class="badge bg-primary rounded-pill">
                                                            {{ $latestMessage->created_at->diffForHumans() }}
                                                        </span>
                                                    @endif
                                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
                </a>
            </div>
        </div>


        <div class="col-md-4">
            <div class=" border-0 rounded-3">
                <div class="card-body card shadow-sm">
                    <h5 class="card-title text-dark fw-bold">
                        <i class="bi bi-star text-warning"></i> Recent Reviews
                    </h5>
                    <ul class="list-group">
                        @foreach ($recentReviews as $review)
                            <li
                                class="list-group-item d-flex justify-content-between align-items-start border-0 px-4 py-3 rounded-3 mb-3 shadow-sm">
                                <div class="d-flex flex-column w-75">
                                    <span class="fw-semibold text-dark">{{ $review->property->name }}</span>
                                    <p class="text-muted mb-2">{{ $review->comment ?? 'No comment provided.' }}</p>
                                    <small class="text-muted">
                                        <strong>By:</strong> {{ $review->client->name ?? 'Anonymous' }} |
                                    </small>
                                </div>
                                <div class="badge bg-warning text-dark rounded-pill py-2 px-3">
                                    <i class="bi bi-star-fill"></i> {{ $review->rating }}/5
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-4">
        <div class="col-md-8">
            <div class="card shadow-sm border-0" style="height: 100%;">
                <div class="card-body">
                    <h5 class="card-title fw-bold">
                        <i class="bi bi-calendar"></i> Calendar
                    </h5>
                    <div id="calendar"></div>
                </div>
            </div>
        </div>

        <div class="col-md-2">
    <div class="card shadow-sm border-0 h-100">
        <div class="card-body d-flex flex-column align-items-center justify-content-center">
            <!-- Title with Icon -->
            <h5 class="card-title fw-bold text-center mb-4">
                <i class="bi bi-compass"></i> Navigation
            </h5>
            <!-- Navigation Buttons -->
            <div class="d-grid gap-3">
                <a href="{{ route('properties.index') }}" class="btn btn-danger btn-lg text-white">
                    <i class="bi bi-house-door"></i> Properties
                </a>
                <a href="{{ route('bookings.dashboard') }}" class="btn btn-outline-secondary btn-lg">
                    <i class="bi bi-journal-text"></i> Bookings
                </a>
                <a href="" class="btn btn-outline-secondary btn-lg">
                    <i class="bi bi-info-circle"></i> About
                </a>
                <a href="" class="btn btn-outline-secondary btn-lg">
                    <i class="bi bi-envelope"></i> Contact
                </a>
            </div>
            <!-- Social Media Links -->
            <div class="d-flex gap-3 mt-4">
                <a href="https://www.facebook.com" target="_blank" class="btn btn-primary btn-lg">
                    <i class="bi bi-facebook text-white"></i>
                </a>
                <a href="https://www.twitter.com" target="_blank" class="btn btn-info btn-lg">
                    <i class="bi bi-twitter text-white"></i>
                </a>
                <a href="https://www.linkedin.com" target="_blank" class="btn btn-secondary btn-lg">
                    <i class="bi bi-linkedin text-white"></i>
                </a>
            </div>
        </div>
    </div>
</div>

        <div class="col-md-2">
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h5 class="fw-bold" style="margin-bottom:20;">
                <i class="bi bi-gear"></i> Payout Preferences
            </h5>
            <p class="fw-semibold">
                Current Payout Method: 
                <span class="text-primary">Bank Transfer</span>
            </p>
            <p class="fw-semibold">
                Account Number: 
                <span class="text-muted">XXXX-1234</span>
            </p>
            <!-- Disabled button -->
            <div class="d-flex justify-content-center">
                <button class="btn btn-sm btn-secondary mt-2" disabled>
                    Change Method (Coming Soon)
                </button>
            </div>
        </div>
    </div>
</div>


    </div>

    <div class="row g-4 mt-4">
        <!-- Performance Metrics -->
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title fw-bold">
                        <i class="bi bi-graph-up-arrow"></i> Performance Metrics
                    </h5>

                    <div class="row">
                        <!-- Occupancy Rate Split -->
                        <div class="col-md-4">
                            <div class="metric-item">
                                <h5 class="metric-title">Occupancy Rate</h5>
                                <p class="metric-value">{{ number_format((float) $occupancyRate, 2) }}%</p>
                            </div>
                        </div>


                        <!-- Average Booking Length -->
                        <div class="col-md-4">
                            <div class="metric-item">
                                <h5 class="metric-title">Average Booking Length</h5>
                                <p class="metric-value">{{ number_format((float) $averageBookingLength, 2) }} days</p>
                            </div>
                        </div>

                        <!-- RevPAR -->
                        <div class="col-md-4">
                            <div class="metric-item">
                                <h5 class="metric-title">Revenue per Available Room</h5>
                                <p class="metric-value">${{ number_format((float) $revPAR, 2) }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <!-- Average Revenue per Booking -->
                        <div class="col-md-4">
                            <div class="metric-item">
                                <h5 class="metric-title">Avg Revenue</h5>
                                <p class="metric-value">${{ number_format((float) $averageRevenuePerBooking, 2) }}</p>
                            </div>
                        </div>

                        <!-- Cancellation Rate -->
                        <div class="col-md-4">
                            <div class="metric-item">
                                <h5 class="metric-title">Cancellation Rate</h5>
                                <p class="metric-value">{{ number_format((float) $cancellationRate, 2) }}%</p>
                            </div>
                        </div>

                        <!-- Monthly Occupancy Rates -->
                        <div class="col-md-12" style="margin-top: 70px;">
                            <div class="metric-item">
                                <h5 class="metric-title">Monthly Rates</h5>
                                <div class="row">
                                    @php
$months = [
    'January',
    'February',
    'March',
    'April',
    'May',
    'June',
    'July',
    'August',
    'September',
    'October',
    'November',
    'December'
];

// Debugging output: Uncomment below to inspect the structure of $monthlyOccupancyRates
// dd($monthlyOccupancyRates); 
                                    @endphp

                                    <!-- First Column for Months 1-6 -->
                                    <div class="col-md-6">
                                        <ul class="metric-list">
                                            @foreach(array_slice($months, 0, 6) as $month)
                                                                                        <li>{{ $month }}:
                                                                                            @php

    $rate = isset($monthlyOccupancyRates[$month]) ? $monthlyOccupancyRates[$month] : null;
                                                                                            @endphp
                                                                                            {{ $rate !== null ? number_format((float) $rate, 2) : '0.00' }}%
                                                                                        </li>
                                            @endforeach
                                        </ul>
                                    </div>

                                    <!-- Second Column for Months 7-12 -->
                                    <div class="col-md-6">
                                        <ul class="metric-list">
                                            @foreach(array_slice($months, 6, 6) as $month)
                                                                                        <li>{{ $month }}:
                                                                                            @php
    // Check if the month exists in the array and is set
    $rate = isset($monthlyOccupancyRates[$month]) ? $monthlyOccupancyRates[$month] : null;
                                                                                            @endphp
                                                    {{ $rate !== null ? number_format((float) $rate, 2) : '0.00' }}%
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- Earnings Trend -->
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title fw-bold">
                        <i class="bi bi-graph-up-arrow"></i> Earnings Trend
                    </h5>
                    <canvas id="earningsChart"></canvas>
                </div>
            </div>
        </div>
    </div>




</div>

<!-- FullCalendar Integration -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var calendarEl = document.getElementById('calendar');

        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            events: @json($calendarEvents), // Pass events from the controller
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek'
            },
            height: 'auto' // Set the calendar height to 'auto'
        });

        calendar.render();
    });
</script>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('earningsChart');

    const earningsData = @json($earningsTrend); // Pass PHP data as JSON

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Earnings',
                data: earningsData,
                borderColor: 'blue',
                borderWidth: 2,
                fill: true,
                backgroundColor: 'rgba(0, 123, 255, 0.2)'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endsection

<style>
    body {
        background-color: #f1f1f1 !important;
    }

    /* Card Title */
    .card-title {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
    }

    /* Metric Item */
    .metric-item {
        padding: 0.75rem;
        background-color: #f9f9f9;
        border-radius: 8px;
        margin-bottom: 1rem;
        border: 1px solid #ddd;
    }

    /* Metric Title */
    .metric-title {
        font-size: 1.1rem;
        font-weight: 500;
        color: #333;
        margin-bottom: 0.5rem;
    }

    /* Metric Value */
    .metric-value {
        font-size: 1.25rem;
        font-weight: 700;
        color: #007bff;
    }

    /* Metric List */
    .metric-list {
        list-style-type: none;
        padding-left: 0;
    }

    .metric-list li {
        font-size: 1rem;
        font-weight: 400;
        color: #555;
        margin-bottom: 0.25rem;
    }
    .fc-col-header-cell-cushion{
    color:rgb(0, 0, 0);
    text-decoration:none;
}
.fc-daygrid-day-number{
    color:rgb(0, 0, 0);
    text-decoration:none;
}
</style>
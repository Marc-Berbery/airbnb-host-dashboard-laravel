@extends('layouts.app')

@section('content')
<style>
    body {
        font-family: "Inter", "Helvetica Neue", Helvetica, Arial, sans-serif;
    }

    h1 {
        font-size: 2.2rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        color: #333;
        text-align: center;
    }

    #accept-btn{
        background-color:green;
    
    }
    #accept-btn:hover{
        background-color:darkgreen;
    
    }
    .alert {
        margin: 1rem auto;
        padding: 1rem 1.5rem;
        max-width: 600px;
        border-radius: 5px;
        font-weight: 500;
        text-align: center;
    }

    .alert-success {
        background-color: #e8f5e9;
        color: #2e7d32;
    }

    .alert-danger {
        background-color: #ffebee;
        color: #c62828;
    }

    table {
        width: 90%;
        margin: 2rem auto;
        border-collapse: collapse;
        background: #fff;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border-radius: 8px;
        overflow: hidden;
    }

    thead {
        background: #f6f8fa;
    }

    .footer {
    color: #ffffff;
}

    thead th {
        padding: 1rem;
        font-weight: 600;
        text-align: left;
        font-size: 0.95rem;
        color: #555;
        border-bottom: 1px solid #ddd;
        cursor: pointer; /* indicates that it's clickable */
        user-select: none;
    }

    tbody tr {
        transition: background 0.3s ease;
    }

    tbody tr:hover {
        background: #f9f9f9;
    }

    tbody td {
        padding: 1rem;
        font-size: 0.9rem;
        color: #333;
        border-bottom: 1px solid #eee;
    }

    .actions form {
        display: inline-block;
    }

    .actions button {
        cursor: pointer;
        border: none;
        border-radius: 4px;
        padding: 0.5rem 1rem;
        font-size: 0.85rem;
        font-weight: 500;
        transition: background 0.3s ease, color 0.3s ease;
    }

    .actions button[type="submit"] {
        margin-right: 0.5rem;
    }

    .actions button:first-child {
        background: #2e7d32;
        color: #fff;
    }

    .actions button:first-child:hover {
        background: #1b5e20;
    }

    .actions button:last-child {
        background: #c62828;
        color: #fff;
    }

    .actions button:last-child:hover {
        background: #8e0000;
    }

 

    .sortable-header:after {
        content: ' ▾';
        font-size: 0.75rem;
        color: #888;
    }

    .sorted-asc:after {
        content: ' ▴';
        font-size: 0.75rem;
        color: #333;
    }

    .sorted-desc:after {
        content: ' ▾';
        font-size: 0.75rem;
        color: #333;
    }
 


</style>

<h1>Pending Booking Requests</h1>

{{-- Display success or error messages --}}
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if($bookings->count() > 0)
    <table id="bookingsTable">
        <thead>
            <tr>
                <th>Property</th>
                <th>Client</th>
                <th id="datesHeader" class="sortable-header">Dates</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $booking)
                <tr>
                    <td>{{ $booking->property->name ?? 'Unknown Property' }}</td>
                    <td>{{ $booking->client->name ?? 'Unknown Client' }}</td>
                    <td data-start="{{ $booking->start_date }}" data-end="{{ $booking->end_date }}">
                        {{ $booking->start_date }} - {{ $booking->end_date }}
                    </td>
                    <td class="actions">
                        <form action="{{ route('bookings.accept', $booking->id) }}" method="POST">
                            @csrf
                            <button id="accept-btn" type="submit">Accept</button>
                        </form>

                        <form action="{{ route('bookings.reject', $booking->id) }}" method="POST">
                            @csrf
                            <button type="submit">Reject</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p>No pending requests found.</p>
@endif

<script>
    const datesHeader = document.getElementById('datesHeader');
    let sortOrder = 'asc'; // Keep track of sort order

    datesHeader.addEventListener('click', () => {
        const table = document.getElementById('bookingsTable');
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));

        // Remove existing sort indicators
        datesHeader.classList.remove('sorted-asc', 'sorted-desc');
        
        rows.sort((a, b) => {
            const aStart = a.querySelector('td:nth-child(3)').getAttribute('data-start');
            const bStart = b.querySelector('td:nth-child(3)').getAttribute('data-start');

            if (sortOrder === 'asc') {
                return new Date(aStart) - new Date(bStart);
            } else {
                return new Date(bStart) - new Date(aStart);
            }
        });

        // Re-append rows in sorted order
        rows.forEach(row => tbody.appendChild(row));

        // Toggle sort order for next click
        if (sortOrder === 'asc') {
            sortOrder = 'desc';
            datesHeader.classList.add('sorted-desc');
        } else {
            sortOrder = 'asc';
            datesHeader.classList.add('sorted-asc');
        }
    });
</script>
@endsection

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Property Calendar</title>

    <!-- Include FullCalendar styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <!-- Add Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Add custom CSS -->
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }
        h1 {
            text-align: center;
            margin: 20px 0;
            font-size: 2rem;
            font-weight: 700;
            color: #333;
        }
        #calendar {
            max-width: 90%;
            margin: 0 auto;
            background-color: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        .property-title {
            text-align: center;
            font-size: 1.5rem;
            font-weight: 500;
            color: #555;
        }
        
    </style>
</head>
<body>
    <!-- Center the title and display property name -->
    <h1>Manage Availability for {{ $propertyName }}</h1>
    <div id="calendar" data-property-id="{{ $propertyId }}"></div>

    <!-- Include compiled JavaScript -->
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>

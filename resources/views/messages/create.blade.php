<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Message</title>
    <link rel="stylesheet" href="{{ asset('css/messages/create.css') }}">

</head>
<body>
    <h1>Send a Message</h1>
    <form action="{{ route('messages.store') }}" method="POST">
        @csrf
        <label for="client_id">Select Client</label>
        <select name="client_id" id="client_id" required>
            @foreach ($clients as $client)
                <option value="{{ $client->id }}">{{ $client->name }}</option>
            @endforeach
        </select>
        <label for="message">Message</label>
        <textarea name="message" id="message" rows="4" required></textarea>
        <button type="submit">Send</button>
    </form>
</body>
</html>

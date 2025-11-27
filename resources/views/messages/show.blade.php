
<link rel="stylesheet" href="{{ asset('css/messages/show.css') }}">
@extends('layouts.app')

@section('content')
    <div class="chat-page-wrapper">
        <div class="chat-container">
            <div class="chat-header text-center">
                <h1>Chat with {{ $conversation->client->name }}</h1>
            </div>

            <!-- Messages Section -->
            <div class="messages-container">
                @foreach ($conversation->messages as $message)
                    <div class="message-wrapper {{ $message->isClient() ? 'received' : 'sent' }}">
                        <div class="message-bubble">
                            <p>
                                <strong>{{ $message->isClient() ? 'Client' : 'You' }}:</strong>
                                {{ $message->message }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Send Message -->
            <div class="send-message-box">
                <form action="{{ route('messages.store', $conversation->id) }}" method="POST">
                    @csrf
                    <div class="input-group">
                        <textarea name="message" rows="2" class="form-control" placeholder="Type your message..." required></textarea>
                        <button type="submit" class="btn btn-danger send-button">Send</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

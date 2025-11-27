@extends('layouts.app')
<link rel="stylesheet" href="{{ asset('css/messages/index.css') }}">

@section('content')
    <div class="container mt-5 messaging-container">
        <!-- Title -->
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h1 class="fw-bold text-dark">Your Conversations</h1>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="row mb-4 justify-content-center">
            <div class="col-md-8">
                <div class="search-bar position-relative">
                    <input type="text" placeholder="Search conversations..." id="conversationSearch" class="form-control rounded-pill shadow-sm">
                </div>
            </div>
        </div>

        <!-- Conversations List -->
        <div class="row justify-content-center">
            <div class="col-md-8">
                @if ($conversations->isEmpty())
                    <div class="alert alert-light text-center">No conversations available.</div>
                @else
                    @foreach ($conversations as $conversation)
                        <a href="{{ route('messages.show', $conversation->id) }}" class="conversation-link">
                            <div class="card mb-3 shadow-sm border-0 rounded conversation-card">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <!-- Profile Picture -->
                                        <img src="{{ $conversation->client->profile_picture ?? asset('images/user.png') }}"
                                            alt="Client Avatar" class="avatar me-3">

                                        <!-- Client Name and Last Message -->
                                        <div>
                                            <span class="conversation-name fw-bold text-dark">{{ $conversation->client->name }}</span>
                                            <p class="text-muted mb-0 conversation-message">Last message here...</p>
                                        </div>
                                    </div>
                                    <!-- Date -->
                                    <div class="conversation-date text-muted small">
                                        2 days ago
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                @endif
            </div>
        </div>

        <!-- Floating Button -->
        <a href="{{ url('/new-conversation') }}" class="floating-button">+</a>
    </div>
@endsection

@section('scripts')
    <script>
        // JavaScript for Filtering Conversations
        document.getElementById('conversationSearch').addEventListener('input', function () {
            const searchTerm = this.value.toLowerCase();
            const conversations = document.querySelectorAll('.conversation-card');
            conversations.forEach(conversation => {
                const text = conversation.textContent.toLowerCase();
                conversation.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    </script>
@endsection
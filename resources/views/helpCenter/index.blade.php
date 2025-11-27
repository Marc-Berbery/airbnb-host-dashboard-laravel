@extends('layouts.app')
    <link rel="stylesheet" href="{{ asset('css/faq/style.css') }}">

    @section('content')
    <div class="container mt-5 help-center-container">
        <!-- Help Center Header -->
        <div class="row mb-4 text-center">
            <div class="col-12">
                <h1 class="fw-bold text-dark mb-2">Help Center</h1>
                <h2 class="text-danger fw-semibold">Frequently Asked Questions</h2>
            </div>
        </div>

        <!-- FAQ Cards -->
        <div class="row justify-content-center">
            <div class="col-md-8">
                @foreach ($faqs as $faq)
                    <div class="faq-item mb-3 shadow-sm p-3 rounded bg-white">
                        <div class="question d-flex align-items-center mb-2">
                            <i class="bi bi-question-circle text-danger me-2" style="font-size: 1.2rem;"></i>
                            <span class="fw-bold text-danger">Q: {{ $faq->question }}</span>
                        </div>
                        <div class="answer ps-4 text-secondary">
                            A: {{ $faq->answer }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
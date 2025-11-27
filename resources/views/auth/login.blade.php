@extends('layouts.app')

@section('title', 'Login')

<style>
    body {
        background: url('../background/login.jpg') no-repeat center center fixed;
        background-size: cover;
    }   
</style>

@section('content')
<div class="content-wrapper">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="card-wrapper col-md-4">
                <div class="card">
                    <div class="card-header text-center">
                        <h4>Login</h4>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Login Form -->
                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <div class="form-floating">
                                    <input type="email" name="email" id="email" class="form-control" placeholder="Email Address" required>
                                    <label for="email">Email Address</label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="form-floating">
                                    <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
                                    <label for="password">Password</label>
                                </div>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn-login">Login</button>
                            </div>
                        </form>

                        <!-- Google Login -->
                        <div class="d-grid mt-3">
                            <a href="{{ route('auth.google') }}" class="btn btn-light border d-flex align-items-center justify-content-center gap-2">
                                <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google Logo" style="width: 20px; height: 20px;">
                                Sign in with Google
                            </a>
                        </div>
                    </div>
                    <div class="text-center mb-3">
                    <div class="no-account">
                        <a href="/register">Don't have an account? Register</a>
                    </div>
                </div>
                </div>
                
            </div>
        </div>
    </div>
</div>
@endsection

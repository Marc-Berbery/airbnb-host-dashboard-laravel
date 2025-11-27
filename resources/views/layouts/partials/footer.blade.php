<link href="{{ asset('css/footer.css') }}" rel="stylesheet">

<footer class="py-3">
    <div class="container container-footer">
        <div class="row g-3">
            <!-- About Section -->
            <div class="col-md-4">
                <h6 class="mb-2">About Us</h6>
                <p class="mb-0 small">
                    Brief description of your company or website. Add your mission statement or key information here.
                </p>
            </div>

            <!-- Quick Links -->
            <div class="col-md-4">
                <h6 class="mb-2">Quick Links</h6>
                <ul class="list-unstyled mb-0">
                    <li class="mb-1">
                        <a href="{{ url('/') }}" class="links text-decoration-none small">Home</a>
                    </li>
                    @guest
                        <li class="mb-1">
                            <a href="{{ route('login') }}" class="links text-decoration-none small">Login</a>
                        </li>
                        <li class="mb-1">
                            <a href="{{ route('login') }}" class="links text-decoration-none small">Register</a>
                        </li>
                    @else
                        <li class="mb-1">
                            <a href="{{ route('dashboard') }}" class="links text-decoration-none small">Dashboard</a>
                        </li>
                    @endguest
                    <!-- <li class="mb-1">
                        <a href="#" class="links text-decoration-none small">Privacy Policy</a>
                    </li>
                    <li class="mb-1">
                        <a href="#" class="links text-decoration-none small">Terms of Service</a>
                    </li> -->
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-md-4">
                <h6 class="mb-2">Connect With Us</h6>
                <div class="d-flex gap-2 mb-2">
                    <a href="#" class="text-decoration-none">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="#" class="text-decoration-none">
                        <i class="bi bi-twitter"></i>
                    </a>
                    <a href="#" class="text-decoration-none">
                        <i class="bi bi-linkedin"></i>
                    </a>
                    <a href="#" class="text-decoration-none">
                        <i class="bi bi-instagram"></i>
                    </a>
                </div>
                <p class="mb-1 small">
                    <i class="bi bi-envelope-fill me-2"></i>contact@example.com
                </p>
                <p class="mb-0 small">
                    <i class="bi bi-telephone-fill me-2"></i>+1 234 567 890
                </p>
            </div>
        </div>

        <!-- Copyright -->
        <div class="border-top border-secondary pt-2 mt-2">
            <div class="row">
                <div class="col-12 text-center">
                    <small>&copy; {{ date('Y') }} AirBnB. All rights reserved.</small>
                </div>
            </div>
        </div>
    </div>
</footer>

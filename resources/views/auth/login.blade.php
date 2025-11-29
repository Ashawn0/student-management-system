<x-guest-layout>
    <div class="text-center mb-4">
        <h2 class="h4 fw-bold mb-2">Welcome Back</h2>
        <p class="text-muted">Choose your login type to continue</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="row g-3">
        <!-- Student Login Button -->
        <div class="col-12">
            <a href="{{ route('login.student') }}" class="btn btn-primary btn-lg w-100 d-flex align-items-center justify-content-center py-3">
                <i class="bi bi-person-fill me-2 fs-5"></i>
                <span class="fw-semibold">Log in as Student</span>
            </a>
        </div>

        <!-- Professor Login Button -->
        <div class="col-12">
            <a href="{{ route('login.professor') }}" class="btn btn-outline-primary btn-lg w-100 d-flex align-items-center justify-content-center py-3">
                <i class="bi bi-mortarboard-fill me-2 fs-5"></i>
                <span class="fw-semibold">Log in as Professor</span>
            </a>
        </div>
    </div>

    <div class="text-center mt-4">
        <p class="text-muted small mb-0">
            Don't have an account? 
            <a href="{{ route('register.student') }}" class="text-decoration-none">Register as Student</a>
            or
            <a href="{{ route('register.professor') }}" class="text-decoration-none">Register as Professor</a>
        </p>
    </div>
</x-guest-layout>

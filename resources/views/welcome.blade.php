<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
        <!-- Bootstrap 5 CDN -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
        <style>
            body {
                font-family: 'Inter', sans-serif;
                background-color: #f8f9fa;
            }
            .hero-section {
                background: white;
                padding: 4rem 0;
                border-bottom: 1px solid #e9ecef;
            }
        </style>
    </head>
    <body>
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
            <div class="container">
                <a class="navbar-brand fw-bold" href="#">{{ config('app.name', 'Laravel') }}</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <ul class="navbar-nav">
                        @if(Auth::guard('professor')->check() || Auth::guard('student')->check())
                            <li class="nav-item">
                                <a href="{{ url('/dashboard') }}" class="nav-link">Dashboard</a>
                            </li>
                        @else
                                <li class="nav-item">
                                    <a href="{{ route('login') }}" class="nav-link">Log in</a>
                                </li>
                                @if (Route::has('register'))
                                    <li class="nav-item">
                                        <a href="{{ route('register') }}" class="btn btn-primary ms-2">Register</a>
                                    </li>
                                @endif
                        @endif
                    </ul>
                </div>
            </div>
        </nav>

        <div class="hero-section text-center">
            <div class="container">
                <h1 class="display-4 fw-bold text-dark mb-4">Welcome to {{ config('app.name', 'Laravel') }}</h1>
                <p class="lead text-muted mb-5">A modern learning management system built with Laravel and Bootstrap.</p>
                
                @if(Auth::guard('professor')->check() || Auth::guard('student')->check())
                    <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-lg px-4">Go to Dashboard</a>
                @else
                        <div class="d-flex justify-content-center gap-3">
                            <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg px-4">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4">Get Started</a>
                            @endif
                        </div>
                @endif
            </div>
        </div>

        <div class="container py-5">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="mb-3 text-primary">
                                <i class="bi bi-book fs-1"></i>
                            </div>
                            <h3 class="h5 card-title">Courses</h3>
                            <p class="card-text text-muted">Browse and enroll in a wide variety of courses taught by expert instructors.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="mb-3 text-primary">
                                <i class="bi bi-calendar-check fs-1"></i>
                            </div>
                            <h3 class="h5 card-title">Assignments</h3>
                            <p class="card-text text-muted">Keep track of your deadlines and submit your work easily online.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="mb-3 text-primary">
                                <i class="bi bi-chat-dots fs-1"></i>
                            </div>
                            <h3 class="h5 card-title">Discussions</h3>
                            <p class="card-text text-muted">Engage with instructors and fellow students in course discussions.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer class="py-4 bg-white border-top mt-auto">
            <div class="container text-center text-muted small">
                &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.
            </div>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>

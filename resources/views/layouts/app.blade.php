<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'EduPro')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <header class="navbar">

        <a href="{{ url('/') }}" class="logo">
            Edu<span>Pro</span>
        </a>

        <nav class="nav-links">
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/courses') }}">Courses</a>
            <a href="{{ url('/ai-assistant') }}">AI Assistant</a>
            <a href="{{ url('/coding-lab') }}">Coding Lab</a>
            <a href="{{ url('/pricing') }}">Pricing</a>
        </nav>

        <div class="nav-buttons">

    @guest

        <a href="{{ route('login') }}" class="btn-login">
            Log in
        </a>

        <a href="{{ route('register') }}" class="btn-register">
            Get Started
        </a>

    @endguest

    @auth

        <span class="nav-user">
            {{ auth()->user()->name }}
        </span>

        <form method="POST" action="{{ route('logout') }}">

            @csrf

            <button type="submit" class="btn-logout">
                Log out
            </button>

        </form>

    @endauth

</div>

    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">

    <div class="footer-grid">

        <div class="footer-brand">

            <a href="{{ url('/') }}" class="logo">
                Edu<span>Pro</span>
            </a>

            <p>
                Empowering learners through technology,
                education and innovation.
            </p>

        </div>

        <div class="footer-column">

            <h4>Platform</h4>

            <a href="{{ url('/courses') }}">Courses</a>
            <a href="{{ url('/ai-assistant') }}">AI Assistant</a>
            <a href="{{ url('/coding-lab') }}">Coding Lab</a>
            <a href="{{ url('/pricing') }}">Pricing</a>

        </div>

        <div class="footer-column">

            <h4>Company</h4>

            <a href="{{ url('/about') }}">About Us</a>
            <a href="{{ url('/become-instructor') }}">Become an Instructor</a>
            <a href="{{ url('/contact') }}">Contact Us</a>

        </div>

        <div class="footer-column">

            <h4>Legal &amp; Security</h4>

            <a href="{{ url('/privacy') }}">Privacy Policy</a>
            <a href="{{ url('/terms') }}">Terms of Service</a>
            <a href="{{ url('/security') }}">Security</a>

        </div>

    </div>

    <div class="footer-bottom">

        <p>&copy; {{ date('Y') }} EduPro. All rights reserved.</p>

        <div class="footer-security">
            <img src="{{ asset('icons/shield-check.svg') }}" alt="">
            <span>Security by design</span>
        </div>

    </div>

</footer>

</body>
</html>
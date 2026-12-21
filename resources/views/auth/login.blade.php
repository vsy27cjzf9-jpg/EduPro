@extends('layouts.app')

@section('title', 'Log in — EduPro')

@section('content')

<section class="auth-section">

    <div class="auth-card">

        <div class="auth-heading">
            <h1>Welcome back</h1>
            <p>Log in to continue your learning journey.</p>
        </div>

        @if (session('status'))

            <div class="verification-success" role="status">
                {{ session('status') }}
            </div>

        @endif

        <form method="POST"
              action="{{ route('login.store') }}"
              class="auth-form">

            @csrf

            <div class="form-group">

                <label for="email">Email address</label>

                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="Enter your email address"
                       autocomplete="email"
                       maxlength="255"
                       required>

                @error('email')
                    <span class="form-error">{{ $message }}</span>
                @enderror

            </div>

            <div class="form-group">

                <label for="password">Password</label>

                <input type="password"
                       id="password"
                       name="password"
                       placeholder="Enter your password"
                       autocomplete="current-password"
                       required>

                @error('password')
                    <span class="form-error">{{ $message }}</span>
                @enderror

            </div>

            <div class="forgot-password">

                <a href="{{ route('password.request') }}">
                    Forgot password?
                </a>

            </div>

            <button type="submit" class="auth-submit">
                Log in
            </button>

        </form>

        <div class="auth-security">

            <img src="{{ asset('icons/shield-check.svg') }}" alt="">

            <span>Your privacy and security matter.</span>

        </div>

        <div class="auth-footer">

            <p>
                Don't have an account?
                <a href="{{ route('register') }}">
                    Create an account
                </a>
            </p>

        </div>

    </div>

</section>

@endsection
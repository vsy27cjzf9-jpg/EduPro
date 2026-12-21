@extends('layouts.app')

@section('title', 'Forgot Password — EduPro')

@section('content')

<section class="auth-section">

    <div class="auth-card">

        <div class="verification-icon">
            <img src="{{ asset('icons/key-round.svg') }}" alt="">
        </div>

        <div class="auth-heading">
            <h1>Forgot password?</h1>

            <p>
                Enter your email address and we'll send you
                a secure password reset link.
            </p>
        </div>

        @if (session('status'))

            <div class="verification-success" role="status">
                {{ session('status') }}
            </div>

        @endif

        <form method="POST"
              action="{{ route('password.email') }}"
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
                    <span class="form-error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            <button type="submit" class="auth-submit">
                Send reset link
            </button>

        </form>

        <div class="auth-security">

            <img src="{{ asset('icons/shield-check.svg') }}" alt="">

            <span>Reset links expire after 15 minutes.</span>

        </div>

        <div class="auth-footer">

            <a href="{{ route('login') }}">
                Back to login
            </a>

        </div>

    </div>

</section>

@endsection
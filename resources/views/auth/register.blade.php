@extends('layouts.app')

@section('title', 'Create Account — EduPro')

@section('content')

<section class="auth-section">

    <div class="auth-card">

        <div class="auth-heading">

            <h1>Create your account</h1>

            <p>Start your learning journey with EduPro.</p>

        </div>

        <form method="POST"
              action="{{ route('register.store') }}"
              class="auth-form">

            @csrf

            <div class="form-group">

                <label for="name">Full name</label>

                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Enter your full name"
                       autocomplete="name"
                       maxlength="255"
                       required>

                @error('name')
                    <span class="form-error">{{ $message }}</span>
                @enderror

            </div>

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
                       placeholder="Create a strong password"
                       autocomplete="new-password"
                       minlength="12"
                       required>

                <small>Use at least 12 characters.</small>

                @error('password')
                    <span class="form-error">{{ $message }}</span>
                @enderror

            </div>

            <div class="form-group">

                <label for="password_confirmation">
                    Confirm password
                </label>

                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       placeholder="Confirm your password"
                       autocomplete="new-password"
                       minlength="12"
                       required>

            </div>

            <button type="submit" class="auth-submit">
                Create Account
            </button>

        </form>

        <div class="auth-security">

            <img src="{{ asset('icons/shield-check.svg') }}" alt="">

            <span>Your privacy and security matter.</span>

        </div>

        <div class="auth-footer">

            <p>
                Already have an account?
                <a href="{{ url('/login') }}">Log in</a>
            </p>

        </div>

    </div>

</section>

@endsection
@extends('layouts.app')

@section('title', 'Reset Password — EduPro')

@section('content')

<section class="auth-section">

    <div class="auth-card">

        <div class="verification-icon">
            <img src="{{ asset('icons/key-round.svg') }}" alt="">
        </div>

        <div class="auth-heading">

            <h1>Reset your password</h1>

            <p>Create a new password to secure your account.</p>

        </div>

        <form method="POST"
              action="{{ route('password.update') }}"
              class="auth-form">

            @csrf

            <input type="hidden"
                   name="token"
                   value="{{ $token }}">

            @error('token')
                <span class="form-error">{{ $message }}</span>
            @enderror

            <div class="form-group">

                <label for="email">Email address</label>

                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email', $email) }}"
                       autocomplete="email"
                       maxlength="255"
                       required>

                @error('email')
                    <span class="form-error">{{ $message }}</span>
                @enderror

            </div>

            <div class="form-group">

                <label for="password">New password</label>

                <input type="password"
                       id="password"
                       name="password"
                       placeholder="Enter your new password"
                       autocomplete="new-password"
                       minlength="12"
                       maxlength="72"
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
                       placeholder="Confirm your new password"
                       autocomplete="new-password"
                       minlength="12"
                       maxlength="72"
                       required>

            </div>

            <button type="submit" class="auth-submit">
                Reset password
            </button>

        </form>

        <div class="auth-security">

            <img src="{{ asset('icons/shield-check.svg') }}" alt="">

            <span>Your password is securely hashed.</span>

        </div>

        <div class="auth-footer">

            <a href="{{ route('login') }}">
                Back to login
            </a>

        </div>

    </div>

</section>

@endsection
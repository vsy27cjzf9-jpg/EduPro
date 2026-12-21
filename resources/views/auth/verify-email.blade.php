@extends('layouts.app')

@section('title', 'Verify Email — EduPro')

@section('content')

<section class="auth-section">

    <div class="auth-card">

        <div class="verification-icon">
            <img src="{{ asset('icons/mail-check.svg') }}" alt="">
        </div>

        <div class="auth-heading">
            <h1>Verify your email</h1>

            <p>
                We've sent a verification link to your email address.
                Please verify your email to continue.
            </p>
        </div>

        <div class="verification-email">
            <span>Registered email address</span>
            <strong>{{ auth()->user()->email }}</strong>
        </div>

        @if (session('status') === 'verification-link-sent')

            <div class="verification-success">
                A new verification link has been sent.
            </div>

        @endif

        <form method="POST"
              action="{{ route('verification.send') }}"
              class="auth-form">

            @csrf

            <button type="submit" class="auth-submit">
                Resend verification email
            </button>

        </form>

        <p class="verification-help">
            Didn't receive the email? Check your spam folder.
        </p>

        <div class="auth-footer">

            <form method="POST" action="{{ route('logout') }}">

                @csrf

                <button type="submit" class="btn-logout">
                    Log out
                </button>

            </form>

        </div>

    </div>

</section>

@endsection
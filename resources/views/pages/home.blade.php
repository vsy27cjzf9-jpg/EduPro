@extends('layouts.app')

@section('title', 'EduPro — Learn Without Limits')

@section('content')

<section class="hero">

    <div class="hero-content">

        <span class="hero-tag">
            THE FUTURE OF ONLINE LEARNING
        </span>

        <h1>
            Learn Without Limits.
            <span>Build Your Future.</span>
        </h1>

        <p>
            Discover expert-led courses, intelligent AI tools,
            interactive coding exercises and personalized learning.
            Everything you need to grow, in one platform.
        </p>

        <div class="hero-buttons">
            <a href="{{ url('/courses') }}" class="btn-primary">
                Explore Courses
            </a>

            <a href="{{ url('/ai-assistant') }}" class="btn-secondary">
                Discover AI Assistant
            </a>
        </div>

    </div>

</section>

<section class="features">

    <div class="section-heading">
        <span>WHY EDUPRO?</span>
        <h2>Everything You Need to Succeed</h2>
        <p>A smarter, more interactive learning experience.</p>
    </div>

    <div class="features-grid">

    <article class="feature-card">
        <div class="feature-icon icon-blue">
            <img src="{{ asset('icons/graduation-cap.svg') }}" alt="">
        </div>
        <h3>Expert-Led Courses</h3>
        <p>Learn from verified instructors across multiple fields.</p>
    </article>

    <article class="feature-card">
        <div class="feature-icon icon-purple">
            <img src="{{ asset('icons/brain.svg') }}" alt="">
        </div>
        <h3>AI Learning Assistant</h3>
        <p>Get academic support and explanations whenever you need them.</p>
    </article>

    <article class="feature-card">
        <div class="feature-icon icon-teal">
            <img src="{{ asset('icons/code-xml.svg') }}" alt="">
        </div>
        <h3>Interactive Coding Lab</h3>
        <p>Practice programming and develop your technical skills.</p>
    </article>

    <article class="feature-card">
        <div class="feature-icon icon-yellow">
            <img src="{{ asset('icons/file-text.svg') }}" alt="">
        </div>
        <h3>PDF Summarization</h3>
        <p>Transform lengthy documents into concise study materials.</p>
    </article>

    <article class="feature-card">
        <div class="feature-icon icon-violet">
            <img src="{{ asset('icons/calendar-days.svg') }}" alt="">
        </div>
        <h3>Personal Study Planner</h3>
        <p>Organize your tasks, deadlines and learning objectives.</p>
    </article>

    <article class="feature-card">
        <div class="feature-icon icon-green">
            <img src="{{ asset('icons/shield-check.svg') }}" alt="">
        </div>
        <h3>Secure Learning</h3>
        <p>Learn on a platform designed with security and privacy in mind.</p>
    </article>

</div>


</section>

@endsection
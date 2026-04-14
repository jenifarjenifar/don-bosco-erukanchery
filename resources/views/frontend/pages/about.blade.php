@extends('frontend.layouts.subpage')

@section('title', 'About St. Joseph School')

@section('content')

<div class="about-hero">
        <div class="container">
            <h1>🏫 About St. Joseph School</h1>
            <p>Affiliated with I.C.S.E. - Inspiring Excellence Since 2016</p>
        </div>
    </div>

    <div class="about-container">
        <div class="hero-section">
            <div class="logo-3d">
                <img src="{{ asset('frontend/images/logo.webp') }}" alt="St. Joseph School Logo">
            </div>
        </div>

        <div class="cards-container">
            <!-- Mission Card -->
            <div class="info-card">
                <div class="card-icon">🎯</div>
                <h3 class="card-title">Our Mission</h3>
                <p class="card-text">
                    St. Joseph School Bijnor is committed to providing an inclusive education to all,
                    irrespective of their religious beliefs, caste or creed. Established in 2016,
                    this unaided Christian minority institution is affiliated with the
                    <strong>Council for the Indian School Certificate</strong>.
                </p>
            </div>

            <!-- Education Philosophy Card -->
            <div class="info-card">
                <div class="card-icon">📚</div>
                <h3 class="card-title">Education Philosophy</h3>
                <p class="card-text">
                    Our primary aim is to provide a well-rounded education that enables students
                    to grow intellectually, spiritually, mentally, physically, culturally,
                    socially, and morally. We believe in nurturing every aspect of a child's development.
                </p>
            </div>

            <!-- School Motto Card -->
            <div class="info-card motto-card">
                <div class="card-icon">✨</div>
                <h3 class="card-title">Our Motto</h3>
                <div class="motto-text">"INSPIRE, EDUCATE, SERVE"</div>
                <p class="card-text motto-card-text-margin">
                    This encapsulates our philosophy of inspiring students to reach their full potential,
                    providing high-quality education, and encouraging service to others.
                </p>
            </div>

            <!-- Vision Card -->
            <div class="info-card">
                <div class="card-icon">🌟</div>
                <h3 class="card-title">Our Vision</h3>
                <p class="card-text">
                    To create a society free from prejudice, superstitions, and discrimination
                    based on sex, religion, caste, or economic status. We shape individuals who are
                    intellectually competent, morally sound, and psychologically integrated.
                </p>
            </div>

            <!-- Values Card -->
            <div class="info-card">
                <div class="card-icon">💎</div>
                <h3 class="card-title">Our Values</h3>
                <p class="card-text">
                    We firmly believe that human beings are a positive asset and a precious
                    national resource that needs to be nurtured with care and dynamism.
                    Our students are committed to justice, peace, and continuous growth.
                </p>
            </div>

            <!-- Excellence Card -->
            <div class="info-card">
                <div class="card-icon">🏆</div>
                <h3 class="card-title">Our Commitment</h3>
                <p class="card-text">
                    The school firmly believes that human beings are a positive asset and a precious national resource
                    that needs to be nurtured with care and dynamism. We are committed to the cause of justice and
                    peace,
                    and open to further growth in shaping tomorrow's leaders.
                </p>
            </div>

            <!-- School Image Card -->
            <div class="info-card school-image-card">
                <h3 class="card-title">Our Beautiful Campus</h3>
                <div class="school-image-3d">
                    <img src="{{ asset('frontend/images/SJS_img-min.png') }}" alt="St. Joseph School Campus">
                </div>
                <p class="card-text">
                    A modern educational facility designed to foster learning, creativity, and growth
                    in a safe and nurturing environment.
                </p>
            </div>
        </div>
    </div>

@endsection
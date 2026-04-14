@extends('frontend.layouts.subpage')

@section('title', 'Administration')

@section('content')

<div class="about-hero">
        <div class="container">
            <h1>🏫 Administration</h1>
            <p>Meet Our Dedicated Leadership Team</p>
        </div>
    </div>

    <div class="admin-container">
        <div class="hero-section">
            <div class="logo-3d">
                <img src="{{ asset('frontend/images/logo.webp') }}" alt="St. Joseph School Logo">
            </div>
        </div>

        <div class="admin-grid">

        </div>

        <div class="message-card">
            <div class="message-icon">🌟</div>
            <h2 class="message-title">Our Leadership Philosophy</h2>
            <p class="message-text">
                We celebrate the patron saint of our community and honor their legacy. It is a time for reflection,
                gratitude, and unity as we come together to celebrate our shared values and traditions. Let us take
                a moment to thank our patron saint for their guidance and blessings and renew our commitment to
                serving others and making the world a better place.
            </p>

            <div class="quote-box quote-box-blue">
                <p class="quote-text">
                    "The fear of the Lord is the beginning of wisdom, and knowledge of the Holy One is understanding."
                </p>
                <p class="quote-author">- Proverbs 9:10</p>
            </div>

            <p class="message-text message-text-margin">
                Our leadership is guided by divine wisdom and the pursuit of knowledge that serves humanity.
                We believe in nurturing minds and souls, fostering an environment where learning transcends
                textbooks and touches the very essence of human character.
            </p>

            <div class="quote-box quote-box-azure">
                <p class="quote-text">
                    "Trust in the Lord with all your heart and lean not on your own understanding; in all your ways
                    submit to him, and he will make your paths straight."
                </p>
                <p class="quote-author-azure">- Proverbs 3:5-6</p>
            </div>

            <p class="message-text">
                Whether you are attending a parade, mass, or simply spending time with loved ones, let us all
                embrace the spirit of service and spread joy and kindness wherever we go. Our commitment extends
                beyond education to the formation of compassionate leaders who will illuminate the world with
                wisdom and love.
            </p>
        </div>
    </div>

@endsection
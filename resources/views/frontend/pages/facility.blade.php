@extends('frontend.layouts.subpage')

@section('title', 'School Facilities')

@section('content')

<div class="about-hero">
        <div class="container">
            <h1>🏫 School Facilities</h1>
            <p>State-of-the-art infrastructure for comprehensive learning</p>
        </div>
    </div>

    <div class="facilities-container">
        <div class="facilities-card">
            <div class="facilities-grid">
                <div class="facility-card math delay-100" onclick="window.location.href='/maths-lab/'">
                    <div class="facility-inner">
                        <div class="facility-front">
                            <h2 class="facility-title">🔢 MATH LAB</h2>
                        </div>
                        <div class="facility-back">
                            <h3>Mathematics Laboratory</h3>
                            <p class="facility-desc">Interactive learning
                                environment for mathematical concepts</p>
                            <a href="/maths-lab/" class="facility-learn-btn"
                                onclick="event.stopPropagation()">Learn More</a>
                        </div>
                    </div>
                </div>

                <div class="facility-card bio delay-200" onclick="window.location.href='/biology-lab/'">
                    <div class="facility-inner">
                        <div class="facility-front">
                            <h2 class="facility-title">🧬 BIOLOGY LAB</h2>
                        </div>
                        <div class="facility-back">
                            <h3>Biology Laboratory</h3>
                            <p class="facility-desc">Modern equipment for life
                                sciences exploration</p>
                            <a href="/biology-lab/" class="facility-learn-btn"
                                onclick="event.stopPropagation()">Learn More</a>
                        </div>
                    </div>
                </div>

                <div class="facility-card chemistry delay-300"
                    onclick="window.location.href='/chemistry-lab/'">
                    <div class="facility-inner">
                        <div class="facility-front">
                            <h2 class="facility-title">⚗️ CHEMISTRY LAB</h2>
                        </div>
                        <div class="facility-back">
                            <h3>Chemistry Laboratory</h3>
                            <p class="facility-desc">Safe and well-equipped
                                chemistry experiments</p>
                            <a href="/chemistry-lab/" class="facility-learn-btn"
                                onclick="event.stopPropagation()">Learn More</a>
                        </div>
                    </div>
                </div>

                <div class="facility-card physics delay-400" onclick="window.location.href='/physics-lab/'">
                    <div class="facility-inner">
                        <div class="facility-front">
                            <h2 class="facility-title">⚛️ PHYSICS LAB</h2>
                        </div>
                        <div class="facility-back">
                            <h3>Physics Laboratory</h3>
                            <p class="facility-desc">Advanced apparatus for physics
                                demonstrations</p>
                            <a href="/physics-lab/" class="facility-learn-btn"
                                onclick="event.stopPropagation()">Learn More</a>
                        </div>
                    </div>
                </div>

                <div class="facility-card computer delay-500"
                    onclick="window.location.href='/computer-lab/'">
                    <div class="facility-inner">
                        <div class="facility-front">
                            <h2 class="facility-title">💻 COMPUTER LAB</h2>
                        </div>
                        <div class="facility-back">
                            <h3>Computer Laboratory</h3>
                            <p class="facility-desc">Latest technology for digital
                                literacy</p>
                            <a href="/computer-lab/" class="facility-learn-btn"
                                onclick="event.stopPropagation()">Learn More</a>
                        </div>
                    </div>
                </div>

                <div class="facility-card library delay-600" onclick="window.location.href='/library/'">
                    <div class="facility-inner">
                        <div class="facility-front">
                            <h2 class="facility-title">📚 LIBRARY</h2>
                        </div>
                        <div class="facility-back">
                            <h3>School Library</h3>
                            <p class="facility-desc">Extensive collection of books
                                and resources</p>
                            <a href="/library/" class="facility-learn-btn"
                                onclick="event.stopPropagation()">Learn More</a>
                        </div>
                    </div>
                </div>

                <div class="facility-card sports delay-700" onclick="window.location.href='/sports/'">
                    <div class="facility-inner">
                        <div class="facility-front">
                            <h2 class="facility-title">⚽ SPORTS</h2>
                        </div>
                        <div class="facility-back">
                            <h3>Sports Facilities</h3>
                            <p class="facility-desc">Comprehensive sports and
                                fitness facilities</p>
                            <a href="/sports/" class="facility-learn-btn"
                                onclick="event.stopPropagation()">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
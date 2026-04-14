@extends('frontend.layouts.subpage')

@section('title', $album->title)

@section('content')
<div class="page-title-area title-bg-eight">
    <div class="d-table">
        <div class="d-table-cell">
            <div class="container">
                <div class="title-item">
                    <h2>{{ $album->title }}</h2>
                    <ul>
                        <li>
                            <a href="{{ url('/') }}">Home</a>
                        </li>
                        <li>
                            <span>{{ $album->title }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="main-content">
    <!-- Gallery Section -->
    <section class="gallery-area py-5 bg-light">
        <div class="container">
            <div class="section-title text-center mb-5">
                <h2 class="fw-bold">{{ $album->title }}</h2>
                <p class="text-muted">Explore the moments captured in this album</p>
            </div>

            @php
                $hasFeatureImages = collect($subAlbums)->contains(fn($sub) => !empty($sub['feature_image']));
            @endphp

            {{-- CASE 1: Sub-albums with feature images --}}
            @if($hasFeatureImages)
                <div class="masonry-grid">
                    @foreach($subAlbums as $sub)
                        <div class="masonry-item">
                            <div class="flip-card">
                                <div class="flip-card-inner">
                                    <!-- FRONT -->
                                    <div class="flip-card-front">
                                        <img src="{{ !empty($sub['feature_image']) 
                                                    ? asset('storage/' . $sub['feature_image']) 
                                                    : '/frontend/assets/images/no-image.jpg' }}"
                                             alt="{{ $sub['title'] ?? '' }}" 
                                             class="album-img rounded-4">
                                        <div class="front-overlay">
                                            <h5 class="text-white fw-bold mb-0">{{ $sub['title'] ?? 'Untitled Album' }}</h5>
                                        </div>
                                    </div>

                                    <!-- BACK -->
                                    <div class="flip-card-back d-flex flex-column justify-content-center align-items-center">
                                        <h5 class="fw-bold text-white">{{ $sub['title'] ?? 'Untitled Album' }}</h5>
                                        <p class="text-white-50 mb-3">Click below to view gallery</p>
                                        <a href="{{ route('frontend.gallery.showSub', ['album' => $album->id, 'sub' => $loop->index]) }}" 
                                           class="btn btn-light btn-sm rounded-pill px-3">
                                            <i class="fa fa-images me-1"></i> View Album
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

            {{-- CASE 2: No feature images — show all subimages directly --}}
            @else
                @foreach($subAlbums as $sub)
                    <div class="mb-5">
                        @if(!empty($sub['title']))
                            <h4 class="fw-bold mb-4 text-center text-uppercase">{{ $sub['title'] }}</h4>
                        @endif
                        <div class="masonry-grid">
                            @foreach($sub['image'] as $img)
                                <div class="masonry-item">
                                    <div class="flip-card">
                                        <div class="flip-card-inner">
                                            <!-- FRONT -->
                                            <div class="flip-card-front">
                                                <img src="{{ asset('storage/' . $img) }}" 
                                                     alt="{{ $sub['title'] ?? '' }}" 
                                                     class="album-img rounded-4">
                                                <div class="front-overlay">
                                                    <i class="fa fa-search-plus text-white fs-3"></i>
                                                </div>
                                            </div>

                                            <!-- BACK -->
                                            <div class="flip-card-back d-flex flex-column justify-content-center align-items-center">
                                                <h5 class="fw-bold text-white mb-3">{{ $sub['title'] ?? 'View Image' }}</h5>
                                                <a href="{{ asset('storage/' . $img) }}" 
                                                   data-fslightbox="{{ $sub['title'] ?? 'album' }}" 
                                                   class="btn btn-light btn-sm rounded-pill px-3">
                                                    <i class="fa fa-expand me-1"></i> Open
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
        <br/>
    </section>
</div>
@endsection

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/fslightbox/3.4.1/index.min.js"></script>

<style>
/* ===== Masonry Grid ===== */
.masonry-grid {
    column-count: 4;
    column-gap: 1rem;
}
@media (max-width: 992px) { .masonry-grid { column-count: 3; } }
@media (max-width: 768px) { .masonry-grid { column-count: 2; } }
@media (max-width: 576px) { .masonry-grid { column-count: 1; } }

.masonry-item {
    break-inside: avoid;
    margin-bottom: 1rem;
}

/* ===== Flip Card ===== */
.flip-card {
    perspective: 1000px;
    height: 260px;
    border-radius: 20px;
}
.flip-card-inner {
    position: relative;
    width: 100%;
    height: 100%;
    transition: transform 0.8s;
    transform-style: preserve-3d;
    border-radius: 20px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}
.flip-card:hover .flip-card-inner {
    transform: rotateY(180deg);
}

.flip-card-front, .flip-card-back {
    position: absolute;
    width: 100%;
    height: 100%;
    border-radius: 20px;
    backface-visibility: hidden;
    overflow: hidden;
}

/* ===== Front ===== */
.album-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 20px;
    transition: transform 0.4s ease;
}
.flip-card:hover .album-img {
    transform: scale(1.1);
}
.front-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 20px;
    background: linear-gradient(to top, rgba(0,0,0,0.6), transparent);
    text-align: center;
}

/* ===== Back ===== */
.flip-card-back {
    background: linear-gradient(135deg, #07294d, #6610f2);
    color: #fff;
    transform: rotateY(180deg);
    text-align: center;
    padding: 1.5rem;
}
.flip-card-back h5 { font-size: 1.05rem; }
.flip-card-back a.btn {
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

/* ===== Responsive ===== */
@media (max-width: 768px) {
    .flip-card { height: 220px; }
}
</style>
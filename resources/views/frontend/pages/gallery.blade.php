@extends('frontend.layouts.subpage')

@section('title', 'Gallery')

@section('content')
<div style="margin-top:80px;">
<section class="gallery-area py-5 bg-light">
    <div class="container">
        <div class="section-title text-center mb-5">
            <h2 class="fw-bold">Gallery by Academic Year</h2>
            <p class="text-muted">Browse beautiful flip-cards arranged in a dynamic masonry layout</p>
        </div>

        @php
            $groupedAlbums = $albums->groupBy('academic_year');
        @endphp

        @forelse($groupedAlbums as $year => $yearAlbums)
            <div class="year-section mb-5">
                <h3 class="fw-bold text-primary border-start border-4 border-primary ps-3 mb-4">{{ $year }}</h3>

                <div class="masonry-grid">
                    @foreach($yearAlbums as $album)
                        <div class="masonry-item">
                            <div class="flip-card">
                                <div class="flip-card-inner">
                                    <!-- FRONT -->
                                    <div class="flip-card-front">
                                        <img src="{{ asset('storage/' . $album->main_image) }}" 
                                             alt="{{ $album->title }}" 
                                             class="album-img rounded-4"
                                             onerror="this.onerror=null;this.src='{{ asset('frontend/images/noimage.jpg') }}';">
                                        <div class="front-overlay">
                                            <h3 class="text-white fw-bold mb-0" style="color: white;">{{ $album->title }}</h3>
                                        </div>
                                    </div>

                                    <!-- BACK -->
                                    <div class="flip-card-back d-flex flex-column justify-content-center align-items-center">
                                        <h3 class="fw-bold text-white">{{ $album->title }}</h3>
                                        <a href="{{ route('frontend.gallery.show', $album->id) }}" class="btn btn-light btn-sm rounded-pill px-3">
                                            <i class="fa fa-images me-1"></i> View Album
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <br/>
            </div>
        @empty
            <p class="text-center text-muted">No albums found.</p>
        @endforelse
    </div>
</section>

<style>
/* ============ Masonry Grid ============ */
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

/* ============ Flip Card Core ============ */
.flip-card {
    perspective: 1000px;
    height: 280px;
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

/* ============ Front ============ */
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

/* ============ Back ============ */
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

/* ============ Responsive Heights ============ */
@media (max-width: 768px) {
    .flip-card { height: 240px; }
}
</style>
</div>
@endsection
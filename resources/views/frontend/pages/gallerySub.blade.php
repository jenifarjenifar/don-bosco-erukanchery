@extends('frontend.layouts.subpage')

@section('title', $subAlbum['title'] ?? 'Sub Album')

@section('content')
<div style="margin-top:80px;">
<div class="main-content">
    <!-- Masonry Gallery -->
    <section class="gallery-area py-5 bg-light">
        <div class="container">
            <div class="section-title text-center mb-5">
                <h2 class="fw-bold text-primary">{{ $subAlbum['title'] ?? 'Sub Album' }}</h2>
                <p class="text-muted">Captured moments from this event</p>
            </div>

            <!-- Masonry grid -->
            <div class="masonry-grid">
                @foreach($subAlbum['image'] as $img)
                    <div class="masonry-item">
                        <a href="{{ asset('storage/' . $img) }}" data-fslightbox="gallery-{{ $album->id }}">
                            <div class="gallery-item">
                                <img src="{{ asset('storage/' . $img) }}" 
                                     alt="{{ $subAlbum['title'] ?? '' }}" 
                                     class="img-fluid w-100 rounded-4 shadow-sm">
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
            <br/>
            <div class="text-center mt-5">
                <a href="{{ route('frontend.gallery.show', $album->id) }}" 
                   class="btn btn-primary btn-sm rounded-pill px-3">
                    <i class="fa fa-arrow-left me-2"></i> Back to Album
                </a>
            </div>
            <br/>
        </div>
    </section>
</div>
</div>
@endsection

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

<style>
    .masonry-grid {
        column-count: 4;
        column-gap: 1.2rem;
    }

    @media (max-width: 1200px) {
        .masonry-grid { column-count: 3; }
    }
    @media (max-width: 768px) {
        .masonry-grid { column-count: 2; }
    }
    @media (max-width: 576px) {
        .masonry-grid { column-count: 1; }
    }

    .masonry-item {
        break-inside: avoid;
        margin-bottom: 1.2rem;
    }

    .gallery-item {
        position: relative;
        overflow: hidden;
        border-radius: 15px;
        transition: all 0.4s ease;
        cursor: pointer;
        background: #fff;
    }

    .gallery-item img {
        width: 100%;
        display: block;
        transition: transform 0.5s ease, filter 0.5s ease;
    }

    .gallery-item:hover img {
        transform: scale(1.08);
        filter: brightness(0.9);
    }

    .overlay {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .gallery-item:hover .overlay {
        opacity: 1;
    }

    .overlay i {
        transition: transform 0.3s ease;
    }

    .gallery-item:hover .overlay i {
        transform: scale(1.2);
    }

    .btn-outline-primary {
        border: 2px solid #0d6efd;
        transition: all 0.3s ease;
    }

    .btn-outline-primary:hover {
        background-color: #0d6efd;
        color: #fff;
    }
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/fslightbox/3.4.1/index.min.js" defer></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    if (typeof refreshFsLightbox === 'function') {
        refreshFsLightbox();
    } else {
        const checkFs = setInterval(() => {
            if (typeof refreshFsLightbox === 'function') {
                refreshFsLightbox();
                clearInterval(checkFs);
            }
        }, 300);
    }
});
</script>
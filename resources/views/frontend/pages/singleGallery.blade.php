@extends('frontend.layouts.subpage')
@section('title', $galleryItem->title)
@section('content')
    <div class="main-content">

        <div class="page-title-area title-bg-eight">
            <div class="d-table">
                <div class="d-table-cell">
                    <div class="container">
                        <div class="title-item">
                            <h2>{{ $galleryItem->title }}</h2>
                            <ul>
                                <li>
                                    <a href="{{ url('/') }}">Home</a>
                                </li>
                                <li class="active"><span> Gallery</span></li>
                                <li><a href="{{ route('frontend.pages.gallery') }}">Photo
                                        Gallery</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="contact-info-area pt-100 pb-70">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="d-flex justify-content-end mb-3">
                        <button class="common-btn" onclick="window.history.back()">Go Back</button>
                    </div>
                    <h4>{{ $galleryItem->title }}</h4>
                    <p>{{ $galleryItem->description }}</p>
                    <p><small>{{ \Carbon\Carbon::parse($galleryItem->publish_date)->format('d M, Y') }}</small></p>

                    <!-- Gallery Section -->
                    <div class="container pt-20 pb-20">
                        <div class="row gallery">
                            @foreach ($galleryImages as $image)
                                <div class="col-md-3 col-xs-6">
                                    <a href="{{ asset('storage/' . $image->path) }}" data-fancybox="gallery"
                                        data-caption="{{ $image->title }}">
                                        <figure>
                                            <img class="img-fluid" src="{{ asset('storage/' . $image->path) }}"
                                                alt="{{ $image->title }}">
                                        </figure>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
<!-- Include Magnific Popup CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css" />


<!-- Include jQuery and Magnific Popup JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>

<script>
    $(document).ready(function () {
        // Initialize Magnific Popup
        $('.gallery').magnificPopup({
            delegate: 'a', // Child items selector, by clicking on it the popup will open
            type: 'image',
            gallery: {
                enabled: true // Enable gallery mode
            }
        });
    });
</script>
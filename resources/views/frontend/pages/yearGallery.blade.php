@extends('frontend.layouts.subpage')
@section('title', 'Gallery - ' . $year)
@section('content')
    <div class="main-content">


        <div class="page-title-area title-bg-eight">
            <div class="d-table">
                <div class="d-table-cell">
                    <div class="container">
                        <div class="title-item">
                            <h2>Academic Year {{ $year }}</h2>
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
                    <div class="row">
                        @foreach ($galleriesWithRandomImage as $item)
                            @if (!empty($item['media']))
                                <div class="col-md-4 col-sm-6 mb-4 d-flex justify-content-center">
                                    <div class="">
                                        <h4 class="">{{ $item['title'] }}</h4>
                                        <a href="{{ route('gallery.show', $item['slug']) }}">
                                            <img src="{{ $item['media']->url }}" alt="{{ $item['title'] }}"
                                                class="img-fluid">
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="col-md-4 col-sm-6 mb-4 d-flex justify-content-center">
                                    <div class="">
                                        <a href="{{ route('gallery.show', $item['slug']) }}">
                                            <img src="{{ asset('assets/img/default-image.jpg') }}"
                                                alt="{{ $item['title'] }}" class="img-fluid">
                                        </a>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
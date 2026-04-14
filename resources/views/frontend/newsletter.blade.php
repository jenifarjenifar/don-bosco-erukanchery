@extends('frontend.layouts.subpage')

@section('title', 'Newsletters')

@section('content')
    <style>
        .newsletter-card {
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            position: relative;
        }

        .newsletter-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .newsletter-thumbnail {
            height: 180px;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .newsletter-thumbnail::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.2), rgba(0, 0, 0, 0.5));
            opacity: 0.4;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }

        .newsletter-body {
            padding: 15px 18px 18px;
        }

        .newsletter-body h5 {
            font-weight: 600;
            color: #222;
            margin-bottom: 6px;
        }

        .newsletter-meta {
            font-size: 0.9rem;
            color: #666;
        }

        .newsletter-meta i {
            color: #007bff;
        }

        .newsletter-footer {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 10px 18px 15px;
        }

        .newsletter-footer a {
            background: #007bff;
            color: #fff;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .newsletter-footer a:hover {
            background: #0056b3;
            transform: scale(1.1);
        }

        .pdf-icon-overlay {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 50%;
            padding: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .pdf-icon-overlay i {
            font-size: 20px;
            color: #dc3545;
        }

        @media (max-width: 768px) {
            .newsletter-thumbnail {
                height: 150px;
            }
        }
    </style>

    <section class="hero-wrap hero-wrap-2" style="background-image: url('/frontend/images/bg_1.jpg');">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text align-items-center justify-content-center">
                <div class="col-md-9 ftco-animate text-center">
                    <h1 class="mb-2 bread">Newsletters</h1>
                    <p class="breadcrumbs">
                        <span class="mr-2"><a href="{{ url('/') }}">Home <i class="ion-ios-arrow-forward"></i></a></span>
                        <span>Newsletters <i class="ion-ios-arrow-forward"></i></span>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section bg-light">
        <div class="container">
            <h3 class="text-center mb-4 mt-3">Latest Newsletters</h3>
            <div class="row">
                @forelse($newsletters as $newsletter)
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="newsletter-card">
                            {{-- Thumbnail Preview --}}
                            <div class="newsletter-thumbnail"
                                style="background-image: url(
                                    @if($newsletter->thumbnail ?? false)
                                        '{{ asset('storage/' . $newsletter->thumbnail) }}'
                                    @else
                                        '{{ asset('frontend/images/nopreview.png') }}'
                                    @endif
                                );">
                            </div>

                            {{-- Content --}}
                            <div class="newsletter-body">
                                <h5>{{ $newsletter->title }}</h5>
                                <p class="newsletter-meta mb-0">
                                    <i class="fa fa-calendar me-1"></i>
                                    {{ \Carbon\Carbon::parse($newsletter->date)->format('d M Y') }}
                                    &nbsp;&nbsp;
                                    <i class="fa fa-user me-1"></i>
                                    {{ $newsletter->author }}
                                </p>
                            </div>

                            {{-- Footer / Action --}}
                            <div class="newsletter-footer">
                                @if ($newsletter->file)
                                    <a href="{{ asset('storage/' . $newsletter->file) }}" target="_blank" download title="Download PDF">
                                        <i class="fa fa-download"></i>
                                    </a>
                                @elseif($newsletter->url)
                                    <a href="{{ $newsletter->url }}" target="_blank" title="View Online">
                                        <i class="fa fa-external-link"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">No newsletters available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
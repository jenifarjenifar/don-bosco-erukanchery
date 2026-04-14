@extends('frontend.layouts.subpage')
@section('title', 'Video Gallery')

@section('content')
<div style="margin-top:80px;">
    <div class="contact-info-area pt-20 pb-20">
        <div class="container">

            @if (!empty($videos) && count($videos) > 0)
                <div class="row g-4">

                    @foreach ($videos as $video)
                        @php
                            $videoId = $video['id']['videoId'] ?? null;
                            $title = $video['snippet']['title'] ?? 'Untitled Video';
                            $desc = $video['snippet']['description'] ?? '';
                        @endphp

                        @if ($videoId)
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="card video-card shadow-sm border-0 h-100">
                                    <div class="video-container">
                                        <iframe 
                                            src="https://www.youtube.com/embed/{{ $videoId }}" 
                                            allowfullscreen>
                                        </iframe>
                                    </div>
                                    
                                    <div class="card-body text-center">
                                        <h6 class="fw-semibold mb-1">{{ Str::limit($title, 50) }}</h6>
                                        <p class="text-muted small">{{ Str::limit($desc, 80) }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <p>No videos available at the moment.</p>
                </div>
            @endif
        </div>
    </div>
</div>
</div>
<style>
    .video-card {
        transition: transform .3s, box-shadow .3s;
        border-radius: 10px;
    }

    .video-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    }

    .video-container {
        position: relative;
        width: 100%;
        padding-bottom: 56.25%;
        overflow: hidden;
        border-radius: 10px 10px 0 0;
    }

    .video-container iframe {
        position: absolute;
        width: 100%;
        height: 100%;
        border: 0;
    }
</style>
@endsection
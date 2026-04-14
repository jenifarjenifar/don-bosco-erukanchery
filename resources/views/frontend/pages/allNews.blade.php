@extends('frontend.layouts.subpage')
@section('title', 'All Latest News')
@section('content')

<style>
    .page-header-section {
        padding: 80px 0 60px;
        margin-top: 40px;
        text-align: center;
        color: white;
    }
    
    .page-header-section h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 10px;
        color: black;
    }
    
    .page-header-section p {
        font-size: 1.1rem;
        opacity: 0.95;
        margin: 0;
    }
    
    .news-cards-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 60px 15px;
    }
    
    .news-cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 30px;
        margin-bottom: 50px;
    }
    
    .news-card {
        background: #ffffff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    
    .news-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }
    
    .news-card-image-wrapper {
        width: 100%;
        height: 220px;
        overflow: hidden;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .news-card-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    
    .news-card:hover .news-card-image {
        transform: scale(1.1);
    }
    
    .news-card-body {
        padding: 25px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    
    .news-card-date {
        color: #667eea;
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .news-card-title {
        font-size: 1.3rem;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 15px;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .news-card-title a {
        color: #2d3748;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .news-card-title a:hover {
        color: #667eea;
    }
    
    .news-card-description {
        color: #555;
        line-height: 1.7;
        margin-bottom: 20px;
        flex-grow: 1;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .news-card-footer {
        margin-top: auto;
    }
    
    .news-read-more {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #667eea;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .news-read-more:hover {
        color: #764ba2;
        gap: 12px;
    }
    
    .news-read-more i {
        transition: transform 0.3s ease;
    }
    
    .news-read-more:hover i {
        transform: translateX(5px);
    }
    
    .pagination-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 50px;
        padding: 0 15px;
    }
    
    .pagination-wrapper .pagination {
        display: flex;
        list-style: none;
        padding: 0;
        margin: 0;
        gap: 10px;
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .pagination-wrapper .pagination li {
        display: inline-block;
    }
    
    .pagination-wrapper .pagination a,
    .pagination-wrapper .pagination span {
        display: inline-block;
        padding: 10px 15px;
        border-radius: 8px;
        text-decoration: none;
        color: #667eea;
        background: #ffffff;
        border: 2px solid #e2e8f0;
        transition: all 0.3s ease;
        font-weight: 500;
        min-width: 40px;
        text-align: center;
    }
    
    .pagination-wrapper .pagination a:hover {
        background: #667eea;
        color: #ffffff;
        border-color: #667eea;
    }
    
    .pagination-wrapper .pagination .active span,
    .pagination-wrapper .pagination .page-item.active .page-link {
        background: #667eea;
        color: #ffffff;
        border-color: #667eea;
    }
    
    .pagination-wrapper .pagination .disabled span,
    .pagination-wrapper .pagination .page-item.disabled .page-link {
        opacity: 0.5;
        cursor: not-allowed;
        pointer-events: none;
    }
    
    @media (max-width: 768px) {
        .page-header-section {
            padding: 60px 0 40px;
            margin-top: 70px;
        }
        
        .page-header-section h1 {
            font-size: 2rem;
        }
        
        .page-header-section p {
            font-size: 1rem;
        }
        
        .news-cards-container {
            padding: 40px 15px;
        }
        
        .news-cards-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .news-card-image-wrapper {
            height: 200px;
        }
        
        .news-card-body {
            padding: 20px;
        }
    }
</style>

<!-- Page Header Section -->
<div class="page-header-section">
    <div class="container">
        <h1>Latest News & Events</h1>
        <p>Stay updated with the latest happenings and announcements from our school</p>
    </div>
</div>

<!-- News Cards Section -->
<div class="news-cards-container">
    <div class="news-cards-grid">
        @forelse($latestNews as $news)
            <div class="news-card">
                <div class="news-card-image-wrapper">
                    @if(!empty($news->image))
                        <img src="{{ Storage::disk('public')->url($news->image) }}" alt="{{ $news->title }}" class="news-card-image">
                    @else
                        <img src="{{ asset('frontend/assets/images/news-events/default-news.jpg') }}" alt="{{ $news->title }}" class="news-card-image">
                    @endif
                </div>
                <div class="news-card-body">
                    <div class="news-card-date">
                        <i class="bx bx-calendar"></i>
                        @php
                            $newsDate = $news->date ?? $news->created_at;
                            if (is_string($newsDate)) {
                                $newsDate = \Carbon\Carbon::parse($newsDate);
                            }
                        @endphp
                        {{ $newsDate->format('d M Y') }}
                    </div>
                    <h3 class="news-card-title">
                        <a href="{{ route('frontend.news', ['slug' => $news->slug]) }}">
                            {{ $news->title }}
                        </a>
                    </h3>
                    <p class="news-card-description">
                        {{ strip_tags(Str::limit($news->description, 120)) }}
                    </p>
                    <div class="news-card-footer">
                        <a href="{{ route('frontend.news', ['slug' => $news->slug]) }}" class="news-read-more">
                            Read More <i class="bx bx-right-arrow-alt"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center" style="grid-column: 1 / -1;">
                <p style="font-size: 1.2rem; color: #666; padding: 40px;">No news available at the moment.</p>
            </div>
        @endforelse
    </div>
    
    @if($latestNews->hasPages())
        <div class="pagination-wrapper">
            {{ $latestNews->links() }}
        </div>
    @endif
</div>
</div>
@endsection

@extends('frontend.layouts.subpage')
@section('title', 'All Flash News')
@section('content')

<style>
    .news-header {
        text-align: center;
        padding: 20px 20px 20px;
        color: black;
        border-radius: 0 0 50px 50px;
    }
    
    .news-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .news-header p {
        font-size: 1.1rem;
        opacity: 0.95;
    }
    
    .table-container {
        max-width: 1400px;
        margin: 0 auto 60px;
    }
    
    .news-table {
        width: 100%;
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        border-collapse: separate;
        border-spacing: 0;
    }
    
    .news-table thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .news-table thead th {
        padding: 20px 25px;
        text-align: left;
        font-weight: 600;
        font-size: 1.1rem;
        letter-spacing: 0.5px;
        border: none;
    }
    
    .news-table tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .news-table tbody tr:hover {
        background: linear-gradient(to right, #f8f9ff, #faf8ff);
        transform: scale(1.01);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.1);
    }
    
    .news-table tbody tr:last-child {
        border-bottom: none;
    }
    
    .news-table tbody td {
        padding: 25px;
        vertical-align: top;
        border: none;
    }
    
    .news-title {
        font-weight: 600;
        font-size: 1.1rem;
        color: #2d3748;
        margin-bottom: 5px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .news-icon {
        display: inline-block;
        width: 30px;
        height: 30px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }
    
    .news-description-cell {
        color: #555;
        line-height: 1.7;
        max-width: 600px;
    }
    
    .news-date-cell {
        color: #667eea;
        font-weight: 600;
        white-space: nowrap;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    @media (max-width: 768px) {
        .news-header h1 {
            font-size: 2rem;
        }
        
        .news-table thead th,
        .news-table tbody td {
            padding: 15px;
            font-size: 0.9rem;
        }
        
        .news-title {
            font-size: 1rem;
        }
    }
</style>

<div class="news-header">
    <h1>📰 Flash News</h1>
    <p>Stay up to date with what's happening at Don Bosco Matric Hr. Sec. School, Redhills, Tamil Nadu</p>
</div>

<div class="table-container">
    <table class="news-table">
        <thead>
            <tr>
                <th style="width: 10%;">S.No</th>
                <th style="width: 35%;">Title</th>
                <th style="width: 45%;">Description</th>
                <th style="width: 20%;">Date</th>
                <th style="width: 10%;">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($latestNews as $news)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <div class="news-title">
                        <span class="news-icon">📢</span>
                        {{ $news->title }}
                    </div>
                </td>
                <td>
                    <div class="news-description-cell">
                        {{ strip_tags(Str::limit($news->description, 150)) }}
                    </div>
                </td>
                <td>
                    <div class="news-date-cell">
                        {{ \Carbon\Carbon::parse($news->date)->format('d/m/Y') }}
                    </div>
                </td>
                <td>
                    <a href="{{ route('frontend.news', ['slug' => $news->slug]) }}" class="news-read-more text-blue-600 font-medium hover:underline">
                        <i class="fas fa-eye"></i>
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
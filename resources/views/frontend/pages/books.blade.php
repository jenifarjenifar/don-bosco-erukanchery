@extends('frontend.layouts.subpage')

@section('title', 'Books & Resources')

@section('content')

<div class="about-hero">
    <div class="container">
        <h1>📚 Books & Resources</h1>
        <p>Access academic materials and study resources</p>
    </div>
</div>
<div class="books-container">
    <div class="books-card">
        <div class="books-image">
            <img src="{{ asset('frontend/images/books.webp') }}" alt="Books & Resources">
        </div>

        <div class="books-content">
            @if($books->count() > 0)
                <div class="books-grid">
                    @foreach($books as $book)
                        <div class="book-card">
                            <div class="book-cover-wrapper">
                                @if($book->image)
                                    <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" class="book-cover">
                                @else
                                    <div class="book-cover-placeholder">
                                        <i class="fas fa-book"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="book-info">
                                <h3 class="book-title">{{ $book->title }}</h3>
                                @if($book->description)
                                    <p class="book-description">{{ Str::limit($book->description, 120) }}</p>
                                @endif
                                <div class="book-actions">
                                    @if(!empty($book->file) && is_array($book->file))
                                        @foreach($book->file as $file)
                                            @php
                                                $fileExtension = strtolower(pathinfo(basename($file), PATHINFO_EXTENSION));
                                                $canView = in_array($fileExtension, ['pdf', 'txt', 'epub']);
                                            @endphp
                                            <div class="book-file-actions">
                                                @if($canView)
                                                    <a href="{{ asset('storage/' . $file) }}" target="_blank" class="book-view-btn">
                                                        <i class="fas fa-eye"></i> View
                                                        <span class="file-type">({{ strtoupper($fileExtension) }})</span>
                                                    </a>
                                                @endif
                                                <a href="{{ asset('storage/' . $file) }}" download class="book-download-btn">
                                                    <i class="fas fa-download"></i> Download
                                                    <span class="file-type">({{ strtoupper($fileExtension) }})</span>
                                                </a>
                                            </div>
                                        @endforeach
                                    @endif
                                    @if($book->url)
                                        <a href="{{ $book->url }}" target="_blank" class="book-external-btn">
                                            <i class="fas fa-external-link-alt"></i> Visit Link
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="no-books">
                    <h3>📚 No book sections available</h3>
                    <p>Please check back later for updates.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<style>
    /* Books Grid Styles */
    .books-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 30px;
        padding: 30px 0;
    }

    .book-card {
        background: #fff;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        border: 2px solid transparent;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .book-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 30px rgba(0, 81, 131, 0.25);
        border-color: #005183;
    }

    .book-cover-wrapper {
        width: 100%;
        height: 250px;
        margin-bottom: 20px;
        border-radius: 12px;
        overflow: hidden;
        background: linear-gradient(135deg, #f5f5f5 0%, #e0e0e0 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .book-cover {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .book-card:hover .book-cover {
        transform: scale(1.05);
    }

    .book-cover-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #005183 0%, #003d5c 100%);
    }

    .book-cover-placeholder i {
        font-size: 80px;
        color: #fff;
        opacity: 0.7;
    }

    .book-info {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .book-title {
        font-size: 20px;
        font-weight: 600;
        color: #212529;
        margin-bottom: 12px;
        line-height: 1.4;
    }

    .book-description {
        font-size: 14px;
        color: #6c757d;
        line-height: 1.6;
        margin-bottom: 20px;
        flex-grow: 1;
    }

    .book-actions {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-top: auto;
    }

    .book-file-actions {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .book-view-btn,
    .book-download-btn,
    .book-external-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 20px;
        color: #fff;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 500;
        font-size: 14px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        width: 100%;
    }

    .book-view-btn {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    }

    .book-view-btn:hover {
        background: linear-gradient(135deg, #34ce57 0%, #2dd4aa 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        color: #fff;
    }

    .book-download-btn {
        background: linear-gradient(135deg, #005183 0%, #003d5c 100%);
    }

    .book-download-btn:hover {
        background: linear-gradient(135deg, #0066a3 0%, #004d73 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 81, 131, 0.3);
        color: #fff;
    }

    .book-external-btn {
        background: linear-gradient(135deg, #6f42c1 0%, #5a32a3 100%);
    }

    .book-external-btn:hover {
        background: linear-gradient(135deg, #7d4cdb 0%, #6b3db3 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(111, 66, 193, 0.3);
        color: #fff;
    }

    .book-view-btn i,
    .book-download-btn i,
    .book-external-btn i {
        font-size: 16px;
    }

    .file-type {
        font-size: 12px;
        opacity: 0.9;
        font-weight: 400;
    }

    .no-books {
        text-align: center;
        padding: 60px 20px;
        background: #f8f9fa;
        border-radius: 12px;
        border: 2px dashed #dee2e6;
    }

    .no-books h3 {
        font-size: 24px;
        color: #495057;
        margin-bottom: 15px;
    }

    .no-books p {
        font-size: 16px;
        color: #6c757d;
        margin: 0;
    }

    @media (max-width: 768px) {
        .books-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            padding: 20px 0;
        }

        .book-card {
            padding: 20px;
        }

        .book-cover-wrapper {
            height: 200px;
        }

        .book-title {
            font-size: 18px;
        }

        .book-view-btn,
        .book-download-btn,
        .book-external-btn {
            padding: 10px 16px;
            font-size: 13px;
        }
    }

    @media (max-width: 480px) {
        .books-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection
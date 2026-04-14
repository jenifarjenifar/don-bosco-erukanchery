@extends('frontend.layouts.subpage')

@section('title', 'Student Handbook')

@section('content')

<div class="about-hero">
    <div class="container">
        <h1>🏫 Student Handbook</h1>
        <p>Essential guides and resources for students</p>
    </div>
</div>

<div class="handbook-container">
    <div class="handbook-card">
        <div class="handbook-image">
            <img src="{{ asset('frontend/images/handbook.webp') }}" alt="Student Handbooks">
        </div>

        <div class="handbook-content">
            @if($handbooks->count() > 0)
                <div class="handbooks-grid">
                    @foreach($handbooks as $handbook)
                        <div class="handbook-item-card">
                            <div class="handbook-item-icon">
                                <i class="fas fa-book"></i>
                            </div>
                            <div class="handbook-item-body">
                                <h3 class="handbook-item-title">{{ $handbook->title }}</h3>
                                @if($handbook->description)
                                    <p class="handbook-item-description">{{ Str::limit($handbook->description, 150) }}</p>
                                @endif
                                <div class="handbook-item-files">
                                    @if(!empty($handbook->file) && is_array($handbook->file))
                                        @foreach($handbook->file as $file)
                                            @php
                                                $fileName = basename($file);
                                                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                                                $filePath = asset('storage/' . $file);
                                                $canView = in_array($fileExtension, ['pdf', 'xlsx', 'xls', 'csv', 'doc', 'docx', 'txt']);
                                            @endphp
                                            <div class="handbook-file-actions">
                                                @if($canView)
                                                    <a href="{{ $filePath }}" target="_blank" class="handbook-view-btn">
                                                        <i class="fas fa-eye"></i> View
                                                        <span class="file-type">({{ strtoupper($fileExtension) }})</span>
                                                    </a>
                                                @endif
                                                <a href="{{ $filePath }}" download class="handbook-download-btn">
                                                    <i class="fas fa-download"></i> Download
                                                    <span class="file-type">({{ strtoupper($fileExtension) }})</span>
                                                </a>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="no-handbooks">
                    <h3>📚 No handbooks available</h3>
                    <p>Student handbooks will be available here soon. Please check back later.</p>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection

@section('scripts')
<style>
    /* Handbook Grid Styles */
    .handbooks-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 25px;
        padding: 20px 0;
    }

    .handbook-item-card {
        background: #fff;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        border: 1px solid #e0e0e0;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .handbook-item-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 25px rgba(0, 81, 131, 0.2);
        border-color: #005183;
    }

    .handbook-item-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #005183 0%, #003d5c 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        box-shadow: 0 4px 10px rgba(0, 81, 131, 0.3);
    }

    .handbook-item-icon i {
        font-size: 28px;
        color: #fff;
    }

    .handbook-item-body {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .handbook-item-title {
        font-size: 20px;
        font-weight: 600;
        color: #212529;
        margin-bottom: 12px;
        line-height: 1.4;
    }

    .handbook-item-description {
        font-size: 14px;
        color: #6c757d;
        line-height: 1.6;
        margin-bottom: 20px;
        flex-grow: 1;
    }

    .handbook-item-files {
        display: flex;
        flex-direction: column;
        gap: 15px;
        margin-top: auto;
    }

    .handbook-file-actions {
        display: flex;
        flex-direction: column;
        gap: 10px;
        width: 100%;
    }

    .handbook-view-btn,
    .handbook-download-btn {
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

    .handbook-view-btn {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    }

    .handbook-view-btn:hover {
        background: linear-gradient(135deg, #34ce57 0%, #2dd4aa 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        color: #fff;
    }

    .handbook-download-btn {
        background: linear-gradient(135deg, #005183 0%, #003d5c 100%);
    }

    .handbook-download-btn:hover {
        background: linear-gradient(135deg, #0066a3 0%, #004d73 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 81, 131, 0.3);
        color: #fff;
    }

    .handbook-view-btn i,
    .handbook-download-btn i {
        font-size: 16px;
    }

    .file-type {
        font-size: 12px;
        opacity: 0.9;
        font-weight: 400;
    }

    .no-handbooks {
        text-align: center;
        padding: 60px 20px;
        background: #f8f9fa;
        border-radius: 12px;
        border: 2px dashed #dee2e6;
    }

    .no-handbooks h3 {
        font-size: 24px;
        color: #495057;
        margin-bottom: 15px;
    }

    .no-handbooks p {
        font-size: 16px;
        color: #6c757d;
        margin: 0;
    }

    @media (max-width: 768px) {
        .handbooks-grid {
            grid-template-columns: 1fr;
            gap: 20px;
            padding: 15px 0;
        }

        .handbook-item-card {
            padding: 20px;
        }

        .handbook-item-title {
            font-size: 18px;
        }

        .handbook-item-icon {
            width: 50px;
            height: 50px;
        }

        .handbook-item-icon i {
            font-size: 24px;
        }

        .handbook-view-btn,
        .handbook-download-btn {
            padding: 10px 16px;
            font-size: 13px;
        }
    }
</style>
@endsection
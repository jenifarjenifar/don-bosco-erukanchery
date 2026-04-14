@extends('frontend.layouts.subpage')

@section('title', 'School Toppers')

@section('content')

<div class="about-hero">
    <div class="container">
        <h1>🏆 School Toppers</h1>
        <p>Celebrating academic excellence and achievements</p>
    </div>
</div>

<div class="toppers-container">
        <div class="toppers-card">
            <div class="toppers-image">
                <img src="{{ asset('frontend/images/toppers.webp') }}" alt="School Toppers">
            </div>

            <div class="toppers-content">
                @if($toppers->count() > 0)
                    <div class="toppers-grid">
                        @foreach($toppers as $topper)
                            <div class="topper-card">
                                <div class="topper-image-wrapper">
                                    @if(!empty($topper->image) && is_array($topper->image) && count($topper->image) > 0)
                                        <img src="{{ asset('storage/' . $topper->image[0]) }}" alt="{{ $topper->name }}" class="topper-photo">
                                    @else
                                        <img src="{{ asset('frontend/images/default-staff.jpg') }}" alt="{{ $topper->name }}" class="topper-photo">
                                    @endif
                                    <div class="topper-badge">
                                        <i class="fas fa-trophy"></i>
                                    </div>
                                </div>
                                <div class="topper-info">
                                    <h3 class="topper-name">{{ $topper->name }}</h3>
                                    <div class="topper-details">
                                        <span class="topper-class">
                                            <i class="fas fa-graduation-cap"></i> {{ $topper->class }}
                                        </span>
                                        <span class="topper-percentage">
                                            <i class="fas fa-star"></i> {{ $topper->percentage }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="no-toppers">
                        <h3>🏆 No toppers data available</h3>
                        <p>Please check back later for updates.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<style>
    /* Toppers Grid Styles */
    .toppers-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 30px;
        padding: 30px 0;
    }

    .topper-card {
        background: #fff;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        border: 2px solid transparent;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .topper-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, #005183 0%, #003d5c 100%);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .topper-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 30px rgba(0, 81, 131, 0.25);
        border-color: #005183;
    }

    .topper-card:hover::before {
        transform: scaleX(1);
    }

    .topper-image-wrapper {
        position: relative;
        width: 150px;
        height: 150px;
        margin: 0 auto 20px;
    }

    .topper-photo {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #005183;
        box-shadow: 0 4px 15px rgba(0, 81, 131, 0.3);
        transition: all 0.3s ease;
    }

    .topper-card:hover .topper-photo {
        transform: scale(1.05);
        border-color: #0066a3;
        box-shadow: 0 6px 20px rgba(0, 81, 131, 0.4);
    }

    .topper-badge {
        position: absolute;
        bottom: 5px;
        right: 5px;
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(255, 215, 0, 0.4);
        border: 3px solid #fff;
    }

    .topper-badge i {
        font-size: 20px;
        color: #005183;
    }

    .topper-info {
        margin-top: 15px;
    }

    .topper-name {
        font-size: 20px;
        font-weight: 600;
        color: #fff;
        margin-bottom: 15px;
        line-height: 1.3;
    }

    .topper-details {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .topper-class,
    .topper-percentage {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 8px 15px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 500;
    }

    .topper-class {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        color: #005183;
    }

    .topper-percentage {
        background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
        color: #e65100;
    }

    .topper-class i,
    .topper-percentage i {
        font-size: 16px;
    }

    .no-toppers {
        text-align: center;
        padding: 60px 20px;
        background: #f8f9fa;
        border-radius: 12px;
        border: 2px dashed #dee2e6;
    }

    .no-toppers h3 {
        font-size: 24px;
        color: #495057;
        margin-bottom: 15px;
    }

    .no-toppers p {
        font-size: 16px;
        color: #6c757d;
        margin: 0;
    }

    @media (max-width: 768px) {
        .toppers-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            padding: 20px 0;
        }

        .topper-card {
            padding: 20px;
        }

        .topper-image-wrapper {
            width: 120px;
            height: 120px;
        }

        .topper-name {
            font-size: 18px;
        }

        .topper-badge {
            width: 40px;
            height: 40px;
        }

        .topper-badge i {
            font-size: 18px;
        }
    }

    @media (max-width: 480px) {
        .toppers-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection
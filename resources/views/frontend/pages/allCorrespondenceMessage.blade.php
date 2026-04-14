@extends('frontend.layouts.subpage')

@section('title', 'Rector\'s Messages')

@section('content')
<div class="breadcrumbs-section">
        <div class="container">
            <div class="breadcrumbs-content">
                <h1 class="page-title">Correspondence Messages</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb-list">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}">Home</a>
                        </li>
                        @if(isset($breadcrumbs) && !empty($breadcrumbs))
                            @foreach($breadcrumbs as $breadcrumb)
                                <li class="breadcrumb-separator">
                                    <i class="bx bx-chevron-right"></i>
                                </li>
                                @if(!$loop->last)
                                    <li class="breadcrumb-item">
                                        <a href="{{ $breadcrumb['url'] ?? '#' }}">{{ $breadcrumb['name'] ?? '' }}</a>
                                    </li>
                                @else
                                    <li class="breadcrumb-item active" aria-current="page">
                                        {{ $breadcrumb['name'] ?? 'Correspondence Messages' }}
                                    </li>
                                @endif
                            @endforeach
                        @else
                            <li class="breadcrumb-separator">
                                <i class="bx bx-chevron-right"></i>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                {{ 'Correspondence Messages' }}
                            </li>
                        @endif
                    </ol>
                </nav>
            </div>
        </div>
    </div>
<div class="container py-5">
    @forelse ($allCorrespondence as $correspondant)
        <div class="row">
            <div class="col-md-12">
                <div class="card mb-4 shadow-sm">
                    <div class="card-body">
                        <h4 class="card-title">{{ $correspondant->title }}</h4>
                        <p class="text-muted small mb-2">
                            Posted on {{ \Carbon\Carbon::parse($correspondant->date)->formatLocalized('%A %d %B %Y') }}
                        </p>
                        <p class="card-text mb-2">
                            {{ Str::limit(strip_tags($correspondant->description)) }}
                        </p>
                        <a href="{{ route('frontend.correspondence.show', $correspondant->id) }}" class="btn btn-primary px-4 py-2 btn-sm">Read More</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <p class="text-center text-muted">No messages found.</p>
    @endforelse
</div>
@endsection


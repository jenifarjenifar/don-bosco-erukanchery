<div class="activities-area pt-50 pb-50">
    <div class="container">
        <div class="row">
            <div class="col-sm-6 col-lg-7">
                <div class="section-title">
                    <h2 class="color-blue" style="text-align: left;">Our Activities</h2>
                </div>
                <div class="slider-area">
                    <div class="slider owl-carousel">
                        <div class="slider-item">
                            <img src="{{ asset('frontend/assets/img/activities/activities_1.jpg') }}" alt="Slider Image 1">
                        </div>
                        <div class="slider-item">
                            <img src="{{ asset('frontend/assets/img/activities/activities_2.jpg') }}" alt="Slider Image 2">
                        </div>
                        <div class="slider-item">
                            <img src="{{ asset('frontend/assets/img/activities/activities_3.jpg') }}" alt="Slider Image 3">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-5">
                <div class="section-title">
                    <h2 class="color-blue" style="text-align: left;">Latest <span class="color-red">News</span></h2>
                </div>
                <div class="property-slider-container">
                    <div class="property-slider">
                        @if(isset($latestNews) && $latestNews->isNotEmpty())
                            @foreach ($latestNews as $news)
                                <div class="property-card">
                                    <div class="event-item-right">
                                        <div class="inner">
                                            @php
                                                $newsDate = $news['date'] ? \Carbon\Carbon::parse($news['date']) : null;
                                            @endphp
                                            @if($newsDate)
                                                <h4 class="">{{ $newsDate->format('d') }} <span>{{ $newsDate->format('F') }}</span></h4>
                                            @else
                                                <h4 class="">-- <span>---</span></h4>
                                            @endif
                                            <ul>
                                                <li>
                                                    <i class="icofont-stopwatch"></i>
                                                    <span>{{ $news['time'] }}</span>
                                                </li>
                                                <li>
                                                    <i class="icofont-location-pin"></i>
                                                    <span>{{ $news['location'] }}</span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                    <h3 class="event-title">
                                        <a href="{{ $news['url'] }}">{{ $news['title'] }}</a>
                                    </h3>
                                    <p>{{ Str::limit(strip_tags($news['description']), 100) }}</p>
                                    <button class="schedule-btn" onclick="window.location.href='{{ $news['url'] }}'">
                                        Readmore <i class="icofont-arrow-right"></i>
                                    </button>
                                </div>
                            @endforeach
                        @else
                            <div class="property-card">
                                <p>No latest news available at the moment.</p>
                            </div>
                        @endif
                    </div>
                    <div class="slider-controls">
                        <button class="slider-up"><i class="icofont-arrow-up"></i></button>
                        <button class="slider-down"><i class="icofont-arrow-down"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

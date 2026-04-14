<section class="blog-area three pt-50 pb-50">
    <div class="main-title">
        <div class="common-title">
            <hr class="common-title-line">
            <span class="sub-title">
                UPCOMING EVENTS
            </span>
            <hr class="common-title-line">
        </div>
        <p class="text-center">Our goal, therefore is Integral Education, to which Don Bosco, Erukkanchery is
            primarily
            committed and towards which it directs all talents, activities and energies.</p>
    </div>
    <div class="container">
        <div class="owl-carousel owl-theme">
            @if(isset($upcomingEvents) && $upcomingEvents->isNotEmpty())
                @foreach ($upcomingEvents as $event)
                    <div class="item">
                        <div class="blog-item">
                            <div class="top">
                                <a href="{{ $event['url'] }}">
                                    <img src="{{ $event['image'] }}" alt="{{ $event['title'] }}">
                                </a>
                            </div>
                            <div class="bottom">
                                <ul>
                                    <li>
                                        <i class="icofont-calendar"></i>
                                        <span>{{ $event['date'] ?? 'Date TBA' }}</span>
                                    </li>
                                    <li>
                                        <i class="icofont-location-pin"></i>
                                        <a href="#">{{ $event['location'] }}</a>
                                    </li>
                                </ul>
                                <h3>
                                    <a href="{{ $event['url'] }}">{{ $event['title'] }}</a>
                                </h3>
                                <p>{{ Str::limit(strip_tags($event['description']), 120) }}</p>
                                <a class="blog-btn" href="{{ $event['url'] }}">Read More</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="item">
                    <div class="blog-item">
                        <div class="bottom">
                            <p>No upcoming events at the moment.</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

<section class="management-message-area pt-50 pb-50">
    <div class="main-title">
        <div class="common-title">
            <hr class="common-title-line">
            <span class="sub-title">
                Management speaks
            </span>
            <hr class="common-title-line">
        </div>
        <p class="text-center">Education is the most powerful weapon which you can use to change the world.</p>
    </div>
    <div class="container">
        <div class="management-message-slider owl-theme owl-carousel">
            @if(isset($managementMessages) && $managementMessages->isNotEmpty())
                @foreach ($managementMessages as $message)
                    <div class="management-message-item">
                        <div class="row align-items-center">
                            <div class="col-lg-5">
                                <div class="management-message-img">
                                    <img src="{{ $message['image'] }}" alt="{{ $message['title'] }}">
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="management-message-content">
                                    <h3>{{ $message['title'] }}</h3>
                                    <p>{{ Str::limit(strip_tags($message['description']), 400) }}</p>
                                    <i class="icofont-quote-left quote"></i>
                                </div>
                                @if($message['author'] || $message['designation'])
                                    <div class="management-message-author">
                                        @if($message['author'])
                                            <h3>{{ $message['author'] }}</h3>
                                        @endif
                                        @if($message['designation'])
                                            <span>{{ $message['designation'] }}</span>
                                        @endif
                                    </div>
                                @endif
                                <button class="schedule-btn" onclick="window.location.href='{{ $message['route'] }}'">
                                    Readmore <i class="icofont-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</section>

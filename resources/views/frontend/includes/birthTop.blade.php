<!-- Birthday & Toppers Section Begin -->
<section class="birthday-toppers-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="section-title text-center">
                    <h2>Birthday <span>Celebrants</span></h2>
                </div>
                <div class="birthday-slider owl-carousel">
                    @if(isset($birthdayCelebrants) && $birthdayCelebrants->isNotEmpty())
                        @foreach ($birthdayCelebrants as $celebrant)
                            <div class="birthday-item">
                                <div class="birthday-pic">
                                    <img src="{{ $celebrant['image'] }}" alt="{{ $celebrant['name'] }}">
                                </div>
                                <div class="birthday-text">
                                    <h4>{{ $celebrant['name'] }}</h4>
                                    <span>{{ $celebrant['class'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
            <div class="col-lg-6">
                <div class="section-title text-center">
                    <h2>School <span>Toppers</span></h2>
                </div>
                <div class="toppers-slider owl-carousel">
                    @if(isset($toppersData) && $toppersData->isNotEmpty())
                        @foreach ($toppersData as $topper)
                            <div class="topper-item">
                                <div class="topper-pic">
                                    <img src="{{ $topper['image'] }}" alt="{{ $topper['name'] }}">
                                    <div class="rank">#{{ $topper['rank'] }}</div>
                                </div>
                                <div class="topper-text">
                                    <h4>{{ $topper['name'] }}</h4>
                                    <span>Rank {{ $topper['rank'] }} - {{ $topper['percentage'] }}%</span>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Birthday & Toppers Section End -->

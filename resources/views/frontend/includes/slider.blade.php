<div class="banner-slider owl-carousel owl-theme">
    @if(isset($sliders) && $sliders->isNotEmpty())
        @foreach ($sliders as $slider)
            <div class="banner-item" style="background-image: url({{ $slider->image_url ?? asset('frontend/assets/img/slider/default.jpg') }});">
            </div>
        @endforeach
    @endif
</div>
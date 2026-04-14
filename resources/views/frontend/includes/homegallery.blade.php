<section class="gallery-area two">
    <div class="container-fluid">
        <div class="main-title">
            <div class="common-title">
                <hr class="common-title-line">
                <span class="sub-title">
                    LATEST GALLERY
                </span>
                <hr class="common-title-line">
            </div>
            <p class="text-center">Explore our latest gallery moments from Don Bosco Matriculation Higher
                Secondary School, Erukkanchery
            </p>
        </div>
        <div class="gallery-slider owl-theme owl-carousel">
            @if(isset($galleryImages) && $galleryImages->isNotEmpty())
                @foreach ($galleryImages as $image)
                    <div class="gallery-item">
                        <a href="{{ $image['url'] }}" data-lightbox="gallery">
                            <img src="{{ $image['url'] }}" alt="{{ $image['alt'] }}">
                        </a>
                    </div>
                @endforeach
            @else
                @for ($i = 1; $i <= 6; $i++)
                    <div class="gallery-item">
                        <a href="{{ asset('frontend/assets/img/gallery/gallery' . $i . '.jpg') }}" data-lightbox="gallery">
                            <img src="{{ asset('frontend/assets/img/gallery/gallery' . $i . '.jpg') }}" alt="Gallery">
                        </a>
                    </div>
                @endfor
            @endif
        </div>
    </div>
</section>
<!--====== CLUB START ======-->
<section id="gallery-part" data-aos="fade-up" data-aos-anchor-placement="top-bottom">
    <div class="container-fluid">
        <div class="category pt-50 pb-10">
            <div class="row">
                <div class="col-lg-12 club">
                    <div class="gallery">
                        <h2>Our Latest Gallery</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="container pt-20 pb-20">
            <div class="row gallery">
                @forelse($galleryImages as $image)
                    @php
                        $imagePath = $image->path ?? '';
                        $imageUrl = $imagePath ? asset('storage/' . $imagePath) : asset('frontend/assets/images/gallery/default-gallery.jpg');
                        $imageAlt = $image->alt ?? $image->name ?? 'Gallery Image';
                    @endphp
                    <div class="col-md-3 col-xs-6 thumb">
                        <a href="{{ $imageUrl }}">
                            <figure>
                                <img class="img-fluid img-thumbnail" 
                                     src="{{ $imageUrl }}" 
                                     alt="{{ $imageAlt }}">
                            </figure>
                        </a>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p>No gallery images available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>
<!--====== CLUB PART ENDS ======-->
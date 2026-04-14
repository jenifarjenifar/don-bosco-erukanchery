@if (count($popups) > 0)
    <div id="customPopupOverlay" class="popup-overlay">
        <div class="popup-container position-relative">
            <button class="popup-close">&times;</button>

            <div class="popup-slider">
                @foreach ($popups as $popup)
                    <div class="popup-slide {{ $loop->first ? 'active' : '' }}">
                        @if ($popup->link)
                            <a href="{{ $popup->link }}" target="{{ $popup->target ?? '_self' }}">
                                <img class="img-fluid rounded" src="{{ $popup->image ? asset('storage/' . $popup->image) : '' }}" alt="{{ $popup->title }}">
                            </a>
                        @else
                            <img class="img-fluid rounded" src="{{ $popup->image ? asset('storage/' . $popup->image) : '' }}" alt="{{ $popup->title }}">
                        @endif
                    </div>
                @endforeach
            </div>

            <button class="popup-prev btn btn-dark rounded-circle position-absolute top-50 start-0 translate-middle-y ms-2">&#10094;</button>
            <button class="popup-next btn btn-dark rounded-circle position-absolute top-50 end-0 translate-middle-y me-2">&#10095;</button>
        </div>
    </div>
@endif

<style>
    /* Overlay */
    .popup-overlay {
        position: fixed;
        inset: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.85);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.4s ease, visibility 0.4s ease;
    }
    .popup-overlay.active {
        opacity: 1;
        visibility: visible;
    }

    /* Container */
    .popup-container {
        width: 90%;
        max-width: 700px;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4);
        animation: fadeIn 0.5s ease;
        padding: 20px;
        text-align: center;
    }

    @keyframes fadeIn {
        from { transform: scale(0.95); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    /* Slides */
    .popup-slide {
        display: none;
    }
    .popup-slide.active {
        display: block;
    }

    /* ✅ Medium-sized image */
    .popup-slide img {
        max-width: 70%;     /* Image width (adjustable) */
        height: auto;
        margin: 0 auto;
        display: block;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    }

    /* Close Button */
    .popup-close {
        position: absolute;
        top: 10px;
        right: 15px;
        background: transparent;
        border: none;
        font-size: 32px;
        color: #fff;
        cursor: pointer;
        transition: color 0.3s;
        z-index: 11;
    }
    .popup-close:hover {
        color: #ddd;
    }

    /* Navigation Buttons */
    .popup-prev, .popup-next {
        font-size: 24px;
        opacity: 0.8;
        background-color: rgba(0, 0, 0, 0.5);
        color: #fff;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        border-radius: 50%;
    }

    .popup-prev:hover, .popup-next:hover {
        background-color: rgba(0, 0, 0, 0.8);
        opacity: 1;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const overlay = document.getElementById('customPopupOverlay');
    if (!overlay) return;

    const slides = overlay.querySelectorAll('.popup-slide');
    const nextBtn = overlay.querySelector('.popup-next');
    const prevBtn = overlay.querySelector('.popup-prev');
    const closeBtn = overlay.querySelector('.popup-close');
    let currentIndex = 0;

    function showSlide(index) {
        slides.forEach((slide, i) => slide.classList.toggle('active', i === index));
    }

    nextBtn.addEventListener('click', () => {
        currentIndex = (currentIndex + 1) % slides.length;
        showSlide(currentIndex);
    });

    prevBtn.addEventListener('click', () => {
        currentIndex = (currentIndex - 1 + slides.length) % slides.length;
        showSlide(currentIndex);
    });

    closeBtn.addEventListener('click', () => {
        overlay.classList.remove('active');
    });

    // Show popup automatically after short delay
    setTimeout(() => {
        overlay.classList.add('active');
    }, 1000);
});
</script>

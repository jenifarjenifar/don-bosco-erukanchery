<!DOCTYPE html>
<html lang="zxx">

<head>
    <!--=== Meta Tags ===-->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!--=== Link of CSS ===-->
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/icofont.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/meanmenu.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/modal-video.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/fonts/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/lightbox.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/odometer.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/nice-select.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/theme-dark.css') }}">

    <!--=== Title & Favicon ===-->
    <title>Don Bosco Matriculation Hr. Sec. School, Erukkanchery</title>
    <link rel="icon" type="image/png" href="{{ asset('frontend/assets/img/favicon.png') }}">
</head>

<body>
    @include('frontend.includes.topbar')
    @include('frontend.includes.header')
    @include('frontend.includes.popup')
    @include('frontend.includes.floatingMenu')
    @include('frontend.includes.slider')
    @include('frontend.includes.flashNewsHome')
    @include('frontend.includes.homewelcome')
    @include('frontend.includes.managementspeak')
    @include('frontend.includes.ourschool')
    @include('frontend.includes.latestNews')
    @include('frontend.includes.dailythoughts')
    @include('frontend.includes.counter')
    @include('frontend.includes.video')
    @include('frontend.includes.upcomingEvents')
    @include('frontend.includes.homegallery')
    @include('frontend.includes.footer')
    @yield('scripts')

     <!-- Go Top -->
    <div class="go-top">
        <i class="icofont-arrow-up"></i>
        <i class="icofont-arrow-up"></i>
    </div>
    <!-- End Go Top -->


    <!--=== Essential JS ===-->
    <script src="{{ asset('frontend/assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/form-validator.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/contact-form-script.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/jquery.ajaxchimp.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/jquery.meanmenu.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/jquery-modal-video.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/lightbox.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/odometer.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/jquery.appear.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/custom.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>

    <script>
        $(document).ready(function () {
            // Main carousels
            $(".owl-carousel").owlCarousel({
                items: 3,
                loop: true,
                margin: 30,
                nav: false, // Disable navigation arrows for main carousels
                dots: false,
                autoplay: true,
                autoplayTimeout: 3000,
                autoplayHoverPause: true,
                responsive: {
                    0: {
                        items: 1
                    },
                    600: {
                        items: 2
                    },
                    1000: {
                        items: 3
                    }
                }
            });

            // Gallery carousel with navigation
            $(".gallery-slider").owlCarousel({
                items: 3,
                loop: true,
                margin: 30,
                nav: true, // Enable navigation arrows for gallery
                dots: true, // Show dots if needed
                autoplay: true,
                autoplayTimeout: 3000,
                autoplayHoverPause: true,
                responsive: {
                    0: {
                        items: 1
                    },
                    600: {
                        items: 2
                    },
                    1000: {
                        items: 3
                    }
                },
                navText: [
                    '<span class="owl-prev"><i class="icofont-arrow-left"></i></span>',
                    '<span class="owl-next"><i class="icofont-arrow-right"></i></span>'
                ]
            });

            // Modal Video Popup Initialization
            if ($('.js-modal-btn').length) {
                $(".js-modal-btn").modalVideo({
                    channel: 'youtube'
                });
            }
        });
    </script>

    <script>

        $(document).ready(function () {
            const slider = $(".property-slider");
            const cards = $(".property-card");
            const upButton = $(".slider-up");
            const downButton = $(".slider-down");

            let currentIndex = 0;
            const cardHeight = cards.outerHeight(); // Dynamically get the height of a card
            const autoSlideInterval = 3000; // 3 seconds

            function updateSlider() {
                const offset = -currentIndex * cardHeight;
                slider.css("transform", `translateY(${offset}px)`);
                slider.css("transition", "transform 0.5s ease-in-out"); // Smooth transition
            }

            function slideUp() {
                if (currentIndex < cards.length - 1) {
                    currentIndex++;
                } else {
                    currentIndex = 0; // Reset to the first card when reaching the end
                }
                updateSlider();
            }

            function slideDown() {
                if (currentIndex > 0) {
                    currentIndex--;
                } else {
                    currentIndex = cards.length - 1; // Go to the last card when reaching the beginning
                }
                updateSlider();
            }

            // Manual controls
            upButton.on("click", slideDown);
            downButton.on("click", slideUp);

            // Auto-slide functionality
            setInterval(slideUp, autoSlideInterval);
        });

    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            anime({
                targets: '.cls-1',
                strokeDashoffset: [anime.setDashoffset, 0],
                easing: 'linear',
                duration: 1000,
                loop: true,
                direction: 'alternate',
                delay: anime.stagger(200),
            });

            anime({
                targets: '.cls-2',
                strokeDashoffset: [anime.setDashoffset, 0],
                easing: 'linear',
                duration: 1000,
                loop: true,
                direction: 'alternate',
                delay: anime.stagger(200),
            });

            anime({
                targets: '.cls-3',
                strokeDashoffset: [anime.setDashoffset, 0],
                easing: 'linear',
                duration: 1000,
                loop: true,
                direction: 'alternate',
                delay: anime.stagger(200),
            });

            anime({
                targets: '.cls-4',
                strokeDashoffset: [anime.setDashoffset, 0],
                easing: 'linear',
                duration: 1000,
                loop: true,
                direction: 'alternate',
                delay: anime.stagger(200),
            });
            anime({
                targets: '.cls-5',
                strokeDashoffset: [anime.setDashoffset, 0],
                easing: 'linear',
                duration: 1000,
                loop: true,
                direction: 'alternate',
                delay: anime.stagger(200),
            });
            anime({
                targets: '.cls-6',
                strokeDashoffset: [anime.setDashoffset, 0],
                easing: 'linear',
                duration: 1000,
                loop: true,
                direction: 'alternate',
                delay: anime.stagger(200),
            });

        });
    </script>
</body>

</html>
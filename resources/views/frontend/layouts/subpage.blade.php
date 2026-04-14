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

    <style>
        @keyframes ring {
            0%,
            100% {
                transform: rotate(0);
            }

            10%,
            30%,
            50% {
                transform: rotate(15deg);
            }

            20%,
            40%,
            60% {
                transform: rotate(-15deg);
            }
            }

        .bell-icon {
        display: inline-block;
        animation: ring 2s ease-in-out infinite;
        transform-origin: top center;
        }
        :root {
            --hero-bg-color: #000007;

            --section-1-bg-color: #b4e3f9;
            --section-2-bg-color: #ffffff;
            --section-3-bg-color: #005183;
            --section-4-bg-color: #eef4ed;
            --section-4-bg-image: url('images/bg-1.jpg');
            --section-5-bg-color: #ffffff;
            --section-6-bg-color: #111117;
            --section-6-bg-image: url('images/bg-1.jpg');
            --section-7-bg-color: #ffffff;
        }

        .filament-tiptap-grid,
        .filament-tiptap-grid-builder {
            display: grid;
            gap: 1rem;
            box-sizing: border-box;
            padding-bottom: 14px;
            border-radius: 10px;
        }

        .filament-tiptap-grid[type^="asymetric"] {
            grid-template-columns: 1fr;
            grid-template-rows: auto;
        }

        .filament-tiptap-grid-builder__column {
            /* border: 3px solid #09134a; */
            border-radius: 12px;
            height: fit-content;
            /* overflow: auto; */
        }

        .filament-tiptap-grid-builder__column {
            position: relative;
            padding: 10px;
            text-align: center;
        }

        .filament-tiptap-grid-builder__column img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .filament-tiptap-grid-builder__column img:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }

        .fancybox__overlay {
            background-color: rgba(0, 0, 0, 0.8) !important;
        }

        .fancybox__image {
            max-width: 90vw;
            max-height: 80vh;
            margin: auto;
        }

        table {
            font-family: arial, sans-serif;
            border-collapse: collapse;
            width: 100%;
            height: auto;

        }

        td,
        th {
            border: 1px solid #dddddd;
            padding: 8px;

        }

        tr:nth-child(even) {
            background-color: #dddddd;
        }

        .section-content {
            text-align: justify;
        }

        /* Breadcrumb Styles - Loaded early to prevent blinking */
        .breadcrumbs-section {
            background-color: #005183;
            padding: 40px 0;
            margin-bottom: 0;
            min-height: 120px;
            display: flex;
            align-items: center;
            position: relative;
            width: 100%;
            box-sizing: border-box;
        }

        .breadcrumbs-content {
            color: #ffffff;
            width: 100%;
        }

        .breadcrumbs-content .page-title {
            color: #ffffff;
            font-size: 32px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .breadcrumb-list {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            list-style: none;
            padding: 0;
            margin: 0;
            font-size: 14px;
            visibility: visible;
            opacity: 1;
        }

        .breadcrumb-item {
            display: inline-flex;
            align-items: center;
        }

        .breadcrumb-item a {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .breadcrumb-item a:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        .breadcrumb-item.active {
            color: #ffffff;
            font-weight: 500;
        }

        .breadcrumb-separator {
            display: inline-flex;
            align-items: center;
            margin: 0 8px;
            color: rgba(255, 255, 255, 0.7);
        }

        .breadcrumb-separator i {
            font-size: 12px;
        }
    </style>
</head>

<body>
    @include('frontend.includes.topbar')
    
    @include('frontend.includes.header')
    
    @yield('content')

    @include('frontend.includes.footer')

    @yield('scripts')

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

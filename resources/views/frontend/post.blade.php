@extends('frontend.layouts.subpage')

@section('title', $post->title)

@section('content')
<section id="page-banner" class="pt-20 pb-20 bg_cover" data-overlay="8"
        style="background-image: url(/frontend/images/bg/bg1.png)">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-banner-cont">
                        <h2>{{ $page->title }}</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $page->title }}</li>
                            </ol>
                        </nav>
                    </div> <!-- page banner cont -->
                </div>
            </div> <!-- row -->
        </div> <!-- container -->
    </section>
        <div class="contact-info-area pt-100 pb-70">
            <div class="container">
                <div class="section-content">
                    {{-- Excerpt --}}
                    <div class="block-item">
                        <p>{{ $post->excerpt }}</p>
                    </div>

                    {{-- Content Blocks --}}
                    @if (!empty($post->content))
                        @foreach ($post->content as $index => $block)
                            @php
                                $dataBlock = $block['data'];
                                $content = data_get($dataBlock, 'content');
                                $alt = data_get($dataBlock, 'alt');
                                $url = data_get($dataBlock, 'url');
                                $level = data_get($dataBlock, 'level');
                                $type = data_get($dataBlock, 'type');

                                // Convert video URL if necessary
                                if ($block['type'] === 'video' && !empty($url)) {
                                    if (str_contains($url, 'youtu.be')) {
                                        $url = str_replace('youtu.be/', 'www.youtube.com/embed/', $url);
                                    } elseif (str_contains($url, 'vimeo.com')) {
                                        $url = str_replace('vimeo.com/', 'player.vimeo.com/video/', $url);
                                    }
                                }
                            @endphp

                            <div class="block-item">
                                @switch($block['type'])
                                    @case('heading')
                                        {!! "<$level class='section-heading'>$content</$level>" !!}
                                        <div class="block-spacer"></div>
                                    @break

                                    @case('Rich Editor')
                                        <div class="rich-text">{!! $content !!}</div>
                                        <div class="block-spacer"></div>
                                    @break

                                    @case('TipTap Editor')
                                        <div class="tiptap-content">{!! tiptap_converter()->asHTML($content) !!}</div>
                                        <div class="block-spacer"></div>
                                    @break

                                    @case('image')
                                        @if ($url)
                                            <div class="mb-3">
                                                <a href="{{ asset("storage/$url") }}" class="popup-image">
                                                    <img src="{{ asset("storage/$url") }}" class="img-fluid"
                                                        alt="{{ $alt }}">
                                                </a>
                                            </div>
                                            <div class="block-spacer"></div>
                                        @endif
                                    @break

                                    @case('video')
                                        @if ($url)
                                            <div class="embed-responsive embed-responsive-16by9">
                                                <iframe class="embed-responsive-item" src="{{ $url }}"
                                                    allowfullscreen></iframe>
                                            </div>
                                            <div class="block-spacer"></div>
                                        @endif
                                    @break

                                    @case('Image Carousel')
                                        @php
                                            $images = data_get($block, 'data.images', []);
                                        @endphp

                                        @if (!empty($images))
                                            <div class="owl-carousel owl-theme">
                                                @foreach ($images as $imageSet)
                                                    @foreach ($imageSet['url'] as $image)
                                                        <div class="item">
                                                            <a href="{{ asset("storage/$image") }}" class="popup-image">
                                                                <img src="{{ asset("storage/$image") }}" class="img-fluid"
                                                                    alt="{{ $imageSet['alt'] ?? 'Image' }}">
                                                            </a>
                                                        </div>
                                                    @endforeach
                                                @endforeach
                                            </div>
                                            <div class="block-spacer"></div>
                                        @endif
                                    @break

                                    {{-- Iframe PDF Viewer --}}
                                    @case('iframe')
                                        @if ($url)
                                            <div class="mb-3">
                                                <iframe src="{{ $url }}" width="100%" height="600px"
                                                    style="border: none;"></iframe>
                                            </div>
                                        @endif
                                    @break

                                    {{-- Button --}}
                                    @case('button')
                                        @if ($url)
                                            <div class="mb-3">
                                                <a href="{{ $url }}" class="btn btn-primary"
                                                    target="_blank">{{ data_get($dataBlock, 'text', 'Click Here') }}</a>

                                            </div>
                                        @endif
                                    @break

                                    {{-- Accordian --}}
                                    @case('accordion')
                                        @php
                                            $accordionItems = data_get($block, 'data.items', []);
                                        @endphp
                                        @if (!empty($accordionItems))
                                            <div class="accordion" id="accordionExample">
                                                @foreach ($accordionItems as $index => $item)
                                                    @php
                                                        $itemTitle = data_get($item, 'title', 'Untitled');
                                                        $itemContent = data_get($item, 'content', '');
                                                        $tabs = data_get($item, 'tabs', []);
                                                        $carousel = data_get($item, 'carousel', []);
                                                    @endphp
                                                    <div class="accordion-item">
                                                        <h2 class="accordion-header" id="heading{{ $index }}">
                                                            <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}"
                                                                type="button" data-bs-toggle="collapse"
                                                                data-bs-target="#collapse{{ $index }}"
                                                                aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                                                aria-controls="collapse{{ $index }}">
                                                                {{ $itemTitle }}
                                                            </button>
                                                        </h2>
                                                        <div id="collapse{{ $index }}"
                                                            class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                                                            aria-labelledby="heading{{ $index }}"
                                                            data-bs-parent="#accordionExample">
                                                            <div class="accordion-body">
                                                                {!! $itemContent !!}

                                                                {{-- Tabs inside Accordion --}}
                                                                @if (!empty($tabs))
                                                                    <ul class="nav nav-tabs mt-3"
                                                                        id="accordionTabs-{{ $index }}" role="tablist">
                                                                        @foreach ($tabs as $tIndex => $tab)
                                                                            <li class="nav-item" role="presentation">
                                                                                <button
                                                                                    class="nav-link {{ $loop->first ? 'active' : '' }}"
                                                                                    id="tab-{{ $index }}-{{ $tIndex }}-tab"
                                                                                    data-bs-toggle="tab"
                                                                                    data-bs-target="#tab-{{ $index }}-{{ $tIndex }}"
                                                                                    type="button" role="tab"
                                                                                    aria-controls="tab-{{ $index }}-{{ $tIndex }}"
                                                                                    aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                                                                    {{ data_get($tab, 'title', 'Tab') }}
                                                                                </button>
                                                                            </li>
                                                                        @endforeach
                                                                    </ul>
                                                                    <div class="tab-content"
                                                                        id="accordionTabsContent-{{ $index }}">
                                                                        @foreach ($tabs as $tIndex => $tab)
                                                                            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                                                                                id="tab-{{ $index }}-{{ $tIndex }}"
                                                                                role="tabpanel"
                                                                                aria-labelledby="tab-{{ $index }}-{{ $tIndex }}-tab">
                                                                                {!! data_get($tab, 'content', '') !!}
                                                                            </div>
                                                                        @endforeach
                                                                    </div>
                                                                @endif

                                                                {{-- Carousel inside Accordion --}}
                                                                @if (!empty($carousel))
                                                                    <div class="owl-carousel owl-theme mt-4">
                                                                        @foreach ($carousel as $cIndex => $imageSet)
                                                                            <div class="item">
                                                                                @foreach ($imageSet['images'] ?? [] as $image)
                                                                                    <a href="{{ asset('storage/' . ($image['url'] ?? '')) }}"
                                                                                        class="popup-image me-2">
                                                                                        <img src="{{ asset('storage/' . ($image['url'] ?? '')) }}"
                                                                                            class="img-fluid"
                                                                                            alt="{{ $image['alt'] ?? 'Image' }}">
                                                                                    </a>
                                                                                @endforeach
                                                                            </div>
                                                                        @endforeach
                                                                    </div>
                                                                @endif

                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    @break

                                    {{-- Tabs --}}
                                    @case('tabs')
                                        @php
                                            $tabItems = data_get($block, 'data.items', []);
                                        @endphp

                                        @if (!empty($tabItems))
                                            <ul class="nav nav-tabs" id="customTabs" role="tablist">
                                                @foreach ($tabItems as $index => $tab)
                                                    @php
                                                        $tabTitle = data_get($tab, 'title', 'Untitled Tab');
                                                    @endphp
                                                    <li class="nav-item" role="presentation">
                                                        <button class="nav-link {{ $loop->first ? 'active' : '' }}"
                                                            id="tab-{{ $index }}-tab" data-bs-toggle="tab"
                                                            data-bs-target="#tab-{{ $index }}" type="button"
                                                            role="tab" aria-controls="tab-{{ $index }}"
                                                            aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                                            {{ $tabTitle }}
                                                        </button>
                                                    </li>
                                                @endforeach
                                            </ul>

                                            <div class="tab-content" id="customTabsContent">
                                                @foreach ($tabItems as $index => $tab)
                                                    @php
                                                        $tabContent = data_get($tab, 'content', '');
                                                        $accordionItems = data_get($tab, 'accordion', []);
                                                    @endphp

                                                    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                                                        id="tab-{{ $index }}" role="tabpanel"
                                                        aria-labelledby="tab-{{ $index }}-tab">

                                                        {!! $tabContent !!}

                                                        @if (!empty($accordionItems))
                                                            <div class="accordion mt-4" id="accordion-{{ $index }}">
                                                                @foreach ($accordionItems as $aIndex => $accordion)
                                                                    @php
                                                                        $heading = data_get(
                                                                            $accordion,
                                                                            'heading',
                                                                            'Heading',
                                                                        );
                                                                        $body = data_get($accordion, 'body', '');
                                                                    @endphp
                                                                    <div class="accordion-item">
                                                                        <h2 class="accordion-header"
                                                                            id="heading-{{ $index }}-{{ $aIndex }}">
                                                                            <button class="accordion-button collapsed"
                                                                                type="button" data-bs-toggle="collapse"
                                                                                data-bs-target="#collapse-{{ $index }}-{{ $aIndex }}"
                                                                                aria-expanded="false"
                                                                                aria-controls="collapse-{{ $index }}-{{ $aIndex }}">
                                                                                {{ $heading }}
                                                                            </button>
                                                                        </h2>
                                                                        <div id="collapse-{{ $index }}-{{ $aIndex }}"
                                                                            class="accordion-collapse collapse"
                                                                            aria-labelledby="heading-{{ $index }}-{{ $aIndex }}"
                                                                            data-bs-parent="#accordion-{{ $index }}">
                                                                            <div class="accordion-body">
                                                                                {!! $body !!}
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    @break

                                    @default
                                        <div>{{ 'Block type not recognized.' }}</div>
                                @endswitch
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

    @endsection

    @section('scripts')

        <!-- Owl Carousel & Magnific Popup CSS -->
        <link rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
        <link rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
        <link rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css">

        <style>
            .block-item {
                padding-bottom: 20px;
                /* border-bottom: 1px solid #ddd; */
            }

            .section-heading {
                font-size: 24px;
                font-weight: bold;
                margin-bottom: 15px;
            }

            .rich-text,
            .tiptap-content {
                font-size: 16px;
                line-height: 1.6;
            }

            .image-gallery {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
            }

            .popup-image img {
                transition: transform 0.3s ease;
                cursor: pointer;
            }

            .popup-image img:hover {
                transform: scale(1.05);
            }

            /* Accordion Custom Styles */
            .accordion-button {
                width: 100%;
                background-color: #007bff;
                color: white;
                font-size: 18px;
                font-weight: bold;
                text-align: left;
                padding: 15px;
                border: none;
            }

            .accordion-button:focus {
                box-shadow: none;
            }

            .accordion-button:not(.collapsed) {
                background-color: #0056b3;
                color: white;
            }

            .accordion-body {
                background-color: #f8f9fa;
                padding: 15px;
                border: 1px solid #ddd;
                border-top: none;
            }

            /* Tabs Custom Styles */
            .nav-tabs .nav-link {
                background-color: #007bff;
                color: white;
                font-weight: bold;
                padding: 10px 20px;
                border-radius: 5px 5px 0 0;
            }

            .nav-tabs .nav-link.active {
                background-color: #0056b3;
                color: white;
            }

            .nav-tabs .nav-link:hover {
                background-color: #0056b3;
                color: white;
            }

            /* Ensure tab content is justified */
            .tab-content {
                background-color: #f8f9fa;
                /* Light background */
                padding: 20px;
                border: 1px solid #ddd;
                border-radius: 0 0 5px 5px;
                text-align: justify;
                word-wrap: break-word;
                overflow-wrap: break-word;

            }

            /* Fix scrollbar issue */
            .tab-pane {
                white-space: normal !important;
                overflow-x: hidden !important;
            }
        </style>

        <!-- jQuery & Plugin JS -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

        <script>
            $(document).ready(function() {
                $(".owl-carousel").owlCarousel({
                    loop: true,
                    margin: 10,
                    nav: false, // Disable navigation arrows
                    dots: false, // Disable dots pagination
                    autoplay: true,
                    autoplayTimeout: 3000,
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

                // Magnific Popup for Image Lightbox
                $('.popup-image').magnificPopup({
                    type: 'image',
                    gallery: {
                        enabled: true
                    }
                });
            });
        </script>

    @endsection

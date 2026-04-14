<div class="navbar-area sticky-top">
    <!-- Menu For Mobile Device -->
    <div class="mobile-nav">
        <a href="{{ url('/') }}" class="logo">
            <img src="{{ asset('frontend/assets/img/white-logo.png') }}" alt="Logo">
        </a>
    </div>

    <!-- Menu For Desktop Device -->
    <div class="main-nav">
        <div class="container-fluid">
            <nav class="navbar navbar-expand-md navbar-light">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <img src="{{ asset('frontend/assets/img/logobanner2.png') }}" class="logo-one" alt="Logo">
                    <img src="{{ asset('frontend/assets/img/logobanner2.png') }}" class="logo-two" alt="Logo">
                </a>
                <div class="collapse navbar-collapse mean-menu" id="navbarSupportedContent">
                    <ul class="navbar-nav">
                        {{-- ================= Dynamic Menu ================= --}}
                        @foreach (Helper::getMenus() as $menu)
                            @php
                                $currentUrl = request()->url();
                                $menuSlug = $menu->page->slug ?? Str::slug($menu->name);
                                $menuUrl = $menu->is_url
                                    ? $menu->url
                                    : ($menu->page && $menu->page->slug
                                        ? url('/' . ltrim($menu->page->slug, '/'))
                                        : url('/'));
                                $isActive = Str::contains($currentUrl, $menuSlug) || ($menu->page && $menu->page->slug && request()->is($menu->page->slug));
                                $hasChildren = $menu->allChildren->isNotEmpty();
                            @endphp

                            <li class="nav-item">
                                <a href="{{ $hasChildren ? '#' : $menuUrl }}" 
                                    class="nav-link {{ $hasChildren ? 'dropdown-toggle' : '' }} {{ $isActive ? 'active' : '' }}"
                                    target="{{ $menu->target == '_blank' ? '_blank' : '_self' }}">
                                    {{ $menu->name }}
                                    @if($hasChildren)
                                        <i class="icofont-simple-down"></i>
                                    @endif
                                </a>

                                {{-- Submenu --}}
                                @if ($hasChildren)
                                    <ul class="dropdown-menu">
                                        @foreach ($menu->allChildren as $child)
                                            @php
                                                $childSlug = $child->page->slug ?? Str::slug($child->name);
                                                $childUrl = $child->is_url
                                                    ? $child->url
                                                    : ($child->page && $child->page->slug
                                                        ? url('/' . ltrim($child->page->slug, '/'))
                                                        : url("/{$menuSlug}/" . ltrim($childSlug, '/')));
                                                $isChildActive = Str::contains($currentUrl, $childSlug) || ($child->page && $child->page->slug && request()->is($child->page->slug));
                                                $hasGrandChildren = $child->allChildren->isNotEmpty();
                                            @endphp

                                            <li class="nav-item">
                                                <a href="{{ $hasGrandChildren ? '#' : $childUrl }}" 
                                                    class="nav-link {{ $hasGrandChildren ? 'dropdown-toggle' : '' }}"
                                                    target="{{ $child->target == '_blank' ? '_blank' : '_self' }}">
                                                    {{ $child->name }}
                                                    @if($hasGrandChildren)
                                                        <i class="icofont-simple-down"></i>
                                                    @endif
                                                </a>

                                                {{-- Sub-submenu --}}
                                                @if ($hasGrandChildren)
                                                    <ul class="dropdown-menu">
                                                        @foreach ($child->allChildren as $grandChild)
                                                            @php
                                                                $grandChildSlug = $grandChild->page->slug ?? Str::slug($grandChild->name);
                                                                $grandChildUrl = $grandChild->is_url
                                                                    ? $grandChild->url
                                                                    : ($grandChild->page && $grandChild->page->slug
                                                                        ? url('/' . ltrim($grandChild->page->slug, '/'))
                                                                        : url("/{$childSlug}/" . ltrim($grandChildSlug, '/')));
                                                                $isGrandChildActive = Str::contains($currentUrl, $grandChildSlug) || ($grandChild->page && $grandChild->page->slug && request()->is($grandChild->page->slug));
                                                            @endphp

                                                            <li class="nav-item">
                                                                <a href="{{ $grandChildUrl }}" 
                                                                    class="nav-link"
                                                                    target="{{ $grandChild->target == '_blank' ? '_blank' : '_self' }}">
                                                                    {{ $grandChild->name }}
                                                                </a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </nav>
        </div>
    </div>
</div>
 @php
     use App\Models\FloatingMenu;
     $floatingMenus = FloatingMenu::where('status', true)->orderBy('order_by', 'asc')->get();
     $bottomOffset = 10;
 @endphp

 @if ($floatingMenus->count() > 0)
     @foreach ($floatingMenus as $menu)
         <div class="static"
             style="position:fixed; right:0px; bottom:{{ $bottomOffset }}px; padding:10px; background:rgb(17, 6, 142); z-index:999999999; font-size:16px;">
             <a href="{{ $menu->link }}" target="{{ $menu->target ?? '_self' }}">
                 <span style="color:white; font-weight:bold; font-size: 17px;">
                     {{ $menu->title }}
                     <img src="{{ asset('icon.gif') }}" alt="New">
                 </span>
             </a>
         </div>
         @php
             $bottomOffset += 50;
         @endphp
     @endforeach
 @endif

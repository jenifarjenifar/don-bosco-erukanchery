@if(isset($aboutUsContent) && $aboutUsContent)
<div class="about-area two">
    <div class="container-fluid">
        <div class="row">

            <div class="col-lg-7 pt-100 pb-100 abt-bg1">
            </div>

            <div class="col-lg-5 pt-100 pb-100 abt-bg2">
                <div class="about-text">
                    <p>{{ $aboutUsContent['excerpt'] }}</p>
                    <br>
                    @if(isset($aboutUsContent['url']))
                        <a class="common-btn" href="{{ $aboutUsContent['url'] }}">Read More</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endif

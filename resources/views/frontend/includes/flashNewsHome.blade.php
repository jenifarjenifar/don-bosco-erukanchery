<div class="fl-nw">
    <div class="container-fluid">
        <div class="row align-items-center">

            <div class="col-lg-2 news-headbox">
                <div class="nw-head">
                    <h4><i class="icofont-megaphone"></i> Announcement</h4>
                </div>
            </div>

            <div class="col-lg-10">
                <marquee style="height: 37px;" class="Latest_news" direction="left" scrollamount="3"
                    onmouseover="this.setAttribute('scrollamount', 0, 0);this.stop();"
                    onmouseout="this.setAttribute('scrollamount', 3, 0);this.start();">
                       @forelse($flashNewsHome as $news)
                            <ul style="display: inline-block; padding-top: 7px; list-style: none;">
                                <li><i class="faa-burst animated "></i>
                                    <a style="font-size: 15px;font-weight:bold;color:#fff;position: relative;"
                                       href="{{ route('frontend.flash-news', $news->slug) }}">
                                        {{ $news->title }}
                                        <img src="{{ asset('frontend/assets/img/new_icon-1.gif') }}" alt="new-image">
                                    </a>
                                </li>
                            </ul>
                        @empty
                        <ul style="display: inline-block; padding-top: 7px; list-style: none;">
                            <li><i class="faa-burst animated "></i>
                                <a style="font-size: 15px;font-weight:bold;color:#fff;position: relative;" href="#">
                                    No announcement at the moment
                                </a>
                            </li>
                        </ul>
                    @endforelse
                </marquee>
            </div>
        </div>
    </div>
</div>

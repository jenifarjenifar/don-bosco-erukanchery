@if(isset($dailyThought) && $dailyThought)
<section class="thought-area pt-50 pb-50">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12 text-center">
                <h3>Thought For The Day</h3>
                <p>"{{ strip_tags($dailyThought->title ?? 'Education is the most powerful weapon which you can use to change the world.') }}"</p>
                @if($dailyThought->bible_verse)
                    <span class="verse-reference">- {{ $dailyThought->bible_verse }}</span>
                @endif
            </div>
        </div>
    </div>
</section>
@endif
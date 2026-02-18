<div id="rs-slider" class="slider-overlay-2">
    <div id="home-slider" class="owl-carousel owl-theme owl-loaded">
        @foreach($sliders as $key => $slider)
        <div class="item {{ $key == 0 ? 'active' : '' }}">
            <img src="{{ asset('/storage' . $slider->image) }}" alt="Slide-{{ $key + 1 }}">
            <div class="slide-content">
                <div class="display-table">
                    <div class="display-table-cell">
                        <div class="container text-center">
                            <h1 class="slider-title animated animate-out" data-animation-in="fadeInLeft"
                                data-animation-out="animate-out">{{ $slider->{localized('title')} }}</h1>
                                @if($slider->{localized('body')})
                                <div id="content">
                                    <p data-animation-in="fadeInUp" data-animation-out="animate-out"
                                    class="slider-desc animated animate-out">{!! $slider->{localized('body')}!!}</p>
                                </div>
                                @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
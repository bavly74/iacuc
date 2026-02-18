<div id="rs-courses-2" class="rs-courses-2 {{ $banner ? " sec-color" : "" }} sec-spacer">
    <div class="container">
        <div class="sec-title-2 text-center">
            <h2 class="mb-30 text-center">@lang('lang.centers&units')</h2>
        </div>
        <div class="slider-container group">
            <div class="swiper-container centersSlider pb-5" dir="{{ lang() == 'en' ? 'ltr' : 'rtl' }}">
                <div class="swiper-wrapper">
                    @foreach ($centers as $row)
                    <div class="swiper-slide">
                        <div class="cource-item h-80">
                            <div class="cource-img">
                                <img src="{{ asset('/storage' . $row->image) }}" class="h-56"
                                    alt="center&units-{{ $row->id }}">
                                <a class="image-link" href="#">
                                    <i class="fa fa-link"></i>
                                </a>
                            </div>
                            <div class="course-body">
                                <div class="course-title text-center">
                                    <a href="{{ $row->{localized('link')} }}" class="line-clamp-2">
                                        {{ $row->{localized('title')} }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="swiper-pagination !left-2/4 mt-2 !relative"></div>
            </div>
        </div>
    </div>
</div>
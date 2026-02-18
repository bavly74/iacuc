<div id="rs-courses" class="rs-courses rs-courses-style6 sec-color py-14 my-5">
    <div class="container">
        <div class="sec-title mb-50 text-center">
            <h2>@lang('lang.services')</h2>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="slider-container group">
                    <div class="swiper-container service-slider pb-5" dir="{{ lang() == 'en' ? 'ltr' : 'rtl' }}">
                        <div class="swiper-wrapper">
                            @foreach ($services as $service)
                            <div class="swiper-slide">
                                <div class="cource-item !rounded-none">
                                    <div class="cource-img">
                                        <img src="{{ asset('/storage' . $service->image) }}" alt="img"
                                            class="h-40 w-full object-cover object-center !rounded-none"
                                            alt="{{ $service->{localized('title')} }}">
                                    </div>
                                    <div class="course-body">
                                        <h4 class="title">
                                            <a href="{{ $service->{localized('link')} }}">{{
                                                $service->{localized('title')} }}</a>
                                        </h4>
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
    </div>
</div>
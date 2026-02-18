<div id="rs-testimonial" class="rs-testimonial bg5 sec-spacer mt-70 mb-70">
    <div class="container">
        <div class="sec-title mb-50 text-center">
            <h2 class="white-color">@lang('lang.leaders')</h2>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="rs-carousel owl-carousel owl-theme owl-loaded owl-responsive-992" data-loop="true"
                    data-items="1" data-margin="30" data-autoplay="true" data-autoplay-timeout="12000"
                    data-smart-speed="1200" data-dots="true" data-nav="true" data-nav-speed="false"
                    data-mobile-device="1" data-mobile-device-nav="true" data-mobile-device-dots="true"
                    data-ipad-device="1" data-ipad-device-nav="true" data-ipad-device-dots="true" data-md-device="1"
                    data-md-device-nav="true" data-md-device-dots="true">
                    @foreach ($testimonial as $row)
                    <div class="testimonial-item">
                        <div class="testi-img">
                            <img src="{{ asset('/storage' . $row->image) }}" alt="{{ $row->{localized('name')} }}">
                        </div>
                        <div class="testi-desc">
                            <h4 class="testi-name">
                                {{ $row->{localized('name')} }}
                                <br>
                                <small style="font-size: 12px;">{{ $row->{localized('position')} }}</small>
                            </h4>
                            <p>
                                {!! $row->{localized('body')} !!}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
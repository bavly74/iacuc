<div class="container mt-50">
    <div class="sec-title text-center mb-50">
        <h2>@lang('lang.gallery')</h2>
    </div>
</div>
<div class="rs-gallery rs-gallery-section">
    <div class="rs-carousel owl-carousel" data-loop="true" data-items="5" data-margin="0" data-autoplay="true"
        data-autoplay-timeout="12000" data-smart-speed="2000" data-dots="false" data-nav="false" data-nav-speed="false"
        data-mobile-device="2" data-mobile-device-nav="false" data-mobile-device-dots="false" data-ipad-device="4"
        data-ipad-device-nav="false" data-ipad-device-dots="false" data-md-device="5" data-md-device-nav="false"
        data-md-device-dots="false">
        @foreach($gallery as $row)
        <div class="single-gallery">
            <img src="{{ asset('/storage' . $row->image) }}" alt="image-{{ $row->id }}" />
            <div class="popup-icon">
                <a class="image-popup" href="{{ asset('/storage' . $row->image) }}">
                    <i class="fa fa-plus-circle"></i>
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>
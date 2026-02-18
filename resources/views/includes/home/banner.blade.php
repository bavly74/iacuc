<div id="rs-calltoaction" class="rs-calltoaction sec-spacer bg4 mt-50 mb-50 relative"
    style="background-image: url({{ asset('/storage/' . $banner->image) }})">
    <div class="bg-black absolute left-0 top-0 w-full h-full opacity-50 z-0"></div>
    <div class="container">
        <div class="rs-cta-inner text-center">
            <div class="sec-title mb-4 text-center">
                <h2 class="white-color">{{ $banner->{localized('title')} }}</h2>
            </div>
            <p class="white-color relative">{{ $banner->{localized('body')} }}</p>
            <a class="cta-button relative" href="{{ $banner->{localized('link')} }}">@lang('lang.readMore')</a>
        </div>
    </div>
</div>
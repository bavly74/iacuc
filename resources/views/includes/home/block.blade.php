<div class="rs-why-choose py-20 mb-50">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-12">
                <div class="sec-title mb-40">
                    <h2>{{ $block->{localized('title')} }}</h2>
                </div>
                <div class="choose-desc text-justify {{ lang() == 'en' ? 'dir-ltr' : 'dir-rtl' }}">
                    {{ $block->{localized('body')} }}
                   <!-- <div class="view-btn">
                        <a href="{{ $block->{localized('link')} }}" class="mt-3">
                            @lang('lang.readMore')
                        </a>
                    </div>-->
                </div>
            </div>
            <div class="col-lg-4 col-md-12">
                <div class="choose-img">
                    <img src="{{ asset('/storage/' . $block->image) }}" alt="Why Choose Us">
                </div>
            </div>
        </div>
    </div>
</div>
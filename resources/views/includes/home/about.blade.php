<div id="rs-about-2" class="rs-about-2 mb-70 mt-70">
    <div class="container">
        <div class="row rs-vertical-bottom  align-items-center">
            <div class="col-lg-7 col-md-12">
                <div class="sec-title mb-3">
                    <h2 class="m-0">@lang('lang.welcome') {{ app('settings')->{localized('name')} }}</h2>
                </div>
                <p class="mobile-mb-50 m-0">
                    {{-- {{ $about->{localized('about_title')} }} --}}
                </p>
                <div id="accordion" class="rs-accordion-style1 mt-3">
				                    <div class="card">
                        <div class="card-header mb-0" id="headingThree">
                            <h3 class="acdn-title collapsed" data-toggle="collapse" data-target="#collapseThree"
                                aria-expanded="false" aria-controls="collapseThree">
                                @lang('lang.vision')
                            </h3>
                        </div>
                        <div id="collapseThree" class="collapse" aria-labelledby="headingThree"
                            data-parent="#accordion">
                            <div class="card-body text-justify">
                                {{ $about->{localized('about_vission')} }}
                            </div>
                        </div>
                    </div>
					
                    <div class="card">
                        <div class="card-header active" id="headingTwo">
                            <h3 class="acdn-title" data-toggle="collapse" data-target="#collapseTwo"
                                aria-expanded="false" aria-controls="collapseTwo">
                                @lang('lang.mission')
                            </h3>
                        </div>
                        <div id="collapseTwo" class="collapse show" aria-labelledby="headingTwo"
                            data-parent="#accordion" style="">
                            <div class="card-body text-justify">
                                {{ $about->{localized('about_mission')} }}
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="col-lg-5 col-md-12">
                <div class="about-img rs-image-effect-shine">
                    <img src="{{ asset('/storage' . $about->image) }}" class="w-full lg:w-auto" alt="about-img">
                </div>
            </div>
        </div>
    </div>
</div>
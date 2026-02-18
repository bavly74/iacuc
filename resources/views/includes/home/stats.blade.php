<div class="rs-counter pt-100 mt-70 pb-70 bg3">
    <div class="container">
        <div class="sec-title white-text mb-50 text-center">
            <h2 class="uppercase">@lang('lang.stats')</h2>
        </div>
        <div class="row">
            @if($stats->students_count)
            <div class="col-lg-4 col-md-6">
                <div class="rs-counter-list h-auto lg:h-44">
                    <h2 class="counter-number plus">{{ $stats->students_count }}</h2>
                    <h6 class="counter-desc uppercase">
                        @lang('lang.students_count')
                    </h6>
                </div>
            </div>
            @endif
            @if($stats->postgraduate_count)
            <div class="col-lg-4 col-md-6">
                <div class="rs-counter-list h-auto lg:h-44">
                    <h2 class="counter-number plus">{{ $stats->postgraduate_count }}</h2>
                    <h6 class="counter-desc uppercase">
                        @lang('lang.postgraduate_count')
                    </h6>
                </div>
            </div>
            @endif
            @if($stats->international_count)
            <div class="col-lg-4 col-md-6">
                <div class="rs-counter-list h-auto lg:h-44">
                    <h2 class="counter-number plus">{{ $stats->international_count }}</h2>
                    <h6 class="counter-desc uppercase">
                        @lang('lang.international_stu_count')
                    </h6>
                </div>
            </div>
            @endif
            @if($stats->employees_count)
            <div class="col-lg-4 col-md-6">
                <div class="rs-counter-list h-auto lg:h-44">
                    <h2 class="counter-number plus">{{ $stats->employees_count }}</h2>
                    <h6 class="counter-desc uppercase">
                        @lang('lang.employees_count')
                    </h6>
                </div>
            </div>
            @endif
            @if($stats->centers_count)
            <div class="col-lg-4 col-md-6">
                <div class="rs-counter-list h-auto lg:h-44">
                    <h2 class="counter-number plus">{{ $stats->centers_count }}</h2>
                    <h6 class="counter-desc uppercase">
                        @lang('lang.centers&units')
                    </h6>
                </div>
            </div>
            @endif
            @if($stats->staff_count)
            <div class="col-lg-4 col-md-6">
                <div class="rs-counter-list h-auto lg:h-44">
                    <h2 class="counter-number plus">{{ $stats->staff_count }}</h2>
                    <h6 class="counter-desc uppercase">
                        @lang('lang.staff_count')
                    </h6>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
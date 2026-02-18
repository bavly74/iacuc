@extends('layouts.pstdsectors')
@section('css')
<link rel="stylesheet" href="{{ asset(mix('/css/custom.css')) }}">
<link rel="stylesheet" href="{{ asset(mix('/css/app.css')) }}">
<link rel="stylesheet" href="{{ asset('/css/swiper-bundle.min.css') }}">
@endsection
@section('title' , __('lang.postgraduateAffairs'))
@section('content')
<div class="rs-breadcrumbs bg7 breadcrumbs-overlay" style="background-image: url({{ asset('/pic/internal_bg.jpg') }})">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title">@lang('lang.postgraduateAffairs')</h1>
                </div>
            </div>
        </div>
    </div>
</div>
@if($about)
<div class="rs-why-choose py-20">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-12">
                <div class="sec-title mb-40">
                    <h2>{{ $about->{localized('about_title')} }}</h2>
                </div>
                <div class="choose-desc text-justify {{ lang() == 'en' ? 'dir-ltr' : 'dir-rtl' }}">
                    {{ $about->{localized('about_desc')} }}
                </div>
                <div class="view-btn tw-text-center lg:ar:text-right lg:en:text-left">
                    <a href="{{ $about->{localized('link')} }}" class="mt-3">
                        @lang('lang.more')
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-12">
                <div class="choose-img">
                    <img src="{{ asset('/storage/' . $about->image) }}" alt="Why Choose Us">
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@if($services->count() > 0)
<div id="rs-products" class="rs-products py-20 sec-color">
    <div class="container">
        <div class="row rs-vertical-middle">
            <div class="col-lg-4 col-md-12">
                <div class="sec-title mb-30">
                    <h2>@lang('lang.services')</h2>
                </div>
            </div>
            <div class="col-lg-8 col-md-12">
                <div class="swiper-container service-slider" dir="{{ lang() == 'en' ? 'rtl' : 'rtl'  }}">
                    <div class="swiper-wrapper">
                        @foreach ($services as $service)
                        <div class="swiper-slide">
                            <div
                                class="product-item bg-white !w-full shadow-md border-t-2 border-green-600 h-full lg:h-44">
                                <div class="product-img mb-2">
                                    <a href="{{ $service->{localized('link')} }}">
                                        <img src="{{ asset('/storage/' . $service->image) }}" alt="service-image"
                                            class="!w-32 h-32 block mx-auto">
                                    </a>
                                </div>
                                <h4 class="product-title pb-3">
                                    <a href="{{ $service->{localized('link')} }}">{{ $service->{localized('title')}
                                        }}</a>
                                </h4>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="view-btn">
                    <a href="{{ route('pstd.services') }}">@lang('lang.View All')</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@if($leader)
<div id="rs-testimonial" class="rs-testimonial bg5 sec-spacer mb-70">
    <div class="container">
        <div class="sec-title mb-50 text-center">
            <h2 class="white-color">@lang('lang.sectorLeader')</h2>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="rs-carousel owl-carousel owl-theme owl-loaded owl-responsive-992" data-loop="false"
                    data-items="1" data-margin="30" data-autoplay="true" data-autoplay-timeout="5000"
                    data-smart-speed="1200" data-dots="true" data-nav="true" data-nav-speed="false"
                    data-mobile-device="1" data-mobile-device-nav="true" data-mobile-device-dots="true"
                    data-ipad-device="1" data-ipad-device-nav="true" data-ipad-device-dots="true" data-md-device="1"
                    data-md-device-nav="true" data-md-device-dots="true">
                    <div class="testimonial-item">
                        <div class="testi-img">
                            <img src="{{ asset('/storage' . $leader->image) }}"
                                alt="{{ $leader->{localized('name')} }}">
                        </div>
                        <div class="testi-desc">
                            <h4 class="testi-name">
                                {{ $leader->{localized('name')} }}
                                <br>
                                <small style="font-size: 12px;">{{ $leader->{localized('position')} }}</small>
                            </h4>
                            <p>
                                {!! $leader->{localized('body')} !!}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@if($gallery->count() > 0)
<div class="container mt-50">
    <div class="sec-title mb-50">
        <h2>@lang('lang.gallery')</h2>
    </div>
</div>
<div class="rs-gallery rs-gallery-section mb-70">
    <div class="rs-carousel owl-carousel" data-loop="true" data-items="5" data-margin="0" data-autoplay="true"
        data-autoplay-timeout="8000" data-smart-speed="2000" data-dots="false" data-nav="false" data-nav-speed="false"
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
@endif
@endsection
@section('js')
<script src="{{ asset(mix('/js/app.js')) }}"></script>
<script src="{{ asset('/js/swiper-bundle.min.js') }}"></script>
<script src="{{ asset(mix('/js/slider.js')) }}"></script>
@endsection
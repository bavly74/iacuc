@extends('layouts.master')
@section('css')
<link rel="stylesheet" href="{{ asset(mix('/css/custom.css')) }}">
<link rel="stylesheet" href="{{ asset(mix('/css/app.css')) }}">
<link rel="stylesheet" href="{{ asset('/css/swiper-bundle.min.css') }}">
<style>
    .se_icon {
        border: 5px solid var(--main--color);
        border-radius: 25px;
        padding: 20px;
    }

    .se_icon_3 {
        padding: 20px 25px !important;
    }
</style>
@endsection
@section('title' , __('lang.home'))
@section('content')
@if($popUp)
@include('includes.home.popup')
@endif
@if($sliders->count() > 0)
@include('includes.home.slider')
@endif

@if($block)

@if($block->{localized('title')} && $block->{localized('body')} && $block->image)
@include('includes.home.block')
@endif

@endif



@if($about)
@if($about->{localized('about_mission')} && $about->{localized('about_vission')} && $about->image)
@include('includes.home.about')
@endif
@endif


@if($news->count() > 0 || $events->count() > 0 || $announcements->count() > 0)
@include('includes.home.news&events')
@endif
@if($services->count() > 0)
@include('includes.home.services')
@endif



@if(count($centers) > 0)
@include('includes.home.courses-categories')
@endif
@if($banner)

@if($banner->image && $banner->{localized('title')} && $banner->{localized('body')})
@include('includes.home.banner')
@endif

@endif

<!--
@if($stats)
@include('includes.home.stats')
@endif

@if($testimonial->count() > 0)
@include('includes.home.testmonials')
@endif
-->

@if($gallery->count() > 0)
@include('includes.home.gallery')
@endif
@endsection
@section('js')
<script src="{{ asset(mix('/js/app.js')) }}"></script>
<script src="{{ asset('/js/swiper-bundle.min.js') }}"></script>
<script src="{{ asset(mix('/js/slider.js')) }}"></script>
<script>
    $('#popUp').modal('show')
</script>
@endsection
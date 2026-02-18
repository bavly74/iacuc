@extends('layouts.pstdsectors')
@section('title' , __('lang.services'))
@section('css')
<link rel="stylesheet" href="{{ asset(mix('/css/custom.css')) }}">
<link rel="stylesheet" href="{{ asset(mix('/css/app.css')) }}">
@endsection
@section('content')
<div class="rs-breadcrumbs bg7 breadcrumbs-overlay">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title">@lang('lang.services')</h1>
                    <ul>
                        <li>
                            <a class="active" href="{{ route('homePage') }}">@lang('lang.home')</a>
                        </li>
                        <li>
                            <a class="active" href="#">@lang('lang.postgraduateAffairs')</a>
                        </li>
                        <li>@lang('lang.services')</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="rs-courses" class="rs-courses rs-courses-style6 py-14 my-5">
    <div class="container">
        <div class="row">
            @foreach ($services as $service)
            <div class="col-lg-4">
                <div class="cource-item !rounded-none">
                    <div class="cource-img">
                        <img src="{{ asset('/storage' . $service->image) }}" alt="img"
                            class="h-48 w-full object-cover object-center !rounded-none"
                            alt="{{ $service->{localized('title')} }}">
                    </div>
                    <div class="course-body mb-6">
                        <h4 class="title">
                            <a href="{{ $service->{localized('link')} }}">{{ $service->{localized('title')} }}</a>
                        </h4>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
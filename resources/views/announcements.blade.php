@extends('layouts.master')
@section('title' , __('lang.announcements'))
@section('css')
<link rel="stylesheet" href="{{  asset(mix('/css/app.css')) }}">
<link rel="stylesheet" href="{{ asset(mix('/css/custom.css')) }}">
@endsection
@section('content')
<div class="rs-breadcrumbs bg7 breadcrumbs-overlay">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title">@lang('lang.announcements')</h1>
                    <ul>
                        <li>
                            <a class="active" href="{{ route('homePage') }}">@lang('lang.home')</a>
                        </li>
                        <li>@lang('lang.announcements')</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="rs-gallery sec-spacer">
    <div class="container">
        <div class="sec-title-2 mb-50 text-center">
            <h2>@lang('lang.announcements')</h2>
        </div>
        <div class="row">
            @foreach($data as $row)
            <div class="col-lg-4 col-md-6 mb-3">
                <div class="gallery-item">
                    <img src="{{ asset('/storage' . $row->image) }}" alt="announcement-{{ $row->id }}"
                        class="w-full h-56 object-cover">
                    <div class="gallery-desc">
                        <h3><a href="{{ route('announcement' , [ 'id' => $row->id ,'slug' => $row->{localized('slug')}]) }}"
                                class="line-clamp-3 {{ lang() == 'en' ? 'dir-ltr' : 'dir-rtl' }}">{{
                                $row->{localized('title')} }}</a>
                        </h3>
                        <a class="image-popup" href="{{ asset('/storage' . $row->image) }}">
                            <i class="fa fa-search"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
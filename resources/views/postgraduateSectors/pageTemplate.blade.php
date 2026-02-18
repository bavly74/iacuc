@extends('layouts.pstdsectors')
@section('title', $page->{localized('title')})
@section('metaDesc', $page->{localized('desc_seo')})
@section('tags', $page->{localized('tags')})
@section('css')
<link rel="stylesheet" href="{{ asset(mix('/css/app.css')) }}">
<link rel="stylesheet" href="{{ asset(mix('/css/custom.css')) }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
@endsection
@section('content')
<div class="rs-breadcrumbs bg7 breadcrumbs-overlay"
    style="background-image: url('{{ asset('/storage/' . $page->image) }}')">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title">{{ $page->{localized('title')} }}</h1>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumbs End -->

<div class="mt-30 mb-30" style="min-height: 500px;">
    <div class="container">
        <div class="abt-title mb-30" id='page_title_id'>
            <h2 class="capitalize">{{ $page->{localized('title')} }}</h2>
        </div>
        <div id="content" class="flex justify-between flex-col lg:flex-row"
            style="direction:{{ App::getLocale() == 'en' ? 'ltr' : 'rtl' }}">
            <div class="side-menu bg-white shadow-md w-full lg:w-1/4" style="align-self: baseline">
                <ul>
                    @foreach($sideMenu as $key => $menu)
                    <li data-index="{{ $menu->id }}"
                        class="en:pl-4 ar:pr-4 py-2 capitalize cursor-pointer {{ $key == 0 ? 'active' :''}}">
                        {{ $menu->{localized('item')} }}
                    </li>
                    @endforeach
                </ul>
            </div>
            <div class="details w-full lg:w-3/4 lg:en:pl-5 lg:ar:pr-5 pb-24">
                @foreach($sideMenu as $key => $menu)
                <div class="tap animate__animated {{ App::getLocale() == 'en' ? 'animate__fadeInRight' : 'animate__fadeInLeft'}} {{ $key == 0 ? 'active' :''}} "
                    data-index="{{ $menu->id }}">
                    <div class="body">
                        {!! $menu->{localized('content')} !!}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@endsection

@section('js')
<script src="{{ asset(mix('/js/app.js')) }}"></script>
@endsection
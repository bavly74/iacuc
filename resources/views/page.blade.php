@extends('layouts.master')
@section('title')
{{ $page->{localized('title')} }}
@endsection
@section('metaDesc'){{ $page->{localized('desc_seo')} }}@endsection
@section('tags'){{ $page->{localized('tags')} }}@endsection
@section('css')
<link rel="stylesheet" href="{{ asset(mix('/css/custom.css')) }}">
<link rel="stylesheet" href="{{ asset(mix('/css/app.css')) }}">
@endsection
@section('content')
<div class="rs-breadcrumbs bg7 breadcrumbs-overlay"
    style="background-image: url('https://www.asu.edu.eg/wrc/storage/uploads/2026/Feb/sliders/Xml50iup5zvaVRjw.jpg')">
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
<div class="mt-30 mb-30" style="min-height: 250px;">
    <div class="container">
        <div class="abt-title mb-30">
            <h2>{{ $page->{localized('title')} }}</h2>
        </div>
        <div class="row">
            <div class="col-md-12 page_content">
                {!! $page->{localized('body')} !!}
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.master')
@section('title')
{{ $announcement->{localized('title')} }}
@endsection
@section('tags'){{ $announcement->{localized('tags')} }}@endsection
@section('metaDesc'){{ $announcement->{localized('desc_seo')} }}@endsection
@section('css')
<link rel="stylesheet" href="{{ asset(mix('/css/custom.css')) }}">
<link rel="stylesheet" href="{{  asset(mix('/css/app.css')) }}">
@endsection
@section('content')
<div class="rs-breadcrumbs bg7 breadcrumbs-overlay">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title">{{ $announcement->{localized('title')} }}</h1>
                    <ul>
                        <li>
                            <a class="active" href="{{ route('homePage') }}">@lang('lang.home')</a>
                        </li>
                        <li> @lang('lang.announcement')</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="rs-history sec-spacer">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="abt-title">
                    <h2>{{ $announcement->{localized('title')} }}</h2>
                </div>
                <div class="about-desc">
                    {!! $announcement->{localized('body')} !!}
                </div>
                <div class="share-title pt-6">
                    <p class="font-bold"><i class="fa fa-share"></i> @lang('lang.share'):</p>
                </div>
                <div id="share-buttons" class="flex ar:flex-row-reverse ar:justify-start">
                    <a href="mailto:?Body={{ route('announcement' , ['id' => $announcement->id]) }}" title="Mail">
                        <i class="fa fa-envelope fa-2x text-gray-500 ml-2"></i>
                    </a>
                    <a href="javascript:;" onclick="window.print()" title="Print">
                        <i class="fa fa-print fa-2x text-gray-500 ml-2"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?text={{ $announcement->{localized('title')} }} - {{ route('announcement' , ['id' => $announcement->id]) }}"
                        target="_blank" title="Share On Twitter">
                        <i class="fa fa-twitter fa-2x text-blue-400 ml-2"></i>
                    </a>
                    <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ route('announcement' , ['id' => $announcement->id]) }}&title={{ $announcement->{localized('title')} }}"
                        target="_blank" title="Share on LinkedIn">
                        <i class="fa fa-linkedin fa-2x text-blue-500 ml-2"></i>
                    </a>
                    <a href="http://www.facebook.com/sharer.php?u={{ route('announcement' , ['id' => $announcement->id]) }}"
                        target="_blank" title="Share On Facebook">
                        <i class="fa fa-facebook fa-2x text-blue-700 ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
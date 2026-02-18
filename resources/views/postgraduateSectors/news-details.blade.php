@extends('layouts.pstdsectors')
@section('title')
{{ $news->{localized('title')} }}
@endsection
@section('tags'){{ $news->{localized('tags')} }}@endsection
@section('metaDesc'){{ $news->{localized('desc_seo')} }}@endsection
@section('css')
<link rel="stylesheet" href="{{ asset(mix('/css/app.css')) }}">
<link rel="stylesheet" href="{{ asset(mix('/css/custom.css')) }}">
@endsection
@section('content')
<div class="rs-breadcrumbs bg7 breadcrumbs-overlay">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title">{{ $news->{localized('title')} }}</h1>
                    <ul>
                        <li>
                            <a class="active" href="{{ route('homePage') }}">@lang('lang.home')</a>
                        </li>
                        <li>
                            <a class="active" href="#">@lang('lang.studentAffairs')</a>
                        </li>
                        <li>@lang('lang.single_news')</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="single-blog-details pt-24">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-12">
                <div class="single-image">
                    <img src="{{ asset  ('/storage' . $news->image) }}" alt="news" class="h-96 w-full">
                </div>
                <h5 class="top-title">{{ $news->{localized('title')} }}</h5>
                <div class="content">
                    {!! $news->{localized('body')} !!}
                </div>
                <div class="share-title">
                    <p class="font-bold"><i class="fa fa-share"></i> @lang('lang.share'):</p>
                </div>
                <div id="share-buttons" class="flex ar:flex-row-reverse ar:justify-start">
                    <a href="mailto:?Body={{ route('pstd.news-details' , ['id' => $news->id]) }}" title="Mail">
                        <i class="fa fa-envelope fa-2x text-gray-500 ml-2"></i>
                    </a>
                    <a href="javascript:;" onclick="window.print()" title="Print">
                        <i class="fa fa-print fa-2x text-gray-500 ml-2"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?text={{ $news->{localized('title')} }} - {{ route('pstd.news-details' , ['id' => $news->id]) }}"
                        target="_blank" title="Share On Twitter">
                        <i class="fa fa-twitter fa-2x text-blue-400 ml-2"></i>
                    </a>
                    <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ route('pstd.news-details' , ['id' => $news->id]) }}&title={{ $news->{localized('title')} }}"
                        target="_blank" title="Share on LinkedIn">
                        <i class="fa fa-linkedin fa-2x text-blue-500 ml-2"></i>
                    </a>
                    <a href="http://www.facebook.com/sharer.php?u={{ route('pstd.news-details' , ['id' => $news->id]) }}"
                        target="_blank" title="Share On Facebook">
                        <i class="fa fa-facebook fa-2x text-blue-700 ml-2"></i>
                    </a>
                </div>
            </div>
            @if($latestNews->count() > 0)
            <div class="col-lg-4 col-md-12">
                <div class="sidebar-area">
                    <div class="cate-box">
                        <h3 class="title">@lang('lang.latest_news')</h3>
                        <ul>
                            @foreach($latestNews as $row)
                            <li>
                                <i class="fa fa-angle-right rotateY180" aria-hidden="true"></i>
                                <a
                                    href="{{ route('pstd.news-details', [ 'id' =>$row->id ,'slug' => $row->{localized('slug')}]) }}">
                                    {{ $row->{localized('title')} }}
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
    @endsection
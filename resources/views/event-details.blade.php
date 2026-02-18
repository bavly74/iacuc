@extends('layouts.master')
@section('title')
{{ $event->{localized('title')} }}
@endsection
@section('tags'){{ $event->{localized('tags')} }}
@endsection
@section('metaDesc'){{ $event->{localized('desc_seo')} }}
@endsection
@section('css')
<link rel="stylesheet" href="{{  asset(mix('/css/app.css'))  }}">
<link rel="stylesheet" href="{{ asset(mix('/css/custom.css')) }}">
@endsection
@section('content')
<div class="rs-breadcrumbs bg7 breadcrumbs-overlay">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title">{{ $event->{localized('title')} }}</h1>
                    <ul>
                        <li>
                            <a class="active" href="{{ route('homePage') }}">@lang('lang.home')</a>
                        </li>
                        <li>@lang('lang.event')</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="rs-event-details pt-100 pb-70">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-12">
                <div class="event-details-content">
                    <h3 class="event-title"><a href="#">{{ $event->{localized('title')} }}</a></h3>
                    <div class="event-meta">
                        <div class="event-date">
                            <i class="fa fa-calendar"></i>
                            <span>{{ $event->created_at }}</span>
                        </div>
                    </div>
                    <div class="event-img">
                        <img src="{{ asset('/storage' . $event->image) }}" alt="Event-{{ $event->id }}">
                    </div>
                    <div class="event-desc">
                        {!! $event->{localized('body')} !!}
                    </div>
                    <div class="share-title pt-6">
                        <p class="font-bold"><i class="fa fa-share"></i> @lang('lang.share'):</p>
                    </div>
                    <div id="share-buttons" class="flex ar:flex-row-reverse ar:justify-start">
                        <a href="mailto:?Body={{ route('news-details' , ['id' => $event->id]) }}" title="Mail">
                            <i class="fa fa-envelope fa-2x text-gray-500 ml-2"></i>
                        </a>
                        <a href="javascript:;" onclick="window.print()" title="Print">
                            <i class="fa fa-print fa-2x text-gray-500 ml-2"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?text={{ $event->{localized('title')} }} - {{ route('event' , ['id' => $event->id]) }}"
                            target="_blank" title="Share On Twitter">
                            <i class="fa fa-twitter fa-2x text-blue-400 ml-2"></i>
                        </a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ route('event' , ['id' => $event->id]) }}&title={{ $event->{localized('title')} }}"
                            target="_blank" title="Share on LinkedIn">
                            <i class="fa fa-linkedin fa-2x text-blue-500 ml-2"></i>
                        </a>
                        <a href="http://www.facebook.com/sharer.php?u={{ route('event' , ['id' => $event->id]) }}"
                            target="_blank" title="Share On Facebook">
                            <i class="fa fa-facebook fa-2x text-blue-700 ml-2"></i>
                        </a>
                    </div>
                </div>
            </div>
            @if($news->count() > 0)
            <div class="col-lg-4 col-md-12">
                <div class="sidebar-area">
                    <div class="cate-box">
                        <h3 class="title">@lang('lang.latest_news')</h3>
                        <ul>
                            @foreach($news as $row)
                            <li>
                                <i class="fa fa-angle-right rotateY180" aria-hidden="true"></i>
                                <a
                                    href="{{ route('news-details', ['id' => $row->id ,'slug' => $row->{localized('slug')}]) }}">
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
</div>
@endsection
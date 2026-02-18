@extends('layouts.master')
@section('title' , __('lang.events'))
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
                    <h1 class="page-title">@lang('lang.events')</h1>
                    <ul>
                        <li>
                            <a class="active" href="{{ route('homePage') }}">@lang('lang.home')</a>
                        </li>
                        <li>@lang('lang.events')</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="rs-events-2 sec-spacer">
    <div class="container">
        <div class="row">
            @foreach($events as $event)
            <div class="col-lg-6 col-md-12">
                <div class="event-item mx-auto">
                    <div class="row rs-vertical-middle">
                        <div class="col-md-6">
                            <div class="event-img">
                                <img src="{{ asset('/storage' . $event->image) }}" alt="event-{{ $event->id }}"
                                    style="height: 150px;width:100%">
                                <a class="image-link"
                                    href="{{ route('event' , ['id' => $event->id ,'slug' => $event->{localized('slug')}]) }}">
                                    <i class="fa fa-link"></i>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="event-content">
                                <div class="event-meta">
                                    <div class="event-date">
                                        <i class="fa fa-calendar"></i>
                                        <span>{{ $event->created_at }}</span>
                                    </div>
                                </div>
                                <h3 class="event-title"><a
                                        href="{{ route('event' , ['id' => $event->id ,'slug' => $event->{localized('slug')}]) }}">
                                        <p class="max-h-12 overflow-ellipsis overflow-hidden">
                                            {{ $event->{localized('title')} }}
                                        </p>
                                    </a></h3>
                                <div class="event-btn">
                                    <a
                                        href="{{ route('event' , [ 'id' => $event->id ,'slug' => $event->{localized('slug')}]) }}">@lang('lang.read_more')</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
            {{ $events->links() }}
        </div>
    </div>
</div>
@endsection
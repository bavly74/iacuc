@extends('layouts.pstdsectors')
@section('title' , __('lang.news'))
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
                    <h1 class="page-title">@lang('lang.news')</h1>
                    <ul>
                        <li>
                            <a class="active" href="{{ route('homePage') }}">@lang('lang.home')</a>
                        </li>
                        <li>
                            <a class="active" href="#">@lang('lang.studentAffairs')</a>
                        </li>
                        <li>@lang('lang.news')</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="blog-page-area sec-spacer">
    <div class="container">
        <div class="col-lg-12">
            <div class="row">
                @foreach($news as $row)
                <div class="w-full lg:w-48% shadow-md mb-3 lg:mr-3 px-3">
                    <div class="row blog-inner">
                        <div class="col-lg-6 col-md-12 p-0">
                            <div class="blog-images">
                                <a
                                    href="{{ route('pstd.news-details' , ['id' => $row->id ,'slug' => $row->{localized('slug')}]) }}">
                                    <i class="fa fa-link" aria-hidden="true"></i>
                                    <img src="{{ asset('/storage' . $row->image) }}" alt="news-{{ $row->id }}"
                                        class="h-48 object-cover">
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12">
                            <div class="blog-content">
                                <div class="date" dir="{{ lang() == 'en' ? 'ltr' : 'rtl' }}">
                                    <i class="fa fa-calendar-check-o"></i> {{ $row->created_at }}
                                </div>
                                <h4><a href="{{ route('pstd.news-details' , ['id' => $row->id ,'slug' => $row->{localized('slug')}]) }}"
                                        class="line-clamp-3">{{ $row->{localized('title')} }}</a>
                                </h4>
                                <a class="primary-btn mb-3 lg:!mb-0"
                                    href="{{ route('pstd.news-details' , [ 'id' => $row->id ,'slug' => $row->{localized('slug')}]) }}">@lang('lang.read_more')
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        {{ $news->links() }}
    </div>
</div>
@endsection
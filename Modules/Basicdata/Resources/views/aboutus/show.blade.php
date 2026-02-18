@extends('basicdata::layouts.master')
@section('title' , 'General Settings')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">About Us</h1>
                <br>
                <ul class="breadcrumbs">
                    <li>
                        <a id="first" href="#">
                            <span>You Are Here</span>
                        </a>
                    </li>
                    <li>
                        @if(request()->type == 'main')
                        @php $title = ''; @endphp
                        @elseif(request()->type == 'std')
                        @php $url = route('dashboard.studentsaffairs'); $title = 'Student Affairs'; @endphp
                        @elseif(request()->type == 'pstd')
                        @php $url = route('dashboard.postgraduate'); $title = 'Postgraduate Affairs'; @endphp
                        @else
                        @php $url = route('dashboard.community'); $title = 'Community Sector';@endphp
                        @endif
                        <a href="{{ route('dashboard') }}">
                            <span>Dashboard</span>
                        </a>
                    </li>
                    @if($title)
                    <li>
                        <a href="{{ $url }}">{{ $title }}</a>
                    </li>
                    @endif
                    <li>
                        <a href="#">
                            <span>About Us</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>About Us</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: YOUR CONTENT HERE -->

    <div class="container-fluid container-fullw">
        <div class="row">
            <div class="col-md-12">
                <div class="box-register">

                    <form action="{{ route('about-us.update' , ['type' => request()->type]) }}"
                        enctype="multipart/form-data" method="POST">
                        @csrf
                        <fieldset class="p-4 mx-auto w-full">
                            <legend>
                                About Us
                            </legend>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Title (English)</label>
                                    <input type="text" class="form-control" name="about_title_en" required="required"
                                        value="{{ $about->about_title_en ?? '' }}">
                                    <x-has-error error="about_title_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Title (Arabic)</label>
                                    <input type="text" class="form-control" name="about_title_ar" required="required"
                                        value="{{ $about->about_title_ar ?? '' }}">
                                    <x-has-error error="about_title_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            @if(request()->type == 'main')
                            @hasLocale('en')
                            <div class="form-group">
                                <label>Vision (English)</label>
                                <textarea name="about_vission_en" class="form-control">
                                    {{ $about->about_vission_en ?? '' }}
                            </textarea>
                                <x-has-error error="about_vission_en" />
                            </div>
                            @endhasLocale
                            @hasLocale('ar')
                            <div class="form-group">
                                <label>Vision (Arabic)</label>
                                <textarea name="about_vission_ar" class="form-control">
                                    {{ $about->about_vission_ar ?? '' }}
                                </textarea>
                                <x-has-error error="about_vission_ar" />
                            </div>
                            @endhasLocale
                            @hasLocale('en')
                            <div class="form-group">
                                <label>Mission (English)</label>
                                <textarea name="about_mission_en" class="form-control">
                                    {{ $about->about_mission_en ?? '' }}
                            </textarea>
                                <x-has-error error="about_mission_en" />
                            </div>
                            @endhasLocale
                            @hasLocale('ar')
                            <div class="form-group">
                                <label>Mission (Arabic)</label>
                                <textarea name="about_mission_ar" class="form-control">
                                    {{ $about->about_mission_ar ?? '' }}
                            </textarea>
                                <x-has-error error="about_mission_ar" />
                            </div>
                            @endhasLocale
                            @endif


                            @if(request()->type != 'main')
                            @hasLocale('en')
                            <div class="form-group">
                                <label>Description (English)</label>
                                <textarea name="about_vission_en" class="form-control">
                                    {{ $about->about_vission_en ?? '' }}
                            </textarea>
                                <x-has-error error="about_vission_en" />
                            </div>
                            @endhasLocale

                            @hasLocale('ar')
                            <div class="form-group">
                                <label>Description (Arabic)</label>
                                <textarea name="about_desc_ar" class="form-control">
                                    {{ $about->about_desc_ar ?? '' }}
                            </textarea>
                                <x-has-error error="about_desc_ar" />
                            </div>
                            @endhasLocale
                            @hasLocale('en')
                            <div class="form-group">
                                <label>Link (English)</label>
                                <input type="text" class="form-control" name="link_en" value="{{ $about->link_en }}">
                                <x-has-error error="link_en" />
                            </div>
                            @endhasLocale

                            @hasLocale('ar')
                            <div class="form-group">
                                <label>Link (Arabic)</label>
                                <input type="text" class="form-control" name="link_ar" value="{{ $about->link_ar }}">
                                <x-has-error error="link_ar" />
                            </div>
                            @endhasLocale
                            @endif

                            <div class="form-group">
                                <x-image-modal image="{{ $about->image  ?? ''}}" />
                            </div>
                            <div class="form-group">
                                <label>Image (530 * 470)</label>
                                <input type="file" class="dropify" accept=".png,.jpg,.jpeg" name="image">
                                <x-has-error error="image" />
                            </div>
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary pull-right">
                                    Save <i class="fa fa-arrow-circle-right"></i>
                                </button>
                            </div>
                        </fieldset>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
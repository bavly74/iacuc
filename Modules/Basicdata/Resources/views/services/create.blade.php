@extends('basicdata::layouts.master')
@section('title' , 'Add Service')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Add Service</h1>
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
                        <a href="{{ route('services.index' , ['type' => request()->type]) }}">
                            <span>Services</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span>Add Service</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Add Services</span>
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
                    <form action="{{ route('services.store' , ['type' => request()->type]) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <fieldset class="p-4 mx-auto w-full">
                            <legend>
                                Add Service
                            </legend>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Title (English)</label>
                                    <input class="form-control" type="text" name="title_en" required
                                        value="{{ old('title_en') }}">
                                    <x-has-error error="title_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Title (Arabic)</label>
                                    <input class="form-control" type="text" name="title_ar" required
                                        value="{{ old('title_ar') }}">
                                    <x-has-error error="title_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Link (English)</label>
                                    <input type="url" name="link_en" class="form-control" required
                                        value="{{ old('link_en') }}">
                                    <x-has-error error="link_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Link (Arabic)</label>
                                    <input type="url" name="link_ar" class="form-control" required
                                        value="{{ old('link_ar') }}">
                                    <x-has-error error="link_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            <div class="form-group">
                                <label>Image (259 * 183)</label>
                                <input type="file" name="image" class="dropify" accept=".png,.jpeg,.jpg">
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

    <!-- end: YOUR CONTENT HERE -->

</div>
@endsection
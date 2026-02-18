@extends('basicdata::layouts.master')
@section('title' , 'Manage Leaders Talk')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Manage Leaders Talk</h1>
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
                            <span>Manage Leaders Talk</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Manage Leaders Talk</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                <div class="box-register">
                    <form action="{{ route('testmonial.store' , ['type' => request()->type]) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <fieldset class="mx-auto w-full p-4">
                            <legend>
                                LEADERS TALK
                            </legend>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Name (English)</label>
                                    <input type="text" min="0" class="form-control" name="name_en"
                                        value="{{ $row->name_en ?? ''}}">
                                    <x-has-error error="name_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Name (Arabic)</label>
                                    <input type="text" min="0" class="form-control" name="name_ar"
                                        value="{{ $row->name_ar ?? '' }}">
                                    <x-has-error error="name_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Position (English)</label>
                                    <input type="text" min="0" class="form-control" name="position_en"
                                        value="{{ $row->position_en ?? '' }}">
                                    <x-has-error error="position_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Position (Arabic)</label>
                                    <input type="text" min="0" class="form-control" name="position_ar"
                                        value="{{ $row->position_ar ?? '' }}">
                                    <x-has-error error="position_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Body (English)</label>
                                    <textarea class="form-control ckeditor" cols="10" rows="10" name="body_en">
                            {{ $row->body_en ?? '' }}    
                            </textarea>
                                    <x-has-error error="body_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Body (Arabic)</label>
                                    <textarea class="form-control ckeditor" cols="10" rows="10" name="body_ar"
                                        required="required">
                            {{ $row->body_ar ?? ''}}    
                                </textarea>
                                    <x-has-error error="body_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            @if($row)
                            <div class="form-group">
                                <x-image-modal image="{{ $row->image }}" />
                            </div>
                            @endif
                            <div class="form-group">
                                <label>Image (352 * 325)</label>
                                <input type="file" name="image" class="dropify" accept=".png,.jpeg,.jpg">
                                <x-has-error error="image" />
                            </div>
                            <div class="form-group col-lg-12">
                                <button class="btn btn-success pull-right">Save <i class="fa fa-save"></i></button>
                            </div>
                        </fieldset>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
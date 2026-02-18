@extends('basicdata::layouts.master')
@section('title' , 'Edit Event')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Edit Event</h1>
                <br>
                <ul class="breadcrumbs">
                    <li>
                        <a id="first" href="#">
                            <span>You Are Here</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('dashboard') }}">
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('events.index') }}">
                            <span>Events</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span>Edit Event</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Edit Event</span>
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
                    <form action="{{ route('events.update' , ['id' => $event->id]) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <fieldset class="p-4 mx-auto w-full">
                            <legend>
                                Edit Event
                            </legend>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Title (English)</label>
                                    <input class="form-control" type="text" name="title_en"
                                        value="{{ $event->title_en }}" required>
                                    <x-has-error error="title_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Title (Arabic)</label>
                                    <input class="form-control" type="text" name="title_ar"
                                        value="{{ $event->title_ar }}" required>
                                    <x-has-error error="title_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Body (English)</label>
                                    <textarea class="ckeditor form-control" cols="10" rows="10" name="body_en" required>
                                        {!! $event->body_en !!}
                                        </textarea>
                                    <x-has-error error="body_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Body (Arabic)</label>
                                    <textarea class="ckeditor form-control" cols="10" rows="10" name="body_ar"
                                        required="required">
                                        {!! $event->body_ar !!}
                                        </textarea>
                                    <x-has-error error="body_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            <div class="form-group">
                                <label>Published:</label>
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="radio" name="is_published" required value="1"
                                            {{ $event->is_published ? 'checked' : '' }}>Yes
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="is_published" value="0"
                                            {{ !$event->is_published ? 'checked' : '' }}>No
                                    </label>
                                </div>
                                <x-has-error error="is_published" />
                            </div>
                            @hasLocale('en')
                            <div class="form-group">
                                <label>Tags [English]:</label>
                                <input required type="text" class="form-control" name="tags_en"
                                    placeholder="keyword one,keyword two, ...etc" value="{{ $event->tags_en }}">
                                <x-has-error error="tags_en" />
                            </div>
                            @endhasLocale
                            @hasLocale('ar')
                            <div class="form-group">
                                <label>Tags [Arabic]:</label>
                                <input type="text" class="form-control" name="tags_ar"
                                    placeholder="keyword one,keyword two, ...etc" required="required"
                                    value="{{ $event->tags_ar }}">
                                <x-has-error error="tags_ar" />
                            </div>
                            @endhasLocale
                            @hasLocale('en')
                            <div class="form-group">
                                <label>Description [For SEO] (English):</label>
                                <textarea required class="form-control"
                                    placeholder="A short description for search engins" cols="8" rows="4"
                                    name="desc_seo_en">{{ $event->desc_seo_en }}</textarea>
                                <x-has-error error="desc_seo_en" />
                            </div>
                            @endhasLocale
                            @hasLocale('ar')
                            <div class="form-group">
                                <label>Description [For SEO] (Arabic):</label>
                                <textarea class="form-control" placeholder="A short description for search engins"
                                    cols="8" rows="4" name="desc_seo_ar"
                                    required="required">{{ $event->desc_seo_ar }}</textarea>
                                <x-has-error error="desc_seo_ar" />
                            </div>
                            @endhasLocale
                            <div class="row">
                                <div class="form-group">
                                    <label>Start At</label>
                                    <input type="date" class="form-control" name="start_at"
                                        value="{{ $event->start_at }}">
                                    <x-has-error error="start_at" />
                                </div>
                                <div class="form-group">
                                    <label>End At</label>
                                    <input type="date" class="form-control" name="end_at" value="{{ $event->end_at }}">
                                    <x-has-error error="end_at" />
                                </div>
                            </div>
                            <div class="form-group">
                                <x-image-modal image="{{ $event->image }}" />
                            </div>
                            <div class="form-group">
                                <label>Event Image</label>
                                <input type="file" name="image" class="dropify" accept=".png,.jpg,.jpeg">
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
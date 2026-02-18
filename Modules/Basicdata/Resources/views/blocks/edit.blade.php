@extends('basicdata::layouts.master')
@section('title' , 'Edit Block')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Edit Block</h1>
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
                        <a href="{{ route('blocks.index') }}">
                            <span>Blocks</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span>Edit Block</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Edit Block</span>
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
                    <form action="{{ route('blocks.update' , ['id' => $row->id]) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <fieldset class="p-4 mx-auto w-full">
                            <legend>
                                Edit Block
                            </legend>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Title (English)</label>
                                    <input required type="text" value="{{ old('title_en') ?? $row->title_en }}"
                                        name="title_en" class="form-control">
                                    <x-has-error error="title_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Title (Arabic)</label>
                                    <input required type="text" value="{{ old('title_ar') ?? $row->title_ar }}"
                                        name="title_ar" class="form-control">
                                    <x-has-error error="title_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Body (English)</label>
                                    <textarea class="form-control {{ $row->type == 3 ? 'ckeditor' : '' }}" cols="10"
                                        rows="10" name="body_en" required>
                                        @if($row->type == 3)
                                        {!! old('body_en') ?? $row->body_en !!}
                                        @else
                                        {{ old('body_en') ?? $row->body_en }}
                                        @endif
                                        </textarea>
                                    <x-has-error error="body_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Body (Arabic)</label>
                                    <textarea class="form-control {{ $row->type == 3 ? 'ckeditor' : '' }}" cols="10"
                                        rows="10" name="body_ar" required="required">@if($row->type == 3)
                                        {!! old('body_ar') ?? $row->body_ar !!}
                                        @else
                                        {{ old('body_ar') ?? $row->body_ar }}
                                        @endif</textarea>
                                    <x-has-error error="body_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            @if($row->type !== 3)
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Link (English)</label>
                                    <input required type="text" value="{{ old('link_en') ?? $row->link_en }}"
                                        name="link_en" class="form-control">
                                    <x-has-error error="link_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Link (Arabic)</label>
                                    <input required type="text" value="{{ old('link_ar') ?? $row->link_ar }}"
                                        name="link_ar" class="form-control">
                                    <x-has-error error="link_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            @endif
                            <div class="row !justify-start">
                                <div class="col-lg-6 pl-0">
                                    <div class="form-group">
                                        <label>Published</label>
                                        <select name="published" class="form-control">
                                            <option value="" selected>Choose One</option>
                                            <option value="1" {{ $row->published == 1 ? 'selected' : '' }}>Published
                                            </option>
                                            <option value="0" {{ $row->published == 0 ? 'selected' : '' }}>Not Published
                                            </option>
                                        </select>
                                        <x-has-error error="published" />
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <x-image-modal image="{{ $row->image }}" />
                            </div>
                            <div class="form-group">
                                <label>Image</label>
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
@extends('basicdata::layouts.master')
@section('title' , 'Edit Center & Unit')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Edit Center & Unit</h1>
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
                        <a href="{{ route('center&units.index') }}">
                            <span>Centers & Units</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span>Edit Center & Unit</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Edit Center & Unit</span>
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
                    <form action="{{ route('center&units.update' , ['id' => $center->id]) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <fieldset class="p-4 mx-auto w-full">
                            <legend>
                                Edit Center & Unit
                            </legend>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Title (English)</label>
                                    <input class="form-control" type="text" name="title_en"
                                        value="{{ $center->title_en }}">
                                    <x-has-error error="title_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Title (Arabic)</label>
                                    <input class="form-control" type="text" name="title_ar"
                                        value="{{ $center->title_ar }}">
                                    <x-has-error error="title_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Link (English)</label>
                                    <input type="url" name="link_en" class="form-control"
                                        value="{{ $center->link_en }}">
                                    <x-has-error error="link_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Link (Arabic)</label>
                                    <input type="url" name="link_ar" class="form-control"
                                        value="{{ $center->link_ar }}">
                                    <x-has-error error="link_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            <div class="form-group">
                                <x-image-modal image="{{ $center->image }}" />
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
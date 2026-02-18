@extends('basicdata::layouts.master')
@section('title' , 'Website Settings')
@section('css')
<link rel="stylesheet" href="https://unpkg.com/multiple-select@1.5.2/dist/multiple-select.min.css">
@endsection
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Website Settings</h1>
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
                        <a href="#">
                            <span>Website Settings</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Website Settings</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                <form action="{{ route('website.update' , ['id' => 1]) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        @hasLocale('en')
                        <div class="form-group">
                            <label>Faculty Name (English)</label>
                            <input class="form-control" type="text" name="name_en"
                                value="{{ $row->name_en }}">
                            <x-has-error error="name_en" />
                        </div>
                        @endhasLocale
                        @hasLocale('ar')
                        <div class="form-group">
                            <label>Faculty Name (Arabic)</label>
                            <input class="form-control" type="text" name="name_ar"
                                value="{{ $row->name_ar }}">
                            <x-has-error error="name_ar" />
                        </div>
                        @endhasLocale
                    </div>
                    <div class="row">
                        <div class="form-group">
                            <label>Theme Color</label>
                            <input class="form-control" type="color" name="theme_color"
                                value="{{ $row->theme_color }}">
                            <x-has-error error="theme_color" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group">
                            <label>Email</label>
                            <input class="form-control" type="email" name="email"
                                value="{{ $row->email }}">
                            <x-has-error error="email" />
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input class="form-control" type="number" name="phone"
                                value="{{ $row->phone }}">
                            <x-has-error error="phone" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group">
                            <x-image-modal image="{{ $row->logo }}" />
                        </div>
                        <div class="form-group">
                            <label>Image (100 * 100)</label>
                            <input type="file" name="image" class="dropify" accept=".png,.jpeg,.jpg">
                            <x-has-error error="image" />
                        </div>
                    </div>
                    <div class="form-group pull-right">
                        <button class="btn btn-success">Save <i class="fa fa-save"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
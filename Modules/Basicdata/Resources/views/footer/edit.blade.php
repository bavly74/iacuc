@extends('basicdata::layouts.master')
@section('title' , 'Edit Footer Link')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Edit Footer Item</h1>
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
                        <a href="{{ route('footer.index') }}">
                            <span>Footer Links</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span>Edit Footer Link</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Edit Footer Link</span>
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
                    <form action="{{ route('footer.update' , ['id' => $row->id]) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <fieldset class="p-4 mx-auto w-full">
                            <legend>
                                Edit Footer Link
                            </legend>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Name (English)</label>
                                    <input class="form-control" type="text" name="name_en" value="{{ $row->name_en }}"
                                        required>
                                    <x-has-error error="name_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Name (Arabic)</label>
                                    <input class="form-control" type="text" name="name_ar" value="{{ $row->name_ar }}"
                                        required>
                                    <x-has-error error="name_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Link (English)</label>
                                    <input required type="text" value="{{ $row->link_en }}" name="link_en"
                                        class="form-control">
                                    <x-has-error error="link_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Link (Arabic)</label>
                                    <input required type="text" value="{{ $row->link_ar }}" name="link_ar"
                                        class="form-control">
                                    <x-has-error error="link_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            <div class="row !justify-start">
                                <div class="col-lg-6 pl-0">
                                    <div class="form-group">
                                        <label>Category</label>
                                        <select name="category" class="form-control">
                                            <option value="" selected>Choose One</option>
                                            <option value="1" {{ $row->category ? 'selected' : '' }}>Site Map</option>
                                            <option value="2" {{ $row->category == 2 ? 'selected' : '' }}>Important
                                                Links</option>
                                        </select>
                                        <x-has-error error="category" />
                                    </div>
                                </div>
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
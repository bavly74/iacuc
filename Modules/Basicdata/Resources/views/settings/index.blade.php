@extends('basicdata::layouts.master')
@section('title' , 'View Languages')
@section('css')
<link rel="stylesheet" href="https://unpkg.com/multiple-select@1.5.2/dist/multiple-select.min.css">
@endsection
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Language Settings</h1>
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
                            <span>Language Settings</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Language Settings</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                <form action="{{ route('settings.store') }}" method="POST"
                    onsubmit="return window.confirm('Are You Sure ?')">
                    @csrf
                    <div class="form-group">
                        <label for="">Choose Language(s)</label>
                        <select name="languages[]" id="" class="select form-control" multiple data-placeholder="Choose">
                            <option value="en" {{ $langs->contains('en') ? 'selected' : '' }}>English</option>
                            <option value="ar" {{ $langs->contains('ar') ? 'selected' : '' }}>Arabic</option>
                        </select>
                    </div>
                    <x-has-error error="languages" />
                    <div class="form-group">
                        <button class="btn btn-success">Save <i class="fa fa-save"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('basicdata::layouts.master')
@section('title' , 'View Centers & Units')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Centers & Units</h1>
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
                            <span>Centers & Units</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Edit delete Center & Units</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                @checkfor(['root' , 'centers_add'])
                <h5 class="over-title margin-bottom-15">
                    <a href="{{ route('center&units.create') }}" class="btn btn-success">Add
                        New Center & Unit </a>
                </h5>
                @endcheckfor
                <br>
                <vuetytable :data="{{  json($data) }}" :actions="{{ json($actions) }}" :options="{{ json($options) }}"
                    :classes="`sample_1`" />
            </div>
        </div>
    </div>
</div>
@endsection
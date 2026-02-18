@extends('basicdata::layouts.master')
@section('title' , 'View Admission Tabs')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Admission Tabs Manager</h1>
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
                            <span>Admission Tabs</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                @can('tabs_add')
                <h5 class="over-title margin-bottom-15">
                    <a href="{{ route('admission.create') }}"
                        style="background-color: #3498DB;padding: 10px;border-radius: 8px;color: #fff;font-weight: 700;">Add
                        New Tab</a>
                </h5>
                @endcan
                <br>
                @if(count($errors) >0)

                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                        <li>{{ $error }} </li>
                        @endforeach
                        <ul>
                        </ul>
                </div>
                @endif
                <vuetytable :data="{{  json($data) }}" :actions="{{ json($actions) }}" :options="{{ json($options) }}"
                    :classes="`sample_1`" />
            </div>
        </div>
    </div>
</div>
@endsection
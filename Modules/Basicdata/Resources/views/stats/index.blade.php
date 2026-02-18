@extends('basicdata::layouts.master')
@section('title' , 'View Statistics')
@section('css')
<link rel="stylesheet" href="https://unpkg.com/multiple-select@1.5.2/dist/multiple-select.min.css">
@endsection
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">View Statisitcs</h1>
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
                            <span>View Statisitcs</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>View Statisitcs</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                <form action="{{ route('stats.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="form-group col-lg-6">
                            <label>Students</label>
                            <input type="number" min="0" class="form-control" name="students_count"
                                value="{{ $stats->students_count }}">
                            <x-has-error error="students_count" />
                        </div>
                        <div class="form-group col-lg-6">
                            <label>Postgraduate Students</label>
                            <input type="number" min="0" class="form-control" name="postgraduate_count"
                                value="{{ $stats->postgraduate_count }}">
                        </div>
                        <x-has-error error="postgraduate_count" />
                    </div>
                    <div class="row">
                        <div class="form-group col-lg-6">
                            <label>International Students Count</label>
                            <input type="number" min="0" class="form-control" name="international_count"
                                value="{{ $stats->international_count }}">
                            <x-has-error error="international_count" />
                        </div>
                        <div class="form-group col-lg-6">
                            <label>Employees</label>
                            <input type="number" min="0" class="form-control" name="employees_count"
                                value="{{ $stats->employees_count }}">
                            <x-has-error error="employees_count" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-lg-6">
                            <label>Centers & Units</label>
                            <input type="number" min="0" class="form-control" name="centers_count"
                                value="{{ $stats->centers_count }}">
                            <x-has-error error="centers_count" />
                        </div>
                        <div class="form-group col-lg-6">
                            <label>Staff</label>
                            <input type="number" min="0" class="form-control" name="staff_count"
                                value="{{ $stats->staff_count }}">
                            <x-has-error error="staff_count" />
                        </div>
                    </div>
                    <div class="form-group col-lg-12">
                        <button class="btn btn-success">Save <i class="fa fa-save"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
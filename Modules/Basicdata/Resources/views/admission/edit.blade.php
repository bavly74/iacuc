@extends('basicdata::layouts.master')
@section('title' , 'Edit Admission Tab')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Edit Admission Tab</h1>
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
                        <a href="{{ route('admission.index') }}">
                            <span>Admission Tabs</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span>Edit Tab</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: YOUR CONTENT HERE -->

    <div class="container-fluid container-fullw">
        <div class="row">
            <div class="col-md-12">
                <div class="box-register">
                    <form action="{{ route('admission.update' , ['id' => $row->id]) }}" method="POST">
                        @csrf
                        <fieldset class="p-4 mx-auto w-4/5">
                            <legend>
                                AEditd Admission Tab
                            </legend>
                            <div class="form-group">
                                <label>Title</label>
                                <input class="form-control" type="text" name="name" value="{{ $row->name }}">
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="body" class="ckeditor">
                                    {!! $row->body !!}
                                </textarea>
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
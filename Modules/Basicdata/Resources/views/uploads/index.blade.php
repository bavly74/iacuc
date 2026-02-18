@extends('basicdata::layouts.master')
@section('title' , 'Uploads')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Uploads Manager</h1>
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
                            <span>Uploads</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                @checkfor(['root' , 'uploads_add'])
                <h5 class="over-title margin-bottom-15">
                    <a href="{{ route('uploads.create') }}" class="btn btn-success">Add
                        Upload</a>
                </h5>
                @endcheckfor
                <table class="table table-light sample_1 table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">Title</th>
                            <th class="text-center">File</th>
                            <th class="text-center">Created By</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $row)
                        <tr>
                            <td class="text-center">{{ $row->id }}</td>
                            <td class="text-center">
                                <p class="max-w-xs mx-auto overflow-ellipsis overflow-hidden">{{ $row->title }}</p>
                            </td>
                            <td class="text-center">
                                <a href="{{ asset('/storage' . $row->file) }}"><i class="fa fa-file"></i> File</a></td>
                            </a>
                            <td class="text-center">
                                {{ $row->createdBy->name ?? 'User Deleted' }}
                            </td>
                            <td class="text-center">
                                @checkfor(['root' , 'uploads_delete'])
                                <form action="{{ route('uploads.delete' , ['id' => $row->id]) }}" method="post"
                                    class="inline-block" onsubmit="return confirm('Are You Sure ?')">
                                    @csrf
                                    <button class="btn btn-danger">Delete</button>
                                </form>
                                @endcheckfor
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
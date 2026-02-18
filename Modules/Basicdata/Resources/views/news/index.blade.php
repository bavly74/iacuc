@extends('basicdata::layouts.master')
@section('title' , 'News')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">News Manager</h1>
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
                            <span>News</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Edit delete News</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                @checkfor(['root' , 'news_add'])
                <h5 class="over-title margin-bottom-15">
                    <a href="{{ route('news.create' , ['type' => request()->type]) }}" class="btn btn-success">Add
                        News</a>
                </h5>
                @endcheckfor
                <table class="table table-light sample_1 table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">Title (English)</th>
                            <th class="text-center">Title (Arabic)</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Created By</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $row)
                        <tr>
                            <td class="text-center">{{ $row->id }}</td>
                            <td class="text-center">
                                <p class="max-w-xs mx-auto overflow-ellipsis overflow-hidden">
                                    {{ $row->title_en ?? 'N/A' }}</p>
                            </td>
                            <td class="text-center">
                                <p class="max-w-xs mx-auto overflow-ellipsis overflow-hidden">
                                    {{ $row->title_ar ?? 'N/A' }}</p>
                            </td>
                            <td class="text-center">{{ $row->is_published ? 'Published' : 'Not Published' }}</td>
                            <td class="text-center">
                                {{ $row->createdBy->name ?? 'User Deleted' }}
                            </td>
                            <td class="text-center">
                                @checkfor(['root' , 'news_edit'])
                                <a href="{{ route('news.edit' , ['id' => $row->id]) }}" class="mr-2">
                                    <button class="btn btn-info">Edit</button>
                                </a>
                                @endcheckfor
                                @checkfor(['root' , 'news_delete'])
                                <form action="{{ route('news.delete' , ['id' => $row->id]) }}" method="post"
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
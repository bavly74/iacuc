@extends('basicdata::layouts.master')
@section('title' , 'View Events')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Events Manager</h1>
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
                            <span>Events</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Edit delete Event</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                @checkfor(['root' , 'events_add'])
                <h5 class="over-title margin-bottom-15">
                    <a href="{{ route('events.create') }}" class="btn btn-success">Add
                        New Event</a>
                </h5>
                @endcheckfor
                <br>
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
                                <p class="max-w-xs overflow-hidden overflow-ellipsis mx-auto">
                                    {{ $row->title_en ?? 'N/A'}}
                                </p>
                            </td>
                            <td class="text-center">
                                <p class="max-w-xs overflow-hidden overflow-ellipsis mx-auto">
                                    {{ $row->title_ar ?? 'N/A'}}
                                </p>
                            </td>
                            <td class="text-center">
                                {{ $row->is_published ? 'Published' : 'Not Published'  }}
                            </td>
                            <td class="text-center">
                                {{ $row->createdBy->name ?? 'User Deleted' }}
                            </td>
                            <td class="text-center">
                                @checkfor(['root' , 'events_edit'])
                                <a href="{{ route('events.edit' , ['id' => $row->id]) }}" class="mr-2">
                                    <button class="btn btn-info">Edit</button>
                                </a>
                                @endcheckfor
                                @checkfor(['root' , 'events_delete'])
                                <form action="{{ route('events.delete' , ['id' => $row->id]) }}" method="post"
                                    onsubmit="return confirm('Are You Sure ?')" class="inline-block">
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
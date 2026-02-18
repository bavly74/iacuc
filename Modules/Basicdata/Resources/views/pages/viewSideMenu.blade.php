@extends('basicdata::layouts.master')
@section('title' , 'View Side Menu')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">View Page Side Menu</h1>
                <br>
                <ul class="breadcrumbs">
                    <li>
                        @if(request()->type == 'main')
                        @php $title = ''; @endphp
                        @elseif(request()->type == 'std')
                        @php $url = route('dashboard.studentsaffairs'); $title = 'Student Affairs'; @endphp
                        @elseif(request()->type == 'pstd')
                        @php $url = route('dashboard.postgraduate'); $title = 'Postgraduate Affairs'; @endphp
                        @else
                        @php $url = route('dashboard.community'); $title = 'Community Sector';@endphp
                        @endif
                        <a href="{{ route('dashboard') }}">
                            <span>Dashboard</span>
                        </a>
                    </li>
                    @if($title)
                    <li>
                        <a href="{{ $url }}">{{ $title }}</a>
                    </li>
                    @endif
                    <li>
                        <a href="{{ route('pages.index' , ['type' => request()->type]) }}">
                            <span>Pages</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span>View Side Menu</span>
                        </a>
                    </li>
                </ul>
            </div>.
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>View Side Menu</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->


    <!-- start: YOUR CONTENT HERE -->
    <div class="container-fluid container-fullw">
        <div class="flex flex-row-reverse mb-5">
            <a href="{{ route('sidmenuPageTab.create' , ['id' => request()->route('id') , 'type' => request()->type]) }}"
                class="btn btn-info text-capitalize mb-3">
                <i class="fa fa-plus"></i> add new tab
            </a>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="box-register">
                    <table class="table table-light sample_1 table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">Item (English)</th>
                                <th class="text-center">Item (Arabic)</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $row)
                            <tr>
                                <td class="text-center">{{ $row->id }}</td>
                                <td class="text-center">
                                    <p class="max-w-xs overflow-hidden overflow-ellipsis mx-auto">
                                        {{ $row->item_en ?? 'N/A' }}
                                    </p>
                                </td>
                                <td class="text-center">
                                    <p class="max-w-xs overflow-hidden overflow-ellipsis mx-auto">
                                        {{ $row->item_ar ?? 'N/A' }}
                                    </p>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('sidmenuPage.edit' , ['id' => $row->id , 'type' => request()->type]) }}"
                                        class="mr-2">
                                        <button class="btn btn-info">Edit</button>
                                    </a>
                                    <form
                                        action="{{ route('sidmenuPageTab.delete' , ['id' => $row->id , 'type' => request()->type]) }}"
                                        method="post" onsubmit="return confirm('Are You Sure ?')" class="inline-block">
                                        @csrf
                                        <button class="btn btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- end: YOUR CONTENT HERE -->

</div>
@endsection
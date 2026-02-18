@extends('basicdata::layouts.master')
@section('title' , 'View Menu Items')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Menu Manager</h1>
                <br>
                <ul class="breadcrumbs">
                    <li>
                        <a id="first" href="#">
                            <span>You Are Here</span>
                        </a>
                    </li>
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
                        <a href="#">
                            <span>Menu</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Edit delete Menu</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                @checkfor($permissions)
                <h5 class="over-title margin-bottom-15">
                    <a href="{{ route('menu.create' , ['type' => request()->type]) }}" class="btn btn-primary">Add
                        New Menu Item</a>
                </h5>
                @endcheckfor
                <br>
                <table class="table table-light sample_1 table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">English Title</th>
                            <th class="text-center">Arabic Title</th>
                            <th class="text-center">Sort</th>
                            <th class="text-center">Parent</th>
                            <th class="text-center">Sub Menu</th>
                            <th class="text-center">Created By</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $row)
                        <tr>
                            <td class="text-center">{{ $row->id }}</td>
                            <td class="text-center">{{ $row->{'Title (English)'} }}</td>
                            <td class="text-center">{{ $row->{'Title (Arabic)'} }}</td>
                            <td class="text-center">{{ $row->sort }}</td>
                            <td class="text-center">{{ $row->Parent }}</td>
                            <td class="text-center">{{ $row->{'Sub Menu'} }}</td>
                            <td class="text-center">{{ $row->{'Created By'} }}</td>
                            <td class="text-center">
                                @if(App\Menu::sort($row->parent_id , $row->type , $row->sub_menu_id)->id == $row->id)
                                @checkfor($canEdit)
                                <a href="{{ route('menu.sorting' , ['type' => request()->type ,'parent' => $row->parent_id , 'sub' => $row->sub_menu_id]) }}"
                                    class="mr-2">
                                    <button class="btn btn-warning"> <i class="fa fa-sort"></i> sort</button>
                                </a>
                                @endcheckfor
                                @endif
                                @checkfor($canEdit)
                                <a href="{{ route('menu.edit' , ['id' => $row->id , 'type' => request()->type]) }}"
                                    class="mr-2">
                                    <button class="btn btn-info"><i class="fa fa-edit"></i> Edit</button>
                                </a>
                                @endcheckfor
                                @checkfor($canDelete)
                                <form
                                    action="{{ route('menu.delete' , ['id' => $row->id , 'type' => request()->type]) }}"
                                    method="post" onsubmit="return confirm('Are You Sure ?')" class="inline-block">
                                    @csrf
                                    <button class="btn btn-danger"><i class="fa fa-trash"></i> Delete</button>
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
@extends('basicdata::layouts.master')
@section('title' , 'View Blocks')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Blocks Manager</h1>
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
                            <span>Blocks</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Blocks</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                <br>
                <table class="table table-light sample_1 table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">Title Arabic</th>
                            <th class="text-center">Title English</th>
                            <th class="text-center">Type</th>
                            <th class="text-center">Published</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $row)
                        <tr>
                            <td class="text-center">{{ $row->id }}</td>
                            <td class="text-center">
                                {{ $row->title_ar ?? 'N/A' }}
                            </td>
                            <td class="text-center">
                                {{ $row->title_en ?? 'N/A' }}
                            </td>
                            <td class="text-center">
                                @if ($row->type == 1)
                                Regular Block
                                @elseif($row->type == 2)
                                Banner Block
                                @else
                                PopUp
                                @endif
                            </td>
                            <td class="text-center">
                                {{ $row->published == 1 ? 'Published' : 'Not Published' }}
                            </td>
                            <td class="text-center">
                                @checkfor(['root' , 'blocks_edit'])
                                <a href="{{ route('blocks.edit' , ['id' => $row->id]) }}" class="mr-2">
                                    <button class="btn btn-info"><i class="fa fa-edit"></i> Edit</button>
                                </a>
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
@extends('basicdata::layouts.master')
@section('title' , 'View Social Links')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Social Links Manager</h1>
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
                            <span>Social Links</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Social Links</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                @checkfor(['root' , 'social_add'])
                <h5 class="over-title margin-bottom-15">
                    <a href="{{ route('social.create') }}" class="btn btn-primary">Add
                        New Social Link</a>
                </h5>
                @endcheckfor
                <br>
                <table class="table table-light sample_1 table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">Platform</th>
                            <th class="text-center">Link English</th>
                            <th class="text-center">Link Arabic</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $row)
                        <tr>
                            <td class="text-center">{{ $row->id }}</td>
                            <td class="text-center">
                                @if($row->social_platform == 1)
                                Facebook
                                @elseif($row->social_platform == 2)
                                Instagram
                                @elseif($row->social_platform == 3)
                                Youtube
                                @elseif($row->social_platform == 4)
                                Twitter
                                @elseif($row->social_platform == 5)
                                Linkedin
                                @else
                                Telegram
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ $row->link_en }}">Link (EN)</a>
                            </td>
                            <td class="text-center">
                                <a href="{{ $row->link_ar }}">Link (AR)</a>
                            </td>
                            <td class="text-center">
                                @checkfor(['root' , 'social_edit'])
                                <a href="{{ route('social.edit' , ['id' => $row->id]) }}" class="mr-2">
                                    <button class="btn btn-info"><i class="fa fa-edit"></i> Edit</button>
                                </a>
                                @endcheckfor
                                @checkfor(['root' , 'social_delete'])
                                <form action="{{ route('social.delete' , ['id' => $row->id]) }}" method="post"
                                    onsubmit="return confirm('Are You Sure ?')" class="inline-block">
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
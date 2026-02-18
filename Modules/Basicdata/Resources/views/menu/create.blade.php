@extends('basicdata::layouts.master')
@section('title' , 'Add Menu Item')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Add Menu Item</h1>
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
                        <a href="{{ route('menu.index' , ['type' => request()->type]) }}">
                            <span>Menu</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span>Add Menu Item</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Add Menu Item</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: YOUR CONTENT HERE -->

    <div class="container-fluid container-fullw">
        <div class="row">
            <div class="col-md-12">
                <div class="box-register">
                    <form action="{{ route('menu.store' , ['type' => request()->type]) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <fieldset class="p-4 mx-auto w-full">
                            <legend>
                                Add Menu Item
                            </legend>
                            <strong class="text-red-600 font-bold mb-4 block">Item Will Automatically Have A Sort
                                Number</strong>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Title (English)</label>
                                    <input class="form-control" type="text" name="title_en"
                                        value="{{ old('title_en') }}" required>
                                    <x-has-error error="title_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Title (Arabic)</label>
                                    <input class="form-control" type="text" name="title_ar"
                                        value="{{ old('title_ar') }}" required>
                                    <x-has-error error="title_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Link (English)</label>
                                    <input required type="text" value="#" name="link_en" class="form-control">
                                    <x-has-error error="link_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Link (Arabic)</label>
                                    <input required type="text" value="#" name="link_ar" class="form-control">
                                    <x-has-error error="link_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            <div class="form-group">
                                <label>Link Target</label>
                                <select name="link_target" class="form-control">
                                    <option value="" selected>Choose One</option>
                                    <option value="_self">_self</option>
                                    <option value="_blank">_blank</option>
                                </select>
                                <x-has-error error="link_target" />
                            </div>
                            <div class="form-group">
                                <label>Parent Element</label>
                                <select name="parent_id" class="form-control"
                                    @change="getSubMenuElements($event , '{{ request()->type }}')">
                                    <option value="" selected>Choose One</option>
                                    <option value="0">No Parent</option>
                                    @foreach($parentMenuItems as $item)
                                    <option value="{{ $item->id }}">
                                        @hasLocale('ar')
                                        {{ $item->title_ar }}
                                        @endhasLocale
                                        @hasLocale('en')
                                        {{ $item->title_en }}
                                        @endhasLocale
                                    </option>
                                    @endforeach
                                </select>
                                <x-has-error error="parent_id" />
                            </div>
                            <div class="form-group" v-if="subMenuElements.length > 0">
                                <label>Sub Parent Element</label>
                                <select name="sub_menu_id" class="form-control">
                                    <option value="" selected>Choose One</option>
                                    <option value="0">No Sub Parent
                                    <option :value="element.id" v-for="element in subMenuElements" :key="element.id">
                                        @hasLocale('ar')
                                        @{{ element.title_ar }}
                                        @endhasLocale
                                        @hasLocale('en')
                                        @{{ element.title_en }}
                                        @endhasLocale
                                    </option>
                                </select>
                                <x-has-error error="sub_menu_id" />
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
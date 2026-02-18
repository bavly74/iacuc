@extends('basicdata::layouts.master')
@section('title' , 'Edit Menu Item')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Edit Menu Item</h1>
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
                            <span>Edit Menu Item</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Edit Menu Item</span>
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
                    <form action="{{ route('menu.update' , ['id' => $menu->id , 'type' => request()->type]) }}"
                        method="POST">
                        @csrf
                        <fieldset class="p-4 mx-auto w-full">
                            <legend>
                                Edit Menu Item
                            </legend>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Title (English)</label>
                                    <input class="form-control" type="text" name="title_en"
                                        value="{{ $menu->title_en }}">
                                    <x-has-error error="title_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Title (Arabic)</label>
                                    <input class="form-control" type="text" name="title_ar"
                                        value="{{ $menu->title_ar }}">
                                    <x-has-error error="title_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Link</label>
                                    <input type="text" value="{{ $menu->link_en }}" name="link_en" class="form-control">
                                    <x-has-error error="link_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Link</label>
                                    <input type="text" value="{{ $menu->link_ar }}" name="link_ar" class="form-control">
                                    <x-has-error error="link_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            <div class="form-group">
                                <label>Link Target</label>
                                <select name="link_target" class="form-control">
                                    <option value="" selected>Choose One</option>
                                    <option value="_self" {{ $menu->link_target == '_self' ? 'selected' : '' }}>_self
                                    </option>
                                    <option value="_blank" {{ $menu->link_target == '_blank' ? 'selected' : '' }}>_blank
                                    </option>
                                </select>
                                <x-has-error error="link_target" />
                            </div>
                            <div class="form-group">
                                <label>Parent Element</label>
                                <select name="parent_id" class="custom-select form-control"
                                    @change="getSubMenuElements($event , '{{ request()->type }}')">
                                    <option value="" selected>Choose One</option>
                                    <option value="0" {{ $menu->parent_id == 0 ? 'selected' : '' }}>No Parent</option>
                                    @foreach($parentMenuItems as $item)
                                    @if($menu->parent_id == $item->id)
                                    <option value="{{ $item->id }}" selected>
                                        @hasLocale('ar')
                                        {{ $item->title_ar }}
                                        @endhasLocale
                                        @hasLocale('en')
                                        {{ $item->title_en }}
                                        @endhasLocale
                                    </option>
                                    @else
                                    <option value="{{ $item->id }}">
                                        @hasLocale('ar')
                                        {{ $item->title_ar }}
                                        @endhasLocale
                                        @hasLocale('en')
                                        {{ $item->title_en }}
                                        @endhasLocale
                                    </option>
                                    @endif
                                    @endforeach
                                </select>
                                <x-has-error error="parent_id" />
                            </div>
                            <div class="form-group">
                                <label>Sub Parent Element</label>
                                <select name="sub_menu_id" class="form-control">
                                    <option value="">Choose One</option>
                                    @if ($menu->sub_menu_id == 0)
                                    <option value="0" selected>No Sub Parent</option>
                                    @else
                                    <option value="0">No Sub Parent</option>
                                    @endif
                                    <template v-if="subMenuElements.length == 0 && status == false">
                                        @foreach ($subMenuElements as $row)
                                        @if($row->id == $menu->sub_menu_id && $menu->sub_menu_id !== 0)
                                        <option value="{{ $row->id }}" selected>
                                            @hasLocale('ar')
                                            {{ $row->title_ar }}
                                            @endhasLocale
                                            @hasLocale('en')
                                            {{ $row->title_en }}
                                            @endhasLocale
                                        </option>
                                        @else
                                        <option value="{{ $row->id }}">
                                            @hasLocale('ar')
                                            {{ $row->title_ar }}
                                            @endhasLocale
                                            @hasLocale('en')
                                            {{ $row->title_en }}
                                            @endhasLocale
                                        </option>
                                        @endif
                                        @endforeach
                                    </template>
                                    <template v-if="subMenuElements.length > 0">
                                        <option :value="element.id" v-for="element in subMenuElements"
                                            :key="element.id">
                                            @hasLocale('ar')
                                            @{{ element.title_ar }}
                                            @endhasLocale
                                            @hasLocale('en')
                                            @{{ element.title_en }}
                                            @endhasLocale
                                        </option>
                                    </template>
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
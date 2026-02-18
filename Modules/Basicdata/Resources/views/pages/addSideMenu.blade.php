@extends('basicdata::layouts.master')
@section('title' , 'Add Side Menu')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Add Side Menu Tab</h1>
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
                            <span>Add Side Menu Tab</span>
                        </a>
                    </li>
                </ul>
            </div>.
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Add Side Menu Tab</span>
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
                    <form
                        action="{{ route('sidmenuPageTab.store' , ['id' => request()->route('id') , 'type' => request()->type]) }}"
                        method="POST" enctype="multipart/form-data">
                        {{ csrf_field() }}
                        <div class="row">
                            @hasLocale('ar')
                            <div class="form-group">
                                <label>Item (Arabic)</label>
                                <input type="text" name="item_ar" class="form-control" v-model="item_ar"
                                    @keyup="checkText">
                                @if($errors->has('item_ar'))
                                <span class="text-danger">{{ $errors->first('item_ar') }}</span>
                                @endif
                            </div>
                            @endhasLocale
                            @hasLocale('en')
                            <div class="form-group">
                                <label>Item (English)</label>
                                <input type="text" name="item_en" class="form-control" v-model="item_en"
                                    @keyup="checkText">
                                @if($errors->has('item_en'))
                                <span class="text-danger">{{ $errors->first('item_en') }}</span>
                                @endif
                            </div>
                            @endhasLocale
                        </div>
                        <div class="row">
                            @hasLocale('ar')
                            <div class="form-group">
                                <label>Content (Arabic)</label>
                                <textarea class="ckeditor form-control" cols="10" rows="10" name="content_ar"
                                    required="required">{!! session('content_ar') ?? old('content_ar')  !!}</textarea>
                                @if($errors->has('content_ar'))
                                <span class="text-danger">{{ $errors->first('content_ar') }}</span>
                                @endif
                            </div>
                            @endhasLocale
                            @hasLocale('en')
                            <div class="form-group">
                                <label>Content (English)</label>
                                <textarea class="ckeditor form-control" cols="10" rows="10" name="content_en"
                                    required="required">{!! session('content_en')  ?? old('content_en') !!}</textarea>
                                @if($errors->has('content_en'))
                                <span class="text-danger">{{ $errors->first('content_en') }}</span>
                                @endif
                            </div>
                            @endhasLocale
                        </div>
                        <div class="row">
                            <div class="w-full" style="margin-top: 15px">
                                <h4 class="mb-5">Set Tabs Order</h4>
                                <table class="table table-striped table-bordered table-hover orders">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th class="text-capitalize text-center">
                                                id
                                            </th>
                                            <th class="text-center text-capitalize">item (English)</th>
                                            <th class="text-center text-capitalize">item (Arabic)</th>
                                            <th class="text-center text-capitalize">Order</th>
                                        </tr>
                                    </thead>
                                    <tr class="odd reactive-row" style="display: none">
                                        <td class="text-center">#</td>
                                        <td class="text-center item_en_auto">@{{ item_en || 'N/A' }}</td>
                                        <td class="text-center item_ar_auto">@{{ item_ar || 'N/A' }}</td>
                                        <td class="text-center">
                                            <select name="new_order" class="form-control">
                                                <option value="" selected>Choose One</option>
                                                @foreach($sideMenu as $key => $number)
                                                <option value="{{ $key +1 }}">{{ $key +1 }}</option>
                                                @endforeach
                                                <option value="{{ collect($sideMenu)->count() + 1 }}">
                                                    {{ collect($sideMenu)->count() + 1 }}</option>
                                            </select>
                                        </td>
                                    </tr>
                                    @foreach($sideMenu as $key => $item)
                                    <tr class="{{ $key % 2 == 0 ?  'even' : 'odd'}}">
                                        <td class="text-center list-complete-item">
                                            {{ $item->id }}
                                        </td>
                                        <td class="text-center list-complete-item">
                                            {{ $item->item_en ?? 'N/A' }}
                                        </td>
                                        <td class="text-center list-complete-item">
                                            {{ $item->item_ar ?? 'N/A' }}
                                        </td>
                                        <td class="text-center list-complete-item">
                                            <select name="order_id[{{$item->id}}]`" class="form-control">
                                                <option value="">Choose One</option>
                                                @foreach($sideMenu as $key => $number)
                                                @if($key + 1 == $item->order_id)
                                                <option value="{{ $key +1 }}" selected>{{ $key +1 }}</option>
                                                @else
                                                <option value="{{ $key +1 }}">{{ $key +1 }}</option>
                                                @endif
                                                @endforeach
                                                <option class="reactive" style="display: none"
                                                    value="{{ collect($sideMenu)->count() + 1 }}">
                                                    {{ collect($sideMenu)->count() + 1 }}</option>
                                            </select>
                                        </td>
                                    </tr>
                                    @endforeach
                                </table>
                            </div>
                        </div>
                        <div class="form-group col-lg-12" style="margin-top: 15px">
                            <button class="btn btn-success" type="submit">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- end: YOUR CONTENT HERE -->

</div>
@endsection
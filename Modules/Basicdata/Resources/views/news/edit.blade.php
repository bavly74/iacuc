@extends('basicdata::layouts.master')
@section('title' , 'Edit News')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Edit News</h1>
                <br>
                <ul class="breadcrumbs">
                    <li>
                        <a id="first" href="#">
                            <span>You Are Here</span>
                        </a>
                    </li>
                    <li>
                        @if(request()->type == 'main')
                        @php $url = route('dashboard') @endphp
                        @elseif(request()->type == 'std')
                        @php $url = route('dashboard.studentsaffairs') @endphp
                        @elseif(request()->type == 'pstd')
                        @php $url = route('dashboard.postgraduate') @endphp
                        @else
                        @php $url = route('dashboard.community') @endphp
                        @endif
                        <a href="{{ $url }}">
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('news.index' , ['type' => request()->type]) }}">
                            <span>news</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span>Edit News</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Edit News</span>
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
                    <form action="{{ route('news.update' , ['id' => $news->id , 'type' => request()->type]) }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf
                        <fieldset class="p-4 mx-auto w-full">
                            <legend>
                                Edit News
                            </legend>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Title (English)</label>
                                    <textarea class="form-control resize-none news_title" name="title_en" cols="5"
                                        rows="5" v-model="news_title" maxlength="275"
                                        required>{{ $news->title_en  }}</textarea>
                                    <div class="word-counter">
                                        <span class="typed"
                                            :class="{'text-red-700' : checkTitleCountWords}">@{{ news_title.length }}</span>
                                        / 275
                                    </div>
                                    <x-has-error error="title_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Title (Arabic)</label>
                                    <textarea class="form-control resize-none news_title_ar" name="title_ar"
                                        required="required" cols="5" rows="5" v-model="news_ar_title"
                                        maxlength="275">{{ $news->title_ar  }}</textarea>
                                    <div class="word-counter">
                                        <span class="typed"
                                            :class="{'text-red-700' : checkArTitleCountWords}">@{{ news_ar_title.length }}</span>
                                        / 275
                                    </div>
                                    <x-has-error error="title_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Body (English)</label>
                                    <textarea class="ckeditor form-control" cols="10" rows="10" name="body_en" required>
                                        {!! $news->body_en !!}
                                        </textarea>
                                    <x-has-error error="body_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Body (Arabic)</label>
                                    <textarea class="ckeditor form-control" cols="10" rows="10" name="body_ar"
                                        required="required">
                                        {!! $news->body_ar !!}
                                        </textarea>
                                    <x-has-error error="body_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            <div class="form-group">
                                <label>Published:</label>
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="radio" name="is_published" required value="1"
                                            {{ $news->is_published ? 'checked' : ''}}>Yes
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="is_published" value="0"
                                            {{ !$news->is_published ? 'checked' : ''}}>No
                                    </label>
                                </div>
                                <x-has-error error="is_published" />
                            </div>
                            @hasLocale('en')
                            <div class="form-group">
                                <label>Tags [English]:</label>
                                <input type="text" class="form-control" name="tags_en"
                                    placeholder="keyword one,keyword two, ...etc" value="{{ $news->tags_en }}" required>
                                <x-has-error error="tags_en" />
                            </div>
                            @endhasLocale
                            @hasLocale('ar')
                            <div class="form-group">
                                <label>Tags [Arabic]:</label>
                                <input type="text" class="form-control" name="tags_ar"
                                    placeholder="keyword one,keyword two, ...etc" required="required"
                                    value="{{ $news->tags_ar }}">
                                <x-has-error error="tags_ar" />
                            </div>
                            @endhasLocale
                            @hasLocale('en')
                            <div class="form-group">
                                <label>Description [For SEO] (English):</label>
                                <textarea required class="form-control"
                                    placeholder="A short description for search engins" cols="8" rows="4"
                                    name="desc_seo_en">{{ $news->desc_seo_en }}</textarea>
                                <x-has-error error="desc_seo_en" />
                            </div>
                            @endhasLocale
                            @hasLocale('ar')
                            <div class="form-group">
                                <label>Description [For SEO] (Arabic):</label>
                                <textarea class="form-control" placeholder="A short description for search engins"
                                    cols="8" rows="4" name="desc_seo_ar"
                                    required="required">{{ $news->desc_seo_ar }}</textarea>
                                <x-has-error error="desc_seo_ar" />
                            </div>
                            @endhasLocale
                            <div class="form-group">
                                <x-image-modal image="{{ $news->image }}" />
                            </div>
                            <div class="form-group">
                                <label>News Image</label>
                                <input type="file" name="image" class="dropify" accept=".png,.jpeg,.jpg">
                                <x-has-error error="image" />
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
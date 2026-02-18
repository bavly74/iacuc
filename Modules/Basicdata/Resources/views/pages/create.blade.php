@extends('basicdata::layouts.master')
@section('title' , 'Add Page')
@section('content')
<div class="wrap-content container" id="container">
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Add New Page</h1>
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
                        <a href="{{ route('pages.index' , ['type' => request()->type]) }}">
                            <span>Pages</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span>Add New Page</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Add New Page</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: YOUR CONTENT HERE -->

    <div class="container-fluid container-fullw">
        <div class="row">
            <div class="col-lg-12">
                <div class="row">
                    <h4 class="mb-4 ml-4">Choose A Template</h4>
                    <div class="col-lg-2">
                        <div class="form-group">
                            <label for="template_1" class="text-capitalize">
                                Default Template
                            </label>
                            <div>
                                <input type="radio" value="0" name="template" id="template_1"
                                    {{ count($errors->all()) > 0 ? 'checked' : '' }}>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="form-group">
                            <label for="template_2" class="text-capitalize">
                                SideMenu Template
                            </label>
                            <div>
                                <input type="radio" value="1" name="template" id="template_2">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="box-register {{ count($errors->all()) > 0 ? '' : 'hidden' }}">
                    <form action="{{ route('pages.store' , ['type' => request()->type]) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <fieldset class="mx-auto w-full p-4">
                            <legend>
                                New Page
                            </legend>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Title (English)</label>
                                    <input type="text" class="form-control" name="title_en" required="required"
                                        value="{{ old('title_en') }}">
                                    <x-has-error error="title_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Title (Arabic)</label>
                                    <input type="text" class="form-control" name="title_ar" required="required"
                                        value="{{ old('title_ar') }}">
                                    <x-has-error error="title_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            <div class="row">
                                @hasLocale('en')
                                <div class="form-group">
                                    <label>Body (English)</label>
                                    <textarea class="form-control ckeditor" cols="10" rows="6" name="body_en"
                                        required="required">{!! old('body_en') !!}</textarea>
                                    <x-has-error error="body_en" />
                                </div>
                                @endhasLocale
                                @hasLocale('ar')
                                <div class="form-group">
                                    <label>Body (Arabic)</label>
                                    <textarea class="form-control ckeditor" cols="10" rows="6" name="body_ar"
                                        required="required">{!! old('body_ar') !!}</textarea>
                                    <x-has-error error="body_ar" />
                                </div>
                                @endhasLocale
                            </div>
                            <div class="form-group">
                                <label>Published</label>
                                <div class="row flex" style="justify-content: flex-start">
                                    <div class="form-group" style="margin-right: 10px;width:auto">
                                        <label for="yes" class="mr-2">Yes</label>
                                        <input type="radio" id="yes" name="is_published" value="1">
                                    </div>
                                    <div class="form-group" style="width:auto">
                                        <label for="no" class="mr-2">No</label>
                                        <input type="radio" id="no" name="is_published" value="0">
                                    </div>
                                </div>
                                <x-has-error error="is_published" />
                            </div>
                            @hasLocale('en')
                            <div class="form-group">
                                <label>Seo Tags (English) <span class="text-danger">(Press Enter After You
                                        Type)</span></label>
                                <input type="text" name="tags_en" class="tagify">
                                <x-has-error error="tags_en" />
                            </div>
                            @endhasLocale
                            @hasLocale('ar')
                            <div class="form-group">
                                <label>Seo Tags (Arabic) <span class="text-danger">(Press Enter After You
                                        Type)</span></label>
                                <input type="text" name="tags_ar" class="tagify">
                                <x-has-error error="tags_ar" />
                            </div>
                            @endhasLocale
                            @hasLocale('en')
                            <div class="form-group">
                                <label for="">Seo Description (English)</label>
                                <textarea name="desc_seo_en"
                                    class="form-control resize-none">{{ old('desc_seo_en') }}</textarea>
                                <x-has-error error="desc_seo_en" />
                            </div>
                            @endhasLocale
                            @hasLocale('ar')
                            <div class="form-group">
                                <label for="">Seo Description (Arabic)</label>
                                <textarea name="desc_seo_ar"
                                    class="form-control resize-none">{{ old('desc_seo_ar') }}</textarea>
                                <x-has-error error="desc_seo_ar" />
                            </div>
                            @endhasLocale
                            <div class="form-group">
                                <label for="">Banner Image 1920 * 700 <span class="text-danger">(Not
                                        Required)</span></label>
                                <input type="file" name="image" class="dropify">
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
@section('js')
<script>
    document.querySelectorAll('input[name="template"]').forEach((radio) => {
        radio.addEventListener('change' , function(){
        if(radio.value == '0'){
            document.querySelector('.box-register').classList.remove('hidden');
        }else{
            document.querySelector('.box-register').classList.add('hidden');
            window.location = "{{ route('sidmenuPage' , ['type' => request()->type]) }}";
        }
        });
   });
</script>
@endsection
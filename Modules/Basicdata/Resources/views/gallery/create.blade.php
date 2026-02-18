@extends('basicdata::layouts.master')
@section('title' , 'Gallery Images')
@section('css')
<link rel="stylesheet" href="{{ asset('/css/dashboard/image-uploader.min.css') }}">
@endsection
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Gallery Images</h1>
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
                            <span>Gallery Images</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Gallery Images</span>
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
                    <form action="{{ route('gallery.store' , ['type' => request()->type]) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <fieldset class="p-4 mx-auto w-full">
                            <legend>
                                Gallery Images
                            </legend>
                            <div class="form-group">
                                <label>Upload Gallery Images Here 👇 <span class="text-danger">(300 * 200)
                                        Preffered</span></label>
                                <div class="images relative">
                                    @if($gallery->count() > 0)
                                    <div class="absolute left-4 top-1 cursor-pointer"><i class="fa fa-upload"></i> Add
                                        More Image(s)</div>
                                    @endif
                                </div>
                                @if($errors->all())
                                <div class="alert alert-danger my-3">
                                    <ul>
                                        @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                @endif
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
<script src="{{ asset('/js/dashboard/image-uploader.min.js') }}"></script>
<script>
    let images = [];
    const assetUrl = '{{ asset('/storage') }}';
    fetch('{{ route('gallery.getImages') }}')
    .then(res => res.json())
    .then(data => {
        Array.from(data).forEach(img => {
            let imgSrc = img.src;
            img.src = assetUrl + imgSrc;
        });
        images = data;
        $('.images').imageUploader({
        preloaded: images
    });
    });
</script>
@endsection
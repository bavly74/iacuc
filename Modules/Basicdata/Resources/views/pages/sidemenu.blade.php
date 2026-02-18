@extends('basicdata::layouts.master')
@section('title' , 'Add Page')
@section('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
@endsection
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Create New Page</h1>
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
                            <span>Create New Page</span>
                        </a>
                    </li>
                </ul>
            </div>.
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Create New Page</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->


    <!-- start: YOUR CONTENT HERE -->
    <div class="container-fluid container-fullw">
        @if(session('success'))
        <div class="alert alert-success col-lg-12">
            {{ session('success') }}
        </div>
        @endif
        <div class="row">
            <div class="col-md-12">
                <div class="box-register">
                    <form action="">
                        <template-maker type="{{ $type }}" :locale="{{ \App\langs::get()->pluck('lang') }}" />
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- end: YOUR CONTENT HERE -->

</div>
@endsection
@section('js')
<script src="{{ asset('/js/dropify.min.js') }}"></script>
<script>
    $(document).ready(function () {
        // Basic
        $('.dropify').dropify();
        
        // Used events
        var drEvent = $('#input-file-events').dropify();
        drEvent.on('dropify.beforeClear', function (event, element) {
            return confirm("Do you really want to delete \"" + element.file.name + "\" ?");
        });
        drEvent.on('dropify.afterClear', function (event, element) {
            alert('File deleted');
        });
        drEvent.on('dropify.errors', function (event, element) {
            console.log('Has Errors');
        });
        var drDestroy = $('#input-file-to-destroy').dropify();
        drDestroy = drDestroy.data('dropify')
        $('#toggleDropify').on('click', function (e) {
            e.preventDefault();
            if (drDestroy.isDropified()) {
                drDestroy.destroy();
            } else {
                drDestroy.init();
            }
        })
    });
</script>
@endsection
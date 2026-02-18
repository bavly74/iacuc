<!DOCTYPE html>
<html lang="{{ lang() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="@yield('metaDesc')" />
    <meta name="keywords" content="@yield('tags')">

    <meta property="og:image" content="{{ asset('/storage/' . app('settings')->logo) }}" />
    <meta property="og:image:secure_url" content="{{ asset('/storage/' . app('settings')->logo) }}" />
    <meta property="og:url" content="{{ Request::url() }}" />
    <meta property="og:type" content="article">
    <meta property="og:title" content="@yield('title')" />

    <title>@yield('title' , env('APP_NAME'))</title>
    <link rel="shortcut icon" href="{{url('/pic/favicon.png')}}" />
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Montserrat:400,500,600,700|Roboto+Condensed:400,500,600,700">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
        integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w=="
        crossorigin="anonymous">
    @yield('css')
    @if(App::getlocale() == 'en')
    <link rel="stylesheet" href="{{ asset(mix('css/theme-en.css')) }}">
    @else
    <link rel="stylesheet" href="{{ asset(mix('css/theme-ar.css')) }}">
    @endif
</head>

<body class="home2" style="--main--color: {{ app('settings')->theme_color }}">

    {{-- preloader --}}

    {{-- <div class="book_preload">
        <div class="book">
            <div class="book__page"></div>
            <div class="book__page"></div>
            <div class="book__page"></div>
        </div>
    </div> --}}

    {{-- preloader --}}

    {{-- header --}}

    @include('includes.header')

    {{-- header --}}

    @yield('content')

    {{-- right nav --}}

    @include('includes.right-nav')

    {{-- right nav --}}

    {{-- footer --}}

    @include('includes.footer')

    {{-- footer --}}


    {{-- search modal --}}

    @include('includes.search-modal')

    {{-- search modal --}}

    <script src="{{ asset('/js/modernizr.min.js') }}"></script>
    <script src="{{ asset('/js/jquery.min.js') }}"></script>
    <script src="{{ asset('/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('/js/slick.min.js') }}"></script>
    <script src="{{ asset('/js/isotope.min.js') }}"></script>
    <script src="{{ asset('/js/imagesloaded.min.js') }}"></script>
    <script src="{{ asset('/js/wow.js') }}"></script>
    <script src="{{ asset('/js/waypoints.min.js') }}"></script>
    <script src="{{ asset('/js/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('/js/rs-main.js') }}"></script>
    <script src="{{ asset('/js/plugins.js') }}"></script>
    <script src="{{ asset('/js/main.js') }}"></script>
    @yield('js')
</body>

</html>
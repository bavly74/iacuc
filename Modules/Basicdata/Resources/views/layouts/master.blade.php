<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title' , env('APP_LARAVEL'))</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('/css/dashboard/vanilla-calendar.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/dashboard/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/dashboard/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/dashboard/themify-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/dashboard/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/dashboard/perfect-scrollbar.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/dashboard/switchery.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/dashboard/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/dashboard/plugins.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/dashboard/theme-1.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/dashboard/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/dashboard/DT_bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/dashboard/jquery.bootstrap-touchspin.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/dashboard/bootstrap-datepicker3.standalone.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/dashboard/bootstrap-timepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/dashboard/lightbox.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/dashboard/dropify.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/basicdata.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/dashboard/tagify.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
        integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    @yield('css')
    <style>
        *,
        *:before,
        *:after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }



        ul {
            list-style: none;
        }

        .cf {

            &:before,
            &:after {
                content: ' ';
                display: table;
            }

            &:after {
                clear: both;
            }
        }



        .inner {

            margin: 0 auto;
        }



        .breadcrumbs ul {
            border-left: 1px solid #ddd;
            border-right: 1px solid #ddd;
        }

        .breadcrumbs li {
            float: left;
            width: 20%;
            color: #000 !important;
        }

        .breadcrumbs a {
            position: relative;
            display: block;
            padding: 5px;
            padding-right: 0 !important;
            /* important overrides media queries */
            font-size: 13px;
            font-weight: bold;
            text-align: center;
            cursor: pointer;
            background-color: #aaaaaa1a;
            color: #333;
        }

        .breadcrumbs a:hover {
            background: #004e66;
            color: #fff;
        }

        .breadcrumbs a.active {
            color: #777;
            background-color: #fafafa;
        }



        .breadcrumbs a:before,
        .breadcrumbs a:after {
            content: '';
            position: absolute;
            top: 0;
            left: 100%;
            z-index: 1;
            display: block;
            width: 0;
            height: 0;
            border-top: 14px solid transparent;
            border-bottom: 14px solid transparent;
            border-left: 16px solid transparent;
        }

        .breadcrumbs a:before {
            margin-left: 1px;
            border-left-color: #d5d5d5;
        }

        .breadcrumbs a:after {
            border-left-color: #eee;
        }

        #first:after {
            background-color: #004e66 !important;
            border-left-color: #004e66 !important;
        }

        #first {
            background-color: #004e66 !important;
            color: #fff;
        }

        .breadcrumbs a:hover:after {
            border-left-color: #004e66;
        }

        .breadcrumbs a.active:after {
            border-left-color: #fafafa;
        }

        .breadcrumbs li:last-child a:before,
        .breadcrumbs li:last-child a:after {
            display: none;
        }

        @media (max-width: 720px) {
            .breadcrumbs a {
                padding: 15px;
            }

            .breadcrumbs a:before,
            .breadcrumbs a:after {
                border-top-width: 26px;
                border-bottom-width: 26px;
                border-left-width: 13px;
            }
        }

        @media (max-width: 620px) {
            .breadcrumbs a {
                padding: 10px;
                font-size: 12px;
            }

            .breadcrumbs a:before,
            .breadcrumbs a:after {
                border-top-width: 22px;
                border-bottom-width: 22px;
                border-left-width: 11px;
            }
        }

        @media (max-width: 520px) {
            .breadcrumbs a {
                padding: 5px;
            }

            .breadcrumbs a:before,
            .breadcrumbs a:after {
                border-top-width: 16px;
                border-bottom-width: 16px;
                border-left-width: 8px;
            }

            .breadcrumbs li a span:first-child {
                display: block;
                margin: 0 auto;
            }

            .breadcrumbs li a span:last-child {
                display: none;
            }

        }

        .mr-2 {
            margin-right: 10px;
        }

        .box-register .row .form-group:not(:nth-child(1)) {
            margin-left: 15px;
        }

        .box-register .row {
            display: flex;
            justify-content: space-between;
            padding: 0 0.75rem;
        }

        .box-register .row .form-group {
            width: 100%;
        }
    </style>
    @yield('css')
</head>

<body>
    <div id="app">
        @if(!request()->type && !request()->segment(2))
        @include('basicdata::includes.sidemenu')
        @elseif(!request()->type && request()->segment(2) != 'studentsaffairs' && request()->segment(2) !=
        'postgraduateaffairs' && request()->segment(2) != 'communitysector')
        @include('basicdata::includes.sidemenu')
        @elseif(!request()->type && request()->segment(2) == 'studentsaffairs')
        @include('studentsaffairs::includes.sidemenu')
        @elseif(!request()->type && request()->segment(2) == 'postgraduateaffairs')
        @include('postgraduateaffairs::includes.sidemenu')
        @elseif(!request()->type && request()->segment(2) == 'communitysector')
        @include('communitysector::includes.sidemenu')
        @endif

        @if(request()->type == 'main')
        @include('basicdata::includes.sidemenu')
        @elseif(request()->type == 'std')
        @include('studentsaffairs::includes.sidemenu')
        @elseif(request()->type == 'pstd')
        @include('postgraduateaffairs::includes.sidemenu')
        @elseif(request()->type == 'ce')
        @include('communitysector::includes.sidemenu')
        @endif

        <div class="app-content">
            @include('basicdata::includes.header')
            <div class="main-content">
                @if(session('success'))
                <div class="alert alert-success w-11/12 mx-auto my-3">
                    {{ session('success') }}
                </div>
                @endif
                @if(session('error'))
                <div class="alert alert-danger w-11/12 mx-auto my-3">
                    {{ session('error') }}
                </div>
                @endif
                @yield('content')
            </div>
        </div>
        @include('basicdata::includes.footer')
    </div>
    <?php echo app('Tightenco\Ziggy\BladeRouteGenerator')->generate(); ?>
    <script src="{{ asset('/js/dashboard/jquery.min.js') }}"></script>
    @if(Route::current()->getName() !== 'settings.index')
    <script src="{{ asset(mix('/js/basicdata.js')) }}"></script>
    @endif
    @yield('js')
    <script src="{{ asset('/js/dashboard/bootstrap.min.js') }}"></script>
    <script src="{{ asset('/js/dashboard/modernizr.js') }}"></script>
    <script src="{{ asset('/js/dashboard/jquery.cookie.js') }}"></script>
    <script src="{{ asset('/js/dashboard/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('/js/dashboard/switchery.min.js') }}"></script>
    <script src="{{ asset('/js/dashboard/select2.min.js') }}"></script>
    <script src="{{ asset('/js/dashboard/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('/js/dashboard/jquery.maskedinput.min.js') }}"></script>
    <script src="{{ asset('/js/dashboard/jquery.bootstrap-touchspin.min.js') }}"></script>
    <script src="{{ asset('/js/dashboard/autosize.min.js') }}"></script>
    <script src="{{ asset('/js/dashboard/classie.js') }}"></script>
    <script src="{{ asset('/js/dashboard/selectFx.js') }}"></script>
    <script src="{{ asset('/js/dashboard/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('/js/dashboard/bootstrap-timepicker.min.js') }}"></script>
    <script src="{{ asset('/js/dashboard/main.js') }}"></script>
    <script src="{{ asset('/js/dashboard/ckeditor.js') }}"></script>
    <script src="{{ asset('/js/dashboard/jquery.js') }}"></script>
    <script src="{{ asset('/js/dashboard/form-text-editor.js') }}"></script>
    <script src="{{ asset('/js/dashboard/table-data.js') }}"></script>
    <script src="{{ asset('/js/dashboard/form-elements.js') }}"></script>
    <script src="{{ asset('/js/dashboard/dropify.min.js') }}"></script>
    <script src="{{ asset('/js/dashboard/dashboard.init.js') }}"></script>
    <script src="{{ asset('/js/dashboard/lightbox.min.js') }}"></script>
    <script src="{{ asset('/js/dashboard/tagify.min.js') }}"></script>
    <script>
        const els = document.querySelectorAll('.tagify');
        els.forEach(el => {
            new Tagify(el);
        })
        $('.select').select2();
    </script>
</body>

</html>
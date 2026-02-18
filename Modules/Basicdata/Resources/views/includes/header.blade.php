<header class="navbar navbar-default navbar-static-top">
    <!-- start: NAVBAR HEADER -->
    <div class="navbar-header">
        <a href="#" class="sidebar-mobile-toggler pull-left hidden-md hidden-lg" class="btn btn-navbar sidebar-toggle"
            data-toggle-class="app-slide-off" data-toggle-target="#app" data-toggle-click-outside="#sidebar">
            <i class="ti-align-justify"></i>
        </a>
        <a class="navbar-brand" href="{{ route('homePage') }}">
            <p><i class="fa fa-home"></i> Website</p>
        </a>
        <a href="#" class="sidebar-toggler pull-right visible-md visible-lg" data-toggle-class="app-sidebar-closed"
            data-toggle-target="#app">
            <i class="ti-align-justify"></i>
        </a>
        <a class="pull-right menu-toggler visible-xs-block" id="menu-toggler" data-toggle="collapse"
            href=".navbar-collapse">
            <span class="sr-only">Toggle navigation</span>
            <i class="ti-view-grid"></i>
        </a>
    </div>
    <!-- end: NAVBAR HEADER -->
    <!-- start: NAVBAR COLLAPSE -->
    <div class="navbar-collapse collapse" style="background: #004e66 !important;">
        <ul class="nav navbar-right">

            <!-- start: USER OPTIONS DROPDOWN -->
            <li class="dropdown current-user" style="padding: 20px !important;">
                <span class="dropdown-toggle" data-toggle="dropdown"
                    style="padding: 15px;background: #07070c99;border-radius: 10px;">
                    <span class="username" style="color: #fff;cursor: pointer;">
                        @if (Auth::check()){{Auth::user()->name }} @endif
                        <i class="ti-angle-down" style="color: #fff !important;padding-top: 8px;"></i>
                    </span>
                </span>
                <ul class="dropdown-menu dropdown-dark">
                    <li>
                        <a href="#">
                            Edit my info
                        </a>
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            {{ csrf_field() }}
                            <input type="submit" class="btn btn-link" value="Log Out" style="color: #fff;" />
                        </form>
                    </li>
                </ul>
            </li>
            <div class="close-handle visible-xs-block menu-toggler" data-toggle="collapse">
                <div class="arrow-left"></div>
                <div class="arrow-right"></div>
            </div>
    </div>
</header>
<div class="sidebar app-aside" id="sidebar">
    <div class="sidebar-container perfect-scrollbar">
        <nav>
            <div class="navbar-title"
                style="background: #004e66;padding-bottom: 20px !important;color: #fff;font-size: 20px;">
                <span>Main Navigation</span>
            </div>
            <ul class="main-navigation-menu" style="margin-top: 0;">
                <li>
                    <a href="{{ route('dashboard.postgraduate') }}">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="ti-home"></i>
                            </div>
                            <div class="item-inner">
                                <span class="title"> Home </span>
                            </div>
                        </div>
                    </a>
                </li>
                @checkfor(['root' , 'view_menu_pstd'])
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="fa fa-list" aria-hidden="true"></i>
                            </div>
                            <div class="item-inner" style="padding-left: 9px;">
                                <span class="title"> Menu </span><i class="icon-arrow"></i>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        @checkfor(['root' , 'add_menu_pstd'])
                        <li>
                            <a href="{{ route('menu.create' , ['type' => 'pstd']) }}">Add Menu</a>
                        </li>
                        @endcheckfor
                        <li>
                            <a href="{{ route('menu.index' , ['type' => 'pstd']) }}">
                                View Menu
                            </a>
                        </li>
                    </ul>
                </li>
                @endcheckfor
                @checkfor(['root' , 'view_page_pstd'])
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="fa fa-file" aria-hidden="true"></i>
                            </div>
                            <div class="item-inner" style="padding-left: 9px;">
                                <span class="title"> Pages </span><i class="icon-arrow"></i>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        @checkfor(['root' , 'add_page_pstd'])
                        <li>
                            <a href="{{ route('pages.create' , ['type' => 'pstd']) }}">Add Page</a>
                        </li>
                        @endcheckfor
                        <li>
                            <a href="{{ route('pages.index' , ['type' => 'pstd']) }}">
                                View Pages
                            </a>
                        </li>
                    </ul>
                </li>
                @endcheckfor

                @checkfor(['root' , 'view_service_pstd'])
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="fa fa-cubes" aria-hidden="true"></i>
                            </div>
                            <div class="item-inner" style="padding-left: 9px;">
                                <span class="title"> Services <i class="icon-arrow"></i></span>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        @checkfor(['root' , 'add_service_pstd'])
                        <li>
                            <a href="{{ route('services.create' , ['type' => 'pstd']) }}">
                                Add
                            </a>
                        </li>
                        @endcheckfor
                        <li>
                            <a href="{{ route('services.index' , ['type' => 'pstd']) }}">
                                View
                            </a>
                        </li>
                    </ul>
                </li>
                @endcheckfor

                @checkfor(['root' , 'view_about_pstd'])
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="fa fa-question" aria-hidden="true"></i>
                            </div>
                            <div class="item-inner" style="padding-left: 9px;">
                                <span class="title"> About Us <i class="icon-arrow"></i></span>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        <li>
                            <a href="{{ route('about-us.show' , ['type' => 'pstd']) }}">
                                View
                            </a>
                        </li>
                    </ul>
                </li>
                @endcheckfor

                @checkfor(['root' , 'view_leaders_pstd'])
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="fa fa-cubes" aria-hidden="true"></i>
                            </div>
                            <div class="item-inner" style="padding-left: 9px;">
                                <span class="title">Leaders Speech <i class="icon-arrow"></i></span>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        <li>
                            <a href="{{ route('testmonial.index' , ['type' => 'pstd']) }}">
                                View
                            </a>
                        </li>
                    </ul>
                </li>
                @endcheckfor
            </ul>
        </nav>
    </div>
</div>
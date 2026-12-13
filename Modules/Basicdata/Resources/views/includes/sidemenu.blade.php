<div class="sidebar app-aside" id="sidebar">
    <div class="sidebar-container perfect-scrollbar">
        <nav>
            <div class="navbar-title"
                style="background: #004e66;padding-bottom: 20px !important;color: #fff;font-size: 20px;">
                <span>Main Navigation</span>
            </div>
            <ul class="main-navigation-menu" style="margin-top: 0;">
                <li>
                    <a href="{{ route('dashboard') }}">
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
                @checkfor(['root' , 'animal_care_view'])
                <li class="{{ request()->routeIs('animal-care.*') ? 'active open' : '' }}">
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="fas fa-paw" aria-hidden="true"></i>
                            </div>
                            <div class="item-inner" style="padding-left: 9px;">
                                <span class="title"> Animal Care </span><i class="icon-arrow"></i>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        <li class="{{ request()->routeIs('animal-care.index') ? 'active' : '' }}">
                            <a href="{{ route('animal-care.index') }}">
                                View All
                            </a>
                        </li>
                    </ul>
                </li>
                @endcheckfor
                @checkfor(['root' , 'slider_view'])
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="fa fa-file" aria-hidden="true"></i>
                            </div>
                            <div class="item-inner" style="padding-left: 9px;">
                                <span class="title"> Slider </span><i class="icon-arrow"></i>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        @checkfor(['root' , 'slider_add'])
                        <li>
                            <a href="{{ route('slider.create') }}">
                                Add Slider
                            </a>
                        </li>
                        @endcheckfor
                        <li>
                            <a href="{{ route('slider.index') }}">
                                View Sliders
                            </a>
                        </li>
                    </ul>
                </li>
                @endcheckfor
                @checkfor(['root' , 'news_view'])
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="fa fa-file" aria-hidden="true"></i>
                            </div>
                            <div class="item-inner" style="padding-left: 9px;">
                                <span class="title"> News </span><i class="icon-arrow"></i>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        @checkfor(['root' , 'news_add'])
                        <li>
                            <a href="{{ route('news.create') }}">
                                Add News
                            </a>
                        </li>
                        @endcheckfor
                        <li>
                            <a href="{{ route('news.index') }}">
                                View News
                            </a>
                        </li>
                    </ul>
                </li>
                @endcheckfor
                @checkfor(['root' , 'events_view'])
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="fa fa-file" aria-hidden="true"></i>
                            </div>
                            <div class="item-inner" style="padding-left: 9px;">
                                <span class="title"> Events </span><i class="icon-arrow"></i>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        @checkfor(['root' , 'events_add'])
                        <li>
                            <a href="{{ route('events.create') }}">
                                Add Event
                            </a>
                        </li>
                        @endcheckfor
                        <li>
                            <a href="{{ route('events.index') }}">
                                View Events
                            </a>
                        </li>
                    </ul>
                </li>
                @endcheckfor
                @checkfor(['root' , 'announcements_view'])
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="fa fa-file" aria-hidden="true"></i>
                            </div>
                            <div class="item-inner" style="padding-left: 9px;">
                                <span class="title"> Announcements </span><i class="icon-arrow"></i>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        @checkfor(['root' , 'announcements_add'])
                        <li>
                            <a href="{{ route('announcements.create') }}">
                                Add Announcement
                            </a>
                        </li>
                        @endcheckfor
                        <li>
                            <a href="{{ route('announcements.index') }}">
                                View Announcement
                            </a>
                        </li>
                    </ul>
                </li>
                @endcheckfor
                @checkfor(['root' , 'uploads_view'])
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="fas fa-upload"></i>
                            </div>
                            <div class="item-inner" style="padding-left: 9px;">
                                <span class="title"> Media Center </span><i class="icon-arrow"></i>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        @checkfor(['root' , 'uploads_add'])
                        <li>
                            <a href="{{ route('uploads.create') }}">
                                Add
                            </a>
                        </li>
                        @endcheckfor
                        <li>
                            <a href="{{ route('uploads.index') }}">
                                View
                            </a>
                        </li>
                    </ul>
                </li>
                @endcheckfor
                @checkfor(['root' , 'gallery_view'])
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="fa fa-photo" aria-hidden="true"></i>
                            </div>
                            <div class="item-inner" style="padding-left: 9px;">
                                <span class="title"> Gallery </span><i class="icon-arrow"></i>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        <li>
                            <a href="{{ route('gallery.create') }}">
                                View Gallery
                            </a>
                        </li>
                    </ul>
                </li>
                @endcheckfor
                @checkfor(['root' , 'menu_view'])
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
                        @checkfor(['root' , 'menu_add'])
                        <li>
                            <a href="{{ route('menu.create' , ['type' => 'main']) }}">Add Menu</a>
                        </li>
                        @endcheckfor
                        <li>
                            <a href="{{ route('menu.index' , ['type' => 'main']) }}">
                                View Menu
                            </a>
                        </li>
                    </ul>
                </li>
                @endcheckfor
                @checkfor(['root' , 'page_view'])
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
                        @checkfor(['root' , 'page_add'])
                        <li>
                            <a href="{{ route('pages.create' , ['type' => 'main']) }}">Add Page</a>
                        </li>
                        @endcheckfor
                        <li>
                            <a href="{{ route('pages.index' , ['type' => 'main']) }}">
                                View Pages
                            </a>
                        </li>
                    </ul>
                </li>
                @endcheckfor
                @checkfor(['root' , 'users_view'])
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="fa fa-users" aria-hidden="true"></i>
                            </div>
                            <div class="item-inner" style="padding-left: 9px;">
                                <span class="title"> Users </span><i class="icon-arrow"></i>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        @checkfor(['root' , 'users_add'])
                        <li>
                            <a href="{{ route('users.create') }}">Add User</a>
                        </li>
                        @endcheckfor
                        <li>
                            <a href="{{ route('users.index') }}">
                                View Users
                            </a>
                        </li>
                    </ul>
                </li>
                @endcheckfor
                @checkfor(['root' , 'about_view'])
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
                            <a href="{{ route('about-us.show' , ['type' => 'main']) }}">
                                View
                            </a>
                        </li>
                    </ul>
                </li>
                @endcheckfor
                @checkfor(['root' , 'centers_view'])
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="fa fa-cubes" aria-hidden="true"></i>
                            </div>
                            <div class="item-inner" style="padding-left: 9px;">
                                <span class="title"> Centers & Units <i class="icon-arrow"></i></span>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        @checkfor(['root' , 'centers_add'])
                        <li>
                            <a href="{{ route('center&units.create') }}">
                                Add
                            </a>
                        </li>
                        @endcheckfor
                        <li>
                            <a href="{{ route('center&units.index') }}">
                                View
                            </a>
                        </li>
                    </ul>
                </li>
                @endcheckfor
                @checkfor(['root' , 'services_view'])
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
                        @checkfor(['root' , 'services_add'])
                        <li>
                            <a href="{{ route('services.create' , ['type' => 'main']) }}">
                                Add
                            </a>
                        </li>
                        @endcheckfor
                        <li>
                            <a href="{{ route('services.index' , ['type' => 'main']) }}">
                                View
                            </a>
                        </li>
                    </ul>
                </li>
                @endcheckfor
                @checkfor(['root' , 'social_view'])
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="fa fa-hashtag" aria-hidden="true"></i>
                            </div>
                            <div class="item-inner" style="padding-left: 9px;">
                                <span class="title"> Social Media <i class="icon-arrow"></i></span>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        @checkfor(['root' , 'social_add'])
                        <li>
                            <a href="{{ route('social.create') }}">
                                Add
                            </a>
                        </li>
                        @endcheckfor
                        <li>
                            <a href="{{ route('social.index') }}">
                                View
                            </a>
                        </li>
                    </ul>
                </li>
                @endcheckfor
                @checkfor(['root' , 'blocks_view'])
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="fa fa-cube" aria-hidden="true"></i>
                            </div>
                            <div class="item-inner" style="padding-left: 9px;">
                                <span class="title"> Blocks <i class="icon-arrow"></i></span>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        <li>
                            <a href="{{ route('blocks.index') }}">
                                View
                            </a>
                        </li>
                    </ul>
                </li>
                @endcheckfor
                @checkfor(['root' , 'stats_view'])
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="fa fa-cubes"></i>
                            </div>
                            <div class="item-inner" style="padding-left: 9px;">
                                <span class="title">Statisitcs <i class="icon-arrow"></i></span>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        <li>
                            <a href="{{ route('stats.index') }}">
                                View
                            </a>
                        </li>
                    </ul>
                </li>
                @endcheckfor
                @checkfor(['root' , 'leaders_view'])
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
                            <a href="{{ route('testmonial.index' , ['type' => 'main']) }}">
                                View
                            </a>
                        </li>
                    </ul>
                </li>
                @endcheckfor
                @checkfor(['root' , 'footer_view'])
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="fa fa-link" aria-hidden="true"></i>
                            </div>
                            <div class="item-inner" style="padding-left: 9px;">
                                <span class="title"> Footer <i class="icon-arrow"></i></span>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        @checkfor(['root' , 'footer_add'])
                        <li>
                            <a href="{{ route('footer.create') }}">
                                Add
                            </a>
                        </li>
                        @endcheckfor
                        <li>
                            <a href="{{ route('footer.index') }}">
                                View
                            </a>
                        </li>
                    </ul>
                </li>
                @endcheckfor
                @checkfor(['root'])
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="fa fa-gear" aria-hidden="true"></i>
                            </div>
                            <div class="item-inner" style="padding-left: 9px;">
                                <span class="title">Language Settings<i class="icon-arrow"></i></span>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        <li>
                            <a href="{{ route('settings.index') }}">
                                View
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="fa fa-gears" aria-hidden="true"></i>
                            </div>
                            <div class="item-inner" style="padding-left: 9px;">
                                <span class="title">Website Settings<i class="icon-arrow"></i></span>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        <li>
                            <a href="{{ route('website.index') }}">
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
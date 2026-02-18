<div class="full-width-header">
    <!-- Toolbar Start -->
    <div class="rs-toolbar">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="rs-toolbar-left">
                        <div class="welcome-message">
                            <i class="fa fa-bank"></i>
                            <a href="https://www.asu.edu.eg">
                                <span class="text-capitalize">
                                    @lang('lang.asu')
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="rs-toolbar-right {{ App::getLocale() == 'en' ? '' : 'text-left' }}">
                        <div class="toolbar-share-icon">
                            <ul>
                                @foreach (app('social') as $row)
                                @if($row->social_platform == 1)
                                <li><a href="{{ $row->{localized('link')} }}"><i class="fa fa-facebook"></i></a></li>
                                @elseif($row->social_platform == 2)
                                <li><a class="ar:mr-1" href="{{ $row->{localized('link')} }}"><i
                                            class="fa fa-instagram"></i></a></li>
                                @elseif($row->social_platform == 3)
                                <li><a href="{{ $row->{localized('link')} }}"><i class="fa fa-youtube"></i></a></li>
                                @elseif($row->social_platform == 4)
                                <li><a href="{{ $row->{localized('link')} }}"><i class="fa fa-twitter"></i></a></li>
                                @elseif($row->social_platform == 5)
                                <li><a href="{{ $row->{localized('link')} }}"><i class="fa fa-linkedin"></i></a></li>
                                @else
                                <li><a href="{{ $row->{localized('link')} }}"><i class="fab fa-telegram"></i></a></li>
                                @endif
                                @endforeach
                                @if(count(config('supported.langs')) > 1)
                                <li>
                                    @if(App::getLocale() == 'en')
                                    <a id="language-url" title="ar"
                                        href="{{ LaravelLocalization::getLocalizedURL('ar') }}">عربي</a>
                                    @else
                                    <a id="language-url" title="en"
                                        href="{{ LaravelLocalization::getLocalizedURL('en') }}">English</a>
                                    @endif
                                </li>
                                @endif
                              

                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Toolbar End -->

    <!--Header Start-->
    <header id="rs-header" class="rs-header">
        <!-- Header Top Start -->
        <div class="rs-header-top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-12 align-self-center ar:text-right">
                        <div class="logo-area">
                            @if(App::getLocale() == 'ar')
                            <span class="font-bold ar:pr-4">
                                {{ app('settings')->{localized('name')} }}
                            </span>
                            @endif
                            <a href="{{ route('homePage') }}">
                                <img src="{{ asset('/storage/' . app('settings')->logo) }}" alt="logo"
                                    class="inline-block"></a>
                            @if(App::getLocale() == 'en')
                            <span class="font-bold en:pl-4">
                                {{ app('settings')->{localized('name')} }}
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-12 align-self-center">
                        <div class="row justify-content-end">
                            <div class="col-sm-4">
                                <div class="header-contact">
                                    <div id="phone-details" class="widget-text">
                                        <i class="fa fa-phone"></i>
                                        <div class="info-text">
                                            <a href="tel:{{ app('settings')->phone }}">
                                                <span>@lang('lang.callus')</span>
                                                {{ app('settings')->phone }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="header-contact">
                                    <div id="info-details" class="widget-text">
                                        <i class="fa fa-envelope"></i>
                                        <div class="info-text">
                                            <a href="mailto:{{ app('settings')->email }}">
                                                <span>@lang('lang.mailus')</span>
                                                {{ app('settings')->email }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Header Top End -->

        <!-- Menu Start -->
        <div class="menu-area menu-sticky">
            <div class="container-fluid">
                <div class="main-menu">
                    <div class="row">
                        <div class="col-sm-12">
                            <a class="rs-menu-toggle rs-menu-toggle-close"><i class="fa fa-bars"></i>
                                @lang('lang.menu')
                            </a>
                            <nav class="rs-menu rs-menu-close" style="height: 0px;">
                                <ul class="nav-menu">
                                    @foreach($menu as $row)
                                    @if($row->getChildrenItems->count() == 0)
                                    <li>
                                        <a href="{{ $row->{localized('link')} }}" target="{{ $row->link_target }}">{{
                                            $row->{localized('title')} }}</a>
                                    </li>
                                    @elseif($row->getChildrenItems->count() > 0 && $row->getChildrenItems->count() <= 7)
                                        <li class="menu-item-has-children">
                                        <a href="{{ $row->{localized('link')} }}" target="{{ $row->link_target }}">{{
                                            $row->{localized('title')} }}</a>
                                        <ul class="sub-menu">
                                            @foreach($row->getChildrenItems as $link)
                                            @if($link->getSubMenuChildren()->count() > 0)
                                            <li class="menu-item-has-children">
                                                <a href="{{ $link->{localized('link')} }}"
                                                    target="{{ $link->link_target }}">{{ $link->{localized('title')}
                                                    }}</a>
                                                <ul class="sub-menu">
                                                    @foreach ($link->getSubMenuChildren as $v)
                                                    <li>
                                                        <a href="{{ $v->{localized('link')} }}"
                                                            target="{{ $v->link_target }}">{{ $v->{localized('title')}
                                                            }}</a>
                                                    </li>
                                                    @endforeach
                                                </ul>
                                            </li>
                                            @else
                                            <li><a href="{{ $link->{localized('link')} }}"
                                                    target="{{ $link->link_target }}">{{ $link->{localized('title')}
                                                    }}</a>
                                            </li>
                                            @endif
                                            @endforeach
                                        </ul>
                                        </li>
                                        @else
                                        <li class="rs-mega-menu mega-rs">
                                            <a href="{{ $row->{localized('link')} }}" target="{{ $row->link_target }}">
                                                {{ $row->{localized('title')} }}
                                            </a>
                                            @php $chunk_length = ceil($row->getChildrenItems->count()/4) @endphp
                                            <ul class="mega-menu">
                                                <li class="mega-menu-container">
                                                    <div class="mega-menu-innner">
                                                        @foreach($row->getChildrenItems->chunk($chunk_length) as $value)
                                                        <div class="single-magemenu">
                                                            <ul class="sub-menu">
                                                                @foreach($value as $key)
                                                                <li>
                                                                    <a href="{{ $key->{localized('link')} }}"
                                                                        target="{{ $key->link_target }}">
                                                                        {{ $key->{localized('title')} }}
                                                                    </a>
                                                                </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </li>
                                            </ul>
                                        </li>
                                        @endif
                                        @endforeach
                                </ul>
                            </nav>
                            <div class="right-bar-icon rs-offcanvas-link text-right">
                                <a class="hidden-xs rs-search" data-toggle="modal" href="#">
                                    <i class="fa fa-search"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Menu End -->
    </header>
    <!--Header End-->
</div>
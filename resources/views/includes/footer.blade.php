<footer id="rs-footer" class="bg3 rs-footer">
    <!-- Footer Top -->
    <div class="footer-top">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-12">
                    <div class="about-widget">
                        <img src="{{ asset('/storage/' . app('settings')->logo) }}" alt="Footer Logo" class="inline-block">
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <h5 class="footer-title">
                        @lang('lang.sitemap')
                    </h5>
                    <ul class="sitemap-widget">
                        @foreach(app('footer')->siteMap as $value)
                        <li class="active">
                            <a href="{{ $value->{localized('link')} }}"><i
                                    class="fa fa-angle-right {{ lang() == 'en' ? : 'rotateY180' }}"
                                    aria-hidden="true"></i>{{ $value->{localized('name')} }}</a>
                        </li>
                        @endforeach
                    </ul>
                </div>
                <div class="col-lg-4 col-md-12">
                    <h5 class="footer-title">
                        @lang('lang.important_links')
                    </h5>
                    <ul class="sitemap-widget">
                        @foreach(app('footer')->importantLinks as $value)
                        <li class="active">
                            <a href="{{ $value->{localized('link')} }}"><i
                                    class="fa fa-angle-right {{ lang() == 'en' ? : 'rotateY180' }}"
                                    aria-hidden="true"></i>{{ $value->{localized('name')} }}</a>
                        </li>
                        @endforeach
                    </ul>
                </div>

            </div>
            <div class="footer-share">
                <ul>
                    @foreach (app('social') as $row)
                    @if($row->social_platform == 1)
                    <li><a href="{{ $row->{localized('link')} }}"><i class="fa fa-facebook"></i></a></li>
                    @elseif($row->social_platform == 2)
                    <li><a class="ar:mr-1" href="{{ $row->{localized('link')} }}"><i class="fa fa-instagram"></i></a>
                    </li>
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
                </ul>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="copyright">
                <p>@lang('lang.copyright') © {{ date('Y') }}</p>
            </div>
        </div>
    </div>
</footer>
const mix = require("laravel-mix");
// require("laravel-mix-purgecss");
/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */
mix.js("resources/js/app.js", "public/js")
    .js('resources/js/slider.js', 'public/js')
    .sass("resources/sass/app.scss", "public/css")
    .options({
        processCssUrls: false,
        postCss: [require("tailwindcss")("./tailwind.config.js")],
    })
    .styles(
        [
            "public/css/ltr/css/bootstrap.min.css",
            "public/css/ltr/css/font-awesome.min.css",
            "public/css/ltr/css/animate.css",
            "public/css/ltr/css/owl.carousel.css",
            "public/css/ltr/css/slick.css",
            "public/css/ltr/css/magnific-popup.css",
            "public/css/ltr/css/off-canvas.css",
            "public/css/ltr/css/rsmenu-main.css",
            "public/css/ltr/css/rsmenu-transitions.css",
            "public/css/ltr/css/timeline.css",
            "public/css/fonts/flaticon.css",
            "public/css/ltr/style.css",
            "public/css/ltr/css/responsive.css",
        ],
        "public/css/theme-en.css"
    )
    .styles(
        [
            "public/css/rtl/css/bootstrap.min.css",
            "public/css/rtl/css/font-awesome.min.css",
            "public/css/rtl/css/animate.css",
            "public/css/rtl/css/owl.carousel.css",
            "public/css/rtl/css/slick.css",
            "public/css/rtl/css/magnific-popup.css",
            "public/css/rtl/css/off-canvas.css",
            "public/css/rtl/css/rsmenu-main.css",
            "public/css/rtl/css/rsmenu-transitions.css",
            "public/css/rtl/css/timeline.css",
            "public/css/fonts/flaticon.css",
            "public/css/rtl/style.css",
            "public/css/rtl/css/responsive.css",
        ],
        "public/css/theme-ar.css"
    )
    .css('resources/sass/custom.css', 'public/css/');

if (mix.inProduction()) {
    mix.version();
}

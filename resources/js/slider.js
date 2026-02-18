const newsSlider = new Swiper(".news-slider", {
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
    slidesPerView: 3,
    spaceBetween: 30,
    autoplay: {
        delay: 5000,
    },
    speed: 2000,
    breakpoints: {
        0: {
            slidesPerView: 1,
        },
        400: {
            slidesPerView: 1,
        },
        650: {
            slidesPerView: 2,
        },
        990: {
            slidesPerView: 3,
        },
        1024: {
            slidesPerView: 3,
        },
    },
});

const serviceSlider = new Swiper(".service-slider", {
    pagination: {
        el: '.swiper-pagination',
        type: 'bullets',
        clickable: true
    },
    slidesPerView: 3,
    spaceBetween: 30,
    autoplay: {
        delay: 2000,
    },
    speed: 2000,
    breakpoints: {
        0: {
            slidesPerView: 1,
        },
        400: {
            slidesPerView: 1,
        },
        650: {
            slidesPerView: 2,
        },
        990: {
            slidesPerView: 3,
        },
        1024: {
            slidesPerView: 3,
        },
    },
});

const centersSlider = new Swiper(".centersSlider", {
    pagination: {
        el: '.swiper-pagination',
        type: 'bullets',
        clickable: true
    },
    slidesPerView: 3,
    spaceBetween: 30,
    autoplay: {
        delay: 2000,
    },
    speed: 2000,
    breakpoints: {
        0: {
            slidesPerView: 1,
        },
        400: {
            slidesPerView: 1,
        },
        650: {
            slidesPerView: 2,
        },
        990: {
            slidesPerView: 3,
        },
        1024: {
            slidesPerView: 3,
        },
    },
});

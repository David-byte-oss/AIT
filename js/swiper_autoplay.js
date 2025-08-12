// SWIPER AUTOMATICO DERECHA IZQUIERDA
   var swiper = new Swiper(".mySwiper_autoplay_derecha_izquierda", {
    slidesPerView: 1,
    spaceBetween: 10,
    freeMode: true,
    allowTouchMove: false,
    loop: true,
    speed: 5000,
    autoplay: {
        delay: 0,
        disableOnInteraction: false,
        disableOnInteraction: false,
    },
    breakpoints: {
        700: {
            slidesPerView: 4,
            spaceBetween: 10,
        },
        900: {
            slidesPerView: 4,
            spaceBetween: 10,
        },
        1200: {
            slidesPerView: 4,
            spaceBetween: 10,
        },
    },
});
// SWIPER AUTOMATICO DERECHA IZQUIERDA

// SWIPER AUTOMATICO IZQUIERDA DERECHA
    var swiper = new Swiper(".mySwiper_autoplay_izquierda_derecha", {
        slidesPerView: 1,
        spaceBetween: 10,
        freeMode: true,
        allowTouchMove: false,
        loop: true,
        speed: 5000,
        autoplay: {
            delay: 0,
            disableOnInteraction: false,
            reverseDirection: true
        },
        breakpoints: {
            700: {
                slidesPerView: 2,
                spaceBetween: 10,
            },
            900: {
                slidesPerView: 4,
                spaceBetween: 10,
            },
            1200: {
                slidesPerView: 4,
                spaceBetween: 10,
            },
        },
    }); 
// SWIPER AUTOMATICO IZQUIERDA DERECHA


var swiper = new Swiper(".mySwiper", {
    spaceBetween: 10,
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
  });
$('.swiper-button-prev').hide();
swiper.on('slideChange', function () {
  if (swiper.activeIndex === 1) {
    $('.swiper-button-next').hide();
    $('.swiper-button-prev').show();
  } else if(swiper.activeIndex === 0){
    $('.swiper-button-next').show();
    $('.swiper-button-prev').hide();

  }
});
window.addEventListener(`contextmenu`, (e) => {
  e.preventDefault();
});

import Swiper from "swiper";
import {Autoplay, Navigation} from 'swiper/modules';


function testimonialSwiper() {
  const swiperEl = document.querySelector('.testi-swiper');
  if (!swiperEl) return;

  const slides = swiperEl.querySelectorAll('.swiper-slide');
  const totalSlides = slides.length;

  new Swiper('.testi-swiper', {
    modules: [Navigation, Autoplay],
    centeredSlides: false,
    spaceBetween: 24,
    loop: false,
    autoplay: {
      delay: 3000,
      disableOnInteraction: false,
    },
    navigation: {
        nextEl: ".testi-button-next",
        prevEl: ".testi-button-prev",
      },
    breakpoints: {
      0: {
        slidesPerView: 1,
      },
      768: {
        slidesPerView: totalSlides >= 2 ? 2 : 1,
      },
      1024: {
        slidesPerView: totalSlides >= 3 ? 3 : totalSlides,
      },
    }
  });
}


testimonialSwiper();

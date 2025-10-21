import Alpine from 'alpinejs';
import Swiper from 'swiper';
import 'swiper/css';

window.Alpine = Alpine;

Alpine.start();

const swiper = new Swiper('.swiper', {
    loop: true,
    autoplay: {
      delay: 3000,
    },
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
    },
  });

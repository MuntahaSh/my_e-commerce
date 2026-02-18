import './bootstrap';
// index.js
import 'preline';


// import sweat alert library from github

import Swal from 'sweetalert2'

window.Swal = Swal



// to make humrger menu work after livewire navigation
document.addEventListener('livewire:navigated',()=>{
    window.HSStaticMethods.autoInit();

})


//swiper js
document.addEventListener("DOMContentLoaded", function () {
  if (document.querySelector(".mySwiper")) {
    const swiper = new Swiper(".mySwiper", {
      speed: 400,
      loop: true,
      autoplay: {
        delay: 3000,
        disableOnInteraction: false,
      },
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
      grabCursor: true,
      breakpoints: {
        640: { slidesPerView: 1, spaceBetween: 10 },
        768: { slidesPerView: 2, spaceBetween: 20 },
        1024: { slidesPerView: 3, spaceBetween: 30 },
        1280: { slidesPerView: 4, spaceBetween: 30 },
      },
    });
  }
});




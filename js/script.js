document.addEventListener("DOMContentLoaded", function () {

    const toggle = document.querySelector('.menu-toggle');
    const nav = document.querySelector('.nav-links');
    const btns = document.querySelector('.nav-buttons');

    // HAMBURGER CLICK
    toggle.addEventListener('click', function () {
        nav.classList.toggle('active');
        btns.classList.toggle('active');
        toggle.classList.toggle('active');
    });

    // ADD + ICON (WordPress fix)
    document.querySelectorAll('.menu-item-has-children > a').forEach(item => {
        if (!item.querySelector('.toggle-icon')) {
            const span = document.createElement('span');
            span.classList.add('toggle-icon');
            span.textContent = '+';
            item.appendChild(span);
        }
    });

    // DROPDOWN (ONLY MOBILE)
    document.querySelectorAll('.menu-item-has-children > a').forEach(item => {

        item.addEventListener('click', function (e) {

            if (window.innerWidth > 768) return;

            e.preventDefault();

            const parent = this.parentElement;
            const icon = this.querySelector('.toggle-icon');

            // CLOSE OTHERS
            document.querySelectorAll('.menu-item-has-children').forEach(el => {
                if (el !== parent) {
                    el.classList.remove('open');
                    el.querySelector('.toggle-icon').textContent = '+';
                }
            });

            // TOGGLE
            if (parent.classList.contains('open')) {
                parent.classList.remove('open');
                icon.textContent = '+';
            } else {
                parent.classList.add('open');
                icon.textContent = '−';
            }

        });

    });

});

document.addEventListener("DOMContentLoaded", function () {
    // ==== logo slider ====
  var swiper1 = new Swiper(".logoSwiper", {
  slidesPerView: 5,
  spaceBetween: 20,
  loop: true,

  speed: 3000,

  autoplay: {
    delay: 1, // NOT 0
    disableOnInteraction: false,
  },

  freeMode: true,
  freeModeMomentum: false,

  allowTouchMove: false,

  breakpoints: {
    320: { slidesPerView: 2 },
    576: { slidesPerView: 3 },
    768: { slidesPerView: 4 },
    1024: { slidesPerView: 5 }
  }
});


// ===placement===

new Swiper(".placementSwiper", {
  slidesPerView: 3,
  spaceBetween: 20,
  loop: true,

  autoHeight: true, // ✅ THIS FIXES EXTRA SPACE

  autoplay: {
    delay: 2500,
    disableOnInteraction: false,
  },

  breakpoints: {
    0: { slidesPerView: 1 },
    768: { slidesPerView: 2 },
    1024: { slidesPerView: 3 }
  }
});

// testimonial==
// new Swiper(".testimonial-slider", {
//   slidesPerView: 2,
//   spaceBetween: 30,
//   loop: true,
//   centeredSlides: false,

//   autoplay: {
//     delay: 3000,
//     disableOnInteraction: false,
//   },

//   pagination: {
//     el: ".swiper-pagination",
//     clickable: true,
//   },

//   breakpoints: {
//     0: { slidesPerView: 1 },
//     768: { slidesPerView: 2 }
//   }
// });

new Swiper(".testimonial-slider", {
  slidesPerView: 2,
  spaceBetween: 30,
  loop: true,

  autoHeight: true, // 🔥 critical fix

  autoplay: {
    delay: 3000,
    disableOnInteraction: false,
  },

  pagination: {
    el: ".testimonial-slider .swiper-pagination",
    clickable: true,
  },

  breakpoints: {
    0: { slidesPerView: 1 },
    768: { slidesPerView: 2 }
  }
});
// VIDEO SLIDER
new Swiper(".videoSwiper", {
  slidesPerView: 1,
  spaceBetween: 20,
  loop: true,

  autoplay: {
    delay: 4000,
    disableOnInteraction: false,
  },

  pagination: {
    el: ".video-pagination",
    clickable: true,
  },
});
});

// ====all innerdropsdown page==
  document.querySelectorAll(".flip-card").forEach(card => {
    card.addEventListener("click", function () {
      if (window.innerWidth <= 768) {
        this.classList.toggle("active");
      }
    });
  });

  // ====bottom nav==
  document.querySelectorAll('.bottom-nav a').forEach(link => {
  link.addEventListener('click', function(e) {
    e.preventDefault();

    const targetId = this.getAttribute('href');
    const target = document.querySelector(targetId);

    const offset = 120; // adjust based on header height

    const elementPosition = target.getBoundingClientRect().top;
    const offsetPosition = elementPosition + window.pageYOffset - offset;

    window.scrollTo({
      top: offsetPosition,
      behavior: "smooth"
    });
  });
});


// ===for pdf download===
let selectedPDF = "";

document.addEventListener("DOMContentLoaded", function() {


    document.querySelectorAll(".discover-btn").forEach(btn => {
        btn.addEventListener("click", function() {
            selectedPDF = this.getAttribute("data-pdf");
        });
    });

    document.addEventListener('wpcf7mailsent', function(event) {
        if (selectedPDF) {
            window.open(selectedPDF, '_blank');
        }
    }, false);

});
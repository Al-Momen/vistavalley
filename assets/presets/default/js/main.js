(function ($) {
  "use strict";
  //============================ Scroll To Top Icon Js Start ========================
  var btn = $(".scroll-top");

  $(window).on("scroll", function () {
    if ($(window).scrollTop() > 300) {
      btn.addClass("show");
    } else {
      btn.removeClass("show");
    }
  });

  btn.on("click", function (e) {
    e.preventDefault();
    $("html, body").animate(
      {
        scrollTop: 0,
      },
      "300"
    );
  });
  //============================ Scroll To Top Icon Js End ========================

  //============================ Offcanvas Js Start ============================
  $(document).on("click", ".menu__open, .offcanvas__overlay", function () {
    $(".offcanvas__area, .offcanvas__overlay").addClass("active");
  });

  $(document).on("click", ".menu__close, .offcanvas__overlay", function () {
    $(".offcanvas__area, .offcanvas__overlay").removeClass("active");
  });

  //============================ Offcanvas Js End ==============================

  //============================ Sidebar Js Start ============================
  $(document).on("click", ".sidebar__open", function () {
    $(".dashboard__sidebar, .offcanvas__overlay").addClass("active");
  });

  $(document).on("click", ".sidebar__close, .offcanvas__overlay", function () {
    $(".dashboard__sidebar, .offcanvas__overlay").removeClass("active");
  });

  //============================ Sidebar Js End ==============================

  // ========================== Add Attribute For Bg Image Js Start =====================
  $(".bg-img").css("background-image", function () {
    var bg = "url(" + $(this).data("background-image") + ")";
    return bg;
  });
  // ========================== Add Attribute For Bg Image Js End =====================

  // ========================= Magnific Popup Js Start ===================
  $(".gallery__single a, .gallery__btn a").magnificPopup({
    type: "image",
    mainClass: "mfp-with-zoom",
    gallery: {
      enabled: true,
    },
    zoom: {
      enabled: true,
      duration: 200,
      easing: "ease-in-out",
      opener: function (openerElement) {
        return openerElement.is("img")
          ? openerElement
          : openerElement.find("img");
      },
    },
  });

  $(".virtual__gallery a").magnificPopup({
    type: "image",
    mainClass: "mfp-with-zoom",
    gallery: {
      enabled: true,
    },
    zoom: {
      enabled: true,
      duration: 200,
      easing: "ease-in-out",
      opener: function (openerElement) {
        return openerElement.is("img")
          ? openerElement
          : openerElement.find("img");
      },
    },
  });
  // ========================= Magnific Popup Js End ===================

  // ========================= Offer Swiper Js Start =====================
  var offerSwiper = new Swiper(".offer__slider", {
    loop: true,
    speed: 600,
    effect: "coverflow",
    centeredSlides: true,
    grabCursor: true,
    slidesPerView: "auto",
    coverflowEffect: {
      rotate: 0,
      stretch: 0,
      depth: 100,
      modifier: 2,
      slideShadows: false,
    },
    autoplay: {
      delay: 3000,
      disableOnInteraction: false,
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
  });
  // ========================= Offer Swiper Js End =====================

  // ========================= Service Swiper Js Start =====================
  var serviceSwiper = new Swiper(".service__slider", {
    speed: 600,
    slidesPerView: 1,
    spaceBetween: 10,
    pagination: {
      el: ".swiper-pagination",
      type: "progressbar",
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    breakpoints: {
      450: {
        slidesPerView: 2,
        spaceBetween: 10,
      },
      640: {
        slidesPerView: 2,
        spaceBetween: 10,
      },
      768: {
        slidesPerView: 3,
        spaceBetween: 10,
      },
      1024: {
        slidesPerView: 3,
        spaceBetween: 20,
      },
    },
  });
  // ========================= Service Swiper Js End =====================

  // ========================= Testimonials Swiper Js Start =====================
  var testimonialsSwiper = new Swiper(".testimonials__slider", {
    speed: 1000,
    spaceBeteen: 32,
    pagination: {
      el: ".swiper-pagination",
      type: "fraction",
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
  });
  // ========================= Testimonials Swiper Js End =====================

  // ========================= Select2 Js Start =====================
  if ($(".select2").length) {
    $(".select2").select2();
  }
  // ========================= Select2 Js End =====================

  // ========================= DatePicker Js Start =====================
  $(".datepicker-here").datepicker({
    inline: true,
  });

  $(".checkin__datepicker").datepicker({
    inline: false,
    minDate: new Date(),
     dateFormat: "yyyy/mm/dd"
  });

  // ========================= DatePicker Js End =====================

  // ========================= Show Hide Password Js Start ===================
  if ($(".password-show-hide").length) {
    var showBtn = $(".password-show-hide");
    showBtn.each(function () {
      $(this).on("click", function () {
        let inputField = $(this).closest(".form-group").find("input");
        let openEye = $(this).find(".open-eye-icon");
        let closeEye = $(this).find(".close-eye-icon");

        // Toggle password visibility
        if (inputField.attr("type") === "password") {
          inputField.attr("type", "text");
          openEye.show();
          closeEye.hide();
        } else {
          inputField.attr("type", "password");
          openEye.hide();
          closeEye.show();
        }
      });
    });
  }
  // ========================= Show Hide Password Js End ===================

  // ========================= Scroll Reveal Js Start ===================
  const sr = ScrollReveal({
    origin: "top",
    distance: "60px",
    duration: 1500,
    delay: 100,
    reset: false,
  });

  sr.reveal(
    ".why__choose__left, .gallery__info, .newsletter__main, .about__compit__quote, .contact__map",
    {
      delay: 60,
      origin: "left",
    }
  );

  sr.reveal(
    ".stays__title h4, .stays__img img, .why__choose__right, .gallery__title, .newsletter__content, .amenities__content, .sav__main, .sav__img, .about__compit__content, .contact__main, .contact__topbar",
    {
      delay: 60,
      interval: 100,
      origin: "right",
    }
  );

  sr.reveal(
    ".hero__content, .section__heading, .about__vision__content, .checkout__title, .checkout__radio",
    {
      delay: 60,
      origin: "bottom",
    }
  );

  sr.reveal(
    ".gallery__single, .amenities__img__single, .spa__img__single, .gym__img__single, .virtual__gallery, .blog__card, .contact__form__single, .checkout__single",
    {
      delay: 60,
      interval: 100,
      origin: "bottom",
    }
  );
  // ========================= Scroll Reveal Js End ===================

  // ========================= Stays Js Start ===================
  if ($(".stays__wrap").length) {
    const $titles = $(".stays__title h4");
    const $tags = $(".stays__tag p");
    const $images = $(".stays__img img");

    $titles.on("mouseenter", function () {
      const index = $(this).index();

      $titles.removeClass("show");
      $tags.removeClass("show");
      $images.removeClass("show");

      $titles.eq(index).addClass("show");
      $tags.eq(index).addClass("show");
      $images.eq(index).addClass("show");
    });
  }
  // ========================= Stays Js End ===================

  // ========================= About Gallery Js Start ===================
  $(".about__gallery__single").on("mouseenter", function () {
    $(".about__gallery__single").removeClass("active");
    $(this).addClass("active");
  });
  // ========================= About Gallery Js End ===================

  // ========================== Table Data Label Js Start =====================
  Array.from(document.querySelectorAll("table")).forEach((table) => {
    let heading = table.querySelectorAll("thead tr th");
    Array.from(table.querySelectorAll("tbody tr")).forEach((row) => {
      let columArray = Array.from(row.querySelectorAll("td"));
      if (columArray.length <= 1) return;
      columArray.forEach((colum, i) => {
        colum.setAttribute("data-label", heading[i].innerText);
      });
    });
  });
  // ========================== Table Data Label Js End =====================

  // ========================== Label Required Js Start =====================
  $.each($("input, select, textarea"), function (i, element) {
    if (element.hasAttribute("required")) {
      $(element)
        .closest(".form-group")
        .find("label")
        .first()
        .addClass("required");
    }
  });
  // ========================== Label Required Js End =====================

  // ========================= Preloader Js Start =====================
  $(window).on("load", function () {
    $(".preloader").fadeOut();
  });
  // ========================= Preloader Js End=====================
})(jQuery);

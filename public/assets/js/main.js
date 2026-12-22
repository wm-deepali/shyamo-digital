if (typeof window.throttle !== "function") {
  window.throttle = function (fn, wait) {
    var timer = null;
    var last = 0;
    wait = wait || 50;
    return function () {
      var ctx = this;
      var args = arguments;
      var now = Date.now();
      clearTimeout(timer);
      if (now - last >= wait) {
        last = now;
        fn.apply(ctx, args);
      } else {
        timer = setTimeout(function () {
          last = Date.now();
          fn.apply(ctx, args);
        }, wait);
      }
    };
  };
}
if (typeof window.handleForm !== "function") {
  window.handleForm = function () {};
}
if (typeof window.niceSelect !== "function") {
  window.niceSelect = function () {};
}
if (typeof window.handleAnimations !== "function") {
  window.handleAnimations = function () {};
}
if (typeof window.adjustWhatsAppUrls !== "function") {
  window.adjustWhatsAppUrls = function () {};
}
if (typeof window.startCountAnimation !== "function") {
  window.startCountAnimation = function () {};
}

$(function () {
  const formControls = $(".form-control");

  formControls.on("focus input change blur", throttle(handleForm));

  formControls.each(function () {
    handleForm.call(this);
  });

  niceSelect($);

  if ($.fn.niceSelect) {
    $("select").niceSelect();
  }

  handleAnimations();

  adjustWhatsAppUrls();

  $(window).resize(function () {
    adjustWhatsAppUrls();
  });

  startCountAnimation();

  $(window).scroll(function () {
    startCountAnimation();
  });

  $(".tab-nav li").on("click", function () {
    var tab = $(this).data("tab");
    var $nav = $(this).closest(".tab-nav");
    var $content = $nav.next(".tab-nav-content");

    if (!$content.length) {
      $content = $nav.parent().nextAll(".tab-nav-content").first();
    }

    var $target = $content.children('.tabs[data-tab="' + tab + '"]');

    $(this).addClass("active").siblings().removeClass("active");

    if ($target.length) {
      $target.addClass("active").siblings(".tabs").removeClass("active");
      $target.find(".swiper").each(function () {
        if (this.swiper) {
          this.swiper.update();
          this.swiper.slideTo(0, 0);
        }
      });
    } else {
      $content.children(".tabs").removeClass("active");
    }
  });

  $(document).on("click", "[data-scrollTo]", function () {
    var headerheight =
      (parseInt($(":root").css("--headerpadding")) || 0) +
      (parseInt($(":root").css("--headerfixed")) || 0);

    var section = $(this).attr("data-scrollTo");

    if (section && $(section).length) {
      $("html, body")
        .stop()
        .animate(
          {
            scrollTop: $(section).offset().top - headerheight,
          },
          1000,
        );
    }
  });

  $(function () {
    var stack = ["main"];

    function getPop() {
      return $(".ham-pop");
    }

    function getView(id) {
      return getPop().find('.ham-view[data-ham-view="' + id + '"]');
    }

    function renderHam() {
      var $back = getPop().find("[data-ham-back]");
      var current = stack[stack.length - 1];

      getPop()
        .find(".ham-view")
        .each(function () {
          var id = $(this).attr("data-ham-view");
          $(this)
            .toggleClass("is-active", id === current)
            .toggleClass("is-behind", id !== current && stack.indexOf(id) > -1)
            .attr("aria-hidden", String(id !== current));
        });

      $back.toggleClass("is-visible", stack.length > 1);
      if (stack.length > 1) {
        $back
          .find("span")
          .text(
            "Back to " +
              (getView(stack[stack.length - 2]).attr("data-ham-title") ||
                "Menu"),
          );
      }
    }

    function resetHam() {
      stack = ["main"];
      getPop().find(".ham-view").scrollTop(0);
      renderHam();
    }

    function unlockScroll() {
      $("body, html").removeClass("overflow-hidden").css("overflow", "");
    }

    function syncOverflow() {
      var anyOpen = $(".model.is-open, .ham-pop.is-open").length > 0;
      if (anyOpen) {
        $("body, html").addClass("overflow-hidden");
      } else {
        unlockScroll();
      }
    }

    function openModelDefault(model, type) {
      var $model = $(model);
      if (!$model.length) return;
      $model.removeClass("is-booking is-enquire");
      if (type) {
        $model.addClass("is-" + type);
      }
      $(".overlay").addClass("is-open");
      $model.addClass("is-open");
    }

    var openModelFn =
      typeof window.openModel === "function"
        ? window.openModel
        : openModelDefault;

    if (typeof window.openModel !== "function") {
      window.openModel = openModelDefault;
    }

    $(document).on("click", ".ham-pop [data-ham-open]", function (e) {
      e.preventDefault();
      var id = $(this).attr("data-ham-open");
      if (!getView(id).length) return;
      stack.push(id);
      getView(id).scrollTop(0);
      renderHam();
    });

    $(document).on("click", ".ham-pop [data-ham-back]", function (e) {
      e.preventDefault();
      if (stack.length > 1) {
        stack.pop();
        renderHam();
      }
    });

    $(document).on("click", "[data-model]", function () {
      var model = $(this).attr("data-model");
      var type = $(this).attr("data-type");

      if (model !== ".ham-pop") {
        $(".ham-pop").removeClass("is-open");
        unlockScroll();
        setTimeout(resetHam, 500);
      }

      openModelFn(model, type);
    });

    $(document).on("click", "[data-quick-view]", function (e) {
      e.preventDefault();
      openModelFn(".product-view-pop");
    });

    $(document).on("click", ".overlay, .close", function () {
      closeModel();
    });

    function closeModel() {
      $(".overlay, .model, .ham-pop").removeClass("is-open");
      unlockScroll();

      setTimeout(function () {
        $(".model, .ham-pop").removeClass("is-booking is-enquire");
        resetHam();
      }, 500);
    }

    if (typeof window.closeModel !== "function") {
      window.closeModel = closeModel;
    }

    var observer = new MutationObserver(syncOverflow);

    $(".overlay, .model, .ham-pop").each(function () {
      observer.observe(this, { attributes: true, attributeFilter: ["class"] });
    });

    syncOverflow();
  });

  function scrollToHash(hash) {
    const headerHeight = parseInt($(":root").css("--headerheight")) || 0;
    var $target;

    try {
      $target = $(hash);
    } catch (err) {
      return;
    }

    if (!$target.length) return;

    $("html, body")
      .stop()
      .animate(
        {
          scrollTop: $target.offset().top - headerHeight,
        },
        600,
      );
  }

  $(document).ready(function () {
    if (window.location.hash) {
      scrollToHash(window.location.hash);
    }
  });

  $(window).on("hashchange", function () {
    scrollToHash(window.location.hash);

    if (typeof closeModel === "function") {
      closeModel();
    }
  });

  $(document).on("click", 'a[href^="#"]', function (e) {
    const hash = $(this).attr("href");
    var exists = false;

    try {
      exists = hash.length > 1 && $(hash).length > 0;
    } catch (err) {
      exists = false;
    }

    if (exists) {
      e.preventDefault();

      history.pushState(null, null, hash);
      scrollToHash(hash);

      if (typeof closeModel === "function") {
        closeModel();
      }
    }
  });

  $(".hasDropdown").click(function (e) {
    e.stopPropagation();

    var slideMenu = $(this).find(".dropdown-menu-ham");
    var plusIcon = $(this).find(".plu-ico");

    $(".dropdown-menu-ham").not(slideMenu).slideUp();
    $(".hasDropdown").not(this).removeClass("active");
    $(".plu-ico").not(plusIcon).removeClass("active");

    $(this).toggleClass("active");
    plusIcon.toggleClass("active");

    slideMenu.stop().slideToggle();
  });

  $(document).ready(function () {
    $(".accordion-wrapper").each(function () {
      const $wrapper = $(this);

      $wrapper.find(".accordion-item").removeClass("active");
      $wrapper.find(".accordion-content").hide();
      $wrapper.find(".accordion-icon").text("+");

      const $firstItem = $wrapper.find(".accordion-item").first();
      $firstItem.addClass("active");
      $firstItem.find(".accordion-content").show();
      $firstItem.find(".accordion-icon").text("−");

      $wrapper.on("click", ".accordion-header", function () {
        const $item = $(this).closest(".accordion-item");
        const $content = $(this).siblings(".accordion-content");
        const isActive = $item.hasClass("active");

        $wrapper.find(".accordion-item").removeClass("active");
        $wrapper.find(".accordion-content").slideUp(300);
        $wrapper.find(".accordion-icon").text("+");

        if (!isActive) {
          $item.addClass("active");
          $content.slideDown(300);
          $item.find(".accordion-icon").text("−");
        }
      });
    });

    $(".expand-toggle input[type='checkbox']").on("change", function () {
      const $wrapper = $(this)
        .closest(".Itinerary, .listing-secI")
        .find(".accordion-wrapper");

      if ($(this).is(":checked")) {
        $wrapper.find(".accordion-item").addClass("active");
        $wrapper.find(".accordion-content").slideDown(300);
        $wrapper.find(".accordion-icon").text("−");
      } else {
        $wrapper.find(".accordion-item").removeClass("active");
        $wrapper.find(".accordion-content").slideUp(300);
        $wrapper.find(".accordion-icon").text("+");

        const $firstItem = $wrapper.find(".accordion-item").first();
        $firstItem.addClass("active");
        $firstItem.find(".accordion-content").show();
        $firstItem.find(".accordion-icon").text("−");
      }
    });
  });

  $("[data-video]").on("click", function (e) {
    e.preventDefault();
    e.stopPropagation();

    var src = $(this).attr("data-video");

    if (src.includes("youtube.com/embed/")) {
      var videoId = src.split("embed/")[1].split("?")[0];

      src +=
        (src.includes("?") ? "&" : "?") +
        "autoplay=1&loop=1&playlist=" +
        videoId;
    }

    $("#iframe1").attr("src", src);
    $(".video-pop").addClass("is-open");
    $("body, html").addClass("overflow-hidden");
  });

  $(".video-pop .close, .video-pop .close-btn").on("click", function (e) {
    e.preventDefault();

    $(".video-pop").removeClass("is-open");
    $("#iframe1").attr("src", "");
    $("body, html").removeClass("overflow-hidden");
  });

  $(".video-pop").on("click", function (e) {
    if ($(e.target).is(".video-pop")) {
      $(this).removeClass("is-open");
      $("#iframe1").attr("src", "");
      $("body, html").removeClass("overflow-hidden");
    }
  });

  $(document).on("keydown", function (e) {
    if (e.key === "Escape" && $(".video-pop").hasClass("is-open")) {
      $(".video-pop").removeClass("is-open");
      $("#iframe1").attr("src", "");
      $("body, html").removeClass("overflow-hidden");
    }
  });

  if (typeof Swiper !== "undefined" && $(".singleSlider").length) {
    new Swiper(".singleSlider", {
      loop: true,
      navigation: {
        nextEl: ".singleSlider-next",
        prevEl: ".singleSlider-prev",
      },
      spaceBetween: 10,
      slidesPerView: 1,
      autoplay: {
        delay: 3000,
        disableOnInteraction: false,
      },
      speed: 1200,
      allowTouchMove: false,
      pagination: {
        el: ".singleSlider .swiper-pagination",
        clickable: true,
      },
    });
  }

  function padNum(n) {
    return n < 10 ? "0" + n : "" + n;
  }

  $(".commanSlider").each(function () {
    var $slider = $(this);
    var $wrap = $slider.closest(".swiper-wrap");
    var $foot = $wrap.siblings(".slider-foot");
    var $current = $foot.find(".sliderCurrent");
    var $total = $foot.find(".sliderTotal");
    var $progress = $foot.find(".sliderProgress");
    var $dots = $wrap.find(".swiper-pagination");

    var mob = parseFloat($slider.attr("data-mob")) || 2;
    var sm = parseFloat($slider.attr("data-sm")) || 2;
    var lg = parseFloat($slider.attr("data-lg")) || 3;
    var xl = parseFloat($slider.attr("data-xl")) || 4;
    var isAuto = $slider.attr("autoplay") === "true";

    function updateCount(swiper) {
      if (!$current.length) return;
      $current.text(padNum(swiper.snapIndex + 1));
      $total.text(padNum(swiper.snapGrid.length));
    }

    new Swiper(this, {
      slidesPerView: mob,
      spaceBetween: 12,
      speed: 700,
      grabCursor: true,
      observer: true,
      observeParents: true,
      loop: isAuto,
      autoplay: isAuto
        ? {
            delay: 4000,
            disableOnInteraction: false,
          }
        : false,
      navigation: {
        prevEl: $wrap.find(".btn-prev")[0],
        nextEl: $wrap.find(".btn-next")[0],
        disabledClass: "disabled",
        lockClass: "swiper-button-lock",
      },
      pagination: $progress.length
        ? { el: $progress[0], type: "progressbar" }
        : $dots.length
        ? { el: $dots[0], clickable: true }
        : false,
      breakpoints: {
        541: { slidesPerView: sm, spaceBetween: 18 },
        992: { slidesPerView: lg, spaceBetween: 22 },
        1200: { slidesPerView: xl, spaceBetween: 24 },
      },
      on: {
        init: function (swiper) {
          updateCount(swiper);
        },
        snapIndexChange: function (swiper) {
          updateCount(swiper);
        },
        breakpoint: function (swiper) {
          updateCount(swiper);
        },
        resize: function (swiper) {
          updateCount(swiper);
        },
      },
    });
  });

  $(document).on(
    "click",
    ".cart-pop .qty-plus, .cart-pop .qty-minus, .product-view-pop .qty-plus, .product-view-pop .qty-minus",
    function () {
      var $btn = $(this);
      var $i = $btn.closest(".qty, .pvp-qty").find("input").first();
      var v = parseInt($i.val(), 10) || 1;
      $i.val(
        $btn.hasClass("qty-plus") ? Math.min(v + 1, 10) : Math.max(1, v - 1),
      );
    },
  );

  $(document).on("click", ".coupon-copy, .ds-copy, .ds-tcopy", function () {
    var $btn = $(this);
    var code = $btn.attr("data-code") || $btn.attr("data-copy") || "";

    if (!code) return;

    function done() {
      $btn.addClass("copied");
      setTimeout(function () {
        $btn.removeClass("copied");
      }, 1800);
      if (typeof window.showToast === "function") {
        window.showToast("Code Copied", code + " copied to clipboard.", "success");
      }
    }

    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(code).then(done, done);
    } else {
      var $tmp = $("<input>").val(code).appendTo("body");
      $tmp[0].select();
      try {
        document.execCommand("copy");
      } catch (err) {}
      $tmp.remove();
      done();
    }
  });
});

$(function () {
  if (typeof Fancybox !== "undefined") {
    Fancybox.bind("[data-fancybox]", {
      autoStart: false,
      contentClick: "iterateZoom",
      Images: {
        Panzoom: {
          maxScale: 3,
        },
      },
      keyboard: true,
      Thumbs: true,
      Toolbar: {
        display: {
          left: ["infobar"],
          middle: ["toggle1to1", "rotateCCW", "rotateCW"],
          right: ["close"],
          bottom: [],
        },
      },
    });
  }
});

$(function () {
  var $floatMenu = $(".float-menu");
  var $stickyBars = $(".cart-bar, .co-bar, .pay-bar");

  function toggleFloatMenu() {
    var scrolled = $(window).scrollTop() > 200;
    var popupOpen = $(".ham-pop").hasClass("is-open");
    var showMenu = scrolled && !popupOpen;
    $floatMenu.toggleClass("show", showMenu);
    $stickyBars.toggleClass("is-lifted", showMenu);
  }

  $(window).on("scroll resize", toggleFloatMenu);

  $(document).on("click", "[data-model], .overlay, .close", function () {
    setTimeout(toggleFloatMenu, 50);
  });

  toggleFloatMenu();
});

$(function () {
  if (typeof Swiper !== "undefined" && $(".cartRelatedSlider").length) {
    new Swiper(".cartRelatedSlider", {
      slidesPerView: 2,
      spaceBetween: 12,
      navigation: {
        nextEl: ".cart-secB .btn-next",
        prevEl: ".cart-secB .btn-prev",
        disabledClass: "disabled",
      },
      breakpoints: {
        769: { slidesPerView: 3, spaceBetween: 16 },
        1025: { slidesPerView: 4, spaceBetween: 24 },
      },
    });
  }

  $(".cart-qty").on("click", ".qty-plus, .qty-minus", function () {
    var $i = $(this).siblings(".qty-input"),
      v = parseInt($i.val(), 10) || 1;
    $i.val(
      $(this).hasClass("qty-plus") ? Math.min(v + 1, 10) : Math.max(1, v - 1),
    );
  });
});

$(function () {
  var $header = $("header");
  var announcementSwiper = null;

  function closeSearch() {
    $header.removeClass("search-open");
    $(".search-toggle").removeClass("active");
    $(".search-results").removeClass("show");
  }

  function openMenu() {
    $(".mobile-nav, .nav-overlay").addClass("is-open");
    $("body, html").addClass("overflow-hidden");
  }

  function closeMenu() {
    $(".mobile-nav, .nav-overlay").removeClass("is-open");
    if (!$(".model.is-open, .ham-pop.is-open").length) {
      $("body, html").removeClass("overflow-hidden");
    }
  }

  function onScroll() {
    $header.toggleClass("header-fixed", $(window).scrollTop() > 40);
  }

  onScroll();
  $(window).on("scroll load", onScroll);

  $(".bar-close").on("click", function () {
    $header.addClass("bar-closed");
  });

  $(".search-toggle").on("click", function (e) {
    e.stopPropagation();
    var willOpen = !$header.hasClass("search-open");
    closeSearch();
    if (willOpen) {
      $header.addClass("search-open");
      $(this).addClass("active");
      setTimeout(function () {
        $(".searchInput").trigger("focus");
      }, 60);
    }
  });

  $(".searchInput").on("input focus", function () {
    var val = $.trim($(this).val()).toLowerCase();
    var $box = $(this).closest(".formField").find(".search-results");

    if (!val) {
      $box.removeClass("show");
      return;
    }

    var found = 0;
    $box.find(".res-list li").each(function () {
      var match = String($(this).data("name") || "").indexOf(val) > -1;
      $(this).toggle(match);
      if (match) found++;
    });

    $box.find(".res-empty").toggle(found === 0);
    $box.find(".res-all").toggle(found > 0);
    $box.addClass("show");
  });

  $(document).on("click", function (e) {
    if (!$(e.target).closest(".search-form, .search-toggle").length) {
      closeSearch();
    }
  });

  $(document).on("keydown", function (e) {
    if (e.key === "Escape") {
      closeSearch();
      closeMenu();
    }
  });

  $(window).on("resize", function () {
    if ($(window).width() > 991) closeSearch();
  });

  if (typeof Swiper !== "undefined" && $(".announcement-swiper").length) {
    announcementSwiper = new Swiper(".announcement-swiper", {
      direction: "vertical",
      slidesPerView: 1,
      loop: true,
      speed: 700,
      allowTouchMove: false,
      observer: true,
      observeParents: true,
      autoplay: {
        delay: 3000,
        disableOnInteraction: false,
      },
    });
  }

  function refreshAnnouncement() {
    if (!announcementSwiper || announcementSwiper.destroyed) return;
    announcementSwiper.update();
    if (announcementSwiper.autoplay && !announcementSwiper.autoplay.running) {
      announcementSwiper.autoplay.start();
    }
  }

  $(".top_header").on("transitionend", function (e) {
    if (e.target === this && e.originalEvent.propertyName === "height") {
      refreshAnnouncement();
    }
  });

  $(".ham-btn").on("click", function () {
    closeSearch();
    openMenu();
  });

  $(".mn-close, .nav-overlay").on("click", closeMenu);

  $(".mobile-nav .sub-toggle").on("click", function () {
    var $li = $(this).closest(".has-sub");
    $li.siblings(".has-sub").removeClass("open");
    $li.toggleClass("open");
  });
});

function runCount($el) {
  var end = parseFloat($el.attr("data-num")) || 0;
  var icon = $el.attr("data-num-icon") || "";

  $({ n: 0 }).animate(
    { n: end },
    {
      duration: 2000,
      easing: "swing",
      step: function (now) {
        $el.text(Math.floor(now).toLocaleString("en-IN") + icon);
      },
      complete: function () {
        $el.text(end.toLocaleString("en-IN") + icon);
      },
    },
  );
}

$(function () {
  if ("IntersectionObserver" in window) {
    var countObserver = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            runCount($(entry.target));
            countObserver.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.5 },
    );

    $(".countNum").each(function () {
      countObserver.observe(this);
    });
  } else {
    $(".countNum").each(function () {
      runCount($(this));
    });
  }
});

$(function () {
  var $pop = $(".offer-pop");
  var $overlay = $(".overlay");
  var KEY = "goolieOfferClosed";

  if (!$pop.length) return;

  var path = window.location.pathname.toLowerCase();
  var last = path.split("/").pop();
  var isHome = last === "" || last === "index.html" || last === "index";
  if (!isHome) return;

  try {
    localStorage.removeItem(KEY);
    localStorage.removeItem("archanaOfferClosed");
  } catch (e) {}

  try {
    if (sessionStorage.getItem(KEY)) return;
  } catch (e) {}

  var opened = false;

  function openPop() {
    if (opened) return;
    opened = true;
    $pop.addClass("is-open");
    $overlay.addClass("is-open");
  }

  function closePop() {
    $pop.removeClass("is-open");
    $overlay.removeClass("is-open");
    try {
      sessionStorage.setItem(KEY, "1");
    } catch (e) {}
  }

  if (document.readyState === "complete") {
    setTimeout(openPop, 600);
  } else {
    $(window).on("load", function () {
      setTimeout(openPop, 600);
    });
  }

  $pop.on("click", ".close, .op-btns a", closePop);

  $(document).on("mousedown", function (e) {
    if (
      $pop.hasClass("is-open") &&
      !$(e.target).closest(".offer-pop .model-body").length
    ) {
      closePop();
    }
  });

  $(document).on("keydown", function (e) {
    if (e.key === "Escape" && $pop.hasClass("is-open")) closePop();
  });
});

(function () {
  var duration = 3000;

  var types = {
    success: { color: "#218641", icon: "fa-circle-check" },
    error: { color: "#d93025", icon: "fa-circle-xmark" },
    warning: { color: "#b7791f", icon: "fa-triangle-exclamation" },
    info: { color: "#2563eb", icon: "fa-circle-info" },
  };

  function removeToast($toast) {
    $toast.removeClass("is-show");
    setTimeout(function () {
      $toast.remove();
    }, 350);
  }

  function showToast(title, text, type, color) {
    var preset = types[type] || types.info;
    var $toast = $('<div class="toast" role="status"></div>');
    var $body = $('<div class="toast-body"></div>');
    var $toaster = $("#toaster");

    if (!$toaster.length) {
      $toaster = $('<div class="toaster" id="toaster"></div>').appendTo("body");
    }

    $toast[0].style.setProperty("--toast-color", color || preset.color);
    $toast[0].style.setProperty("--toast-time", duration + "ms");

    if (title) {
      $body.append($('<strong class="toast-title"></strong>').text(title));
    }
    if (text) {
      $body.append($('<span class="toast-text"></span>').text(text));
    }

    $toast.append(
      $('<span class="toast-icon"></span>').append(
        $('<i class="fa-solid" aria-hidden="true"></i>').addClass(preset.icon),
      ),
    );
    $toast.append($body);
    $toast.append(
      '<button type="button" class="toast-close" aria-label="Close"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>',
    );

    $toaster.append($toast);

    setTimeout(function () {
      $toast.addClass("is-show");
    }, 10);

    setTimeout(function () {
      removeToast($toast);
    }, duration);
  }

  window.showToast = showToast;

  $(document).on("click", "[data-toast-title], [data-toast-text]", function () {
    var $el = $(this);
    showToast(
      $el.attr("data-toast-title"),
      $el.attr("data-toast-text") || $el.attr("data-name"),
      $el.attr("data-toast-type"),
      $el.attr("data-toast-color"),
    );
  });

  $(document).on("click", ".toast-close", function () {
    removeToast($(this).closest(".toast"));
  });

  document.addEventListener('click', function (e) {
  var btn = e.target.closest('.sort-btn')
  if (btn) {
    var sort = btn.closest('.pb-toolbar').querySelector('.pb-sort')
    var open = !sort.classList.contains('is-open')
    closeSort()
    if (open) {
      sort.classList.add('is-open')
      btn.classList.add('is-active')
      btn.setAttribute('aria-expanded', 'true')
    }
    return
  }
  if (e.target.closest('.sort-overlay') || e.target.closest('.sm-close')) {
    closeSort()
  }
})

document.addEventListener('change', function (e) {
  var radio = e.target.closest('.sm-list input')
  if (radio) {
    var select = radio.closest('.pb-sort').querySelector('select')
    select.value = radio.value
    select.dispatchEvent(new Event('change', { bubbles: true }))
    closeSort()
    return
  }
  var sel = e.target.closest('.pb-sort select')
  if (sel) {
    var match = sel
      .closest('.pb-sort')
      .querySelector('.sm-list input[value="' + sel.value + '"]')
    if (match) match.checked = true
  }
})

document.addEventListener('keydown', function (e) {
  if (e.key === 'Escape') closeSort()
})

window.addEventListener('resize', function () {
  if (window.innerWidth > 768) closeSort()
})

function closeSort() {
  document.querySelectorAll('.pb-sort.is-open').forEach(function (el) {
    el.classList.remove('is-open')
  })
  document.querySelectorAll('.sort-btn.is-active').forEach(function (el) {
    el.classList.remove('is-active')
    el.setAttribute('aria-expanded', 'false')
  })
}
})();
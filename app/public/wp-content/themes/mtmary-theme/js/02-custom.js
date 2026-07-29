let lastFocusedElement = null,
    focusTrapHandler = null;
function getFocusableElements(e) {
    return Array.from(
        e.querySelectorAll(
            'a:not([aria-hidden="true"]), button:not([aria-hidden="true"]), input:not([aria-hidden="true"]), select, textarea, [tabindex]:not([tabindex="-1"])'
        )
    );
}
function createFocusTrap(i) {
    return function (e) {
        var t, n, o;
        "Tab" === e.key &&
            0 !== (n = getFocusableElements(i)).length &&
            ((t = n[0]),
            (n = n[n.length - 1]),
            (o = document.activeElement),
            e.shiftKey && o === t
                ? (e.preventDefault(), n.focus())
                : e.shiftKey || o !== n || (e.preventDefault(), t.focus()));
    };
}
function setFocusWithFallback(e) {
    if (!e) return !1;
    try {
        return (
            e.focus({ preventScroll: !1 }),
            document.activeElement === e ||
                (e.setAttribute("tabindex", "-1"),
                e.focus(),
                e.removeAttribute("tabindex"),
                document.activeElement === e)
        );
    } catch (e) {
        return console.error("Error setting focus:", e), !1;
    }
}
function openNav() {
    let n = document.getElementById("myNav");
    if (n) {
        n.classList.add("is-open"), (lastFocusedElement = document.activeElement);
        let t = n.querySelector(".overlay-close");
        setTimeout(() => {
            var e;
            t ? setFocusWithFallback(t) : 0 < (e = getFocusableElements(n)).length && setFocusWithFallback(e[0]);
        }, 50),
            focusTrapHandler && n.removeEventListener("keydown", focusTrapHandler),
            (focusTrapHandler = createFocusTrap(n)),
            n.addEventListener("keydown", focusTrapHandler),
            document.addEventListener("keydown", handleEscapeKey);
    }
}
function closeNav() {
    var e = document.getElementById("myNav");
    e &&
        (e.classList.remove("is-open"),
        focusTrapHandler && (e.removeEventListener("keydown", focusTrapHandler), (focusTrapHandler = null)),
        document.removeEventListener("keydown", handleEscapeKey),
        lastFocusedElement) &&
        setFocusWithFallback(lastFocusedElement);
}
function openMobileNav() {
    let n = document.getElementById("mobileNav");
    if (n) {
        n.classList.add("is-open"), (lastFocusedElement = document.activeElement);
        let t = n.querySelector(".overlay-close");
        setTimeout(() => {
            var e;
            t ? setFocusWithFallback(t) : 0 < (e = getFocusableElements(n)).length && setFocusWithFallback(e[0]);
        }, 50),
            focusTrapHandler && n.removeEventListener("keydown", focusTrapHandler),
            (focusTrapHandler = createFocusTrap(n)),
            n.addEventListener("keydown", focusTrapHandler),
            document.addEventListener("keydown", handleEscapeKey);
    }
}
function closeMobileNav() {
    var e = document.getElementById("mobileNav");
    e &&
        (e.classList.remove("is-open"),
        focusTrapHandler && (e.removeEventListener("keydown", focusTrapHandler), (focusTrapHandler = null)),
        document.removeEventListener("keydown", handleEscapeKey),
        lastFocusedElement) &&
        setFocusWithFallback(lastFocusedElement);
}
function handleEscapeKey(e) {
    var t;
    "Escape" === e.key &&
        ((e = document.getElementById("myNav")),
        (t = document.getElementById("mobileNav")),
        e && e.classList.contains("is-open") ? closeNav() : t && t.classList.contains("is-open") && closeMobileNav());
}
function handleAccordionHash() {
    let t = window.location.hash;
    var e;
    t &&
        ((e = t.substring(1).replace("heading-", "")),
        (e = document.querySelector(`button[data-bs-target="#collapse-${e}"]`))) &&
        (e.classList.contains("collapsed")
            ? (e.click(),
              setTimeout(function () {
                  var e = document.getElementById(t.substring(1));
                  e && e.scrollIntoView({ behavior: "smooth", block: "start" });
              }, 350))
            : setTimeout(function () {
                  var e = document.getElementById(t.substring(1));
                  e && e.scrollIntoView({ behavior: "smooth", block: "start" });
              }, 100));
}
(window.openNav = openNav),
    (window.closeNav = closeNav),
    document.addEventListener("DOMContentLoaded", function () {
        handleAccordionHash();
    }),
    window.addEventListener("hashchange", function () {
        handleAccordionHash();
    }),
    document.addEventListener("DOMContentLoaded", function () {
        var e,
            t = document.getElementById("search-toggle");
        let n = document.getElementById("searchblock"),
            o = document.getElementById("query");
        t &&
            n &&
            o &&
            (e = n.querySelector(".search-form")) &&
            (t.addEventListener("click", function (e) {
                e.preventDefault(), n.classList.toggle("is-open") ? o.focus() : (o.value = "");
            }),
            document.addEventListener("click", function (e) {
                n.contains(e.target) || (n.classList.remove("is-open"), (o.value = ""));
            }),
            e.addEventListener("click", function (e) {
                e.stopPropagation();
            }),
            document.addEventListener("keydown", function (e) {
                "Escape" === e.key && (n.classList.remove("is-open"), (o.value = ""));
            }));
    }),
    $(document).ready(function () {
        $.fn.slick &&
            $(".multiple-items").length &&
            $(".multiple-items").slick({
                infinite: !0,
                slidesToShow: 3,
                slidesToScroll: 3,
                arrows: !0,
                dots: !0,
                accessibility: !1,
                prevArrow: '<button type="button" class="slick-prev"><</button>',
                nextArrow: '<button type="button" class="slick-next">></button>',
                responsive: [
                    { breakpoint: 1024, settings: { slidesToShow: 2, slidesToScroll: 2 } },
                    { breakpoint: 768, settings: { slidesToShow: 1, slidesToScroll: 1 } },
                ],
            }),
            $(".mobile-nav-item").each(function () {
                var t = $(this);
                t.find("h3").on("click", function () {
                    var e = t.hasClass("active");
                    $(".mobile-nav-item").not(t).removeClass("active"),
                        e ? t.removeClass("active") : t.addClass("active");
                });
            }),
            set_drop_down_mode(),
            $(window).resize(function () {
                set_drop_down_mode();
            }),
            $("input[required], select[required], textarea[required]").parents(".form-group").addClass("required"),
            $(
                "#content a[href*='.pdf'], #content a[href*='.doc'], #content a[href*='.docx'], #content a[href*='.ppt'], #content a[href*='.pptx'], #content a[href*='.xls'], #content a[href*='.xlsx'], #content a[href*='.xlt'], #content a[rel~='external']"
            ).click(function () {
                return window.open(this.href), !1;
            }),
            $("#content a[target='_blank']").attr("title", "This link opens in a new window"),
            $("#content a[rel~='external']").attr("title", "This is an external link"),
            $("#content a[href*='.pdf']").attr("title", "View PDF file"),
            $("#content a[href*='.doc'], #content a[href*='.docx']").attr("title", "View Microsoft Word document"),
            $("#content a[href*='.ppt'], #content a[href*='.pptx']").attr(
                "title",
                "View Microsoft PowerPoint presentation"
            ),
            $("#content a[href*='.xls'], #content a[href*='.xlsx'], #content a[href*='.xlt']").attr(
                "title",
                "View Microsoft Excel spreadsheet"
            ),
            clickSlider(),
            $(".variable-slider .variable-slides .clickCaption-icon").addClass(
                "glyphicon glyphicon glyphicon-plus pull-right"
            ),
            $(".variable-slider .variable-slides .clickCaption-icon").after(
                '<span class="clickCaption-icon glyphicon glyphicon-minus pull-right"></span>'
            ),
            $("#id_url").val(location.href).attr("tabindex", "-1"),
            customAccordions(),
            $.fn.jsSocials &&
                $("#shareIcons").length &&
                $("#shareIcons").jsSocials({
                    showLabel: !1,
                    showCount: !1,
                    shares: ["email", "twitter", "facebook", "linkedin", "whatsapp"],
                }),
            $(".snippet-section .ui-accordion-header .ui-accordion-header-icon").addClass(
                "glyphicon glyphicon glyphicon-plus pull-right"
            ),
            $(".snippet-section .ui-accordion-header .ui-accordion-header-icon").after(
                '<span class="glyphicon glyphicon-minus pull-right"></span>'
            ),
            $(".snippet-section .accordion").find(window.location.hash).parent("h2").trigger("click");
    });
let swiper = document.querySelector(".slider-wrapper")
    ? new Swiper(".slider-wrapper", {
          loop: !0,
          grabCursor: !0,
          spaceBetween: 30,
          pagination: { el: ".swiper-pagination", clickable: !0, dynamicBullets: !0 },
          navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
      })
    : null;
function is_desktop() {
    return "left" === $(".navbar-nav > li").css("float");
}
function set_drop_down_mode() {
    is_desktop() ? $(".nav .dropdown-toggle").addClass("disabled") : $(".nav .dropdown-toggle").removeClass("disabled");
}
function toggleCard(e) {
    var t = e.closest(".card-overlay"),
        n = t.classList.contains("expanded"),
        o = e.querySelector(".sr-only");
    n
        ? (t.classList.remove("expanded"),
          (e.querySelector('[aria-hidden="true"]').textContent = "+"),
          e.setAttribute("aria-expanded", "false"),
          e.setAttribute("aria-label", "Expand card content"),
          (o.textContent = "Expand to show more information"))
        : (t.classList.add("expanded"),
          (e.querySelector('[aria-hidden="true"]').textContent = "−"),
          e.setAttribute("aria-expanded", "true"),
          e.setAttribute("aria-label", "Collapse card content"),
          (o.textContent = "Collapse to show less information"));
}
document.addEventListener("keydown", function (e) {
    !e.target.classList.contains("card-icon") ||
        ("Enter" !== e.key && " " !== e.key) ||
        (e.preventDefault(), toggleCard(e.target));
}),
    document.addEventListener("DOMContentLoaded", function () {
        let n = document.querySelectorAll(".nav-button_apply");
        function t(e) {
            e.preventDefault(),
                n.forEach((e) => {
                    e.classList.remove("active"), e.removeAttribute("aria-pressed");
                }),
                this.classList.add("active"),
                this.setAttribute("aria-pressed", "true");
            let t = document.getElementById(this.getAttribute("data-target"));
            if (t) {
                t.scrollIntoView({ behavior: "smooth", block: "start", inline: "nearest" }),
                    t.setAttribute("tabindex", "-1"),
                    t.focus(),
                    setTimeout(() => t.removeAttribute("tabindex"), 1e3);
                let e = document.createElement("div");
                e.setAttribute("aria-live", "polite"),
                    e.setAttribute("aria-atomic", "true"),
                    (e.className = "sr-only"),
                    (e.textContent = `Navigated to ${this.textContent} section`),
                    document.body.appendChild(e),
                    setTimeout(() => document.body.removeChild(e), 1e3);
            }
        }
        n.length &&
            n.forEach((e) => {
                e.addEventListener("click", t),
                    e.addEventListener("keydown", function (e) {
                        ("Enter" !== e.key && " " !== e.key) || (e.preventDefault(), t.call(this, e));
                    });
            });
    });
let mobileMenuToggle = document.getElementById("mobileMenuToggle"),
    sidebar = document.querySelector(".sidebar");
function toggleMenu() {
    sidebar.classList.toggle("active"),
        sidebar.classList.contains("active")
            ? ((mobileMenuToggle.textContent = "–"),
              mobileMenuToggle.classList.add("dash"),
              mobileMenuToggle.setAttribute("aria-expanded", "true"))
            : ((mobileMenuToggle.textContent = "+"),
              mobileMenuToggle.classList.remove("dash"),
              mobileMenuToggle.setAttribute("aria-expanded", "false"));
}
var msViewportStyle;
function clickSlider() {
    $(".variable-slider .variable-slides")
        .addClass("clickCaption")
        .prepend('<span class="clickCaption-icon"></span>')
        .click(function (e) {
            return (
                $(this)
                    .toggleClass("clickCaption-active state-active")
                    .find("> .slide-caption")
                    .toggleClass("show-caption")
                    .end()
                    .find("> .clickCaption-icon")
                    .toggleClass("hide-caption")
                    .end(),
                e.preventDefault(),
                !1
            );
        });
}
function customAccordions() {
    $(".snippet-section .accordion")
        .addClass("ui-accordion ui-widget ui-helper-reset")
        .find("> h2")
        .addClass("ui-accordion-header ui-helper-reset ui-state-default ui-corner-all ui-accordion-icons")
        .prepend('<span class="ui-accordion-header-icon ui-icon ui-icon-triangle-1-e"></span>')
        .click(function (e) {
            return (
                $(this)
                    .toggleClass("ui-accordion-header-active ui-state-active ui-corner-top")
                    .find("> .ui-icon")
                    .toggleClass("ui-icon-triangle-1-e ui-icon-triangle-1-s")
                    .end()
                    .next()
                    .toggleClass("ui-accordion-content-active")
                    .slideToggle(),
                e.preventDefault(),
                !1
            );
        })
        .next()
        .addClass("clearfix ui-accordion-content ui-helper-reset ui-widget-content ui-corner-bottom")
        .hide(),
        $(".expand-link").click(function (e) {
            return (
                $(".snippet-section .accordion > h2")
                    .addClass("ui-accordion-header-active ui-state-active ui-corner-top")
                    .find("> .ui-icon")
                    .addClass("ui-icon-triangle-1-s")
                    .removeClass("ui-icon-triangle-1-e")
                    .end()
                    .next()
                    .addClass("ui-accordion-content-active")
                    .slideDown(),
                e.preventDefault(),
                !1
            );
        }),
        $(".collapse-link").click(function (e) {
            return (
                $(".snippet-section .accordion > h2")
                    .removeClass("ui-accordion-header-active ui-state-active ui-corner-top")
                    .find("> .ui-icon")
                    .removeClass("ui-icon-triangle-1-s")
                    .addClass("ui-icon-triangle-1-e")
                    .end()
                    .next()
                    .removeClass("ui-accordion-content-active")
                    .slideUp(),
                e.preventDefault(),
                !1
            );
        }),
        expandMobileAccordion();
}
function expandMobileAccordion() {
    var e;
    window.innerWidth <= 768 &&
        (e = $(".banner-title-mobile .accordion > h2")).length &&
        e
            .addClass("ui-accordion-header-active ui-state-active ui-corner-top")
            .find("> .ui-icon")
            .addClass("ui-icon-triangle-1-s")
            .removeClass("ui-icon-triangle-1-e")
            .end()
            .next()
            .addClass("ui-accordion-content-active")
            .show();
}
mobileMenuToggle &&
    sidebar &&
    (sidebar.classList.add("active"),
    (mobileMenuToggle.textContent = "–"),
    mobileMenuToggle.classList.add("dash"),
    mobileMenuToggle.setAttribute("aria-expanded", "true"),
    mobileMenuToggle.addEventListener("click", toggleMenu),
    mobileMenuToggle.addEventListener("keydown", function (e) {
        ("Enter" !== e.key && " " !== e.key) || (e.preventDefault(), toggleMenu());
    })),
    setTimeout(function () {
        for (
            var e = document.querySelectorAll(".clive-field-wrapper, .g-recaptcha, .clive-submit"), t = 0;
            t < e.length;
            t++
        )
            e[t].classList.add("col-md-6");
    }, 2e3),
    navigator.userAgent.match(/IEMobile\/10\.0/) &&
        ((msViewportStyle = document.createElement("style")).appendChild(
            document.createTextNode("@-ms-viewport{width:auto!important}")
        ),
        document.querySelector("head").appendChild(msViewportStyle)),
    $(window).resize(function () {
        expandMobileAccordion();
    });
let currentImageIndex = 0,
    currentImages = [],
    currentArtistSection = null;
function openLightbox(e, t, n) {
    var o = document.getElementById("lightbox"),
        i = document.getElementById("lightbox-img"),
        a = n.querySelector(".main-gallery-image img"),
        n = Array.from(n.querySelectorAll(".gallery-thumbnail img"));
    o &&
        i &&
        ((currentImages = a ? [a, ...n] : n),
        (currentImageIndex = t),
        (i.src = e.src),
        o.classList.add("active"),
        updateCounter(),
        (document.body.style.overflow = "hidden"));
}
function closeLightbox() {
    var e = document.getElementById("lightbox");
    e && e.classList.remove("active"), (document.body.style.overflow = "auto");
}
function changeImage(e) {
    (currentImageIndex = (currentImageIndex += e) >= currentImages.length ? 0 : currentImageIndex) < 0 &&
        (currentImageIndex = currentImages.length - 1),
        (e = document.getElementById("lightbox-img")) && (e.src = currentImages[currentImageIndex].src),
        updateCounter();
}
function updateCounter() {
    var e = document.getElementById("current-image"),
        t = document.getElementById("total-images");
    e && (e.textContent = currentImageIndex + 1), t && (t.textContent = currentImages.length);
}
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".archive-container").forEach((n) => {
        var e = n.querySelector(".main-gallery-image img");
        e &&
            ((e.style.cursor = "pointer"),
            e.addEventListener("click", function () {
                openLightbox(this, 0, (currentArtistSection = n));
            })),
            n.querySelectorAll(".gallery-thumbnail img").forEach((e, t) => {
                e.addEventListener("click", function () {
                    (currentArtistSection = n), openLightbox(this, t + 1, n);
                });
            });
    });
});
let lightbox = document.getElementById("lightbox");
function switchTab(e) {
    document.querySelectorAll(".tab-btn").forEach((e) => {
        e.classList.remove("active"), e.setAttribute("aria-selected", "false");
    }),
        document.querySelectorAll(".tab-panel").forEach((e) => {
            e.classList.remove("active");
        });
    var t = document.getElementById("tab-" + e),
        e = document.getElementById("panel-" + e);
    t && (t.classList.add("active"), t.setAttribute("aria-selected", "true")), e && e.classList.add("active");
}
lightbox &&
    lightbox.addEventListener("click", function (e) {
        e.target === this && closeLightbox();
    }),
    document.addEventListener("keydown", function (e) {
        var t = document.getElementById("lightbox");
        t &&
            t.classList.contains("active") &&
            ("Escape" === e.key
                ? closeLightbox()
                : "ArrowLeft" === e.key
                  ? changeImage(-1)
                  : "ArrowRight" === e.key && changeImage(1));
    }),
    document.addEventListener("DOMContentLoaded", function () {
        var e = document.getElementById("programFilters-bachelor");
        if (e) {
            var o = document.getElementById("grid-bachelor");
            if (o) {
                let t = e.querySelectorAll(".filter-btn"),
                    i = o.querySelectorAll(".program-link[data-type]"),
                    n = document.getElementById("filterCount-bachelor");
                function a(e) {
                    n &&
                        (n.textContent =
                            e === i.length
                                ? "Showing all " + i.length + " programs"
                                : "Showing " + e + " of " + i.length + " programs");
                }
                t.forEach(function (e) {
                    e.addEventListener("click", function () {
                        t.forEach(function (e) {
                            e.classList.remove("active");
                        }),
                            e.classList.add("active");
                        let n = e.getAttribute("data-filter"),
                            o = 0;
                        i.forEach(function (e) {
                            var t = e.getAttribute("data-type"),
                                t = "all" === n || -1 !== t.indexOf(n);
                            e.classList.toggle("hidden", !t), t && o++;
                        }),
                            a(o);
                    });
                }),
                    a(i.length);
            }
        }
    }),
    document.querySelectorAll(".tab-btn").forEach((e, n, o) => {
        e.addEventListener("keydown", (e) => {
            let t = null;
            "ArrowDown" === e.key && (t = o[n + 1] || o[0]),
                "ArrowUp" === e.key && (t = o[n - 1] || o[o.length - 1]),
                "Home" === e.key && (t = o[0]),
                (t = "End" === e.key ? o[o.length - 1] : t) && (t.focus(), t.click(), e.preventDefault());
        });
    }); 

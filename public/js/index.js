/* ============================================================
     MOBILE NAVIGATION
============================================================ */
  var header = document.getElementById("site-header");
  var navToggle = document.getElementById("nav-toggle");

  function closeMobileNav() {
    header.classList.remove("nav-open");
    if (navToggle) { navToggle.setAttribute("aria-expanded", "false"); }
  }

  if (navToggle) {
    navToggle.addEventListener("click", function () {
      var open = header.classList.toggle("nav-open");
      navToggle.setAttribute("aria-expanded", open ? "true" : "false");
    });
  }

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") { closeMobileNav(); }
  });

  document.addEventListener("click", function (e) {
    if (!header.contains(e.target)) { closeMobileNav(); }
  });
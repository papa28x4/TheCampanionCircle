
(function () {
  "use strict";

  /* ============================================================
     ROUTER
     ============================================================ */
  var BASE = "https://www.thecompanioncircle.org.uk/";
  var pages = Array.prototype.slice.call(document.querySelectorAll(".page"));
  var navLinks = Array.prototype.slice.call(document.querySelectorAll("[data-nav]"));
  var titleEl = document.querySelector("title");
  var descEl = document.querySelector('meta[name="description"]');
  var canonEl = document.querySelector('link[rel="canonical"]');
  var announcer = document.getElementById("route-announcer");
  var main = document.getElementById("main");

  var slugs = pages.map(function (p) { return p.id.replace("page-", ""); });

  function slugFromHash() {
    var h = window.location.hash.replace(/^#\/?/, "").replace(/\/+$/, "");
    return h || "home";
  }

  function render() {
    var slug = slugFromHash();
    if (slugs.indexOf(slug) === -1) { slug = "home"; }

    var target = document.getElementById("page-" + slug);
    if (!target) { return; }

    pages.forEach(function (p) {
      p.classList.toggle("is-active", p === target);
    });

    document.title = target.getAttribute("data-title") || "The Companion Circle";
    if (descEl) { descEl.setAttribute("content", target.getAttribute("data-desc") || ""); }
    if (canonEl) { canonEl.setAttribute("href", BASE + (target.getAttribute("data-path") || "")); }

    navLinks.forEach(function (link) {
      if (link.getAttribute("data-nav") === slug) {
        link.setAttribute("aria-current", "page");
      } else {
        link.removeAttribute("aria-current");
      }
    });

    if (announcer) {
      announcer.textContent = "Page loaded: " + (target.getAttribute("data-name") || slug);
    }

    main.focus({ preventScroll: true });
    window.scrollTo(0, 0);

    closeMobileNav();

    /* Map is only built once the Contact page is visible, so it sizes correctly */
    // if (slug === "contact") { initContactMap(); }
    initContactMap();
  }

  window.addEventListener("hashchange", render);

  /* Skip link — move focus without breaking the router */
  var skip = document.querySelector(".skip-link");
  if (skip) {
    skip.addEventListener("click", function (e) {
      e.preventDefault();
      main.focus();
      main.scrollIntoView();
    });
  }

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

  /* ============================================================
     FORM HANDLING
     ============================================================ */
  function isValidEmail(v) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v);
  }
  function isValidPhone(v) {
    return (v.replace(/[^\d]/g, "").length >= 10);
  }

  function enhanceForm(form) {
    var started = Date.now();
    var status = form.querySelector(".form-status");
    var wrap = form.closest(".form-wrap");
    var success = wrap ? wrap.querySelector(".form-success") : null;

    form.addEventListener("submit", function (e) {
      e.preventDefault();

      /* Honeypot */
      var hp = form.querySelector('input[name="website"]');
      if (hp && hp.value.trim() !== "") { return; }

      /* Naive timing check (bots submit instantly) */
      if (Date.now() - started < 1500) { return; }

      var firstInvalid = null;
      var fields = form.querySelectorAll("input, select, textarea");

      Array.prototype.forEach.call(fields, function (f) {
        if (f.name === "website" || f.type === "submit" || f.type === "button") { return; }
        if (f.type === "radio") { return; }

        var field = f.closest(".field");
        var err = field ? field.querySelector(".error") : null;
        var bad = false;

        if (f.required) {
          if (f.type === "checkbox") { bad = !f.checked; }
          else { bad = !f.value.trim(); }
        }
        if (!bad && f.type === "email" && f.value.trim()) { bad = !isValidEmail(f.value.trim()); }
        if (!bad && f.type === "tel" && f.value.trim()) { bad = !isValidPhone(f.value.trim()); }

        if (bad) {
          f.setAttribute("aria-invalid", "true");
          if (err) { err.hidden = false; }
          if (!firstInvalid) { firstInvalid = f; }
        } else {
          f.removeAttribute("aria-invalid");
          if (err) { err.hidden = true; }
        }
      });

      /* Radio groups */
      var radios = form.querySelectorAll('input[type="radio"][required]');
      if (radios.length) {
        var groups = {};
        Array.prototype.forEach.call(radios, function (r) {
          groups[r.name] = groups[r.name] || false;
          if (r.checked) { groups[r.name] = true; }
        });
        Object.keys(groups).forEach(function (name) {
          if (!groups[name]) {
            var first = form.querySelector('input[name="' + name + '"]');
            if (first && !firstInvalid) { firstInvalid = first; }
            var group = first ? first.closest("fieldset") : null;
            if (group) { group.setAttribute("aria-invalid", "true"); }
          } else {
            var g = form.querySelector('input[name="' + name + '"]');
            if (g) {
              var fs = g.closest("fieldset");
              if (fs) { fs.removeAttribute("aria-invalid"); }
            }
          }
        });
      }

      if (firstInvalid) {
        if (status) {
          status.textContent = "Please check the highlighted fields and try again.";
          status.hidden = false;
        }
        firstInvalid.focus();
        return;
      }

      if (status) { status.hidden = true; }

      /* SUCCESS — in production, POST to your secure backend here. */
      form.hidden = true;
      if (success) {
        success.hidden = false;
        success.focus();
      }
    });
  }

  Array.prototype.forEach.call(document.querySelectorAll("form[data-form]"), enhanceForm);

  /* ============================================================
     INTERACTIVE MAP — CONTACT PAGE
     Leaflet + OpenStreetMap. No API key, no invented office address.
     ============================================================ */
  var contactMap = null;

  function initContactMap() {
    var el = document.getElementById("coventry-map");
    if (!el) { return; }

    /* If already built, just re-measure (the page may have been hidden) */
    if (contactMap) {
      window.setTimeout(function () { contactMap.invalidateSize(); }, 0);
      return;
    }

    /* If Leaflet failed to load, leave the accessible fallback text in place */
    if (typeof window.L === "undefined") { return; }

    var reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    var centre = [52.4081, -1.5106]; /* Coventry city centre */

    el.innerHTML = "";

    contactMap = window.L.map(el, {
      center: centre,
      zoom: 12,
      minZoom: 9,
      maxZoom: 17,
      scrollWheelZoom: false,     /* avoids trapping page scroll */
      zoomAnimation: !reduced,
      fadeAnimation: !reduced,
      markerZoomAnimation: !reduced,
      keyboard: true
    });

    window.L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
      maxZoom: 19,
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors'
    }).addTo(contactMap);

    /* Approximate area served — illustrative only, not a boundary */
    window.L.circle(centre, {
      radius: 6500,
      color: "#4A6B52",
      weight: 2,
      opacity: 0.55,
      fillColor: "#4A6B52",
      fillOpacity: 0.07,
      interactive: false
    }).addTo(contactMap);

    var pin = window.L.divIcon({
      className: "tcc-marker",
      html:
        '<span class="tcc-marker-pin">' +
          '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' +
            '<path d="M12 20.5S4 16 4 10.6A4.6 4.6 0 0 1 12 7a4.6 4.6 0 0 1 8 3.6c0 5.4-8 9.9-8 9.9z"/>' +
          '</svg>' +
        '</span>' +
        '<span class="tcc-marker-tip"></span>',
      iconSize: [46, 61],
      iconAnchor: [23, 59],
      popupAnchor: [0, -56],
      tooltipAnchor: [0, -52]
    });

    var marker = window.L.marker(centre, {
      icon: pin,
      title: "The Companion Circle – Coventry, UK",
      alt: "The Companion Circle – Coventry, UK",
      keyboard: true
    }).addTo(contactMap);

    marker.bindTooltip("The Companion Circle – Coventry, UK", {
      permanent: true,
      direction: "top",
      className: "tcc-label",
      offset: [0, -6]
    });

    marker.bindPopup(
      '<strong>The Companion Circle – Coventry, UK</strong>' +
      'Supporting older people and families across Coventry.' +
      '<br><a href="https://www.google.com/maps/dir/?api=1&amp;destination=52.4081%2C-1.5106" target="_blank" rel="noopener noreferrer">Get directions on Google Maps</a>'
    );
  }

  /* ============================================================
     ADMIN DEMO — event listing management (front-end only)
     ============================================================ */
  var adminForm = document.getElementById("admin-form");
  var adminList = document.getElementById("admin-list");
  var demoEvents = [
    { title: "Coffee Morning", date: "To be confirmed", venue: "Community venue, Earlsdon", access: "Step-free, hearing loop" },
    { title: "Gentle Walking Group", date: "To be confirmed", venue: "Park meeting point", access: "Flat paths, benches" }
  ];

  function renderAdminList() {
    if (!adminList) { return; }
    adminList.innerHTML = "";
    demoEvents.forEach(function (ev, i) {
      var li = document.createElement("li");
      var div = document.createElement("div");
      var strong = document.createElement("strong");
      strong.textContent = ev.title;
      var meta = document.createElement("span");
      meta.textContent = ev.date + " · " + ev.venue + (ev.access ? " · " + ev.access : "");
      meta.style.fontSize = ".92rem";
      meta.style.color = "#4A4A52";
      div.appendChild(strong);
      div.appendChild(meta);

      var btn = document.createElement("button");
      btn.type = "button";
      btn.textContent = "Remove";
      btn.setAttribute("aria-label", "Remove " + ev.title);
      btn.addEventListener("click", function () {
        demoEvents.splice(i, 1);
        renderAdminList();
      });

      li.appendChild(div);
      li.appendChild(btn);
      adminList.appendChild(li);
    });
  }

  if (adminForm) {
    renderAdminList();
    adminForm.addEventListener("submit", function (e) {
      e.preventDefault();
      var t = document.getElementById("a-title");
      var d = document.getElementById("a-date");
      var v = document.getElementById("a-venue");
      var a = document.getElementById("a-access");
      if (!t.value.trim() || !d.value.trim() || !v.value.trim()) { return; }
      demoEvents.unshift({
        title: t.value.trim(),
        date: d.value.trim(),
        venue: v.value.trim(),
        access: a.value.trim()
      });
      adminForm.reset();
      renderAdminList();
      t.focus();
    });
  }

  /* ============================================================
     FOOTER YEAR
     ============================================================ */
  var yearEl = document.getElementById("year");
  if (yearEl) { yearEl.textContent = new Date().getFullYear(); }

  /* ============================================================
     INIT
     ============================================================ */
  if (!window.location.hash) {
    window.location.replace("#/home");
  }
  render();
})();

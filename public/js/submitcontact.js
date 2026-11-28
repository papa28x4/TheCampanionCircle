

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
    var centre = [52.399, -1.4853]; /* Coventry city centre */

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
      permanent: false,
      direction: "top",
      className: "tcc-label",
      offset: [0, -6]
    });

    marker.bindPopup(
      '<strong>The Companion Circle – Coventry, UK</strong>' +
      'Supporting older people and families across Coventry.' +
      '<br><a href="https://www.google.com/maps/dir/?api=1&amp;destination=52.399%2C-1.4853" target="_blank" rel="noopener noreferrer">Get directions on Google Maps</a>'
    );
  }

  document.addEventListener("DOMContentLoaded", initContactMap);


 /* ============================================================
     FORM SUBMISSION
     ============================================================ */
document.querySelectorAll('form[data-form]').forEach((form) => {
    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const status = form.querySelector('.form-status');
        const submit = form.querySelector('button[type="submit"]');

        console.log('Submitting form', form);
        console.log('status', status);
        console.log('submit', submit);

        // clear previous errors
        form.querySelectorAll('.error').forEach(el => { el.hidden = true; el.textContent = ''; });

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        submit.disabled = true;
        const original = submit.textContent;
        submit.textContent = 'Sending…';

        try {
            const res = await fetch('/enquiries', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: new FormData(form),
            });

            const json = await res.json();

            if (res.status === 422) {
                Object.entries(json.errors || {}).forEach(([field, messages]) => {
                    const err = form.querySelector(`#e-${field}-err`);
                    if (err) {
                        err.textContent = messages[0];
                        err.hidden = false;
                    }
                });
                status.textContent = 'Please check the highlighted fields.';
                status.hidden = false;
                return;
            }

            if (!res.ok) throw new Error(json.message || 'Something went wrong.');

            form.reset();
            status.textContent = json.message;
            status.hidden = false;
            status.classList.add('success');
        } catch (err) {
            status.textContent = 'Sorry, we could not send your enquiry. Please try again or call us.';
            status.hidden = false;
            console.error(err);
        } finally {
            submit.disabled = false;
            submit.textContent = original;
            status.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
});
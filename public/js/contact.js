
(function () {
  "use strict";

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

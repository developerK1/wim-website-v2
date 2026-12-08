(() => {
  const state = { all: [], filtered: [], visible: 12, pageSize: 12, ageGroup: "all", graveType: "all", sort: "random", search: "" };
  const grid = document.getElementById("productGrid");
  const count = document.getElementById("resultsCount");
  const loadMore = document.getElementById("loadMore");
  const money = n => new Intl.NumberFormat("en-ZA", { style: "currency", currency: "ZAR", maximumFractionDigits: 0 }).format(Number(n || 0));
  const escapeHtml = s => String(s ?? "").replace(/[&<>"']/g, c => ({ "&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;" }[c]));
  const placeholder = code => `<div class="image-placeholder">WIM TOMBSTONES<small>${escapeHtml(code)}</small></div>`;

  async function init() {
    try {
      const response = await fetch("data/stones.json", { cache: "no-store" });
      if (!response.ok) throw new Error("Could not load catalogue");
      const data = await response.json();
      state.all = Array.isArray(data.stones) ? data.stones.filter(s => s.available !== false) : [];
      // Shuffle once per page load so Load More does not repeat items.
      state.all = state.all.map(value => ({ value, sort: Math.random() })).sort((a,b) => a.sort-b.sort).map(x => x.value);
      applyFilters();
    } catch (e) {
      count.textContent = "Catalogue unavailable";
      grid.innerHTML = '<div class="empty-state">We are updating our catalogue. Please contact our team on WhatsApp.</div>';
      loadMore.hidden = true;
    }
  }

  function applyFilters() {
    const min = Number(document.getElementById("minPrice").value || 0);
    const maxRaw = document.getElementById("maxPrice").value;
    const max = maxRaw === "" ? Infinity : Number(maxRaw);
    let list = state.all.filter(s => {
      const text = [s.code, s.name, ...(s.aliases || [])].join(" ").toLowerCase();
      return (state.ageGroup === "all" || s.ageGroup === state.ageGroup) &&
        (state.graveType === "all" || s.graveType === state.graveType) &&
        text.includes(state.search) && Number(s.price) >= min && Number(s.price) <= max;
    });
    if (state.sort === "low") list.sort((a,b) => Number(a.price)-Number(b.price));
    else if (state.sort === "high") list.sort((a,b) => Number(b.price)-Number(a.price));
    state.filtered = list;
    state.visible = 12;
    render();
  }

  function render() {
    const shown = state.filtered.slice(0, state.visible);
    count.textContent = `Showing ${shown.length} of ${state.filtered.length} tombstones`;
    grid.innerHTML = shown.length ? shown.map(s => `
      <article class="product-card">
        <div class="product-image">
          ${s.image ? `<img src="${escapeHtml(s.image)}" alt="${escapeHtml(s.name)}" loading="lazy" data-code="${escapeHtml(s.code)}">` : placeholder(s.code)}
        </div>
        <div class="product-info">
          <span class="product-code">${escapeHtml(s.code)}</span>
          <h3>${escapeHtml(s.name)}</h3>
          <p class="product-meta">${escapeHtml(s.ageGroup)} · ${escapeHtml(s.graveType)} · ${escapeHtml(s.design || "Standard")}</p>
          <div class="product-bottom"><span class="product-price">${money(s.price)}</span><button class="view-button" data-view="${escapeHtml(s.id)}">VIEW DETAILS ↗</button></div>
        </div>
      </article>`).join("") : '<div class="empty-state">No tombstones match those filters. Try changing your search or budget.</div>';
    loadMore.hidden = state.visible >= state.filtered.length;
  }

  document.querySelectorAll(".filter-chip").forEach(button => {
    button.addEventListener("click", () => {
      const key = button.dataset.filter;
      const value = button.dataset.value;
      if (key === "ageGroup") {
        state.ageGroup = value;
        document.querySelectorAll('[data-filter="ageGroup"]').forEach(b => b.classList.toggle("active", b === button));
      } else {
        state.graveType = state.graveType === value ? "all" : value;
        document.querySelectorAll('[data-filter="graveType"]').forEach(b => b.classList.toggle("active", b.dataset.value === state.graveType));
      }
      applyFilters();
    });
  });
  document.getElementById("searchInput").addEventListener("input", e => { state.search = e.target.value.trim().toLowerCase(); applyFilters(); });
  document.getElementById("sortSelect").addEventListener("change", e => { state.sort = e.target.value; applyFilters(); });
  ["minPrice","maxPrice"].forEach(id => document.getElementById(id).addEventListener("change", applyFilters));
  document.getElementById("clearFilters").addEventListener("click", () => {
    state.ageGroup = "all"; state.graveType = "all"; state.sort = "random"; state.search = "";
    document.getElementById("searchInput").value = "";
    document.getElementById("sortSelect").value = "random";
    document.getElementById("minPrice").value = "";
    document.getElementById("maxPrice").value = "";
    document.querySelectorAll(".filter-chip").forEach(b => b.classList.toggle("active", b.dataset.value === "all"));
    applyFilters();
  });
  loadMore.addEventListener("click", () => { state.visible += state.pageSize; render(); });

  function closeModal() { document.querySelector(".modal-backdrop")?.remove(); document.body.style.overflow = ""; }
  grid.addEventListener("click", e => {
    const button = e.target.closest("[data-view]");
    if (!button) return;
    const s = state.all.find(item => String(item.id) === button.dataset.view);
    if (!s) return;
   const image = s.image ? `<img src="${escapeHtml(s.image)}" alt="${escapeHtml(s.name)}" data-code="${escapeHtml(s.code)}">` : placeholder(s.code);
    const backdrop = document.createElement("div");
    backdrop.className = "modal-backdrop";
    backdrop.innerHTML = `<section class="product-modal" role="dialog" aria-modal="true" aria-label="${escapeHtml(s.name)}">
      <button class="modal-close" aria-label="Close">×</button>
      <div class="modal-image">${image.replace('.webp', '.jpg')}</div>
      <div class="modal-content"><span class="product-code">${escapeHtml(s.code)}</span><h2>${escapeHtml(s.name)}</h2>
      <div class="modal-price">${money(s.price)}</div><div class="spec-list">
      ${[["Age group",s.ageGroup],["Grave type",s.graveType],["Design",s.design],["Body type",s.bodyType],["Head type",s.headType],["Height",s.heightCm ? `${s.heightCm} cm` : "To be confirmed"]].map(([k,v])=>`<div class="spec-row"><span>${k}</span><strong>${escapeHtml(v || "To be confirmed")}</strong></div>`).join("")}
      </div><button class="button button-orange" id="productEnquire">Enquire about this tombstone</button>
      <p class="fine-print">Displayed product details and prices are sample catalogue data and must be confirmed with Wim Tombstones.</p></div></section>`;

      // Handle broken modal image
const modalImage = backdrop.querySelector(".modal-image img");

modalImage?.addEventListener("error", () => {
    modalImage.parentElement.innerHTML = placeholder(modalImage.dataset.code);
}, { once: true });
      
    document.body.appendChild(backdrop); document.body.style.overflow = "hidden";
    backdrop.addEventListener("click", ev => { if (ev.target === backdrop || ev.target.closest(".modal-close")) closeModal(); });
    backdrop.querySelector("#productEnquire").addEventListener("click", () => {
      const customType = document.querySelector('[name="enquiry_type"]');
      const message = `Hello Wim Tombstones, I would like to enquire about ${s.code} - ${s.name}. Displayed price: ${money(s.price)}. Please contact me with more information.`;
      document.querySelector("#custom").scrollIntoView({ behavior: "smooth" });
      if (customType) customType.value = "Catalogue enquiry";
      const msg = document.querySelector('[name="message"]');
      if (msg) msg.value = message;
      closeModal();
    });
  });

  document.getElementById("customForm").addEventListener("submit", async e => {
    e.preventDefault();
    const form = e.currentTarget;
    const feedback = document.getElementById("formFeedback");
    const data = Object.fromEntries(new FormData(form).entries());
    const rep = window.WIM_CONFIG.representatives.find(r => r.name === data.representative);
    if (!rep) return;
    feedback.textContent = "Preparing your WhatsApp enquiry…";
    try {
      const response = await fetch("api/submit-enquiry.php", {
        method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify(data)
      });
      const result = await response.json();
      if (!response.ok || !result.ok) throw new Error(result.message || "Could not submit enquiry");
      const message = [
        `Hello ${rep.name},`,
        "",
        "I would like to make an enquiry with Wim Tombstones.",
        `Name: ${data.customer_name}`,
        `Location: ${data.location}`,
        `Enquiry: ${data.enquiry_type}`,
        data.message ? `Message: ${data.message}` : "",
        "",
        "Please assist me. Thank you."
      ].filter(Boolean).join("\n");
      window.location.href = `https://wa.me/${rep.phone}?text=${encodeURIComponent(message)}`;
      feedback.textContent = "Your enquiry is ready. WhatsApp should open shortly.";
    } catch (err) {
      feedback.textContent = "We could not process that just now. Please contact us directly on 081 315 9025.";
    }
  });

  const menuToggle = document.getElementById("menuToggle");
  const mainNav = document.getElementById("mainNav");
  function setMenuOpen(open) {
    mainNav.classList.toggle("open", open);
    menuToggle.classList.toggle("is-open", open);
    menuToggle.setAttribute("aria-expanded", String(open));
    menuToggle.setAttribute("aria-label", open ? "Close navigation" : "Open navigation");
  }
  menuToggle.addEventListener("click", () => setMenuOpen(!mainNav.classList.contains("open")));
  mainNav.querySelectorAll("a").forEach(a => a.addEventListener("click", () => setMenuOpen(false)));

  init();
})();
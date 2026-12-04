/**
 * NICO Global Fashion — Carousel, Shopping Bag, Coupons & Checkout Controller
 */
(function () {
  "use strict";

  const isEn = window.APP_LANG === "en";
  const toastEl = document.getElementById("toastNotification");
  let toastTimer;

  function showToast(msg) {
    if (!toastEl) return;
    toastEl.textContent = msg;
    toastEl.classList.add("show");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toastEl.classList.remove("show"), 2600);
  }

  function escapeHtml(str) {
    return String(str).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
  }

  // 1. 11-Slide Auto-Rotating Model Hero Carousel (Zero Arrows)
  const sliderSection = document.getElementById("intro-slider");
  const slides = Array.from(document.querySelectorAll(".carousel-slide"));
  const dots = Array.from(document.querySelectorAll(".line-dot"));

  let currentSlideIdx = 0;
  let sliderTimer = null;
  const intervalMs = sliderSection ? parseInt(sliderSection.dataset.interval || "4000", 10) : 4000;

  function goToSlide(index) {
    if (slides.length === 0) return;
    currentSlideIdx = (index + slides.length) % slides.length;
    slides.forEach((s, i) => s.classList.toggle("active", i === currentSlideIdx));
    dots.forEach((d, i) => d.classList.toggle("active", i === currentSlideIdx));
  }

  function startAutoSlide() {
    if (slides.length <= 1) return;
    if (sliderTimer) clearInterval(sliderTimer);
    sliderTimer = setInterval(() => goToSlide(currentSlideIdx + 1), intervalMs);
  }

  if (slides.length > 0) {
    startAutoSlide();
    dots.forEach((dot) => {
      dot.addEventListener("click", () => {
        goToSlide(parseInt(dot.dataset.slide, 10));
        startAutoSlide();
      });
    });
  }

  // 2. Copy Coupon Pill Handler
  document.querySelectorAll(".copy-coupon-pill").forEach((btn) => {
    btn.addEventListener("click", () => {
      const code = btn.dataset.code;
      navigator.clipboard.writeText(code);
      showToast(isEn ? `Coupon ${code} copied!` : `تم نسخ كود الخصم ${code}!`);
    });
  });

  // 3. Flash Sale Live Countdown Timer
  const flashEl = document.getElementById("flashCountdown");
  if (flashEl) {
    let remainingSec = 5 * 3600 + 42 * 60 + 18;
    setInterval(() => {
      if (remainingSec > 0) remainingSec -= 1;
      const h = String(Math.floor(remainingSec / 3600)).padStart(2, "0");
      const m = String(Math.floor((remainingSec % 3600) / 60)).padStart(2, "0");
      const s = String(remainingSec % 60).padStart(2, "0");
      flashEl.textContent = `${h} : ${m} : ${s}`;
    }, 1000);
  }

  // 4. Shopping Bag Drawer State
  let bag = JSON.parse(localStorage.getItem("nico_fashion_bag") || "[]");

  const bagDrawer = document.getElementById("bagDrawer");
  const openBagBtn = document.getElementById("openBagDrawerBtn");
  const closeBagBtn = document.getElementById("closeBagBtn");
  const bagBackdrop = document.getElementById("bagBackdrop");
  const bagItemsContainer = document.getElementById("bagItemsContainer");
  const bagSubtotalDisplay = document.getElementById("bagSubtotalDisplay");
  const headerBagCount = document.getElementById("headerBagCount");
  const drawerBagCount = document.getElementById("drawerBagCount");

  function saveBag() {
    localStorage.setItem("nico_fashion_bag", JSON.stringify(bag));
    renderBag();
  }

  function renderBag() {
    const totalQty = bag.reduce((acc, item) => acc + item.qty, 0);
    if (headerBagCount) headerBagCount.textContent = totalQty;
    if (drawerBagCount) drawerBagCount.textContent = totalQty;

    if (!bagItemsContainer) return;
    if (bag.length === 0) {
      bagItemsContainer.innerHTML = `<p class="empty-bag-msg">${isEn ? "Your shopping bag is empty." : "حقيبة التسوق فارغة حالياً."}</p>`;
      if (bagSubtotalDisplay) bagSubtotalDisplay.textContent = "0 " + (isEn ? "SAR" : "ر.س");
      return;
    }

    let sum = 0;
    bagItemsContainer.innerHTML = bag
      .map((item, idx) => {
        sum += item.price * item.qty;
        return `
        <div class="bag-item-row">
          <img src="${escapeHtml(item.image)}" alt="" />
          <div style="flex:1;">
            <strong style="font-size:0.9rem;">${escapeHtml(item.name)}</strong>
            <div style="font-size:0.78rem; color:#767676;">${isEn ? "Size:" : "المقاس:"} ${escapeHtml(item.size)}</div>
            <div style="font-weight:700; color:#d93848; font-size:0.88rem;">${item.price * item.qty} ${isEn ? "SAR" : "ر.س"}</div>
            <div class="qty-box">
              <button type="button" class="qty-btn" data-act="dec" data-idx="${idx}">-</button>
              <span>${item.qty}</span>
              <button type="button" class="qty-btn" data-act="inc" data-idx="${idx}">+</button>
            </div>
          </div>
        </div>
      `;
      })
      .join("");

    if (bagSubtotalDisplay) bagSubtotalDisplay.textContent = sum.toLocaleString("en-US") + (isEn ? " SAR" : " ر.س");
  }

  renderBag();

  function addItemToBag(itemObj) {
    const existing = bag.find((b) => b.id === itemObj.id && b.size === itemObj.size);
    if (existing) existing.qty += 1;
    else bag.push({ ...itemObj, qty: 1 });
    saveBag();
    showToast(isEn ? `Added "${itemObj.name}" to bag` : `تمت إضافة "${itemObj.name}" إلى الحقيبة`);
  }

  document.querySelectorAll(".add-to-bag-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
      addItemToBag({
        id: btn.dataset.id,
        name: btn.dataset.name,
        price: parseFloat(btn.dataset.price),
        image: btn.dataset.image,
        size: btn.dataset.size || "M"
      });
    });
  });

  // Product Detail Page Size/Color Selection & Add to Bag
  let selectedSize = "M";
  const sizeRow = document.getElementById("sizeSelectorRow");
  if (sizeRow) {
    sizeRow.addEventListener("click", (e) => {
      const pill = e.target.closest(".size-pill");
      if (!pill) return;
      sizeRow.querySelectorAll(".size-pill").forEach((p) => p.classList.remove("active"));
      pill.classList.add("active");
      selectedSize = pill.dataset.val;
    });
  }
  const colorRow = document.getElementById("colorSelectorRow");
  if (colorRow) {
    colorRow.addEventListener("click", (e) => {
      const pill = e.target.closest(".size-pill");
      if (!pill) return;
      colorRow.querySelectorAll(".size-pill").forEach((p) => p.classList.remove("active"));
      pill.classList.add("active");
    });
  }
  const detailAddBtn = document.getElementById("detailAddToBagBtn");
  if (detailAddBtn) {
    detailAddBtn.addEventListener("click", () => {
      addItemToBag({
        id: detailAddBtn.dataset.id,
        name: detailAddBtn.dataset.name,
        price: parseFloat(detailAddBtn.dataset.price),
        image: detailAddBtn.dataset.image,
        size: selectedSize
      });
    });
  }

  if (bagItemsContainer) {
    bagItemsContainer.addEventListener("click", (e) => {
      const btn = e.target.closest(".qty-btn");
      if (!btn) return;
      const idx = parseInt(btn.dataset.idx, 10);
      if (btn.dataset.act === "inc") bag[idx].qty += 1;
      else {
        bag[idx].qty -= 1;
        if (bag[idx].qty <= 0) bag.splice(idx, 1);
      }
      saveBag();
    });
  }

  if (openBagBtn) openBagBtn.addEventListener("click", () => bagDrawer.classList.add("open"));
  if (closeBagBtn) closeBagBtn.addEventListener("click", () => bagDrawer.classList.remove("open"));
  if (bagBackdrop) bagBackdrop.addEventListener("click", () => bagDrawer.classList.remove("open"));

  // 5. Checkout Page Coupon & Order Placement (checkout.php)
  const checkoutForm = document.getElementById("nicoCheckoutForm");
  let appliedDiscountPct = 0;
  let appliedCouponCode = "";

  function renderCheckoutSummary() {
    const summaryEl = document.getElementById("checkoutItemsSummary");
    if (!summaryEl) return;

    if (bag.length === 0) {
      summaryEl.innerHTML = `<p>${isEn ? "Your bag is empty." : "حقيبة التسوق فارغة."}</p>`;
      return;
    }

    let subtotal = 0;
    summaryEl.innerHTML = bag
      .map((item) => {
        subtotal += item.price * item.qty;
        return `<div style="display:flex; justify-content:space-between; margin-bottom:0.5rem; font-size:0.9rem;">
          <span>${escapeHtml(item.name)} (${escapeHtml(item.size)}) × ${item.qty}</span>
          <strong>${item.price * item.qty} ${isEn ? "SAR" : "ر.س"}</strong>
        </div>`;
      })
      .join("");

    const discountAmt = Math.round((subtotal * appliedDiscountPct) / 100);
    const grandTotal = Math.max(0, subtotal - discountAmt);

    document.getElementById("chkSubtotal").textContent = subtotal + (isEn ? " SAR" : " ر.س");
    document.getElementById("chkDiscount").textContent = "-" + discountAmt + (isEn ? " SAR" : " ر.س");
    document.getElementById("chkGrandTotal").textContent = grandTotal + (isEn ? " SAR" : " ر.س");

    return { subtotal, discountAmt, grandTotal };
  }

  if (checkoutForm) {
    renderCheckoutSummary();

    document.getElementById("applyCouponBtn").addEventListener("click", async () => {
      const code = document.getElementById("chkCouponInput").value.trim();
      const subtotal = bag.reduce((s, i) => s + i.price * i.qty, 0);
      const res = await fetch("api/shop.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ action: "validate_coupon", code, subtotal })
      });
      const data = await res.json();
      const fb = document.getElementById("couponFeedbackMsg");
      if (data.success) {
        appliedDiscountPct = data.discount_percent;
        appliedCouponCode = data.code;
        fb.style.color = "#10b981";
        fb.textContent = isEn ? `Coupon ${data.code} applied (-${data.discount_percent}%)!` : `تم تطبيق الكوبون ${data.code} بخصم ${data.discount_percent}%!`;
        renderCheckoutSummary();
      } else {
        appliedDiscountPct = 0;
        appliedCouponCode = "";
        fb.style.color = "#d93848";
        fb.textContent = data.message;
        renderCheckoutSummary();
      }
    });

    checkoutForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      if (bag.length === 0) {
        showToast(isEn ? "Your bag is empty." : "حقيبة التسوق فارغة.");
        return;
      }
      const totals = renderCheckoutSummary();
      const payMethod = document.querySelector('input[name="payment_method"]:checked')?.value || "Mada / Apple Pay";

      const res = await fetch("api/shop.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          action: "place_order",
          customer_name: document.getElementById("chkName").value.trim(),
          customer_phone: document.getElementById("chkPhone").value.trim(),
          shipping_city: document.getElementById("chkCity").value,
          shipping_address: document.getElementById("chkAddress").value.trim(),
          payment_method: payMethod,
          coupon_used: appliedCouponCode,
          subtotal: totals.subtotal,
          discount_amount: totals.discountAmt,
          total_amount: totals.grandTotal,
          items: bag
        })
      });
      const data = await res.json();
      if (data.success) {
        bag = [];
        saveBag();
        location.href = "orders.php";
      } else {
        showToast(data.message || "Error");
      }
    });
  }

  // Login Form
  const userLoginForm = document.getElementById("userLoginForm");
  if (userLoginForm) {
    userLoginForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const fd = new FormData(userLoginForm);
      const res = await fetch("api/auth.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ action: "login", email: fd.get("email"), password: fd.get("password") })
      });
      const data = await res.json();
      if (data.success) location.href = "orders.php";
      else showToast(data.message);
    });
  }

  // Mobile Menu
  const mobileMenuBtn = document.getElementById("mobileMenuBtn");
  const mainNav = document.getElementById("mainNav");
  if (mobileMenuBtn && mainNav) {
    mobileMenuBtn.addEventListener("click", () => mainNav.classList.toggle("open"));
  }
})();

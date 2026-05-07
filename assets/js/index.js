/**
 * INDEX.JS - HOMEPAGE JAVASCRIPT
 * Xử lý auto-scroll, category scroll, marquee effects, và floating contact buttons
 */

// Auto-scroll logic cho categories với tối ưu mobile
function initCategoryAutoScroll() {
  const container = document.getElementById("categoryAutoScroll");
  if (!container) return;

  // Tốc độ chậm hơn trên mobile
  const isMobile = window.innerWidth <= 768;
  let speed = isMobile ? 0.5 : 1.5;
  let rafId;
  let pos = 0;
  let isPaused = false;

  const step = () => {
    if (!isPaused) {
      pos += speed;
      if (pos >= container.scrollWidth - container.clientWidth) {
        pos = 0;
      }
      container.scrollLeft = pos;
    }
    rafId = requestAnimationFrame(step);
  };

  // Pause khi hover (desktop) hoặc touch (mobile)
  container.addEventListener("mouseenter", () => {
    isPaused = true;
  });

  container.addEventListener("mouseleave", () => {
    isPaused = false;
  });

  container.addEventListener("touchstart", () => {
    isPaused = true;
  });

  container.addEventListener("touchend", () => {
    setTimeout(() => {
      isPaused = false;
    }, 1000);
  });

  // Điều chỉnh tốc độ khi resize
  window.addEventListener("resize", () => {
    const nowMobile = window.innerWidth <= 768;
    speed = nowMobile ? 0.5 : 1.5;
  });

  rafId = requestAnimationFrame(step);
}

// Khởi tạo small marquees cho các section cụ thể
function initSmallMarquees(ids, durationSeconds = 20) {
  ids.forEach((id) => {
    const container = document.getElementById(id);
    if (!container) return;

    // Đánh dấu parent section để styling
    const parentSection = container.closest("section");
    if (parentSection) parentSection.classList.add("small-marquee");

    // Chuẩn bị marquee track bằng cách nhân đôi nội dung
    const itemsHtml = container.innerHTML.trim();
    if (!itemsHtml) return;

    // Tạo track
    const track = document.createElement("div");
    track.className = "marquee-track";
    track.style.animationDuration = durationSeconds + "s";

    // Nhân đôi nội dung để loop mượt
    track.innerHTML = itemsHtml + itemsHtml;

    // Thay thế nội dung container
    container.innerHTML = "";
    container.appendChild(track);
  });
}

// Auto-scroll cho product rows: smooth loop và pause khi hover
function initAutoScrollRows() {
  const rows = document.querySelectorAll(".product-row.auto");
  rows.forEach((row) => {
    let speed = 1.6; // px per tick
    let rafId;
    let pos = 0;
    const step = () => {
      pos += speed;
      if (pos >= row.scrollWidth - row.clientWidth) {
        pos = 0;
      }
      row.scrollLeft = pos;
      rafId = requestAnimationFrame(step);
    };
    let running = true;
    row.addEventListener("mouseenter", () => {
      running = false;
      cancelAnimationFrame(rafId);
    });
    row.addEventListener("mouseleave", () => {
      if (!running) {
        running = true;
        rafId = requestAnimationFrame(step);
      }
    });
    rafId = requestAnimationFrame(step);
  });
}

// Auto-advance centered card slider
function initCardSliderAuto() {
  const sliders = document.querySelectorAll(".card-slider");
  sliders.forEach((slider) => {
    const slides = slider.querySelectorAll(".slide");
    if (slides.length === 0) return;
    let idx = 0;
    const advance = () => {
      idx = (idx + 1) % slides.length;
      const el = slides[idx];
      const offset = el.offsetLeft - (slider.clientWidth - el.clientWidth) / 2;
      slider.scrollTo({ left: offset, behavior: "smooth" });
    };
    // Chỉ auto nếu data-autoplay !== "false"
    const autoplayAttr = slider.getAttribute("data-autoplay");
    if (autoplayAttr === "false") return;
    let interval = setInterval(advance, 3200);
    slider.addEventListener("mouseenter", () => clearInterval(interval));
    slider.addEventListener(
      "mouseleave",
      () => (interval = setInterval(advance, 3200))
    );
  });
}

// Toggle floating contact buttons
function toggleContactButtons() {
  const list = document.querySelector(".fc-list");
  const toggle = document.querySelector(".fc-toggle");
  list.classList.toggle("show");
  toggle.classList.toggle("active");
}

// Khởi tạo tất cả khi DOM ready
document.addEventListener("DOMContentLoaded", () => {
  initCategoryAutoScroll();
  initAutoScrollRows();
  initCardSliderAuto();
  initSmallMarquees(["discounted-products", "new-products"], 18);

  // Khởi tạo AOS animations nếu có
  if (window.AOS) {
    AOS.init({
      duration: 700,
      once: true,
      easing: "ease-out-cubic",
    });
  }
});

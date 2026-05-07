// Header Search Functionality

document.addEventListener("DOMContentLoaded", function () {
  var input = document.getElementById("header-search-input");
  var box = document.getElementById("search-suggestions");
  var baseUrl = window.BASE_URL || "/";
  var timer = null;

  function hideBox() {
    box.classList.add("d-none");
    box.setAttribute("aria-hidden", "true");
  }

  function showBox() {
    box.classList.remove("d-none");
    box.setAttribute("aria-hidden", "false");
  }

  // Ẩn search suggestions khi click ra ngoài
  document.addEventListener("click", function (e) {
    if (!e.target.closest(".header-search")) hideBox();
  });

  // Xử lý tìm kiếm AJAX khi nhập
  input.addEventListener("input", function () {
    var q = this.value.trim();
    clearTimeout(timer);
    if (!q) {
      hideBox();
      return;
    }

    // Debounce 220ms để tránh gọi API quá nhiều
    timer = setTimeout(function () {
      fetch(baseUrl + "frontend/search_ajax.php?q=" + encodeURIComponent(q))
        .then(function (r) {
          return r.json();
        })
        .then(function (data) {
          box.innerHTML = "";
          if (!data || !data.items || data.items.length === 0) {
            var no = document.createElement("div");
            no.className = "px-2 py-2 text-muted";
            no.textContent =
              window.TRANS && window.TRANS.no_results
                ? window.TRANS.no_results
                : "Không tìm thấy kết quả.";
            box.appendChild(no);
            showBox();
            return;
          }

          // Hàm helper để tạo node an toàn tránh XSS
          function createItemNode(it) {
            var a = document.createElement("a");
            a.href =
              it.url ||
              baseUrl +
                "frontend/product_detail.php?id=" +
                encodeURIComponent(it.id);
            a.className =
              "d-flex align-items-center s-item text-decoration-none";

            var img = document.createElement("img");
            img.src = it.thumbnail || baseUrl + "admin/uploads/no-image.png";
            img.alt = "";
            a.appendChild(img);

            var meta = document.createElement("div");
            meta.className = "meta";

            var name = document.createElement("div");
            name.className = "name";
            name.textContent = it.name || "";
            meta.appendChild(name);

            var price = document.createElement("div");
            price.className = "price";
            var priceText = it.sale_price
              ? formatNumber(it.sale_price) + " đ"
              : formatNumber(it.price) + " đ";
            price.textContent = priceText.trim() === " đ" ? "" : priceText;
            meta.appendChild(price);

            a.appendChild(meta);
            return a;
          }

          // Hiển thị từng sản phẩm tìm được (an toàn)
          data.items.forEach(function (it) {
            box.appendChild(createItemNode(it));
          });

          // Footer "Xem tất cả"
          var footer = document.createElement("a");
          footer.href =
            baseUrl + "frontend/search.php?q=" + encodeURIComponent(q);
          footer.className = "s-footer text-decoration-none";
          var viewAllText =
            window.TRANS && window.TRANS.view_all
              ? window.TRANS.view_all
              : "Xem tất cả";
          footer.textContent =
            viewAllText + " (" + (data.total || data.items.length) + ")";
          box.appendChild(footer);
          showBox();
        })
        .catch(function () {
          box.innerHTML =
            '<div class="px-2 py-2 text-muted">' +
            (window.TRANS && window.TRANS.conn_error
              ? window.TRANS.conn_error
              : "Lỗi kết nối.") +
            "</div>";
          showBox();
        });
    }, 220);
  });

  function formatNumber(n) {
    if (!n && n !== 0) return "";
    return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
  }
});

// Header scroll effect - thêm class 'scrolled' khi cuộn xuống
document.addEventListener("DOMContentLoaded", function () {
  var headerEl = document.querySelector(".site-header");

  function checkScroll() {
    if (!headerEl) return;
    if (window.scrollY > 12) {
      headerEl.classList.add("scrolled");
    } else {
      headerEl.classList.remove("scrolled");
    }
  }

  window.addEventListener("scroll", checkScroll, { passive: true });
  checkScroll();
});

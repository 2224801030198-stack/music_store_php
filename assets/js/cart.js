// JS cơ bản cho giỏ hàng: update quantity, remove item
document.addEventListener("DOMContentLoaded", function () {
  const removeBtns = document.querySelectorAll(".cart-remove");
  removeBtns.forEach((btn) => {
    btn.addEventListener("click", function () {
      if (confirm("Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?")) {
        const productId = this.dataset.id;
        const base = window.BASE_URL || "/";
        window.location.href =
          base + `frontend/cart.php?action=remove&id=${productId}`;
      }
    });
  });

  const qtyInputs = document.querySelectorAll(".cart-quantity");
  qtyInputs.forEach((input) => {
    input.addEventListener("change", function () {
      const productId = this.dataset.id;
      const qty = this.value;
      const base = window.BASE_URL || "/";
      window.location.href =
        base +
        `frontend/cart.php?action=update&id=${productId}&quantity=${qty}`;
    });
  });
});

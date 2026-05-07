// Dropdown menu cho mobile
document.addEventListener("DOMContentLoaded", function () {
  const menuItems = document.querySelectorAll("nav li");
  menuItems.forEach((item) => {
    const submenu = item.querySelector("ul");
    if (submenu) {
      item.addEventListener("click", (e) => {
        e.stopPropagation();
        submenu.style.display =
          submenu.style.display === "block" ? "none" : "block";
      });
    }
  });
});

// Search header
const searchForm = document.querySelector(".search-box form");
if (searchForm) {
  searchForm.addEventListener("submit", function (e) {
    const input = this.querySelector("input[name='q']");
    if (!input.value.trim()) {
      e.preventDefault();
      alert("Vui lòng nhập từ khóa tìm kiếm!");
    }
  });
}

// Toggle floating contact buttons
function toggleContactButtons() {
  const floatingContact = document.querySelector(".floating-contact");
  if (floatingContact) {
    floatingContact.classList.toggle("active");
  }
}

// Auto-close floating buttons when clicking outside
document.addEventListener("click", function (e) {
  const floatingContact = document.querySelector(".floating-contact");
  if (floatingContact && !floatingContact.contains(e.target)) {
    floatingContact.classList.remove("active");
  }
});

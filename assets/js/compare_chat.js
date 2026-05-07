// ============================================
// PRODUCT COMPARE & CHAT SUPPORT
// Xử lý so sánh sản phẩm và chat widget
// ============================================

// ========== SO SÁNH SẢN PHẨM ==========
document.addEventListener("DOMContentLoaded", function () {
  // Cập nhật số lượng sản phẩm đang so sánh
  updateCompareCount();

  // Xử lý nút thêm vào so sánh
  document.addEventListener("click", function (e) {
    if (e.target.closest(".btn-compare")) {
      e.preventDefault();
      e.stopPropagation();
      const btn = e.target.closest(".btn-compare");
      const productId = btn.dataset.productId;

      console.log("Button clicked, productId:", productId);

      if (!productId) {
        console.error("No product ID found!");
        return;
      }

      // Gửi AJAX request
      fetch("/frontend/compare.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `action=add&product_id=${productId}`,
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            showNotification(data.message, "success");
            updateCompareCount();
            btn.classList.add("added");
            btn.innerHTML = '<i class="bi bi-check-circle-fill"></i>';
            btn.disabled = true;
          } else {
            showNotification(data.message, "error");
          }
        })
        .catch((error) => {
          console.error("Error:", error);
          showNotification("Không thể kết nối", "error");
        });
    }
  });

  function updateCompareCount() {
    fetch("/frontend/compare_api.php?action=count")
      .then((response) => response.json())
      .then((data) => {
        const badge = document.querySelector(".compare-count-badge");
        if (badge) {
          badge.textContent = data.count || 0;
          badge.style.display = data.count > 0 ? "inline-block" : "none";
        }
      })
      .catch((error) => console.error("Error:", error));
  }
});

// ========== CHAT SUPPORT WIDGET ==========
(function () {
  let chatWidget = null;
  let chatMessages = [];
  let conversationId = null;
  let isOpen = false;

  // Tạo HTML cho chat widget
  function createChatWidget() {
    const widget = document.createElement("div");
    widget.id = "chat-support-widget";
    widget.innerHTML = `
      <div class="chat-widget-button" id="chatWidgetBtn">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
        </svg>
        <span class="chat-unread-badge" style="display: none;">0</span>
      </div>
      
      <div class="chat-widget-panel" id="chatWidgetPanel" style="display: none;">
        <div class="chat-widget-header">
          <div>
            <h5>Hỗ trợ khách hàng</h5>
            <small>Chúng tôi luôn sẵn sàng hỗ trợ bạn</small>
          </div>
          <button class="chat-close-btn" id="chatCloseBtn">×</button>
        </div>
        
        <div class="chat-widget-messages" id="chatWidgetMessages">
          <div class="chat-welcome">
            <p>👋 Xin chào! Bạn cần hỗ trợ gì?</p>
          </div>
        </div>
        
        <form class="chat-widget-input" id="chatWidgetForm">
          <input type="text" id="chatMessageInput" placeholder="Nhập tin nhắn..." required>
          <button type="submit">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="22" y1="2" x2="11" y2="13"></line>
              <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
            </svg>
          </button>
        </form>
      </div>
    `;

    document.body.appendChild(widget);
    chatWidget = widget;

    // Event listeners
    document
      .getElementById("chatWidgetBtn")
      .addEventListener("click", toggleChat);
    document
      .getElementById("chatCloseBtn")
      .addEventListener("click", toggleChat);
    document
      .getElementById("chatWidgetForm")
      .addEventListener("submit", sendMessage);

    // Load messages
    loadMessages();

    // Auto refresh messages mỗi 2 giây (nhanh hơn để real-time)
    setInterval(() => {
      loadMessages();
    }, 2000);
  }

  function toggleChat() {
    isOpen = !isOpen;
    const panel = document.getElementById("chatWidgetPanel");
    panel.style.display = isOpen ? "flex" : "none";

    if (isOpen) {
      loadMessages();
      document.getElementById("chatMessageInput").focus();
    }
  }

  // Export toggleChat để có thể gọi từ bên ngoài
  window.toggleChat = toggleChat;

  // Lắng nghe event từ floating contact menu
  document.addEventListener("openChatWidget", function () {
    if (!isOpen) {
      toggleChat();
    }
  });

  function loadMessages() {
    fetch("/frontend/chat_api.php?action=get_messages")
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          conversationId = data.conversation_id;
          renderMessages(data.messages);

          // Đánh dấu đã đọc
          if (isOpen && data.messages.length > 0) {
            fetch("/frontend/chat_api.php", {
              method: "POST",
              headers: {
                "Content-Type": "application/x-www-form-urlencoded",
              },
              body: `action=mark_read&conversation_id=${conversationId}`,
            });
          }
        }
      })
      .catch((error) => console.error("Error loading messages:", error));
  }

  function renderMessages(messages) {
    const container = document.getElementById("chatWidgetMessages");
    const welcomeMsg = container.querySelector(".chat-welcome");

    if (messages.length === 0) {
      if (!welcomeMsg) {
        container.innerHTML =
          '<div class="chat-welcome"><p>👋 Xin chào! Bạn cần hỗ trợ gì?</p></div>';
      }
      return;
    }

    let html = "";
    messages.forEach((msg) => {
      const time = new Date(msg.created_at).toLocaleTimeString("vi-VN", {
        hour: "2-digit",
        minute: "2-digit",
      });
      html += `
        <div class="chat-message chat-message-${msg.sender_type}">
          <div class="message-bubble">
            <div>${escapeHtml(msg.message)}</div>
            <div class="message-time">${time}</div>
          </div>
        </div>
      `;
    });

    container.innerHTML = html;
    container.scrollTop = container.scrollHeight;
  }

  function sendMessage(e) {
    e.preventDefault();
    const input = document.getElementById("chatMessageInput");
    const message = input.value.trim();

    if (!message) return;

    fetch("/frontend/chat_api.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: `action=send&message=${encodeURIComponent(message)}`,
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          input.value = "";
          loadMessages();
        } else {
          showNotification(data.error || "Có lỗi xảy ra", "error");
        }
      })
      .catch((error) => {
        console.error("Error:", error);
        showNotification("Không thể gửi tin nhắn", "error");
      });
  }

  function escapeHtml(text) {
    const div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
  }

  // Khởi tạo widget khi trang load xong
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", createChatWidget);
  } else {
    createChatWidget();
  }
})();

// ========== API HELPER ==========
function createCompareAPI() {
  fetch("/frontend/compare_api.php?action=count")
    .then((response) => response.json())
    .then((data) => {
      const badge = document.querySelector(".compare-count-badge");
      if (badge) {
        badge.textContent = data.count || 0;
        badge.style.display = data.count > 0 ? "inline-block" : "none";
      }
    });
}

// ========== NOTIFICATION HELPER ==========
function showNotification(message, type = "info") {
  const notification = document.createElement("div");
  notification.className = `toast-notification toast-${type}`;
  notification.innerHTML = `
    <div class="toast-content">
      <i class="bi bi-${
        type === "success"
          ? "check-circle"
          : type === "error"
          ? "x-circle"
          : "info-circle"
      }"></i>
      <span>${message}</span>
    </div>
  `;

  document.body.appendChild(notification);
  setTimeout(() => notification.classList.add("show"), 10);
  setTimeout(() => {
    notification.classList.remove("show");
    setTimeout(() => notification.remove(), 300);
  }, 3000);
}

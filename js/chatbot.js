/**
 * chatbot.js — Chatbot Hỗ Trợ Khách Hàng Luôn Vui Tươi
 * Nhúng vào bất kỳ trang nào bằng: <script src="js/chatbot.js"></script>
 */
(function () {
  'use strict';

  /* ============================================================
     1. KNOWLEDGE BASE — Câu trả lời tự động
     ============================================================ */
  const KB = [
    {
      patterns: ['xin chào', 'hello', 'hi', 'chào', 'hey', 'alo'],
      answer: 'Xin chào! 👋 Tôi là trợ lý ảo của <strong>Luôn Vui Tươi</strong>. Tôi có thể giúp bạn về sản phẩm, vận chuyển, đổi trả và nhiều hơn nữa. Bạn cần hỗ trợ gì?',
      quickReplies: ['Xem sản phẩm', 'Vận chuyển', 'Đổi trả', 'Giờ làm việc']
    },
    {
      patterns: ['sản phẩm', 'mua', 'xem hàng', 'bộ sưu tập', 'có gì', 'shop'],
      answer: 'Chúng tôi có 3 danh mục chính:<br>👔 <strong>Đồ Nam</strong> — Áo, quần phong cách<br>👗 <strong>Đồ Nữ</strong> — Thời trang thanh lịch<br>👜 <strong>Phụ Kiện</strong> — Túi, ví, trang sức<br><br>Và đặc biệt có <strong>Bộ Sưu Tập Mùa Đông Cổ Điển</strong> với 5 sản phẩm mới nhất!',
      quickReplies: ['Đồ nữ', 'Đồ nam', 'Bộ sưu tập đông', 'Giá cả']
    },
    {
      patterns: ['mùa đông', 'winter', 'bộ sưu tập đông', 'đồ đông'],
      answer: '❄️ <strong>Bộ Sưu Tập Cổ Điển Mùa Đông</strong> gồm 5 sản phẩm cao cấp:<br>• Áo Lông Cừu Oversized — $135<br>• Quần Len Ống Suông — $89<br>• Áo Khoác Dạ Dáng Dài — $165<br>• Khăn Len Quàng Cổ — $42<br>• Găng Tay Da Lót Lông — $58<br><br>Bạn muốn xem thêm không?',
      quickReplies: ['Xem bộ sưu tập', 'Giá tốt nhất', 'Liên hệ tư vấn']
    },
    {
      patterns: ['đồ nữ', 'nữ', 'phụ nữ', 'women'],
      answer: '👗 Danh mục <strong>Đồ Nữ</strong> gồm các sản phẩm:\n• Áo Khoác Coach Denim — $95\n• Áo Cổ Tròn Tay Dài In Gradient — $65\n• Quần Jean Đường Chỉ Nổi Bật — $85\n• Và nhiều hơn nữa...\n\nWarning: Đây là hàng mới về, số lượng có hạn!',
      quickReplies: ['Xem tất cả đồ nữ', 'Giá sale', 'Đặt hàng']
    },
    {
      patterns: ['đồ nam', 'nam', 'men'],
      answer: '👔 Danh mục <strong>Đồ Nam</strong> nổi bật:\n• Quần Skate Denim Cổ Điển — $55\n• Áo Track Nylon 2 Mặt — $70\n• Áo Sơ Mi Denim — $68\n• Áo Khoác Đường Chỉ Nổi Bật — $72',
      quickReplies: ['Xem đồ nam', 'Size guide', 'Liên hệ']
    },
    {
      patterns: ['phụ kiện', 'túi', 'ví', 'accessories'],
      answer: '👜 <strong>Phụ Kiện</strong> cao cấp:\n• Túi Speedy 18 Bandoulière — $185\n• Túi Christopher Messenger — $78\n• Ví Pocket Organizer — $95\n• Găng Tay Da Lót Lông — $58\n• Khăn Len Quàng Cổ — $42',
      quickReplies: ['Xem phụ kiện', 'Quà tặng', 'Sale']
    },
    {
      patterns: ['giá', 'bao nhiêu', 'price', 'cost', 'tiền', 'rẻ', 'đắt'],
      answer: '💰 Giá sản phẩm của chúng tôi từ <strong>$35 đến $185</strong>.<br><br>🏷️ Hiện có nhiều ưu đãi:<br>• <strong>Giảm 20%</strong> một số sản phẩm (xem nhãn "Sale")<br>• <strong>Miễn phí vận chuyển</strong> đơn hàng trên $80<br>• <strong>Quà tặng</strong> cho đơn hàng đầu tiên',
      quickReplies: ['Xem sale', 'Miễn phí ship', 'Đặt hàng ngay']
    },
    {
      patterns: ['vận chuyển', 'giao hàng', 'ship', 'delivery', 'phí ship', 'bao lâu'],
      answer: '🚚 <strong>Chính sách vận chuyển:</strong><br><br>• Nội thành Hà Nội: <strong>1-2 ngày</strong><br>• Các tỉnh khác: <strong>3-5 ngày</strong> làm việc<br>• <strong>Miễn phí ship</strong> đơn hàng trên $80<br>• Phí ship thông thường: 25.000đ - 45.000đ<br><br>Đơn hàng được đóng gói cẩn thận và có mã tracking.',
      quickReplies: ['Theo dõi đơn hàng', 'Đổi trả', 'Liên hệ']
    },
    {
      patterns: ['đổi trả', 'trả hàng', 'hoàn tiền', 'return', 'refund', 'đổi hàng'],
      answer: '🔄 <strong>Chính sách đổi trả:</strong><br><br>✅ Đổi trả <strong>miễn phí trong 30 ngày</strong><br>✅ Sản phẩm còn nguyên tag, chưa qua sử dụng<br>✅ Hoàn tiền trong 5-7 ngày làm việc<br>✅ Hỗ trợ đổi size miễn phí<br><br>Liên hệ: <strong>0818016489</strong> để được hỗ trợ.',
      quickReplies: ['Liên hệ hỗ trợ', 'Email', 'Vận chuyển']
    },
    {
      patterns: ['giờ làm việc', 'mở cửa', 'đóng cửa', 'giờ mở', 'working hours', 'thời gian'],
      answer: '🕐 <strong>Giờ làm việc:</strong><br><br>📅 Thứ 2 - Thứ 6: <strong>8:00 - 18:00</strong><br>📅 Thứ 7 - Chủ Nhật: <strong>9:00 - 17:00</strong><br><br>Hỗ trợ online 24/7 qua chatbot này! 😊',
      quickReplies: ['Địa chỉ', 'Số điện thoại', 'Email']
    },
    {
      patterns: ['địa chỉ', 'ở đâu', 'cửa hàng', 'location', 'tìm', 'đến'],
      answer: '📍 <strong>Địa chỉ cửa hàng:</strong><br><br>Trung tâm Quốc tế Louis Vuitton Hà Nội<br>Hà Nội, Việt Nam<br><br>🗺️ Xem bản đồ trên trang <a href="contact.html" style="color:#d4a5a5;">Liên Hệ</a>',
      quickReplies: ['Xem bản đồ', 'Số điện thoại', 'Giờ làm việc']
    },
    {
      patterns: ['điện thoại', 'số điện thoại', 'phone', 'gọi', 'hotline', 'liên hệ'],
      answer: '📞 <strong>Liên hệ với chúng tôi:</strong><br><br>📱 Hotline: <strong>0818 016 489</strong><br>📧 Email: <strong>luongducthai2005@gmail.com</strong><br>🌐 Liên Hệ Online: <a href="contact.html" style="color:#d4a5a5;">contact.html</a><br><br>Chúng tôi phản hồi trong <strong>vòng 24 giờ</strong>!',
      quickReplies: ['Gửi email', 'Giờ làm việc', 'Địa chỉ']
    },
    {
      patterns: ['email', 'gmail', 'mail', 'gửi email'],
      answer: '📧 Email của chúng tôi: <strong>luongducthai2005@gmail.com</strong><br><br>Hoặc bạn có thể điền form trực tiếp trên trang <a href="contact.html" style="color:#d4a5a5;">Liên Hệ</a>. Chúng tôi sẽ phản hồi trong 24 giờ!',
      quickReplies: ['Liên hệ', 'Số điện thoại', 'Giờ làm việc']
    },
    {
      patterns: ['sale', 'khuyến mãi', 'giảm giá', 'ưu đãi', 'discount', 'promo'],
      answer: '🏷️ <strong>Ưu đãi hiện tại:</strong><br><br>• <strong>-20%</strong> Áo Khoác Coach Denim ($95 → $75)<br>• <strong>-33%</strong> Áo Thun Monogram ($75 → $50)<br>• <strong>-19%</strong> Quần Jean Monogram ($115 → $92)<br>• <strong>-19%</strong> Găng Tay Da ($72 → $58)<br>• <strong>-19%</strong> Quần Len Ống Suông ($110 → $89)',
      quickReplies: ['Xem tất cả sale', 'Đặt hàng', 'Vận chuyển']
    },
    {
      patterns: ['cảm ơn', 'thank', 'thanks', 'ok', 'được rồi', 'tốt rồi', 'ổn'],
      answer: 'Rất vui được hỗ trợ bạn! 😊 Nếu cần thêm thông tin, đừng ngại hỏi nhé. Chúc bạn mua sắm vui vẻ tại <strong>Luôn Vui Tươi</strong>! ❤️',
      quickReplies: ['Xem sản phẩm', 'Liên hệ']
    },
    {
      patterns: ['tạm biệt', 'bye', 'goodbye', 'chào nhé'],
      answer: 'Tạm biệt và hẹn gặp lại! 👋 Đừng quên ghé thăm cửa hàng nhé! 🛍️',
      quickReplies: []
    },
    {
      patterns: ['size', 'cỡ', 'kích thước', 'vừa', 'rộng', 'chật'],
      answer: '📏 <strong>Hướng dẫn chọn size:</strong><br><br>• <strong>XS</strong>: Dưới 50kg, cao dưới 155cm<br>• <strong>S</strong>: 50-55kg, 155-160cm<br>• <strong>M</strong>: 55-62kg, 160-165cm<br>• <strong>L</strong>: 62-70kg, 165-170cm<br>• <strong>XL</strong>: 70-80kg, 170-175cm<br><br>💡 Nếu không chắc, hãy chọn size lớn hơn để dễ đổi!',
      quickReplies: ['Đổi size miễn phí', 'Liên hệ tư vấn']
    },
    {
      patterns: ['thanh toán', 'payment', 'trả tiền', 'chuyển khoản', 'cod', 'visa'],
      answer: '💳 <strong>Phương thức thanh toán:</strong><br><br>✅ <strong>Visa / Mastercard</strong><br>✅ <strong>PayPal</strong><br>✅ <strong>Chuyển khoản ngân hàng</strong><br>✅ <strong>COD</strong> (thanh toán khi nhận hàng)<br><br>Tất cả giao dịch đều được mã hóa bảo mật SSL.',
      quickReplies: ['Đặt hàng', 'Vận chuyển', 'Đổi trả']
    },
    {
      patterns: ['yêu thích', 'wishlist', 'danh sách yêu thích', 'lưu'],
      answer: '❤️ Bạn có thể lưu sản phẩm vào <strong>Danh Sách Yêu Thích</strong> bằng cách nhấn biểu tượng ❤ trên mỗi sản phẩm.<br><br>Xem tất cả sản phẩm yêu thích tại <a href="wishlist.html" style="color:#d4a5a5;">trang Yêu Thích</a>!',
      quickReplies: ['Xem yêu thích', 'Xem sản phẩm']
    }
  ];

  const DEFAULT_RESPONSE = {
    answer: 'Xin lỗi, tôi chưa hiểu câu hỏi của bạn. 😅 Bạn có thể hỏi về <strong>sản phẩm</strong>, <strong>vận chuyển</strong>, <strong>đổi trả</strong> hoặc <strong>liên hệ</strong> với chúng tôi nhé!',
    quickReplies: ['Xem sản phẩm', 'Vận chuyển', 'Đổi trả', 'Liên hệ']
  };

  /* ============================================================
     2. CHATBOT LOGIC
     ============================================================ */
  function findAnswer(text) {
    const lower = text.toLowerCase().trim();
    for (const item of KB) {
      if (item.patterns.some(p => lower.includes(p))) {
        return item;
      }
    }
    return DEFAULT_RESPONSE;
  }

  /* ============================================================
     3. INJECT CSS
     ============================================================ */
  const style = document.createElement('style');
  style.textContent = `
    /* ===== CHATBOT WIDGET ===== */
    #lvt-chatbot-toggle {
      position: fixed;
      bottom: 28px;
      right: 28px;
      width: 58px;
      height: 58px;
      border-radius: 50%;
      background: #111;
      color: #fff;
      border: none;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 6px 28px rgba(0,0,0,0.28);
      z-index: 9998;
      transition: transform 0.25s cubic-bezier(.34,1.56,.64,1), background 0.2s;
    }
    #lvt-chatbot-toggle:hover {
      background: #333;
      transform: scale(1.1);
    }
    #lvt-chatbot-toggle svg { transition: transform 0.25s; }
    #lvt-chatbot-toggle.open svg { transform: rotate(180deg); }

    /* Unread badge */
    #lvt-chat-badge {
      position: absolute;
      top: -4px;
      right: -4px;
      width: 20px;
      height: 20px;
      border-radius: 50%;
      background: #e74c3c;
      color: #fff;
      font-size: 11px;
      font-weight: 700;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 2px solid #fff;
      animation: lvtBadgePop 0.4s cubic-bezier(.34,1.56,.64,1);
    }
    @keyframes lvtBadgePop {
      from { transform: scale(0); }
      to   { transform: scale(1); }
    }

    /* Chat window */
    #lvt-chatbot-window {
      position: fixed;
      bottom: 100px;
      right: 28px;
      width: 360px;
      max-height: 530px;
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 12px 48px rgba(0,0,0,0.18);
      display: flex;
      flex-direction: column;
      overflow: hidden;
      z-index: 9997;
      transition: opacity 0.25s, transform 0.25s cubic-bezier(.34,1.56,.64,1);
      font-family: 'Jost', 'Segoe UI', sans-serif;
    }
    #lvt-chatbot-window.hidden {
      opacity: 0;
      transform: translateY(16px) scale(0.96);
      pointer-events: none;
    }

    /* Header */
    .lvt-chat-header {
      background: #111;
      color: #fff;
      padding: 16px 20px;
      display: flex;
      align-items: center;
      gap: 12px;
      flex-shrink: 0;
    }
    .lvt-chat-avatar {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      background: #333;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      flex-shrink: 0;
    }
    .lvt-chat-agent-name { font-weight: 600; font-size: 0.95rem; }
    .lvt-chat-status {
      font-size: 0.72rem;
      color: #aaa;
      display: flex;
      align-items: center;
      gap: 5px;
      margin-top: 2px;
    }
    .lvt-status-dot {
      width: 7px; height: 7px;
      border-radius: 50%;
      background: #2ecc71;
      animation: lvtPulse 1.8s infinite;
    }
    @keyframes lvtPulse {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.4; }
    }
    .lvt-chat-close {
      margin-left: auto;
      background: none;
      border: none;
      color: #aaa;
      cursor: pointer;
      padding: 4px;
      line-height: 1;
      border-radius: 50%;
      transition: color 0.2s, background 0.2s;
    }
    .lvt-chat-close:hover { color: #fff; background: #333; }

    /* Messages area */
    .lvt-chat-messages {
      flex: 1;
      overflow-y: auto;
      padding: 16px 16px 8px;
      display: flex;
      flex-direction: column;
      gap: 10px;
      scroll-behavior: smooth;
    }
    .lvt-chat-messages::-webkit-scrollbar { width: 4px; }
    .lvt-chat-messages::-webkit-scrollbar-thumb { background: #ddd; border-radius: 4px; }

    /* Message bubbles */
    .lvt-msg {
      display: flex;
      align-items: flex-end;
      gap: 8px;
      animation: lvtMsgIn 0.3s ease;
    }
    @keyframes lvtMsgIn {
      from { opacity: 0; transform: translateY(8px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    .lvt-msg.bot { align-self: flex-start; }
    .lvt-msg.user { align-self: flex-end; flex-direction: row-reverse; }

    .lvt-msg-avatar {
      width: 28px; height: 28px;
      border-radius: 50%;
      background: #111;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 13px;
      flex-shrink: 0;
      margin-bottom: 2px;
    }

    .lvt-msg-bubble {
      max-width: 75%;
      padding: 10px 14px;
      border-radius: 18px;
      font-size: 0.86rem;
      line-height: 1.55;
    }
    .lvt-msg.bot .lvt-msg-bubble {
      background: #f4f4f4;
      color: #222;
      border-bottom-left-radius: 4px;
    }
    .lvt-msg.user .lvt-msg-bubble {
      background: #111;
      color: #fff;
      border-bottom-right-radius: 4px;
    }

    /* Typing indicator */
    .lvt-typing {
      display: flex;
      align-items: center;
      gap: 8px;
      align-self: flex-start;
      animation: lvtMsgIn 0.3s ease;
    }
    .lvt-typing-dots {
      background: #f4f4f4;
      border-radius: 18px;
      border-bottom-left-radius: 4px;
      padding: 12px 16px;
      display: flex;
      gap: 5px;
      align-items: center;
    }
    .lvt-typing-dots span {
      width: 7px; height: 7px;
      border-radius: 50%;
      background: #bbb;
      animation: lvtDot 1.2s infinite;
    }
    .lvt-typing-dots span:nth-child(2) { animation-delay: 0.2s; }
    .lvt-typing-dots span:nth-child(3) { animation-delay: 0.4s; }
    @keyframes lvtDot {
      0%, 80%, 100% { transform: scale(0.8); opacity: 0.5; }
      40% { transform: scale(1.2); opacity: 1; }
    }

    /* Quick replies */
    .lvt-quick-replies {
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
      padding: 4px 16px 8px;
      align-self: flex-start;
      animation: lvtMsgIn 0.35s ease;
    }
    .lvt-qr-btn {
      background: #fff;
      border: 1.5px solid #ddd;
      border-radius: 20px;
      padding: 5px 12px;
      font-size: 0.78rem;
      cursor: pointer;
      color: #333;
      transition: background 0.18s, border-color 0.18s, color 0.18s;
      font-family: inherit;
      white-space: nowrap;
    }
    .lvt-qr-btn:hover {
      background: #111;
      border-color: #111;
      color: #fff;
    }

    /* Input area */
    .lvt-chat-input-area {
      border-top: 1px solid #f0f0f0;
      padding: 12px 14px;
      display: flex;
      gap: 8px;
      align-items: center;
      flex-shrink: 0;
    }
    .lvt-chat-input {
      flex: 1;
      border: 1.5px solid #eee;
      border-radius: 24px;
      padding: 9px 16px;
      font-size: 0.87rem;
      font-family: inherit;
      outline: none;
      transition: border-color 0.2s;
      resize: none;
      background: #fafafa;
      color: #222;
    }
    .lvt-chat-input:focus { border-color: #bbb; background: #fff; }
    .lvt-chat-send {
      width: 38px; height: 38px;
      border-radius: 50%;
      background: #111;
      border: none;
      color: #fff;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      transition: background 0.2s, transform 0.2s;
    }
    .lvt-chat-send:hover { background: #333; transform: scale(1.05); }
    .lvt-chat-send:active { transform: scale(0.95); }

    /* Footer note */
    .lvt-chat-footer {
      text-align: center;
      font-size: 0.68rem;
      color: #bbb;
      padding: 6px;
      border-top: 1px solid #f5f5f5;
      flex-shrink: 0;
    }

    /* Responsive */
    @media (max-width: 480px) {
      #lvt-chatbot-window {
        right: 12px;
        left: 12px;
        width: auto;
        bottom: 90px;
      }
      #lvt-chatbot-toggle { right: 16px; bottom: 20px; }
    }
  `;
  document.head.appendChild(style);

  /* ============================================================
     4. INJECT HTML
     ============================================================ */
  const wrapper = document.createElement('div');
  wrapper.innerHTML = `
    <!-- Toggle Button -->
    <button id="lvt-chatbot-toggle" aria-label="Mở chat hỗ trợ">
      <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor">
        <path d="M20 2H4a2 2 0 0 0-2 2v18l4-4h14a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2Zm0 14H5.17L4 17.17V4h16v12Z"/>
      </svg>
    </button>

    <!-- Chat Window -->
    <div id="lvt-chatbot-window" class="hidden" role="dialog" aria-label="Chat hỗ trợ khách hàng">
      <!-- Header -->
      <div class="lvt-chat-header">
        <div class="lvt-chat-avatar">🤖</div>
        <div>
          <div class="lvt-chat-agent-name">Trợ Lý Luôn Vui Tươi</div>
          <div class="lvt-chat-status">
            <div class="lvt-status-dot"></div>
            Trực tuyến · Phản hồi ngay
          </div>
        </div>
        <button class="lvt-chat-close" id="lvt-chat-close-btn" aria-label="Đóng chat">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
            <path d="M13.41 12l4.3-4.29a1 1 0 0 0-1.42-1.42L12 10.59l-4.29-4.3a1 1 0 0 0-1.42 1.42l4.3 4.29l-4.3 4.29a1 1 0 0 0 1.42 1.42l4.29-4.3l4.29 4.3a1 1 0 0 0 1.42-1.42Z"/>
          </svg>
        </button>
      </div>

      <!-- Messages -->
      <div class="lvt-chat-messages" id="lvt-messages"></div>

      <!-- Input -->
      <div class="lvt-chat-input-area">
        <input
          type="text"
          class="lvt-chat-input"
          id="lvt-chat-input"
          placeholder="Nhập tin nhắn..."
          maxlength="300"
          autocomplete="off"
        />
        <button class="lvt-chat-send" id="lvt-chat-send" aria-label="Gửi">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
            <path d="M21.66 12a2 2 0 0 1-1.14 1.81L5.87 20.75A2.08 2.08 0 0 1 5 21a2 2 0 0 1-1.82-2.82L5.46 13H11a1 1 0 0 0 0-2H5.46L3.18 5.87a2 2 0 0 1 2.68-2.49l14.65 6.94A2 2 0 0 1 21.66 12Z"/>
          </svg>
        </button>
      </div>

      <div class="lvt-chat-footer">Powered by Luôn Vui Tươi © 2025</div>
    </div>
  `;
  document.body.appendChild(wrapper);

  /* ============================================================
     5. LOGIC — Toggle, Messages, Input
     ============================================================ */
  const toggleBtn = document.getElementById('lvt-chatbot-toggle');
  const chatWindow = document.getElementById('lvt-chatbot-window');
  const messagesEl = document.getElementById('lvt-messages');
  const inputEl    = document.getElementById('lvt-chat-input');
  const sendBtn    = document.getElementById('lvt-chat-send');
  const closeBtn   = document.getElementById('lvt-chat-close-btn');

  let isOpen = false;
  let hasGreeted = false;
  let badgeEl = null;

  // Hiện badge sau 3 giây
  setTimeout(() => {
    if (!isOpen && !hasGreeted) {
      showBadge();
    }
  }, 3000);

  function showBadge() {
    if (badgeEl) return;
    badgeEl = document.createElement('div');
    badgeEl.id = 'lvt-chat-badge';
    badgeEl.textContent = '1';
    toggleBtn.style.position = 'fixed';
    toggleBtn.appendChild(badgeEl);
  }

  function removeBadge() {
    if (badgeEl) { badgeEl.remove(); badgeEl = null; }
  }

  function toggle() {
    isOpen = !isOpen;
    chatWindow.classList.toggle('hidden', !isOpen);
    toggleBtn.classList.toggle('open', isOpen);
    if (isOpen) {
      removeBadge();
      inputEl.focus();
      if (!hasGreeted) {
        hasGreeted = true;
        setTimeout(() => greet(), 400);
      }
    }
  }

  toggleBtn.addEventListener('click', toggle);
  closeBtn.addEventListener('click', () => { isOpen = true; toggle(); });

  // Close on Escape
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && isOpen) toggle();
  });

  /* ---- Message Helpers ---- */
  function scrollBottom() {
    messagesEl.scrollTop = messagesEl.scrollHeight;
  }

  function addUserMessage(text) {
    const div = document.createElement('div');
    div.className = 'lvt-msg user';
    div.innerHTML = `<div class="lvt-msg-bubble">${escapeHtml(text)}</div>`;
    messagesEl.appendChild(div);
    scrollBottom();
  }

  function addBotMessage(html, quickReplies = []) {
    // Remove any existing quick replies first
    const oldQR = messagesEl.querySelector('.lvt-quick-replies');
    if (oldQR) oldQR.remove();

    const div = document.createElement('div');
    div.className = 'lvt-msg bot';
    div.innerHTML = `
      <div class="lvt-msg-avatar">🤖</div>
      <div class="lvt-msg-bubble">${html}</div>
    `;
    messagesEl.appendChild(div);

    // Quick replies
    if (quickReplies && quickReplies.length > 0) {
      const qrDiv = document.createElement('div');
      qrDiv.className = 'lvt-quick-replies';
      quickReplies.forEach(qr => {
        const btn = document.createElement('button');
        btn.className = 'lvt-qr-btn';
        btn.textContent = qr;
        btn.addEventListener('click', () => {
          qrDiv.remove();
          sendMessage(qr);
        });
        qrDiv.appendChild(btn);
      });
      messagesEl.appendChild(qrDiv);
    }

    scrollBottom();
  }

  function showTyping() {
    const div = document.createElement('div');
    div.className = 'lvt-typing';
    div.id = 'lvt-typing';
    div.innerHTML = `
      <div class="lvt-msg-avatar">🤖</div>
      <div class="lvt-typing-dots">
        <span></span><span></span><span></span>
      </div>
    `;
    messagesEl.appendChild(div);
    scrollBottom();
    return div;
  }

  function removeTyping() {
    const t = document.getElementById('lvt-typing');
    if (t) t.remove();
  }

  function escapeHtml(str) {
    return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
  }

  /* ---- Greet ---- */
  function greet() {
    const typingEl = showTyping();
    setTimeout(() => {
      removeTyping();
      addBotMessage(
        'Xin chào! 👋 Tôi là trợ lý ảo của <strong>Luôn Vui Tươi</strong>.<br>Tôi có thể giúp bạn về sản phẩm, vận chuyển, đổi trả và nhiều hơn nữa!',
        ['Xem sản phẩm', 'Vận chuyển', 'Đổi trả', 'Liên hệ']
      );
    }, 900);
  }

  /* ---- Send Message ---- */
  function sendMessage(text) {
    text = text.trim();
    if (!text) return;

    addUserMessage(text);
    inputEl.value = '';

    const typingEl = showTyping();
    const delay = 600 + Math.random() * 500;

    setTimeout(() => {
      removeTyping();
      const result = findAnswer(text);
      addBotMessage(result.answer, result.quickReplies);
    }, delay);
  }

  sendBtn.addEventListener('click', () => sendMessage(inputEl.value));
  inputEl.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && !e.shiftKey) {
      e.preventDefault();
      sendMessage(inputEl.value);
    }
  });

})();

/**
 * store.js — Quản lý giỏ hàng, yêu thích, và cập nhật UI
 */

/* ============================================================
   CART MANAGER
   ============================================================ */
const CartManager = {
  storageKey: 'lvt_cart',

  getAll() {
    try {
      return JSON.parse(localStorage.getItem(this.storageKey)) || [];
    } catch {
      return [];
    }
  },

  save(items) {
    localStorage.setItem(this.storageKey, JSON.stringify(items));
    UIManager.updateCounts();
    UIManager.renderCartOffcanvas();
  },

  add(productId, qty = 1, size = null, color = null) {
    const items = this.getAll();
    const product = getProductById(productId);
    if (!product) return;

    const existingIdx = items.findIndex(i => i.id === productId && i.size === size);
    if (existingIdx >= 0) {
      items[existingIdx].qty += qty;
    } else {
      items.push({
        id: productId,
        name: product.name,
        price: product.price,
        image: product.images[0],
        size: size || product.defaultSize,
        color: color || (product.colors[0] && product.colors[0].name),
        qty
      });
    }
    this.save(items);
    UIManager.showToast(`✓ Đã thêm "${product.name}" vào giỏ hàng!`, 'success');

    // Mở offcanvas giỏ hàng
    const cartEl = document.getElementById('offcanvasCart');
    if (cartEl) {
      const bsOffcanvas = bootstrap.Offcanvas.getOrCreateInstance(cartEl);
      bsOffcanvas.show();
    }
  },

  remove(productId, size) {
    const items = this.getAll().filter(i => !(i.id === productId && i.size === size));
    this.save(items);
  },

  updateQty(productId, size, newQty) {
    const items = this.getAll();
    const idx = items.findIndex(i => i.id === productId && i.size === size);
    if (idx >= 0) {
      if (newQty <= 0) {
        items.splice(idx, 1);
      } else {
        items[idx].qty = newQty;
      }
    }
    this.save(items);
  },

  getTotal() {
    return this.getAll().reduce((sum, i) => sum + i.price * i.qty, 0);
  },

  getCount() {
    return this.getAll().reduce((sum, i) => sum + i.qty, 0);
  },

  clear() {
    localStorage.removeItem(this.storageKey);
    UIManager.updateCounts();
    UIManager.renderCartOffcanvas();
  }
};

/* ============================================================
   WISHLIST MANAGER
   ============================================================ */
const WishlistManager = {
  storageKey: 'lvt_wishlist',

  getAll() {
    try {
      return JSON.parse(localStorage.getItem(this.storageKey)) || [];
    } catch {
      return [];
    }
  },

  has(productId) {
    return this.getAll().includes(productId);
  },

  toggle(productId) {
    const list = this.getAll();
    const product = getProductById(productId);
    if (!product) return;
    const idx = list.indexOf(productId);
    if (idx >= 0) {
      list.splice(idx, 1);
      UIManager.showToast(`Đã xóa "${product.name}" khỏi danh sách yêu thích.`, 'info');
    } else {
      list.push(productId);
      UIManager.showToast(`❤ Đã thêm "${product.name}" vào yêu thích!`, 'success');
    }
    localStorage.setItem(this.storageKey, JSON.stringify(list));
    UIManager.updateCounts();
    return idx < 0; // true = added, false = removed
  },

  getCount() {
    return this.getAll().length;
  }
};

/* ============================================================
   UI MANAGER
   ============================================================ */
const UIManager = {

  updateCounts() {
    const cartCount = CartManager.getCount();
    const wishCount = WishlistManager.getCount();

    // Cập nhật tất cả các phần tử hiển thị số đếm
    document.querySelectorAll('.cart-count').forEach(el => {
      el.textContent = `(${cartCount})`;
    });
    document.querySelectorAll('.wishlist-count').forEach(el => {
      el.textContent = `(${wishCount})`;
    });
  },

  renderCartOffcanvas() {
    const body = document.querySelector('#offcanvasCart .offcanvas-body');
    if (!body) return;

    const items = CartManager.getAll();
    const total = CartManager.getTotal();

    if (items.length === 0) {
      body.innerHTML = `
        <div class="text-center py-5">
          <svg width="64" height="64" viewBox="0 0 24 24" style="color:#ccc;">
            <use xlink:href="#cart"></use>
          </svg>
          <p class="mt-3 text-secondary">Giỏ hàng của bạn đang trống</p>
          <a href="shop.html" class="btn btn-dark btn-sm mt-2 text-uppercase">Khám Phá Sản Phẩm</a>
        </div>
      `;
      return;
    }

    let itemsHTML = items.map(item => `
      <div class="cart-item d-flex gap-3 py-3 border-bottom align-items-start" data-id="${item.id}" data-size="${item.size}">
        <img src="${item.image}" alt="${item.name}" style="width:75px;height:90px;object-fit:cover;flex-shrink:0;">
        <div class="flex-grow-1">
          <h6 class="mb-1 fs-6 text-uppercase" style="font-size:0.8rem!important;">${item.name}</h6>
          <div class="text-secondary" style="font-size:0.78rem;">Size: ${item.size} ${item.color ? '| Màu: ' + item.color : ''}</div>
          <div class="d-flex align-items-center gap-2 mt-2">
            <div class="d-flex align-items-center border" style="border-radius:4px;">
              <button class="btn btn-sm px-2 py-0 cart-qty-btn" data-action="minus" data-id="${item.id}" data-size="${item.size}" style="border:none;background:none;font-size:1rem;line-height:1.6;">−</button>
              <span class="px-2" style="min-width:28px;text-align:center;">${item.qty}</span>
              <button class="btn btn-sm px-2 py-0 cart-qty-btn" data-action="plus" data-id="${item.id}" data-size="${item.size}" style="border:none;background:none;font-size:1rem;line-height:1.6;">+</button>
            </div>
            <span class="fw-bold" style="font-size:0.9rem;">$${(item.price * item.qty).toFixed(2)}</span>
            <button class="btn btn-sm ms-auto p-0 text-secondary cart-remove-btn" data-id="${item.id}" data-size="${item.size}" title="Xóa" style="line-height:1;">
              <svg width="16" height="16" viewBox="0 0 24 24" style="pointer-events:none;"><use xlink:href="#trash"></use></svg>
            </button>
          </div>
        </div>
      </div>
    `).join('');

    body.innerHTML = `
      <div class="cart-header d-flex justify-content-between align-items-center mb-3">
        <span class="text-primary fw-bold fs-6 text-uppercase">Giỏ Hàng Của Bạn</span>
        <span class="badge bg-dark rounded-pill">${CartManager.getCount()}</span>
      </div>
      <div class="cart-items">${itemsHTML}</div>
      <div class="cart-total d-flex justify-content-between align-items-center py-3 border-top mt-3">
        <span class="text-uppercase fw-bold" style="font-size:0.85rem;">Tổng Cộng:</span>
        <span class="fw-bold fs-5">$${total.toFixed(2)}</span>
      </div>
      <div class="d-grid gap-2">
        <a href="shop.html" class="btn btn-outline-dark text-uppercase">Tiếp Tục Mua</a>
        <button class="btn btn-dark text-uppercase" id="checkoutBtn">Thanh Toán</button>
      </div>
      <div class="text-center mt-2">
        <button class="btn btn-link btn-sm text-secondary text-decoration-none" id="clearCartBtn" style="font-size:0.78rem;">Xóa Giỏ Hàng</button>
      </div>
    `;

    // Gắn event cho qty buttons
    body.querySelectorAll('.cart-qty-btn').forEach(btn => {
      btn.addEventListener('click', function () {
        const id = parseInt(this.dataset.id);
        const size = this.dataset.size;
        const item = CartManager.getAll().find(i => i.id === id && i.size === size);
        if (!item) return;
        const newQty = this.dataset.action === 'plus' ? item.qty + 1 : item.qty - 1;
        CartManager.updateQty(id, size, newQty);
      });
    });

    // Gắn event xóa item
    body.querySelectorAll('.cart-remove-btn').forEach(btn => {
      btn.addEventListener('click', function () {
        CartManager.remove(parseInt(this.dataset.id), this.dataset.size);
      });
    });

    // Checkout button
    const checkoutBtn = body.querySelector('#checkoutBtn');
    if (checkoutBtn) {
      checkoutBtn.addEventListener('click', () => {
        UIManager.showToast('🎉 Cảm ơn bạn đã đặt hàng! Chúng tôi sẽ liên hệ xác nhận sớm nhất.', 'success', 4000);
        CartManager.clear();
        // Đóng offcanvas
        const cartEl = document.getElementById('offcanvasCart');
        if (cartEl) bootstrap.Offcanvas.getInstance(cartEl)?.hide();
      });
    }

    // Clear cart
    const clearBtn = body.querySelector('#clearCartBtn');
    if (clearBtn) {
      clearBtn.addEventListener('click', () => {
        if (confirm('Bạn có chắc muốn xóa toàn bộ giỏ hàng không?')) {
          CartManager.clear();
        }
      });
    }
  },

  showToast(message, type = 'info', duration = 3000) {
    // Xóa toast cũ nếu có
    const existingToast = document.getElementById('lvt-toast');
    if (existingToast) existingToast.remove();

    const bgMap = { success: '#111', error: '#c0392b', info: '#555' };
    const bg = bgMap[type] || '#111';

    const toast = document.createElement('div');
    toast.id = 'lvt-toast';
    toast.style.cssText = `
      position:fixed; bottom:28px; right:24px; z-index:9999;
      background:${bg}; color:#fff; padding:14px 22px;
      border-radius:8px; font-size:0.9rem; max-width:340px;
      box-shadow:0 4px 20px rgba(0,0,0,0.25);
      animation: lvtSlideIn 0.3s ease;
      line-height:1.5;
    `;
    toast.innerHTML = message;

    // Thêm keyframe nếu chưa có
    if (!document.getElementById('lvt-toast-style')) {
      const style = document.createElement('style');
      style.id = 'lvt-toast-style';
      style.textContent = `
        @keyframes lvtSlideIn {
          from { opacity:0; transform:translateY(20px); }
          to   { opacity:1; transform:translateY(0); }
        }
        @keyframes lvtSlideOut {
          from { opacity:1; transform:translateY(0); }
          to   { opacity:0; transform:translateY(20px); }
        }
      `;
      document.head.appendChild(style);
    }

    document.body.appendChild(toast);

    setTimeout(() => {
      toast.style.animation = 'lvtSlideOut 0.3s ease forwards';
      setTimeout(() => toast.remove(), 300);
    }, duration);
  },

  /**
   * Cập nhật trạng thái nút yêu thích
   */
  updateWishlistBtn(productId, btn) {
    const isLiked = WishlistManager.has(productId);
    if (btn) {
      btn.style.color = isLiked ? '#e74c3c' : '';
      btn.title = isLiked ? 'Bỏ yêu thích' : 'Thêm vào yêu thích';
    }
  }
};

/* ============================================================
   KHỞI TẠO KHI DOM SẴN SÀNG
   ============================================================ */
document.addEventListener('DOMContentLoaded', function () {
  // Cập nhật số đếm
  UIManager.updateCounts();

  // Render giỏ hàng trong offcanvas
  UIManager.renderCartOffcanvas();

  // Khi offcanvas giỏ hàng được mở lại, re-render
  const cartEl = document.getElementById('offcanvasCart');
  if (cartEl) {
    cartEl.addEventListener('show.bs.offcanvas', () => {
      UIManager.renderCartOffcanvas();
    });
  }
});

document.addEventListener('DOMContentLoaded', () => {
    const addCartButtons = document.querySelectorAll('.btn-add-cart');
    const cartCountEl = document.getElementById('cartCount');
    const toastEl = document.getElementById('toast');

    // Các phần tử Modal giỏ hàng
    const cartModal = document.getElementById('cartModal');
    const openCartBtn = document.getElementById('openCartBtn');
    const closeCartBtn = document.getElementById('closeCartBtn');
    const cartBody = document.getElementById('cartBody');
    const cartTotalEl = document.getElementById('cartTotal');
    const clearCartBtn = document.getElementById('clearCartBtn');
    const checkoutBtn = document.getElementById('checkoutBtn');

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    // Hàm hiển thị thông báo nổi
    function showToast(message) {
        toastEl.textContent = message;
        toastEl.classList.add('show');
        setTimeout(() => {
            toastEl.classList.remove('show');
        }, 2500);
    }

    // Hàm gọi API PHP xử lý giỏ hàng
    async function sendCartRequest(payload) {
        try {
            const response = await fetch('process_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(payload)
            });
            return await response.json();
        } catch (error) {
            console.error('Lỗi kết nối:', error);
            showToast('Có lỗi xảy ra khi kết nối máy chủ!');
            return null;
        }
    }

    // 1. Sự kiện bấm nút thêm vào giỏ hàng trên từng thẻ sản phẩm
    addCartButtons.forEach(button => {
        button.addEventListener('click', async () => {
            const id = button.dataset.id;
            const name = button.dataset.name;
            const price = parseInt(button.dataset.price, 10);

            const result = await sendCartRequest({
                action: 'add',
                id: id,
                name: name,
                price: price
            });

            if (result && result.status === 'success') {
                cartCountEl.textContent = result.total_items;
                showToast(`Đã thêm "${name}" vào giỏ hàng!`);
            } else if (result && result.message) {
                showToast(result.message);
            }
        });
    });

    // 2. Hàm render danh sách giỏ hàng trong Modal
    function renderCart(data) {
        cartCountEl.textContent = data.total_items;
        cartTotalEl.textContent = Number(data.total_price).toLocaleString('vi-VN') + 'đ';

        if (!data.cart || Object.keys(data.cart).length === 0) {
            cartBody.innerHTML = '<p style="text-align:center; color:#777;">Giỏ hàng đang trống.</p>';
            return;
        }

        let html = '';
        for (const id in data.cart) {
            const item = data.cart[id];
            const subtotal = item.price * item.quantity;
            html += `
                <div class="cart-item">
                    <div>
                        <strong>${escapeHtml(item.name)}</strong><br>
                        <small>${Number(item.price).toLocaleString('vi-VN')}đ x ${item.quantity}</small>
                    </div>
                    <div>
                        <span>${Number(subtotal).toLocaleString('vi-VN')}đ</span>
                        <button type="button" class="btn-remove" data-id="${escapeHtml(id)}" title="Xóa">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;
        }
        cartBody.innerHTML = html;

        // Gắn sự kiện xóa từng món
        document.querySelectorAll('.btn-remove').forEach(btn => {
            btn.addEventListener('click', async () => {
                const res = await sendCartRequest({
                    action: 'remove',
                    id: btn.dataset.id
                });
                if (res && res.status === 'success') {
                    renderCart(res);
                }
            });
        });
    }

    // 3. Mở Modal xem giỏ hàng
    openCartBtn.addEventListener('click', async () => {
        const res = await sendCartRequest({ action: 'get' });
        if (res && res.status === 'success') {
            renderCart(res);
            cartModal.classList.add('active');
        }
    });

    // Đóng Modal
    closeCartBtn.addEventListener('click', () => cartModal.classList.remove('active'));
    window.addEventListener('click', (e) => {
        if (e.target === cartModal) cartModal.classList.remove('active');
    });

    // 4. Xóa toàn bộ giỏ hàng
    clearCartBtn.addEventListener('click', async () => {
        const res = await sendCartRequest({ action: 'clear' });
        if (res && res.status === 'success') {
            renderCart(res);
            showToast('Đã làm trống giỏ hàng.');
        }
    });

    // 5. Xử lý đặt hàng
    checkoutBtn.addEventListener('click', async () => {
        const res = await sendCartRequest({ action: 'checkout' });
        if (res && res.status === 'success') {
            renderCart(res);
            cartModal.classList.remove('active');
            showToast(res.message);
        } else if (res) {
            showToast(res.message);
        }
    });
});
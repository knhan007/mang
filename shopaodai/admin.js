document.addEventListener('DOMContentLoaded', () => {
    const productModal = document.getElementById('productModal');
    const closeProductModal = document.getElementById('closeProductModal');
    const btnCancelModal = document.getElementById('btnCancelModal');
    const btnOpenAdd = document.getElementById('btnOpenAdd');
    const productForm = document.getElementById('productForm');
    const modalTitle = document.getElementById('modalTitle');
    const formAction = document.getElementById('formAction');
    const productId = document.getElementById('productId');
    const productName = document.getElementById('productName');
    const productPrice = document.getElementById('productPrice');
    const productImageUrl = document.getElementById('productImageUrl');
    const productImageFile = document.getElementById('productImageFile');
    const adminTableBody = document.getElementById('adminTableBody');
    const toastEl = document.getElementById('toast');

    function showToast(message) {
        toastEl.textContent = message;
        toastEl.classList.add('show');
        setTimeout(() => toastEl.classList.remove('show'), 2500);
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function openModal() {
        productModal.classList.add('active');
    }

    function closeModal() {
        productModal.classList.remove('active');
        productForm.reset();
    }

    // Mở modal Thêm mới
    btnOpenAdd.addEventListener('click', () => {
        modalTitle.textContent = 'Thêm sản phẩm mới';
        formAction.value = 'add';
        productId.value = '';
        productForm.reset();
        openModal();
    });

    closeProductModal.addEventListener('click', closeModal);
    btnCancelModal.addEventListener('click', closeModal);
    window.addEventListener('click', (e) => {
        if (e.target === productModal) closeModal();
    });

    // Vẽ lại bảng khi dữ liệu thay đổi
    function renderTable(products) {
        if (!products || products.length === 0) {
            adminTableBody.innerHTML = '<tr><td colspan="5" style="text-align:center;">Chưa có sản phẩm nào.</td></tr>';
            return;
        }

        adminTableBody.innerHTML = products.map(p => `
            <tr>
                <td>${p.id}</td>
                <td>
                    <img src="${escapeHtml(p.image)}"
                         alt="${escapeHtml(p.name)}"
                         class="admin-thumb"
                         onerror="this.src='https://via.placeholder.com/60x80?text=No+Img'">
                </td>
                <td>${escapeHtml(p.name)}</td>
                <td>${Number(p.price).toLocaleString('vi-VN')}đ</td>
                <td>
                    <button type="button"
                            class="btn-edit"
                            data-id="${p.id}"
                            data-name="${escapeHtml(p.name)}"
                            data-price="${p.price}"
                            data-image="${escapeHtml(p.image)}">
                        <i class="fa-solid fa-pen"></i> Sửa
                    </button>
                    <button type="button" class="btn-delete" data-id="${p.id}">
                        <i class="fa-solid fa-trash"></i> Xóa
                    </button>
                </td>
            </tr>
        `).join('');
    }

    // Gửi form Thêm / Sửa
    productForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(productForm);

        try {
            const response = await fetch('process_admin.php', {
                method: 'POST',
                body: formData
            });
            const res = await response.json();

            if (res.status === 'success') {
                renderTable(res.products);
                closeModal();
                showToast(res.message);
            } else {
                showToast(res.message || 'Có lỗi xảy ra!');
            }
        } catch (err) {
            console.error(err);
            showToast('Lỗi kết nối máy chủ!');
        }
    });

    // Bắt sự kiện nút Sửa và Xóa
    adminTableBody.addEventListener('click', async (e) => {
        const editBtn = e.target.closest('.btn-edit');
        const deleteBtn = e.target.closest('.btn-delete');

        if (editBtn) {
            modalTitle.textContent = 'Chỉnh sửa sản phẩm #' + editBtn.dataset.id;
            formAction.value = 'edit';
            productId.value = editBtn.dataset.id;
            productName.value = editBtn.dataset.name;
            productPrice.value = editBtn.dataset.price;
            productImageUrl.value = editBtn.dataset.image;
            productImageFile.value = '';
            openModal();
            return;
        }

        if (deleteBtn) {
            if (!confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')) return;

            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id', deleteBtn.dataset.id);

            try {
                const response = await fetch('process_admin.php', {
                    method: 'POST',
                    body: formData
                });
                const res = await response.json();

                if (res.status === 'success') {
                    renderTable(res.products);
                    showToast(res.message);
                } else {
                    showToast(res.message || 'Xóa thất bại!');
                }
            } catch (err) {
                console.error(err);
                showToast('Lỗi kết nối máy chủ!');
            }
        }
    });
});
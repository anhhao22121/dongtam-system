<div id="editProductModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" onclick="closeEditModal()"></div>
    
    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl transform transition-all scale-100 animate-in fade-in zoom-in duration-200 flex flex-col max-h-[90vh]">
            
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-white rounded-t-2xl">
                <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                    <i data-lucide="package" class="w-5 h-5 text-blue-600"></i>
                    Sửa sản phẩm <span id="edit-product-sku-display" class="text-gray-500 text-sm font-mono ml-2 bg-gray-100 px-2 py-1 rounded">...</span>
                </h2>
                <button type="button" onclick="closeEditModal()" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-full transition-colors">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>

            <div class="p-6 overflow-y-auto">
                <form id="edit-product-form" class="space-y-5">
                    <input type="hidden" id="edit-product-id">

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tên sản phẩm</label>
                        <input type="text" name="name" id="edit-name" class="w-full p-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 font-medium text-gray-800">
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Size</label>
                            <select name="size" id="edit-size" class="w-full p-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                <option value="S">S</option>
                                <option value="M">M</option>
                                <option value="L">L</option>
                                <option value="XL">XL</option>
                                <option value="XXL">XXL</option>
                                <option value="FREE">Free Size</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Màu sắc</label>
                            <input type="text" name="color" id="edit-color" placeholder="VD: Đen, Trắng..." class="w-full p-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Chất liệu</label>
                            <input type="text" name="material" id="edit-material" placeholder="VD: Cotton..." class="w-full p-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Giá bán (VNĐ)</label>
                            <input type="text" name="price" id="edit-price" class="w-full p-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-right font-bold text-blue-600" oninput="formatCurrency(this)">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Giảm giá (%)</label>
                            <input type="number" name="discount" id="edit-discount" min="0" max="100" class="w-full p-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-center text-red-500 font-bold">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Số lượng tồn kho</label>
                        <div class="flex items-center gap-4">
                            <input type="number" name="stock" id="edit-stock" class="w-full p-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 font-bold text-gray-800">
                            <span class="text-sm text-gray-500 whitespace-nowrap bg-gray-100 px-3 py-2.5 rounded-lg border border-gray-200">Đơn vị: Cái</span>
                        </div>
                    </div>
                </form>
            </div>

            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 rounded-b-2xl flex justify-end gap-3">
                <button type="button" onclick="closeEditModal()" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-all">Đóng</button>
                <button type="button" onclick="submitEditProduct()" class="px-5 py-2.5 text-sm font-bold text-white bg-blue-600 rounded-lg shadow-md shadow-blue-200 hover:bg-blue-700 flex items-center gap-2 transition-all">
                    <i data-lucide="save" class="w-4 h-4"></i> Lưu thay đổi
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function openEditProduct(id) {
        document.getElementById('edit-product-form').reset();
        document.getElementById('editProductModal').classList.remove('hidden');
        
        fetch(`${appUrl}/admin/products/${id}/edit`)
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    const p = data.product;
                    
                    document.getElementById('edit-product-id').value = p.id;
                    document.getElementById('edit-product-sku-display').innerText = p.sku || ('#' + p.id);
                    document.getElementById('edit-name').value = p.name;
                    document.getElementById('edit-price').value = parseInt(p.price).toLocaleString('vi-VN');
                    document.getElementById('edit-stock').value = p.stock_quantity;
                    document.getElementById('edit-discount').value = p.discount || 0;
                    
                    // --- Đổ dữ liệu mới thêm ---
                    document.getElementById('edit-size').value = p.size;
                    document.getElementById('edit-color').value = p.color;
                    document.getElementById('edit-material').value = p.material || '';

                } else {
                    alert('Lỗi tải dữ liệu!');
                    closeEditModal();
                }
            })
            .catch(err => {
                console.error(err);
                alert('Lỗi hệ thống!');
            });
    }

    function closeEditModal() {
        document.getElementById('editProductModal').classList.add('hidden');
    }

    function submitEditProduct() {
        const id = document.getElementById('edit-product-id').value;
        const form = document.getElementById('edit-product-form');
        const formData = new FormData(form);
        const token = document.querySelector('meta[name="csrf-token"]').content;

        const btn = document.querySelector('#editProductModal button[onclick="submitEditProduct()"]');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i data-lucide="loader-2" class="animate-spin w-4 h-4"></i> Đang lưu...';
        btn.disabled = true;
        lucide.createIcons();

        fetch(`${appUrl}/admin/products/${id}/update`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': token },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                alert('Cập nhật thành công!');
                location.reload();
            } else {
                alert('Lỗi: ' + data.message);
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        })
        .catch(err => {
            alert('Lỗi hệ thống!');
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    }
</script>
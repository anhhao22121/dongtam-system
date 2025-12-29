<div id="editProductModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" onclick="closeEditModal()"></div>
    
    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl max-h-[90vh] flex flex-col transform transition-all scale-100">
            
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-white rounded-t-2xl">
                <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                    <i data-lucide="package" class="w-5 h-5 text-blue-600"></i>
                    Sửa sản phẩm
                </h2>
                <button type="button" onclick="closeEditModal()" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-full transition-colors">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>

            <div class="p-6 overflow-y-auto custom-scrollbar">
                <form id="edit-product-form" enctype="multipart/form-data" class="space-y-5">
                    <input type="hidden" id="edit-product-id">

                    <div class="flex gap-5 items-start">
                        <div class="w-24 h-24 rounded-xl border-2 border-dashed border-gray-300 flex items-center justify-center bg-gray-50 overflow-hidden relative group">
                            <div id="preview-image-container" class="w-full h-full flex items-center justify-center">
                                <i data-lucide="image" class="w-8 h-8 text-gray-400"></i>
                            </div>
                            <div class="absolute inset-0 bg-black/40 hidden group-hover:flex items-center justify-center transition-all">
                                <span class="text-white text-xs font-medium">Đổi ảnh</span>
                            </div>
                            <input type="file" name="image" id="edit-image" onchange="previewImage(this)" 
                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*">
                        </div>

                        <div class="flex-1 space-y-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tên sản phẩm</label>
                                <input type="text" name="name" id="edit-name" class="w-full p-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 font-medium">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Giới tính</label>
                                <div class="flex gap-4">
                                    <label class="flex items-center gap-2 cursor-pointer p-2 border rounded-lg hover:bg-blue-50 has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50 transition-all">
                                        <input type="radio" name="gender" value="nam" class="w-4 h-4 text-blue-600">
                                        <span class="text-sm font-medium">Nam</span>
                                    </label>
                                    <label class="flex items-center gap-2 cursor-pointer p-2 border rounded-lg hover:bg-pink-50 has-[:checked]:border-pink-500 has-[:checked]:bg-pink-50 transition-all">
                                        <input type="radio" name="gender" value="nu" class="w-4 h-4 text-pink-600">
                                        <span class="text-sm font-medium">Nữ</span>
                                    </label>
                                    <label class="flex items-center gap-2 cursor-pointer p-2 border rounded-lg hover:bg-purple-50 has-[:checked]:border-purple-500 has-[:checked]:bg-purple-50 transition-all">
                                        <input type="radio" name="gender" value="unisex" class="w-4 h-4 text-purple-600">
                                        <span class="text-sm font-medium">Unisex</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="border-gray-100">

                    <div class="grid grid-cols-2 md:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Giá bán (VNĐ)</label>
                            <input type="text" name="price" id="edit-price" oninput="formatCurrency(this)" class="w-full p-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 font-bold text-blue-600 text-right">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tồn kho</label>
                            <input type="number" name="stock" id="edit-stock" class="w-full p-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 font-bold">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Size</label>
                            <input type="text" name="size" id="edit-size" class="w-full p-2.5 bg-gray-50 border border-gray-300 rounded-lg">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Màu sắc</label>
                            <input type="text" name="color" id="edit-color" class="w-full p-2.5 bg-gray-50 border border-gray-300 rounded-lg">
                        </div>
                        <div class="col-span-2 md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Chất liệu</label>
                            <input type="text" name="material" id="edit-material" class="w-full p-2.5 bg-gray-50 border border-gray-300 rounded-lg">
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
    // Hàm xem trước ảnh khi chọn file
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview-image-container').innerHTML = 
                    `<img src="${e.target.result}" class="w-full h-full object-cover rounded-xl">`;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function openEditProduct(id) {
        // Reset form
        document.getElementById('edit-product-form').reset();
        document.getElementById('preview-image-container').innerHTML = '<i data-lucide="image" class="w-8 h-8 text-gray-400"></i>';
        
        document.getElementById('editProductModal').classList.remove('hidden');
        
        // Gọi API lấy dữ liệu
        fetch(`${appUrl}/admin/products/${id}/edit`)
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    const p = data.product;
                    document.getElementById('edit-product-id').value = p.id;
                    document.getElementById('edit-name').value = p.name;
                    document.getElementById('edit-price').value = parseInt(p.price).toLocaleString('vi-VN');
                    document.getElementById('edit-stock').value = p.stock_quantity;
                    document.getElementById('edit-size').value = p.size;
                    document.getElementById('edit-color').value = p.color;
                    document.getElementById('edit-material').value = p.material;

                    // Set Radio Button Giới tính
                    const genderValue = p.gender || 'unisex';
                    const radio = document.querySelector(`input[name="gender"][value="${genderValue}"]`);
                    if(radio) radio.checked = true;

                    // Hiển thị ảnh cũ nếu có
                    if(p.image) {
                        document.getElementById('preview-image-container').innerHTML = 
                            `<img src="${appUrl}/${p.image}" class="w-full h-full object-cover rounded-xl">`;
                    }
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
        
        // --- QUAN TRỌNG: Dùng FormData để gửi cả File ---
        const formData = new FormData(form);
        const token = document.querySelector('meta[name="csrf-token"]').content;

        const btn = document.querySelector('#editProductModal button[onclick="submitEditProduct()"]');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i data-lucide="loader-2" class="animate-spin w-4 h-4"></i> Đang lưu...';
        btn.disabled = true;
        lucide.createIcons();

        fetch(`${appUrl}/admin/products/${id}/update`, {
            method: 'POST',
            headers: { 
                'X-CSRF-TOKEN': token
                // KHÔNG set Content-Type, để trình duyệt tự set multipart/form-data
            },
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
            console.error(err);
            alert('Lỗi hệ thống!');
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    }

    // Hàm format tiền tệ (nếu chưa có global)
    function formatCurrency(input) {
        let value = input.value.replace(/\D/g, '');
        if (value === '') return;
        input.value = parseInt(value).toLocaleString('vi-VN');
    }
</script>
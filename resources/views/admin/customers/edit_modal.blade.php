<div id="editCustomerModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" onclick="closeEditModal()"></div>
    
    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl transform transition-all scale-100 animate-in fade-in zoom-in duration-200">
            
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-white rounded-t-2xl">
                <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                    <i data-lucide="users" class="w-5 h-5 text-blue-600"></i>
                    Sửa khách hàng <span id="edit-customer-id-display" class="text-gray-500 text-sm font-mono ml-2 bg-gray-100 px-2 py-1 rounded">...</span>
                </h2>
                <button type="button" onclick="closeEditModal()" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-full">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>

            <div class="p-6">
                <form id="edit-customer-form" class="space-y-5">
                    <input type="hidden" id="edit-customer-id">

                    <div class="grid grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tên khách hàng</label>
                            <input type="text" name="name" id="edit-name" class="w-full p-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 font-medium">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Số điện thoại</label>
                            <input type="text" name="phone" id="edit-phone" class="w-full p-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 font-bold text-gray-800">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Địa chỉ</label>
                        <textarea name="address" id="edit-address" rows="3" class="w-full p-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"></textarea>
                    </div>
                </form>
            </div>

            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 rounded-b-2xl flex justify-end gap-3">
                <button type="button" onclick="closeEditModal()" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Đóng</button>
                <button type="button" onclick="submitEditCustomer()" class="px-5 py-2.5 text-sm font-bold text-white bg-blue-600 rounded-lg shadow-md hover:bg-blue-700 flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i> Lưu thay đổi
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function openEditCustomer(id) {
        // Reset form
        document.getElementById('edit-customer-form').reset();
        document.getElementById('editCustomerModal').classList.remove('hidden');
        
        // Gọi API
        fetch(`${appUrl}/admin/customers/${id}/edit`)
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    const c = data.customer;
                    // Điền dữ liệu (TUYỆT ĐỐI KHÔNG GỌI edit-email Ở ĐÂY)
                    document.getElementById('edit-customer-id').value = c.id;
                    document.getElementById('edit-customer-id-display').innerText = '#' + c.id;
                    document.getElementById('edit-name').value = c.name;
                    document.getElementById('edit-phone').value = c.phone;
                    document.getElementById('edit-address').value = c.address || '';
                } else {
                    alert('Không tìm thấy dữ liệu khách hàng!');
                    closeEditModal();
                }
            })
            .catch(err => {
                console.error(err); // Xem lỗi chi tiết ở Console (F12)
                alert('Lỗi kết nối hệ thống!');
            });
    }

    function closeEditModal() {
        document.getElementById('editCustomerModal').classList.add('hidden');
    }

    function submitEditCustomer() {
        const id = document.getElementById('edit-customer-id').value;
        const form = document.getElementById('edit-customer-form');
        const formData = new FormData(form);
        const token = document.querySelector('meta[name="csrf-token"]').content;

        // Loading
        const btn = document.querySelector('#editCustomerModal button[onclick="submitEditCustomer()"]');
        const originalText = btn.innerHTML;
        btn.innerHTML = 'Đang lưu...';
        btn.disabled = true;

        fetch(`${appUrl}/admin/customers/${id}/update`, {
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
            console.error(err);
            alert('Lỗi hệ thống!');
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    }
</script>
<div id="editOrderModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" onclick="closeEditModal()"></div>
    
    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-5xl max-h-[90vh] flex flex-col transform transition-all scale-100">
            
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-white rounded-t-2xl">
                <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                    <i data-lucide="edit-3" class="w-5 h-5 text-blue-600"></i>
                    Cập nhật đơn hàng <span id="edit-order-id-display" class="text-blue-600 font-mono">#...</span>
                </h2>
                <button type="button" onclick="closeEditModal()" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-full transition-colors">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto p-6 bg-gray-50/50">
                <form id="edit-order-form" class="space-y-6">
                    <input type="hidden" id="edit-order-id">

                    <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Khách hàng</label>
                                <div class="relative">
                                    <select name="customer_id" id="edit-customer-id" class="w-full pl-3 pr-10 py-2.5 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block">
                                        @foreach($customers as $cus)
                                            <option value="{{ $cus->id }}">{{ $cus->name }} - {{ $cus->phone }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Ngày giao hàng</label>
                                <input type="date" name="delivery_date" id="edit-delivery-date" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Trạng thái đơn</label>
                                <select name="status" id="edit-status" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5">
                                    <option value="new">🆕 Mới tạo</option>
                                    <option value="processing">⚙️ Đang xử lý</option>
                                    <option value="done">✅ Hoàn thành</option>
                                    <option value="cancel">❌ Hủy bỏ</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
                        <div class="flex justify-between items-end mb-4">
                            <div>
                                <h3 class="font-bold text-gray-800 text-lg">Chi tiết đơn hàng</h3>
                                <p class="text-xs text-gray-500 mt-1">Quản lý sản phẩm và số lượng</p>
                            </div>
                            <button type="button" onclick="addEditRow()" class="text-sm bg-blue-50 text-blue-700 px-4 py-2 rounded-lg font-semibold hover:bg-blue-100 transition-colors flex items-center gap-2 border border-blue-200">
                                <i data-lucide="plus" class="w-4 h-4"></i> Thêm món
                            </button>
                        </div>
                        
                        <div class="grid grid-cols-12 gap-3 mb-2 px-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            <div class="col-span-4">Sản phẩm / Ghi chú</div>
                            <div class="col-span-2 text-center">Đơn giá</div>
                            <div class="col-span-2 text-center">Số lượng</div>
                            <div class="col-span-2 text-center">Giảm (%)</div>
                            <div class="col-span-2 text-right">Thành tiền</div>
                        </div>

                        <div id="edit-product-list" class="space-y-3">
                            </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Ghi chú nội bộ</label>
                            <textarea name="note" id="edit-note" rows="4" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500" placeholder="Ghi chú thêm về đơn hàng..."></textarea>
                        </div>

                        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm h-fit">
                            <div class="space-y-3">
                                <div class="flex justify-between items-center text-sm text-gray-600">
                                    <span>Tạm tính:</span>
                                    <span id="edit-subtotal-display" class="font-medium">0</span>
                                </div>
                                <div class="flex justify-between items-center text-sm text-gray-600">
                                    <span>Phí vận chuyển:</span>
                                    <div class="flex items-center">
                                        <input type="text" name="shipping_fee" id="edit-shipping-fee" value="0" 
                                            class="w-28 text-right border-0 border-b border-gray-300 focus:ring-0 focus:border-blue-500 p-1 bg-transparent font-medium" 
                                            oninput="formatCurrency(this); calcEditTotal()">
                                        <span class="text-xs ml-1 text-gray-400">đ</span>
                                    </div>
                                </div>
                                <div class="flex justify-between items-center text-sm text-gray-600">
                                    <label class="flex items-center gap-2 cursor-pointer select-none">
                                        <input type="checkbox" name="vat_check" id="edit-vat-check" value="1" 
                                            class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500" 
                                            onchange="calcEditTotal()">
                                        <span>Thuế VAT (8%)</span>
                                    </label>
                                    <span id="edit-vat-amount" class="font-medium">0</span>
                                </div>
                                <div class="border-t border-gray-200 pt-3 flex justify-between items-center">
                                    <span class="text-base font-bold text-gray-800">Tổng cộng:</span>
                                    <span id="edit-total-amount" class="text-xl font-bold text-blue-600">0 đ</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 rounded-b-2xl flex justify-end gap-3">
                <button type="button" onclick="closeEditModal()" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-200 transition-all">
                    Đóng
                </button>
                <button type="button" onclick="submitEditOrder()" class="px-5 py-2.5 text-sm font-bold text-white bg-blue-600 rounded-lg shadow-md shadow-blue-200 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i> Lưu thay đổi
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // --- 1. LOGIC MỞ MODAL & FILL DATA ---
    function openEditOrder(id) {
        // Reset form và hiển thị loading nếu cần
        document.getElementById('edit-product-list').innerHTML = ''; 
        document.getElementById('editOrderModal').classList.remove('hidden');
        
        fetch(`${appUrl}/admin/orders/${id}/edit`)
            .then(res => res.json())
            .then(data => {
                if(!data.success) { alert('Lỗi tải dữ liệu!'); closeEditModal(); return; }
                
                const order = data.order;
                
                // Fill thông tin chung
                document.getElementById('edit-order-id').value = order.id;
                document.getElementById('edit-order-id-display').innerText = '#' + order.id;
                document.getElementById('edit-customer-id').value = order.customer_id;
                document.getElementById('edit-delivery-date').value = order.delivery_date;
                document.getElementById('edit-status').value = order.status;
                // Fix lỗi null ở ghi chú chung
                document.getElementById('edit-note').value = order.note || ''; 
                
                // Fill tiền & thuế
                document.getElementById('edit-shipping-fee').value = parseInt(order.shipping_fee || 0).toLocaleString('vi-VN');
                document.getElementById('edit-vat-check').checked = (order.vat_amount > 0);
                
                // Fill danh sách sản phẩm
                if(order.items && order.items.length > 0) {
                    order.items.forEach(item => {
                        addEditRow({
                            id: item.product_id,
                            qty: item.quantity,
                            price: item.price,
                            discount: item.discount,
                            note: item.note
                        });
                    });
                } else {
                    addEditRow(); // Nếu đơn chưa có món nào (hiếm), thêm 1 dòng trống
                }
                
                calcEditTotal();
            })
            .catch(err => {
                console.error(err);
                alert('Có lỗi xảy ra khi tải đơn hàng!');
            });
    }

    function closeEditModal() {
        document.getElementById('editOrderModal').classList.add('hidden');
    }

    // --- 2. HÀM RENDER DÒNG SẢN PHẨM (ĐÃ FIX UI VÀ LỖI NULL) ---
    function addEditRow(data = null) {
        const list = document.getElementById('edit-product-list');
        const index = new Date().getTime() + Math.floor(Math.random() * 1000); // Unique ID
        
        // Xử lý dữ liệu đầu vào (Fix lỗi null hiển thị)
        const pId = data ? data.id : '';
        const qty = data ? data.qty : 1;
        const price = data ? parseInt(data.price).toLocaleString('vi-VN') : 0;
        const discount = data ? data.discount : 0;
        // QUAN TRỌNG: Kiểm tra null cho note
        const note = (data && data.note !== null) ? data.note : ''; 

        // Tạo options sản phẩm
        let options = '<option value="">-- Chọn sản phẩm --</option>';
        if (typeof allProducts !== 'undefined') {
            allProducts.forEach(p => {
                let selected = (p.id == pId) ? 'selected' : '';
                options += `<option value="${p.id}" data-price="${p.price}" ${selected}>${p.name}</option>`;
            });
        }

        const html = `
            <div class="edit-row bg-gray-50 border border-gray-200 rounded-lg p-3 relative group transition-colors hover:border-blue-300 hover:bg-blue-50/30">
                <button type="button" onclick="this.closest('.edit-row').remove(); calcEditTotal()" 
                    class="absolute -top-2 -right-2 bg-white text-red-500 border border-gray-200 rounded-full p-1 shadow-sm hover:bg-red-50 hover:border-red-300 transition-all opacity-0 group-hover:opacity-100 z-10">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>

                <div class="grid grid-cols-12 gap-3 items-start">
                    <div class="col-span-4 space-y-2">
                        <select name="products[${index}][id]" class="w-full text-sm border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" onchange="updateEditPrice(this)">
                            ${options}
                        </select>
                        <input type="text" name="products[${index}][note]" value="${note}" placeholder="Ghi chú món (VD: Ít đường)..." 
                            class="w-full text-xs text-gray-500 bg-transparent border-0 border-b border-gray-300 focus:ring-0 focus:border-blue-500 px-0 py-1">
                    </div>

                    <div class="col-span-2">
                        <input type="text" name="products[${index}][price]" value="${price}" 
                            class="price w-full text-sm text-right border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" 
                            oninput="formatCurrency(this); calcEditRow(this)">
                    </div>

                    <div class="col-span-2">
                        <div class="flex items-center border border-gray-300 rounded-md bg-white overflow-hidden">
                            <button type="button" onclick="adjQty(this, -1)" class="px-2 py-1 hover:bg-gray-100 text-gray-500">-</button>
                            <input type="number" name="products[${index}][qty]" value="${qty}" min="1" 
                                class="qty w-full text-center border-none p-1 text-sm focus:ring-0" 
                                oninput="calcEditRow(this)">
                            <button type="button" onclick="adjQty(this, 1)" class="px-2 py-1 hover:bg-gray-100 text-gray-500">+</button>
                        </div>
                    </div>

                    <div class="col-span-2 relative">
                        <input type="number" name="products[${index}][discount]" value="${discount}" min="0" max="100" 
                            class="discount w-full text-center text-sm border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 text-red-500 font-medium" 
                            oninput="calcEditRow(this)">
                        <span class="absolute right-2 top-2 text-xs text-gray-400">%</span>
                    </div>

                    <div class="col-span-2 text-right pt-2">
                        <span class="subtotal font-bold text-gray-800 text-sm">0</span>
                    </div>
                </div>
            </div>
        `;
        list.insertAdjacentHTML('beforeend', html);
        
        // Refresh Icons và tính toán lại
        lucide.createIcons();
        if(data) {
            const newRow = list.lastElementChild;
            calcEditRow(newRow.querySelector('.qty'));
        }
    }

    // --- 3. CÁC HÀM HỖ TRỢ TÍNH TOÁN ---
    function adjQty(btn, val) {
        const input = btn.parentElement.querySelector('input');
        let current = parseInt(input.value) || 0;
        let newValue = current + val;
        if(newValue < 1) newValue = 1;
        input.value = newValue;
        calcEditRow(input);
    }

    function updateEditPrice(select) {
        const price = select.options[select.selectedIndex].dataset.price || 0;
        const row = select.closest('.edit-row');
        row.querySelector('.price').value = parseInt(price).toLocaleString('vi-VN');
        calcEditRow(select);
    }

    function calcEditRow(el) {
        const row = el.closest('.edit-row');
        const q = parseInt(row.querySelector('.qty').value) || 0;
        const p = parseFloat(row.querySelector('.price').value.replace(/\./g, '')) || 0;
        const d = parseFloat(row.querySelector('.discount').value) || 0;
        const total = (q * p) * ((100 - d) / 100);
        row.querySelector('.subtotal').innerText = total.toLocaleString('vi-VN');
        calcEditTotal();
    }

    function calcEditTotal() {
        let subtotal = 0;
        document.querySelectorAll('#edit-product-list .subtotal').forEach(span => {
            subtotal += parseFloat(span.innerText.replace(/\./g, '')) || 0;
        });

        // Hiển thị tạm tính
        document.getElementById('edit-subtotal-display').innerText = subtotal.toLocaleString('vi-VN') + ' đ';

        const ship = parseFloat(document.getElementById('edit-shipping-fee').value.replace(/\./g, '')) || 0;
        const isVat = document.getElementById('edit-vat-check').checked;
        const vat = isVat ? subtotal * 0.08 : 0;

        document.getElementById('edit-vat-amount').innerText = vat.toLocaleString('vi-VN') + ' đ';
        document.getElementById('edit-total-amount').innerText = (subtotal + ship + vat).toLocaleString('vi-VN') + ' đ';
    }

    // --- 4. HÀM SUBMIT FORM ---
    function submitEditOrder() {
        const id = document.getElementById('edit-order-id').value;
        const form = document.getElementById('edit-order-form');
        const formData = new FormData(form);
        const btn = document.querySelector('#editOrderModal button[onclick="submitEditOrder()"]');
        
        // Hiệu ứng loading nút
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i data-lucide="loader-2" class="animate-spin w-4 h-4"></i> Đang lưu...';
        btn.disabled = true;
        lucide.createIcons();

        fetch(`${appUrl}/admin/orders/${id}/update`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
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
            alert('Lỗi hệ thống!');
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    }
</script>
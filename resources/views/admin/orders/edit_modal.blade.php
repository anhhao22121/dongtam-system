<div id="editOrderModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" onclick="closeEditModal()"></div>
    
    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="bg-[#f8fafc] w-full max-w-[1400px] h-full max-h-[95vh] rounded-2xl shadow-2xl overflow-hidden flex flex-col relative">
            
            <div class="bg-white px-6 py-4 border-b border-gray-200 flex justify-between items-center sticky top-0 z-50">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-blue-50 rounded-lg text-blue-600"><i data-lucide="edit-3" class="w-6 h-6"></i></div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">Cập nhật đơn hàng <span id="e_title_id" class="text-blue-600">#...</span></h2>
                        <p class="text-xs text-gray-500 font-medium">Chỉnh sửa thông tin và sản phẩm</p>
                    </div>
                </div>
                <button type="button" onclick="closeEditModal()" class="p-2 hover:bg-gray-100 rounded-full text-gray-400 transition-colors"><i data-lucide="x" class="w-6 h-6"></i></button>
            </div>

            <div class="flex-1 overflow-y-auto p-6 no-scrollbar">
                <form id="editOrderForm">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="e_order_id">

                    <div class="grid grid-cols-12 gap-6">
                        <div class="col-span-12 lg:col-span-4 space-y-6">
                            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 space-y-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Khách Hàng</label>
                                    <select name="customer_id" id="e_customer_id" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm font-medium" required>
                                        @foreach($customers as $cus)
                                            <option value="{{ $cus->id }}">{{ $cus->name }} - {{ $cus->phone }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Ngày giao</label>
                                    <input type="date" name="delivery_date" id="e_delivery_date" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Trạng thái</label>
                                    <select name="status" id="e_status" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm font-medium">
                                        <option value="new">Mới tạo</option>
                                        <option value="processing">Đang xử lý</option>
                                        <option value="done">Hoàn thành</option>
                                        <option value="cancel">Hủy bỏ</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Ghi chú chung</label>
                                    <textarea name="note" id="e_note" rows="3" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="col-span-12 lg:col-span-8">
                            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 min-h-[600px] flex flex-col">
                                <div class="flex justify-between items-center mb-4 border-b pb-2">
                                    <h3 class="font-bold text-gray-700 text-sm uppercase flex items-center gap-2">
                                        <i data-lucide="package" class="w-4 h-4"></i> Chi Tiết Sản Phẩm
                                    </h3>
                                </div>

                                <div id="e_product_list" class="space-y-4 flex-grow">
                                    </div>

                                <div class="mt-6 pt-4 border-t flex flex-col md:flex-row justify-between items-end gap-4">
                                    <button type="button" onclick="addEditProductRow()" class="flex items-center gap-2 bg-gray-800 text-white px-4 py-2.5 rounded-lg text-sm font-bold hover:bg-gray-700 shadow-md">
                                        <i data-lucide="plus-circle" class="w-4 h-4"></i> Thêm dòng
                                    </button>

                                    <div class="w-full md:w-96 bg-blue-50/50 p-4 rounded-xl border border-blue-100 space-y-2">
                                        <div class="flex justify-between items-center text-sm">
                                            <span class="text-gray-600 font-medium">Phí vận chuyển:</span>
                                            <input type="text" id="e_shipping_fee" name="shipping_fee" class="w-32 bg-white border border-gray-200 rounded px-2 py-1 text-right font-bold" oninput="formatCurrency(this); calculateEditTotal()">
                                        </div>
                                        <div class="flex justify-between items-center text-sm">
                                            <div class="flex items-center gap-2">
                                                <input type="checkbox" id="e_vat_toggle" name="vat_check" class="w-4 h-4 rounded text-blue-600" onchange="calculateEditTotal()">
                                                <label for="e_vat_toggle" class="text-gray-600 font-medium select-none">Thuế VAT (8%)</label>
                                            </div>
                                            <input type="text" id="e_vat_amount" class="w-32 bg-transparent text-right text-gray-500 font-medium border-none p-0 focus:ring-0" readonly>
                                        </div>
                                        <div class="flex justify-between items-center pt-2 border-t border-blue-200">
                                            <span class="text-lg font-black text-blue-900 uppercase">TỔNG CỘNG:</span>
                                            <input type="text" id="e_grand_total" class="w-48 text-right bg-transparent outline-none text-xl font-black text-blue-600 border-none p-0" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="bg-white px-6 py-4 border-t flex justify-end gap-3 sticky bottom-0 z-50">
                <button type="button" onclick="closeEditModal()" class="px-6 py-2.5 rounded-lg border font-medium text-gray-600 hover:bg-gray-50 transition-colors">Huỷ bỏ</button>
                <button type="submit" id="btn-update-order" form="editOrderForm" class="bg-blue-600 text-white px-8 py-2.5 rounded-lg font-bold hover:bg-blue-700 shadow-md flex items-center gap-2 transition-all">
                    <i data-lucide="save" class="w-4 h-4"></i> Cập nhật
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let editProductIndex = 0;

    function closeEditModal() {
        document.getElementById('editOrderModal').classList.add('hidden');
    }

    // --- HÀM HELPER ---
    // 1. Parse số từ string (ví dụ: "100.000" -> 100000)
    function parseLocaleNumber(stringNumber) {
        if (!stringNumber) return 0;
        return parseFloat(stringNumber.toString().replace(/\./g, '')) || 0;
    }

    // 2. Format số thành tiền tệ (ví dụ: 100000 -> "100.000")
    function formatCurrency(input) {
        let value = input.value.replace(/\D/g, '');
        if (value === '') return;
        input.value = parseInt(value).toLocaleString('vi-VN');
    }

    // --- MỞ MODAL ---
    function openEditOrder(id) {
        const modal = document.getElementById('editOrderModal');
        modal.classList.remove('hidden');
        document.getElementById('e_title_id').innerText = '#' + id;
        document.getElementById('e_order_id').value = id;

        // Reset form UI
        document.getElementById('e_product_list').innerHTML = '<div class="text-center py-10"><i data-lucide="loader-2" class="w-8 h-8 animate-spin mx-auto text-gray-400"></i></div>';
        if(typeof lucide !== 'undefined') lucide.createIcons();

        // Fetch data
        fetch(`${appUrl}/admin/orders/${id}`)
            .then(res => res.json())
            .then(res => {
                if(res.success) {
                    const order = res.data;
                    
                    // Fill thông tin chung
                    document.getElementById('e_customer_id').value = order.customer_id;
                    document.getElementById('e_delivery_date').value = order.delivery_date;
                    document.getElementById('e_status').value = order.status;
                    document.getElementById('e_note').value = order.note;
                    document.getElementById('e_shipping_fee').value = new Intl.NumberFormat('vi-VN').format(order.shipping_fee);
                    document.getElementById('e_vat_toggle').checked = (order.vat_amount > 0);

                    // Fill sản phẩm
                    const container = document.getElementById('e_product_list');
                    container.innerHTML = '';
                    editProductIndex = 0;

                    if(order.items && order.items.length > 0) {
                        order.items.forEach(item => { addEditProductRow(item); });
                    } else {
                        addEditProductRow(); 
                    }
                    calculateEditTotal();
                }
            });
    }

    // --- THÊM DÒNG SẢN PHẨM ---
    function addEditProductRow(data = null) {
        const idx = editProductIndex++;
        
        let optionsHtml = '<option value="" data-price="0">-- Chọn sản phẩm --</option>';
        if (typeof allProducts !== 'undefined') {
            allProducts.forEach(p => {
                const isSelected = (data && data.product_id == p.id) ? 'selected' : '';
                const imgUrl = p.image ? `${appUrl}/${p.image}` : '';
                optionsHtml += `<option value="${p.id}" ${isSelected} data-price="${p.price}" data-image="${imgUrl}">${p.name} - ${p.size} (${p.color})</option>`;
            });
        }

        const qty = data ? data.quantity : 1;
        const price = data ? new Intl.NumberFormat('vi-VN').format(data.price) : 0;
        const discount = data ? data.discount : 0;
        const subtotal = data ? new Intl.NumberFormat('vi-VN').format(data.total_price) : 0;
        const note = (data && data.note) ? data.note : '';
        const oldAttachInput = (data && data.attachment) ? `<input type="hidden" name="products[${idx}][old_attachment]" value="${data.attachment}">` : '';
        
        const rowHtml = `
            <div class="product-item-edit border border-gray-200 rounded-xl p-4 bg-gray-50/50 relative group mb-4">
                <button type="button" onclick="this.closest('.product-item-edit').remove(); calculateEditTotal()" class="absolute -top-2 -right-2 bg-white border text-gray-400 hover:text-red-500 rounded-full p-1 shadow-sm z-10"><i data-lucide="x" class="w-4 h-4"></i></button>
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="w-full md:w-24 flex-shrink-0 flex flex-col gap-2 items-center">
                        <div class="text-xs font-bold text-gray-500 uppercase">Ảnh</div>
                        <div class="w-24 h-24 rounded-lg border bg-white p-1 flex items-center justify-center overflow-hidden">
                            <img src="" class="e-img-display w-full h-full object-cover rounded hidden">
                            <div class="e-img-placeholder flex flex-col items-center text-gray-300"><i data-lucide="image" class="w-8 h-8"></i></div>
                        </div>
                    </div>
                    <div class="flex-1 space-y-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Sản phẩm</label>
                            <select name="products[${idx}][id]" class="w-full p-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none e-product-select" onchange="updateEditProductInfo(this)" required>
                                ${optionsHtml}
                            </select>
                        </div>
                        <div class="grid grid-cols-4 gap-3">
                            <div><label class="block text-xs font-bold text-gray-500 uppercase mb-1 text-center">SL</label><input type="text" name="products[${idx}][qty]" class="e-qty w-full p-2 text-center font-bold border border-gray-200 rounded-lg text-sm" value="${qty}" oninput="formatCurrency(this); calculateEditRow(this)"></div>
                            <div><label class="block text-xs font-bold text-gray-500 uppercase mb-1 text-right">Đơn giá</label><input type="text" name="products[${idx}][price]" class="e-price w-full p-2 text-right border border-gray-200 rounded-lg text-sm" value="${price}" oninput="formatCurrency(this); calculateEditRow(this)"></div>
                            <div><label class="block text-xs font-bold text-gray-500 uppercase mb-1 text-center">Giảm %</label><input type="number" name="products[${idx}][discount]" class="e-discount w-full p-2 text-center text-red-500 font-bold border border-gray-200 rounded-lg text-sm" value="${discount}" oninput="calculateEditRow(this)"></div>
                            <div><label class="block text-xs font-bold text-gray-500 uppercase mb-1 text-right">Thành tiền</label><input type="text" class="e-subtotal w-full p-2 text-right bg-gray-100 font-bold text-blue-600 border border-gray-200 rounded-lg text-sm" readonly value="${subtotal}"></div>
                        </div>
                        <input type="text" name="products[${idx}][note]" class="w-full p-2 border border-gray-200 rounded-lg text-xs italic text-gray-600" placeholder="Ghi chú sản phẩm..." value="${note}">
                    </div>
                    <div class="w-full md:w-32 border-l pl-4 border-dashed border-gray-300">
                        <div class="block text-xs font-bold text-blue-600 uppercase mb-1 text-center">File đính kèm</div>
                        <label class="block w-full h-24 rounded-lg border-2 border-dashed border-blue-200 bg-blue-50 cursor-pointer flex flex-col items-center justify-center relative hover:bg-blue-100 transition-colors">
                            <div class="text-center"><i data-lucide="paperclip" class="text-blue-300 w-5 h-5 mb-1"></i><span class="text-[9px] uppercase text-blue-400 font-bold">Upload</span></div>
                            <input type="file" name="products[${idx}][attachment]" class="absolute inset-0 opacity-0 cursor-pointer">
                        </label>
                        ${oldAttachInput}
                        ${(data && data.attachment) ? '<div class="text-[9px] text-green-600 mt-1 text-center truncate font-bold"><i data-lucide="check" class="w-3 h-3 inline"></i> Đã có file</div>' : ''}
                    </div>
                </div>
            </div>
        `;

        document.getElementById('e_product_list').insertAdjacentHTML('beforeend', rowHtml);
        
        if(data) {
            const lastRow = document.getElementById('e_product_list').lastElementChild;
            const select = lastRow.querySelector('select');
            updateEditProductInfo(select, false); 
        }
        
        if(typeof lucide !== 'undefined') lucide.createIcons();
    }

    // --- TÍNH TOÁN ---
    function updateEditProductInfo(select, resetPrice = true) {
        const option = select.options[select.selectedIndex];
        const row = select.closest('.product-item-edit');
        
        const imgUrl = option.getAttribute('data-image');
        const imgTag = row.querySelector('.e-img-display');
        const placeholder = row.querySelector('.e-img-placeholder');
        
        if (imgUrl) {
            imgTag.src = imgUrl; imgTag.classList.remove('hidden'); placeholder.classList.add('hidden');
        } else {
            imgTag.classList.add('hidden'); placeholder.classList.remove('hidden');
        }

        if(resetPrice) {
            let rawPrice = option.getAttribute('data-price') || 0;
            row.querySelector('.e-price').value = parseInt(rawPrice).toLocaleString('vi-VN');
            calculateEditRow(select);
        }
    }

    function calculateEditRow(el) {
        const row = el.closest('.product-item-edit');
        const qty = parseLocaleNumber(row.querySelector('.e-qty').value);
        const price = parseLocaleNumber(row.querySelector('.e-price').value);
        const discount = parseFloat(row.querySelector('.e-discount').value) || 0;
        const total = (qty * price) * ((100 - discount) / 100);
        row.querySelector('.e-subtotal').value = total.toLocaleString('vi-VN');
        row.dataset.total = total;
        calculateEditTotal();
    }

    function calculateEditTotal() {
        let sub = 0;
        document.querySelectorAll('.product-item-edit').forEach(r => sub += parseFloat(r.dataset.total || parseLocaleNumber(r.querySelector('.e-subtotal').value)) || 0);
        
        const ship = parseLocaleNumber(document.getElementById('e_shipping_fee').value);
        const vat = document.getElementById('e_vat_toggle').checked ? sub * 0.08 : 0;
        
        document.getElementById('e_vat_amount').value = vat.toLocaleString('vi-VN');
        document.getElementById('e_grand_total').value = (sub + ship + vat).toLocaleString('vi-VN') + ' VNĐ';
    }

    // --- SUBMIT ---
    document.getElementById('editOrderForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const id = document.getElementById('e_order_id').value;
        const btn = document.getElementById('btn-update-order'); 
        const oldText = btn ? btn.innerHTML : 'Cập nhật';
        
        if(btn) {
            btn.disabled = true; btn.innerHTML = '<i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i> Đang lưu...';
            if(typeof lucide !== 'undefined') lucide.createIcons();
        }

        const formData = new FormData(this);
        // Clean format numbers (bỏ dấu chấm)
        document.querySelectorAll('#editOrderForm .e-price, #editOrderForm .e-qty, #e_shipping_fee').forEach(inp => {
            if(inp.value) formData.set(inp.name, inp.value.replace(/\./g, ''));
        });
        if(!document.getElementById('e_vat_toggle').checked) formData.delete('vat_check');

        fetch(`${appUrl}/admin/orders/${id}`, {
            method: 'POST', 
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(d => {
            if(d.success) { 
                alert(d.message); 
                location.reload(); 
            } else { 
                alert('Lỗi: ' + d.message); 
                if(btn) { btn.disabled=false; btn.innerHTML=oldText; }
            }
        })
        .catch(e => { 
            console.error(e); 
            alert('Lỗi hệ thống'); 
            if(btn) { btn.disabled=false; btn.innerHTML=oldText; }
        });
    });
</script>
<style>
    /* CSS CHUẨN GIAO DIỆN */
    .input-std {
        width: 100%;
        background-color: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 0.5rem;
        padding: 0.625rem 0.875rem;
        font-size: 0.9rem;
        color: #1e293b;
        transition: all 0.2s;
        outline: none;
    }
    .input-std:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    .input-std[readonly] {
        background-color: #f8fafc;
        color: #64748b;
        font-weight: 600;
        cursor: not-allowed;
    }
    /* Input ghi chú sản phẩm - màu vàng nhạt để nổi bật */
    .input-note {
        background-color: #fffbeb; 
        border-color: #fcd34d;
        font-size: 0.85rem;
    }
    .input-note:focus {
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
    }
    .label-std {
        display: block;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #64748b;
        margin-bottom: 0.35rem;
    }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    .animate-spin { animation: spin 1s linear infinite; }
    @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
</style>

<div id="mainOrderModal" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm hidden z-[40] flex items-center justify-center p-4 transition-all" onclick="if(event.target === this) toggleOrderModal()">
    <div id="mainOrderModalContent" class="bg-[#f8fafc] w-full max-w-[1400px] h-full max-h-[95vh] rounded-2xl shadow-2xl overflow-hidden flex flex-col relative" onclick="event.stopPropagation()">
        
        <div class="bg-white px-6 py-4 border-b border-gray-200 flex justify-between items-center sticky top-0 z-50">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-blue-50 rounded-lg text-blue-600"><i data-lucide="shopping-cart" class="w-6 h-6"></i></div>
                <div>
                    <h2 class="text-lg font-bold text-gray-800">Tạo Đơn Hàng Mới</h2>
                    <p class="text-xs text-gray-500 font-medium">Nhập chi tiết đơn hàng và sản phẩm</p>
                </div>
            </div>
            <button type="button" onclick="toggleOrderModal()" class="p-2 hover:bg-gray-100 rounded-full text-gray-400 transition-colors"><i data-lucide="x" class="w-6 h-6"></i></button>
        </div>

        <div class="flex-1 overflow-y-auto p-6 no-scrollbar">
            <form id="orderForm">
                @csrf
                <div class="grid grid-cols-12 gap-6">
                    
                    <div class="col-span-12 lg:col-span-4 space-y-6">
                        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
                            <h3 class="font-bold text-gray-700 mb-4 text-sm uppercase flex items-center gap-2 border-b pb-2">
                                <i data-lucide="user" class="w-4 h-4 text-blue-600"></i> Thông Tin Khách Hàng
                            </h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="label-std">Khách Hàng <span class="text-red-500">*</span></label>
                                    <div class="flex gap-2">
                                        <select name="customer_id" id="customer_select" class="input-std" required>
                                            <option value="">-- Tìm & Chọn khách hàng --</option>
                                            @foreach($customers as $cus)
                                                <option value="{{ $cus->id }}">{{ $cus->name }} - {{ $cus->phone }}</option>
                                            @endforeach
                                        </select>
                                        <button type="button" onclick="toggleSubModal('customerModal')" class="px-3 border rounded-lg hover:bg-blue-50 text-blue-600 transition-colors" title="Thêm khách mới">
                                            <i data-lucide="plus" class="w-5 h-5"></i>
                                        </button>
                                    </div>
                                </div>
                                <div>
                                    <label class="label-std">Ngày trả hàng <span class="text-red-500">*</span></label>
                                    <input type="date" name="delivery_date" class="input-std" value="{{ date('Y-m-d') }}">
                                </div>
                                <div>
                                    <label class="label-std">Trạng thái</label>
                                    <select name="status" class="input-std">
                                        <option value="new">Mới tạo</option>
                                        <option value="processing">Đang xử lý</option>
                                        <option value="done">Hoàn thành</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="label-std">Ghi chú giao hàng (Chung)</label>
                                    <textarea name="note" rows="2" class="input-std" placeholder="VD: Giao giờ hành chính, gọi trước khi giao..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-span-12 lg:col-span-8 space-y-6">
                        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 min-h-[600px] flex flex-col">
                            <h3 class="font-bold text-gray-700 mb-4 text-sm uppercase flex items-center gap-2 border-b pb-2 text-indigo-600">
                                <i data-lucide="package" class="w-4 h-4"></i> Chi Tiết Sản Phẩm
                            </h3>
                            
                            <div id="product-list" class="space-y-4 flex-grow">
                                <div class="product-item border border-gray-200 rounded-xl p-4 bg-gray-50/50 relative group hover:bg-white hover:shadow-md transition-all">
                                    <button type="button" onclick="removeRow(this)" class="absolute -top-2 -right-2 bg-white border text-gray-400 hover:text-red-500 rounded-full p-1 opacity-0 group-hover:opacity-100 transition-all shadow-sm z-10">
                                        <i data-lucide="x" class="w-4 h-4"></i>
                                    </button>
                                    
                                    <div class="grid grid-cols-12 gap-4">
                                        <div class="col-span-8 space-y-3">
                                            <div>
                                                <label class="label-std">Sản phẩm</label>
                                                <div class="flex gap-2">
                                                    <select name="products[0][id]" class="input-std product-select" onchange="updatePrice(this)" required>
                                                        <option value="" data-price="0">-- Chọn sản phẩm --</option>
                                                        @foreach($products as $prod)
                                                            <option value="{{ $prod->id }}" data-price="{{ $prod->price }}">{{ $prod->name }} - {{ $prod->size }} ({{ $prod->color }})</option>
                                                        @endforeach
                                                    </select>
                                                    <button type="button" onclick="openProductSubModal(this)" class="px-3 border rounded-lg hover:bg-indigo-50 text-indigo-600 transition-colors">
                                                        <i data-lucide="plus" class="w-5 h-5"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            
                                            <div class="grid grid-cols-4 gap-3">
                                                <div><label class="label-std text-center">SL</label><input type="text" name="products[0][qty]" class="qty input-std text-center font-bold" value="1" oninput="formatCurrency(this); calculateRow(this)"></div>
                                                <div><label class="label-std text-right">Đơn giá</label><input type="text" name="products[0][price]" class="price input-std text-right" value="0" oninput="formatCurrency(this); calculateRow(this)"></div>
                                                <div><label class="label-std text-center">Giảm %</label><input type="number" name="products[0][discount]" class="discount input-std text-center text-red-500" value="0" oninput="calculateRow(this)"></div>
                                                <div><label class="label-std text-right">Thành tiền</label><input type="text" class="subtotal input-std text-right" readonly value="0"></div>
                                            </div>

                                            <div class="pt-1">
                                                <input type="text" name="products[0][note]" class="input-std input-note" placeholder="Ghi chú món này (VD: Thêu tên, cắt gấu, bóp eo...)">
                                            </div>
                                        </div>
                                        
                                        <div class="col-span-4 flex flex-col justify-center items-center border-2 border-dashed border-gray-200 rounded-lg bg-white cursor-pointer hover:border-blue-400 transition-colors">
                                            <i data-lucide="image" class="text-gray-300 w-8 h-8"></i>
                                            <span class="text-[10px] text-gray-400 mt-1 uppercase font-bold">Chọn ảnh</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 pt-4 border-t flex flex-col md:flex-row justify-between items-end gap-4">
                                <button type="button" onclick="addProductBlock()" class="flex items-center gap-2 bg-gray-800 text-white px-4 py-2.5 rounded-lg text-sm font-bold hover:bg-gray-700 shadow-md transition-all">
                                    <i data-lucide="plus-circle" class="w-4 h-4"></i> Thêm dòng mới
                                </button>

                                <div class="w-full md:w-96 bg-blue-50/50 p-4 rounded-xl border border-blue-100 space-y-2">
                                    <div class="flex justify-between items-center text-sm">
                                        <span class="text-gray-600 font-medium">Phí vận chuyển:</span>
                                        <input type="text" id="shipping-fee" name="shipping_fee" class="w-32 bg-white border border-gray-200 rounded px-2 py-1 text-right focus:border-blue-500 outline-none font-bold" value="0" oninput="formatCurrency(this); calculateTotal()">
                                    </div>
                                    
                                    <div class="flex justify-between items-center text-sm">
                                        <div class="flex items-center gap-2">
                                            <input type="checkbox" id="vat-toggle" name="vat_check" class="w-4 h-4 rounded text-blue-600" onchange="calculateTotal()">
                                            <label for="vat-toggle" class="text-gray-600 font-medium cursor-pointer select-none">Thuế VAT (8%)</label>
                                        </div>
                                        <input type="text" id="vat-amount" class="w-32 bg-transparent text-right text-gray-500 font-medium" readonly value="0">
                                    </div>

                                    <div class="flex justify-between items-center pt-2 border-t border-blue-200">
                                        <span class="text-lg font-black text-blue-900 uppercase">TỔNG CỘNG:</span>
                                        <input type="text" id="grand-total" class="w-48 text-right bg-transparent outline-none text-xl font-black text-blue-600" readonly value="0 VNĐ">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="bg-white px-6 py-4 border-t flex justify-end gap-3 sticky bottom-0 z-50">
            <button type="button" onclick="toggleOrderModal()" class="px-6 py-2.5 rounded-lg border font-medium text-gray-600 hover:bg-gray-50">Huỷ bỏ</button>
            <button type="submit" form="orderForm" class="bg-blue-600 text-white px-8 py-2.5 rounded-lg font-bold hover:bg-blue-700 shadow-md flex items-center gap-2 transition-all">
                <i data-lucide="check-circle" class="w-4 h-4"></i> Lưu Đơn Hàng
            </button>
        </div>
    </div>
</div>

<div id="customerModal" class="fixed inset-0 bg-gray-900/70 hidden z-[70] flex items-center justify-center p-4 transition-all" onclick="if(event.target === this) toggleSubModal('customerModal')">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-6 relative border border-gray-100" onclick="event.stopPropagation()">
        <button onclick="toggleSubModal('customerModal')" class="absolute top-4 right-4 text-gray-400 hover:text-red-500"><i data-lucide="x" class="w-5 h-5"></i></button>
        <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Tạo Khách Hàng Mới</h3>
        <div class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div><label class="label-std">Tên *</label><input type="text" id="m_c_name" class="input-std" placeholder="VD: Anh Kiệt"></div>
                <div><label class="label-std">SĐT *</label><input type="text" id="m_c_phone" class="input-std" placeholder="09xxx"></div>
            </div>
            <div><label class="label-std">Địa chỉ</label><input type="text" id="m_c_address" class="input-std" placeholder="Địa chỉ giao hàng"></div>
            <button onclick="saveCustomerAjax()" class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700 shadow-sm mt-2">Lưu ngay</button>
        </div>
    </div>
</div>

<div id="productModal" class="fixed inset-0 bg-gray-900/70 hidden z-[70] flex items-center justify-center p-4 transition-all" onclick="if(event.target === this) toggleSubModal('productModal')">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-xl p-6 relative border border-gray-100" onclick="event.stopPropagation()">
        <button onclick="toggleSubModal('productModal')" class="absolute top-4 right-4 text-gray-400 hover:text-red-500"><i data-lucide="x" class="w-5 h-5"></i></button>
        <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Thêm Sản Phẩm Mới</h3>
        <div class="grid grid-cols-2 gap-4">
            <div class="col-span-2"><label class="label-std">Tên SP *</label><input type="text" id="m_p_name" class="input-std"></div>
            <div><label class="label-std">Giá bán *</label><input type="text" id="m_p_price" class="input-std" oninput="formatCurrency(this)"></div>
            <div><label class="label-std">Size</label><input type="text" id="m_p_size" class="input-std" placeholder="S, M, L..."></div>
            <div><label class="label-std">Màu sắc</label><input type="text" id="m_p_color" class="input-std"></div>
            <div><label class="label-std">Chất liệu</label><input type="text" id="m_p_material" class="input-std"></div>
            <button onclick="saveProductAjax()" class="col-span-2 w-full bg-indigo-600 text-white py-3 rounded-lg font-bold hover:bg-indigo-700 shadow-sm mt-2">Lưu Sản Phẩm</button>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();
    let productIndex = 1;
    let activeProductRow = null;
    let lastFocusedElement;

    // --- UTILS FORMAT ---
    function formatCurrency(input) {
        let value = input.value.replace(/[^0-9]/g, '');
        if (value) input.value = parseInt(value).toLocaleString('vi-VN');
    }
    
    function parseLocaleNumber(stringNumber) {
        if (!stringNumber) return 0;
        return parseFloat(stringNumber.toString().replace(/\./g, '')) || 0;
    }

    // --- LOGIC MODAL ---
    function toggleOrderModal() {
        document.getElementById('mainOrderModal').classList.toggle('hidden');
    }

    function toggleSubModal(id) {
        const subModal = document.getElementById(id);
        const mainInner = document.getElementById('mainOrderModalContent');
        if (subModal.classList.contains('hidden')) {
            subModal.classList.remove('hidden');
            if(mainInner) mainInner.style.pointerEvents = 'none';
            setTimeout(() => { 
                const input = subModal.querySelector('input');
                if(input) { input.focus(); input.click(); }
            }, 100);
        } else {
            subModal.classList.add('hidden');
            if(mainInner) mainInner.style.pointerEvents = 'auto';
        }
    }

    function openProductSubModal(btn) {
        event.preventDefault(); event.stopPropagation();
        activeProductRow = btn.previousElementSibling;
        toggleSubModal('productModal');
    }

    // --- LOGIC TÍNH TOÁN ---
    function updatePrice(select) {
        const option = select.options[select.selectedIndex];
        const block = select.closest('.product-item');
        let rawPrice = option.getAttribute('data-price') || 0;
        block.querySelector('.price').value = parseInt(rawPrice).toLocaleString('vi-VN');
        calculateRow(select);
    }

    function calculateRow(el) {
        const block = el.closest('.product-item');
        const qty = parseLocaleNumber(block.querySelector('.qty').value);
        const price = parseLocaleNumber(block.querySelector('.price').value);
        const discount = parseFloat(block.querySelector('.discount').value) || 0;
        
        const total = (qty * price) * ((100 - discount) / 100);
        block.querySelector('.subtotal').value = total.toLocaleString('vi-VN');
        block.dataset.total = total;
        calculateTotal();
    }

    function calculateTotal() {
        let subTotal = 0;
        document.querySelectorAll('.product-item').forEach(b => subTotal += parseFloat(b.dataset.total) || 0);
        
        const ship = parseLocaleNumber(document.getElementById('shipping-fee').value);
        const isVat = document.getElementById('vat-toggle').checked;
        const vatAmount = isVat ? subTotal * 0.08 : 0;
        
        document.getElementById('vat-amount').value = vatAmount.toLocaleString('vi-VN');
        const finalTotal = subTotal + ship + vatAmount;
        document.getElementById('grand-total').value = finalTotal.toLocaleString('vi-VN') + ' VNĐ';
    }

    // --- AJAX FORM SUBMIT ---
    document.getElementById('orderForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Tìm nút submit ngoài form
        const btn = document.querySelector('button[type="submit"][form="orderForm"]');
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i data-lucide="loader-2" class="w-5 h-5 animate-spin"></i> Đang lưu...';
        lucide.createIcons();

        let formData = new FormData(this);

        // Xóa dấu chấm phân cách trước khi gửi
        document.querySelectorAll('.price, .qty, #shipping-fee').forEach(input => {
            let name = input.getAttribute('name');
            let cleanValue = input.value.replace(/\./g, '');
            formData.set(name, cleanValue);
        });

        if(!document.getElementById('vat-toggle').checked) {
            formData.delete('vat_check');
        }

        fetch('{{ route("orders.store") }}', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                alert('Tạo đơn hàng thành công!');
                location.reload(); 
            } else {
                alert('Lỗi: ' + data.message);
                btn.disabled = false;
                btn.innerHTML = originalText;
                lucide.createIcons();
            }
        })
        .catch(err => {
            console.error(err);
            alert('Lỗi hệ thống! Vui lòng kiểm tra console.');
            btn.disabled = false;
            btn.innerHTML = originalText;
            lucide.createIcons();
        });
    });

    // --- THÊM DÒNG MỚI (CÓ Ô NOTE) ---
    function addProductBlock() {
        const template = document.querySelector('.product-item');
        const newBlock = template.cloneNode(true);
        newBlock.innerHTML = newBlock.innerHTML.replace(/products\[0\]/g, `products[${productIndex}]`);
        productIndex++;
        
        // Reset giá trị
        newBlock.querySelectorAll('input').forEach(i => {
            if(i.classList.contains('qty')) i.value = 1;
            else if(i.classList.contains('discount')) i.value = 0;
            else i.value = (i.name.includes('note')) ? '' : 0; // Reset note rỗng
        });
        
        document.getElementById('product-list').appendChild(newBlock);
        lucide.createIcons();
    }

    function removeRow(btn) {
        if(document.querySelectorAll('.product-item').length > 1) {
            btn.closest('.product-item').remove();
            calculateTotal();
        }
    }
    
    // --- (GIỮ LẠI CÁC HÀM AJAX CON CỦA SẾP Ở FILE SUB_MODALS) ---
    function saveCustomerAjax() {
        const data = {
            name: document.getElementById('m_c_name').value,
            phone: document.getElementById('m_c_phone').value,
            address: document.getElementById('m_c_address').value
        };
        if(!data.name) return alert('Thiếu tên khách hàng!');

        fetch('{{ route("customers.quick_store") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify(data)
        }).then(r => r.json()).then(res => {
            if(res.success) {
                const select = document.getElementById('customer_select');
                select.add(new Option(res.data.name + ' - ' + res.data.phone, res.data.id));
                select.value = res.data.id;
                toggleSubModal('customerModal');
            }
        });
    }

    function saveProductAjax() {
        const data = {
            name: document.getElementById('m_p_name').value,
            price: parseLocaleNumber(document.getElementById('m_p_price').value),
            size: document.getElementById('m_p_size').value,
            color: document.getElementById('m_p_color').value,
            material: document.getElementById('m_p_material').value
        };
        fetch('{{ route("products.quick_store") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify(data)
        }).then(r => r.json()).then(res => {
            if(res.success) {
                const prod = res.data;
                document.querySelectorAll('.product-select').forEach(sel => {
                    const opt = new Option(`${prod.name} - ${prod.size}`, prod.id);
                    opt.setAttribute('data-price', prod.price);
                    sel.add(opt);
                });
                if(activeProductRow) {
                    activeProductRow.value = prod.id;
                    updatePrice(activeProductRow);
                }
                toggleSubModal('productModal');
            }
        });
    }
</script>
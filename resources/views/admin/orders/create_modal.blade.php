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
                                <div class="product-item border border-gray-200 rounded-xl p-4 bg-gray-50/50 relative group hover:bg-white hover:shadow-md transition-all mb-4">
                                    <button type="button" onclick="removeRow(this)" class="absolute -top-2 -right-2 bg-white border text-gray-400 hover:text-red-500 rounded-full p-1 opacity-0 group-hover:opacity-100 transition-all shadow-sm z-10">
                                        <i data-lucide="x" class="w-4 h-4"></i>
                                    </button>
                                    
                                    <div class="flex flex-col md:flex-row gap-4">
                                        
                                        <div class="w-full md:w-24 flex-shrink-0 flex flex-col gap-2 items-center md:items-start">
                                            <div class="label-std text-center w-full">Ảnh mẫu</div>
                                            <div class="w-24 h-24 rounded-lg border border-gray-200 bg-white p-1 flex items-center justify-center overflow-hidden">
                                                <img src="" class="product-img-display w-full h-full object-cover rounded hidden">
                                                <div class="product-img-placeholder flex flex-col items-center text-gray-300">
                                                    <i data-lucide="image" class="w-8 h-8"></i>
                                                    <span class="text-[9px] mt-1">Chưa chọn</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex-1 space-y-3">
                                            <div>
                                                <label class="label-std">Sản phẩm</label>
                                                <div class="flex gap-2">
                                                    <select name="products[0][id]" class="input-std product-select" onchange="updateProductInfo(this)" required>
                                                        <option value="" data-price="0" data-image="">-- Chọn sản phẩm --</option>
                                                        @foreach($products as $prod)
                                                            <option value="{{ $prod->id }}" 
                                                                    data-price="{{ $prod->price }}"
                                                                    data-image="{{ $prod->image ? asset($prod->image) : '' }}">
                                                                {{ $prod->name }} - {{ $prod->size }} ({{ $prod->color }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <button type="button" onclick="openQuickCreateModal()" class="px-3 border rounded-lg hover:bg-indigo-50 text-indigo-600 transition-colors" title="Thêm sản phẩm mới">
                                                        <i data-lucide="plus" class="w-5 h-5"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            
                                            <div class="grid grid-cols-4 gap-3">
                                                <div><label class="label-std text-center">SL</label><input type="text" name="products[0][qty]" class="qty input-std text-center font-bold" value="1" oninput="formatCurrency(this); calculateRow(this)"></div>
                                                <div><label class="label-std text-right">Đơn giá</label><input type="text" name="products[0][price]" class="price input-std text-right" value="0" oninput="formatCurrency(this); calculateRow(this)"></div>
                                                <div><label class="label-std text-center">Giảm %</label><input type="number" name="products[0][discount]" class="discount input-std text-center text-red-500" value="0" oninput="calculateRow(this)"></div>
                                                <div><label class="label-std text-right">Thành tiền</label><input type="text" class="subtotal input-std text-right bg-gray-50" readonly value="0"></div>
                                            </div>

                                            <div>
                                                <input type="text" name="products[0][note]" class="input-std input-note" placeholder="Ghi chú (VD: Thêu tên, cắt gấu...)">
                                            </div>
                                        </div>
                                        
                                        <div class="w-full md:w-32 flex-shrink-0 flex flex-col gap-2 border-t md:border-t-0 md:border-l pt-4 md:pt-0 pl-0 md:pl-4 border-dashed border-gray-200">
                                            <div class="label-std text-center text-blue-600 w-full">File đính kèm</div>
                                            <label class="block w-full h-24 rounded-lg border-2 border-dashed border-blue-200 bg-blue-50/50 hover:bg-blue-50 cursor-pointer flex flex-col items-center justify-center relative overflow-hidden transition-all group">
                                                <div class="file-preview flex flex-col items-center justify-center w-full h-full p-1 text-center">
                                                    <i data-lucide="paperclip" class="text-blue-300 w-6 h-6 mb-1 group-hover:text-blue-500"></i>
                                                    <span class="text-[9px] text-blue-400 font-bold uppercase">Upload</span>
                                                    <span class="text-[8px] text-gray-400">(Nếu có)</span>
                                                </div>
                                                <input type="file" name="products[0][attachment]" onchange="previewAttachment(this)" 
                                                    class="absolute inset-0 opacity-0 cursor-pointer" 
                                                    accept="image/*, .doc, .docx">
                                            </label>
                                            <div class="text-[9px] text-gray-400 text-center italic leading-tight hidden md:block">Chỉ dùng khi khách có mẫu riêng</div>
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
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl p-6 relative border border-gray-100" onclick="event.stopPropagation()">
        <button type="button" onclick="toggleSubModal('productModal')" class="absolute top-4 right-4 text-gray-400 hover:text-red-500 transition-colors">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
        
        <h3 class="text-lg font-bold text-gray-800 mb-5 border-b pb-3 flex items-center gap-2">
            <i data-lucide="package-plus" class="w-5 h-5 text-indigo-600"></i> Thêm Sản Phẩm Mới
        </h3>

        <form id="quick_product_form" enctype="multipart/form-data" onsubmit="event.preventDefault(); saveProductAjax();">
            
            <div class="flex flex-col md:flex-row gap-6 mb-5">
                
                <div class="flex-1 space-y-4 order-2 md:order-1">
                    <div>
                        <label class="label-std">Tên sản phẩm <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="m_p_name" class="input-std font-medium" placeholder="Nhập tên sản phẩm..." required>
                    </div>

                    <div>
                        <label class="label-std">Phân loại</label>
                        <div class="flex gap-4 mt-1">
                            <label class="flex items-center gap-2 cursor-pointer p-2 border border-gray-200 rounded-lg hover:bg-blue-50 has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50 transition-all flex-1 justify-center">
                                <input type="radio" name="gender" value="nam" class="w-4 h-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                                <span class="text-sm font-semibold text-gray-700">Nam</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer p-2 border border-gray-200 rounded-lg hover:bg-pink-50 has-[:checked]:border-pink-500 has-[:checked]:bg-pink-50 transition-all flex-1 justify-center">
                                <input type="radio" name="gender" value="nu" class="w-4 h-4 text-pink-600 focus:ring-pink-500 border-gray-300">
                                <span class="text-sm font-semibold text-gray-700">Nữ</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer p-2 border border-gray-200 rounded-lg hover:bg-purple-50 has-[:checked]:border-purple-500 has-[:checked]:bg-purple-50 transition-all flex-1 justify-center">
                                <input type="radio" name="gender" value="unisex" checked class="w-4 h-4 text-purple-600 focus:ring-purple-500 border-gray-300">
                                <span class="text-sm font-semibold text-gray-700">Unisex</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="w-full md:w-32 flex-shrink-0 flex flex-col items-center gap-2 order-1 md:order-2">
                    <label class="block w-32 h-32 rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 hover:bg-indigo-50 hover:border-indigo-300 cursor-pointer flex flex-col items-center justify-center overflow-hidden relative group transition-all">
                        <div id="quick-preview-container" class="flex flex-col items-center justify-center w-full h-full">
                            <i data-lucide="image-plus" class="w-8 h-8 text-gray-400 group-hover:text-indigo-500 transition-colors"></i>
                            <span class="text-[10px] text-gray-500 mt-2 font-bold group-hover:text-indigo-600 uppercase">Chọn ảnh</span>
                        </div>
                        <input type="file" name="image" onchange="previewQuickImage(this)" class="absolute inset-0 opacity-0 cursor-pointer z-10" accept="image/*">
                    </label>
                    <p class="text-[10px] text-gray-400 text-center">Tối đa 2MB</p>
                </div>

            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label-std">Giá bán <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="text" name="price" id="m_p_price" class="input-std text-right font-bold text-indigo-600 pr-8" oninput="formatCurrency(this)" placeholder="0" required>
                        <span class="absolute right-3 top-2.5 text-xs font-bold text-gray-400">đ</span>
                    </div>
                </div>
                <div>
                    <label class="label-std">Tồn kho</label>
                    <input type="number" name="stock" class="input-std" value="0">
                </div>
                <div>
                    <label class="label-std">Size</label>
                    <input type="text" name="size" id="m_p_size" class="input-std" placeholder="S, M, L...">
                </div>
                <div>
                    <label class="label-std">Màu sắc</label>
                    <input type="text" name="color" id="m_p_color" class="input-std" placeholder="Trắng, Đen...">
                </div>
                <div class="col-span-2">
                    <label class="label-std">Chất liệu</label>
                    <input type="text" name="material" id="m_p_material" class="input-std" placeholder="Cotton, Kaki...">
                </div>
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-lg font-bold hover:bg-indigo-700 shadow-md mt-6 flex items-center justify-center gap-2 transition-all transform active:scale-[0.98]">
                <i data-lucide="check-circle" class="w-4 h-4"></i> Lưu Sản Phẩm
            </button>
        </form>
    </div>
</div>

<script>
    // 1. Khởi tạo Icon
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
    
    // Biến toàn cục
    let productIndex = 1;
    let activeProductRow = null; 

    // --- HÀM THÊM DÒNG MỚI (ĐÃ FIX LỖI InvalidStateError) ---
    function addProductBlock() {
        // Tìm dòng mẫu đầu tiên để copy
        const template = document.querySelector('.product-item');
        if (!template) return alert("Lỗi: Không tìm thấy dòng mẫu!");

        // Copy dòng mẫu
        const newBlock = template.cloneNode(true);
        
        // Cập nhật index cho name="products[index]..."
        newBlock.innerHTML = newBlock.innerHTML.replace(/products\[0\]/g, `products[${productIndex}]`);
        productIndex++;
        
        // --- FIX QUAN TRỌNG: RESET INPUT AN TOÀN ---
        newBlock.querySelectorAll('input').forEach(i => {
            if (i.type === 'file') {
                i.value = ""; // File chỉ được phép gán rỗng
            } else if(i.type === 'checkbox' || i.type === 'radio') {
                i.checked = false;
            } else if(i.classList.contains('qty')) {
                i.value = 1;
            } else if(i.classList.contains('discount')) {
                i.value = 0;
            } else {
                // Các ô text khác (Note, Price...)
                i.value = (i.name && i.name.includes('note')) ? '' : 0;
            }
        });

        // Reset Dropdown
        const select = newBlock.querySelector('select');
        if(select) select.selectedIndex = 0;

        // Reset Ảnh Mẫu (Cột trái)
        const imgTag = newBlock.querySelector('.product-img-display');
        const imgPlaceholder = newBlock.querySelector('.product-img-placeholder');
        if(imgTag && imgPlaceholder) {
            imgTag.src = '';
            imgTag.classList.add('hidden');
            imgPlaceholder.classList.remove('hidden');
        }

        // Reset File Đính Kèm (Cột phải)
        const filePreview = newBlock.querySelector('.file-preview');
        if(filePreview) {
            filePreview.innerHTML = `
                <i data-lucide="paperclip" class="text-blue-300 w-6 h-6 mb-1 group-hover:text-blue-500"></i>
                <span class="text-[9px] text-blue-400 font-bold uppercase">Upload</span>
                <span class="text-[8px] text-gray-400">(Nếu có)</span>
            `;
        }
        
        // Thêm vào danh sách
        document.getElementById('product-list').appendChild(newBlock);
        
        // Render lại icon
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    function removeRow(btn) {
        if(document.querySelectorAll('.product-item').length > 1) {
            btn.closest('.product-item').remove();
            calculateTotal();
        } else {
            alert("Không thể xóa dòng cuối cùng!");
        }
    }

    // --- CÁC HÀM TÍNH TOÁN ---
    function formatCurrency(input) {
        let value = input.value.replace(/[^0-9]/g, '');
        if (value) input.value = parseInt(value).toLocaleString('vi-VN');
    }
    
    function parseLocaleNumber(stringNumber) {
        if (!stringNumber) return 0;
        return parseFloat(stringNumber.toString().replace(/\./g, '')) || 0;
    }

    function updateProductInfo(select) {
        const option = select.options[select.selectedIndex];
        const row = select.closest('.product-item');
        
        // Giá
        let rawPrice = option.getAttribute('data-price') || 0;
        row.querySelector('.price').value = parseInt(rawPrice).toLocaleString('vi-VN');
        
        // Ảnh
        const imgUrl = option.getAttribute('data-image');
        const imgTag = row.querySelector('.product-img-display');
        const placeholder = row.querySelector('.product-img-placeholder');

        if (imgUrl && imgUrl !== '') {
            imgTag.src = imgUrl;
            imgTag.classList.remove('hidden');
            placeholder.classList.add('hidden');
        } else {
            imgTag.classList.add('hidden');
            imgTag.src = '';
            placeholder.classList.remove('hidden');
        }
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

    // --- LOGIC MODAL ---
    function toggleOrderModal() {
        document.getElementById('mainOrderModal').classList.toggle('hidden');
    }

    function toggleSubModal(id) {
        const subModal = document.getElementById(id);
        if (subModal.classList.contains('hidden')) {
            subModal.classList.remove('hidden');
        } else {
            subModal.classList.add('hidden');
        }
    }

    // Hàm mở modal thêm nhanh (Đảm bảo không bị lỗi undefined)
    function openQuickCreateModal() {
        const btn = event.target.closest('button'); 
        if(btn) activeProductRow = btn.closest('.product-item').querySelector('.product-select');

        // Reset form
        const form = document.getElementById('quick_product_form');
        if(form) form.reset();
        
        // Reset ảnh preview trong modal
        const preview = document.getElementById('quick-preview-container');
        if(preview) {
            preview.innerHTML = `
                <i data-lucide="image-plus" class="w-8 h-8 text-gray-400 group-hover:text-indigo-500 transition-colors"></i>
                <span class="text-[10px] text-gray-500 mt-2 font-bold group-hover:text-indigo-600 uppercase">Chọn ảnh</span>
            `;
        }
        toggleSubModal('productModal'); 
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    // Preview ảnh trong modal thêm nhanh
    function previewQuickImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('quick-preview-container').innerHTML = 
                    `<img src="${e.target.result}" class="w-full h-full object-cover rounded-lg">`;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Preview file đính kèm ở dòng sản phẩm
    function previewAttachment(input) {
        const previewBox = input.parentElement.querySelector('.file-preview');
        const file = input.files[0];
        if (file) {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewBox.innerHTML = `
                        <img src="${e.target.result}" class="w-full h-full object-cover rounded-md">
                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity">
                            <span class="text-white text-[8px] font-bold">Đổi</span>
                        </div>
                    `;
                }
                reader.readAsDataURL(file);
            } else {
                previewBox.innerHTML = `
                    <div class="flex flex-col items-center justify-center">
                        <i data-lucide="file-text" class="w-8 h-8 text-blue-600 mb-1"></i>
                        <span class="text-[8px] text-gray-700 font-medium line-clamp-1 px-1 break-all">${file.name.substring(0, 10)}...</span>
                    </div>
                `;
            }
        }
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    // --- AJAX: LƯU SẢN PHẨM NHANH ---
    function saveProductAjax() {
        const form = document.getElementById('quick_product_form');
        const name = document.getElementById('m_p_name').value.trim();
        const priceInput = document.getElementById('m_p_price').value;
        
        if (!name || !priceInput) return alert('Vui lòng nhập Tên và Giá sản phẩm!');

        const formData = new FormData(form);
        const rawPrice = parseLocaleNumber(priceInput);
        formData.set('price', rawPrice);

        const btn = form.querySelector('button[type="submit"]');
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i data-lucide="loader-2" class="animate-spin w-4 h-4"></i> Lưu...';

        fetch('{{ route("products.quick_store") }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: formData
        })
        .then(r => r.json())
        .then(res => {
            if(res.success) {
                const prod = res.data;
                const displayText = `${prod.name} - ${prod.size} (${prod.color})`;
                
                document.querySelectorAll('.product-select').forEach(sel => {
                    const opt = new Option(displayText, prod.id);
                    opt.setAttribute('data-price', prod.price);
                    opt.setAttribute('data-image', prod.image ? `{{ asset('') }}${prod.image}` : '');
                    sel.add(opt);
                });

                if(activeProductRow) {
                    activeProductRow.value = prod.id;
                    updateProductInfo(activeProductRow);
                }
                toggleSubModal('productModal');
            } else {
                alert('Lỗi: ' + res.message);
            }
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = originalText;
            if (typeof lucide !== 'undefined') lucide.createIcons();
        });
    }

    // --- AJAX: LƯU KHÁCH HÀNG ---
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

    // --- AJAX: LƯU ĐƠN HÀNG ---
    document.getElementById('orderForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = document.querySelector('button[type="submit"][form="orderForm"]');
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i data-lucide="loader-2" class="w-5 h-5 animate-spin"></i> Đang lưu...';

        let formData = new FormData(this);
        document.querySelectorAll('.price, .qty, #shipping-fee').forEach(input => {
            let name = input.getAttribute('name');
            let cleanValue = input.value.replace(/\./g, '');
            formData.set(name, cleanValue);
        });
        if(!document.getElementById('vat-toggle').checked) formData.delete('vat_check');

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
            }
        })
        .catch(err => {
            console.error(err);
            alert('Lỗi hệ thống!');
            btn.disabled = false;
            btn.innerHTML = originalText;
        });
    });
</script>
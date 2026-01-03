<div id="orderDetailModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" onclick="closeDetailModal()"></div>
    
    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col transform transition-all scale-100">
            
            <div class="px-6 py-4 border-b flex justify-between items-center bg-gray-50 rounded-t-2xl">
                <div>
                    <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                        <i data-lucide="file-text" class="w-5 h-5 text-blue-600"></i>
                        Chi Tiết Đơn Hàng <span id="d-order-id" class="text-blue-600">#...</span>
                    </h2>
                    <p class="text-xs text-gray-500 mt-1" id="d-order-date">...</p>
                </div>
                <button onclick="closeDetailModal()" class="p-2 text-gray-400 hover:text-red-500 transition-colors">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>

            <div class="p-6 overflow-y-auto custom-scrollbar flex-1">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    
                    <div class="md:col-span-1 space-y-6">
                        <div class="bg-blue-50/50 p-4 rounded-xl border border-blue-100">
                            <h3 class="text-xs font-bold text-blue-800 uppercase mb-3 flex items-center gap-2">
                                <i data-lucide="user" class="w-3 h-3"></i> Khách hàng
                            </h3>
                            <div class="space-y-2 text-sm">
                                <p class="font-bold text-gray-800" id="d-c-name">...</p>
                                <p class="text-gray-600 flex items-center gap-2"><i data-lucide="phone" class="w-3 h-3"></i> <span id="d-c-phone">...</span></p>
                                <p class="text-gray-600 flex items-start gap-2"><i data-lucide="map-pin" class="w-3 h-3 mt-1"></i> <span id="d-c-address">...</span></p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Trạng thái</label>
                                <span id="d-status" class="px-3 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-600">...</span>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Ngày giao hàng</label>
                                <p id="d-delivery" class="text-sm font-medium text-gray-800">...</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Ghi chú đơn</label>
                                <div id="d-note" class="text-sm text-gray-600 bg-gray-50 p-3 rounded-lg border border-gray-100 italic min-h-[60px]">...</div>
                            </div>
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <h3 class="text-xs font-bold text-gray-700 uppercase mb-3 flex items-center gap-2">
                            <i data-lucide="package" class="w-3 h-3"></i> Danh sách sản phẩm
                        </h3>
                        
                        <div class="border rounded-xl overflow-hidden mb-4">
                            <table class="w-full text-sm text-left">
                                <thead class="bg-gray-50 text-gray-500 font-semibold border-b">
                                    <tr>
                                        <th class="px-4 py-3">Sản phẩm</th>
                                        <th class="px-4 py-3 text-center">SL</th>
                                        <th class="px-4 py-3 text-right">Đơn giá</th>
                                        <th class="px-4 py-3 text-right">Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody id="d-items-list" class="divide-y divide-gray-100"></tbody>
                            </table>
                        </div>

                        <div class="flex justify-end">
                            <div class="w-64 space-y-2">
                                <div class="flex justify-between text-sm text-gray-600">
                                    <span>Tạm tính:</span><span id="d-subtotal" class="font-medium">0</span>
                                </div>
                                <div class="flex justify-between text-sm text-gray-600">
                                    <span>Phí vận chuyển:</span><span id="d-ship" class="font-medium">0</span>
                                </div>
                                <div class="flex justify-between text-sm text-gray-600">
                                    <span>Thuế VAT:</span><span id="d-vat" class="font-medium">0</span>
                                </div>
                                <div class="flex justify-between text-base font-bold text-blue-700 pt-2 border-t">
                                    <span>TỔNG CỘNG:</span><span id="d-total">0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="px-6 py-4 bg-gray-50 rounded-b-2xl border-t flex justify-between items-center">
                <div class="flex gap-3">
                    <a id="btn-print-order" href="#" target="_blank" class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 hover:text-blue-600 transition-all shadow-sm font-medium text-sm">
                        <i data-lucide="printer" class="w-4 h-4"></i> In Hóa Đơn
                    </a>
                    <a id="btn-export-pdf" href="#" class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 hover:text-red-600 transition-all shadow-sm font-medium text-sm">
                        <i data-lucide="file-down" class="w-4 h-4"></i> Xuất PDF
                    </a>
                </div>

                <button onclick="closeDetailModal()" class="px-6 py-2 bg-gray-800 text-white rounded-lg font-bold hover:bg-gray-700 transition-all text-sm shadow-md">
                    Đóng lại
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // --- LOGIC XỬ LÝ MODAL VIEW ---
    
    // 1. Hàm đóng Modal
    function closeDetailModal() {
        document.getElementById('orderDetailModal').classList.add('hidden');
        document.body.style.overflow = 'auto'; // Cho phép cuộn lại trang chính
    }

    // 2. Hàm định dạng tiền tệ (Helper)
    function formatMoney(amount) {
        return new Intl.NumberFormat('vi-VN').format(amount || 0) + ' đ';
    }

    // 3. Hàm Mở Modal & Load dữ liệu
    function openOrderDetailModal(orderId) {
        const modal = document.getElementById('orderDetailModal');
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden'; // Khóa cuộn trang chính
        
        // Cập nhật link in ấn
        document.getElementById('btn-print-order').href = `${appUrl}/admin/orders/${orderId}/print`;
        document.getElementById('btn-export-pdf').href = `${appUrl}/admin/orders/${orderId}/pdf`;
        
        // Reset dữ liệu cũ để tránh nhấp nháy
        document.getElementById('d-items-list').innerHTML = '<tr><td colspan="4" class="text-center py-4 text-gray-400"><i data-lucide="loader-2" class="w-6 h-6 animate-spin mx-auto mb-2"></i>Đang tải...</td></tr>';
        if (typeof lucide !== 'undefined') lucide.createIcons();

        // Gọi API
        fetch(`${appUrl}/admin/orders/${orderId}`)
            .then(res => res.json())
            .then(response => {
                if(response.success) {
                    const order = response.data;
                    const customer = order.customer || {};

                    // A. Fill thông tin chung
                    document.getElementById('d-order-id').innerText = '#' + order.id;
                    document.getElementById('d-order-date').innerText = new Date(order.created_at).toLocaleString('vi-VN');
                    
                    document.getElementById('d-c-name').innerText = customer.name || 'Khách lẻ';
                    document.getElementById('d-c-phone').innerText = customer.phone || '---';
                    document.getElementById('d-c-address').innerText = customer.address || '---';

                    document.getElementById('d-delivery').innerText = order.delivery_date ? new Date(order.delivery_date).toLocaleDateString('vi-VN') : '---';
                    document.getElementById('d-note').innerText = order.note || 'Không có ghi chú';
                    
                    // B. Badge trạng thái
                    const statusMap = {
                        'new': '<span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700">Mới tạo</span>',
                        'processing': '<span class="px-3 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-700">Đang xử lý</span>',
                        'done': '<span class="px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">Hoàn thành</span>',
                        'cancel': '<span class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">Đã hủy</span>',
                    };
                    document.getElementById('d-status').innerHTML = statusMap[order.status] || order.status;

                    // C. Render danh sách sản phẩm (CÓ THÊM SKU)
                    const tbody = document.getElementById('d-items-list');
                    tbody.innerHTML = ''; // Xóa loading

                    order.items.forEach(item => {
                        const product = item.product || {};
                        // Xử lý link ảnh
                        const imageSrc = product.image ? `${appUrl}/${product.image}` : 'https://via.placeholder.com/50?text=No+Img';
                        
                        // Lấy SKU (Mã sản phẩm) - MỚI THÊM
                        const sku = product.sku || '---';

                        // Xử lý file đính kèm
                        let attachmentHtml = '';
                        if(item.attachment) {
                            attachmentHtml = `
                                <a href="${appUrl}/${item.attachment}" target="_blank" class="text-[10px] flex items-center gap-1 text-blue-600 mt-1 hover:underline group">
                                    <i data-lucide="paperclip" class="w-3 h-3 group-hover:text-blue-800"></i> Xem file đính kèm
                                </a>`;
                        }

                        const html = `
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded border bg-white flex-shrink-0 flex items-center justify-center overflow-hidden relative">
                                            <img src="${imageSrc}" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <div class="font-bold text-gray-800 text-sm line-clamp-1">${product.name || 'Sản phẩm đã xóa'}</div>
                                            
                                            <div class="text-xs text-gray-500 mt-0.5 flex items-center gap-2">
                                                <span class="font-mono bg-gray-100 px-1 rounded border border-gray-200 text-gray-600 font-medium" title="Mã sản phẩm">${sku}</span>
                                                <span class="text-gray-300">|</span>
                                                <span>${product.size || '-'} / ${product.color || '-'}</span>
                                            </div>

                                            ${attachmentHtml}
                                            ${item.note ? `<div class="text-[10px] text-gray-500 italic mt-0.5 bg-yellow-50 px-1 rounded border border-yellow-100 inline-block">Note: ${item.note}</div>` : ''}
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center font-medium">${item.quantity}</td>
                                <td class="px-4 py-3 text-right text-gray-600 text-xs">${formatMoney(item.price)}</td>
                                <td class="px-4 py-3 text-right font-bold text-gray-800 text-sm">${formatMoney(item.total_price)}</td>
                            </tr>
                        `;
                        tbody.insertAdjacentHTML('beforeend', html);
                    });

                    // D. Fill Tổng tiền
                    document.getElementById('d-subtotal').innerText = formatMoney(order.subtotal);
                    document.getElementById('d-ship').innerText = formatMoney(order.shipping_fee);
                    document.getElementById('d-vat').innerText = formatMoney(order.vat_amount);
                    document.getElementById('d-total').innerText = formatMoney(order.total_amount);

                    // Re-render icons
                    if (typeof lucide !== 'undefined') lucide.createIcons();
                } else {
                    alert('Không lấy được thông tin đơn hàng!');
                    closeDetailModal();
                }
            })
            .catch(err => {
                console.error(err);
                alert('Lỗi kết nối hệ thống!');
                closeDetailModal();
            });
    }
</script>
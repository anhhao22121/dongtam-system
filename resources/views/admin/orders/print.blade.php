<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hóa đơn #{{ $order->id }}</title>
    <style>
        :root {
            --primary-color: #2563eb;
            --text-color: #333;
            --border-color: #e2e8f0;
        }
        body { 
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px; 
            color: var(--text-color);
            line-height: 1.4;
            margin: 0; padding: 0;
        }
        .container { width: 100%; max-width: 800px; margin: 0 auto; }
        
        /* Tables */
        table { width: 100%; border-collapse: collapse; }
        td, th { vertical-align: top; padding: 8px; }
        
        /* Header */
        .company-name { font-size: 18px; font-weight: bold; color: var(--primary-color); text-transform: uppercase; margin-bottom: 5px; }
        .invoice-title { font-size: 24px; font-weight: bold; text-transform: uppercase; text-align: right; }
        .invoice-meta { text-align: right; color: #64748b; font-size: 11px; }
        .payment-status { display: inline-block; border: 1px solid var(--primary-color); color: var(--primary-color); padding: 2px 6px; font-size: 9px; border-radius: 4px; margin-top: 5px; }

        /* Info Box */
        .box-info { background: #f8fafc; border: 1px solid var(--border-color); border-radius: 8px; padding: 15px; margin-bottom: 20px; }
        .box-title { display: block; font-weight: bold; text-transform: uppercase; font-size: 10px; color: #64748b; border-bottom: 1px solid #cbd5e1; padding-bottom: 3px; margin-bottom: 5px; }
        
        /* Item Table */
        .item-table { margin-top: 10px; border: 1px solid var(--border-color); }
        .item-table th { background: var(--primary-color); color: #fff; text-align: left; text-transform: uppercase; font-size: 11px; }
        .item-table td { border-bottom: 1px solid var(--border-color); }
        .item-table tr:last-child td { border-bottom: none; }
        
        /* Utils */
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        .text-sm { font-size: 10px; color: #64748b; }
        
        /* Total Section */
        .total-section td { padding: 4px 8px; text-align: right; }
        .grand-total { font-size: 15px; font-weight: bold; color: var(--primary-color); border-top: 1px solid var(--border-color); padding-top: 10px; }
        
        /* Signature & Footer */
        .signature-section { margin-top: 40px; page-break-inside: avoid; }
        .signature-box { text-align: center; width: 50%; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #94a3b8; border-top: 1px dashed var(--border-color); padding-top: 10px; }

        /* Print Settings */
        @media print {
            body { -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    
    <div class="container">
        
        <table>
            <tr>
                <td width="60%">
                    <div class="company-name">ĐỒNG TÂM SYSTEM</div>
                    <div>ĐC: Hóc Môn, TP.HCM</div>
                    <div>SĐT: 0908.520.112</div>
                    <div>Email: contact@dongtam.vn</div>
                </td>
                <td width="40%">
                    <div class="invoice-title">HÓA ĐƠN BÁN HÀNG</div>
                    <div class="invoice-meta">Mã đơn: <strong style="color: #333">#{{ $order->id }}</strong></div>
                    <div class="invoice-meta">Ngày: {{ $order->created_at->format('d/m/Y H:i') }}</div>
                    <div class="text-right">
                        <span class="payment-status">Thanh toán tiền mặt</span>
                    </div>
                </td>
            </tr>
        </table>

        <div class="box-info">
            <table style="margin: 0;">
                <tr>
                    <td width="50%" style="padding-right: 20px; border-right: 1px dashed #cbd5e1;">
                        <span class="box-title">NGƯỜI MUA HÀNG</span>
                        <div class="font-bold" style="font-size: 13px;">{{ $order->customer->name ?? 'Khách lẻ' }}</div>
                        <div>SĐT: {{ $order->customer->phone ?? '---' }}</div>
                        <div>Đ/C: {{ $order->customer->address ?? '---' }}</div>
                    </td>
                    <td width="50%" style="padding-left: 20px;">
                        <span class="box-title">GHI CHÚ</span>
                        <div style="font-style: italic; color: #666;">
                            {{ $order->note ? $order->note : 'Không có ghi chú thêm.' }}
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <table class="item-table">
            <thead>
                <tr>
                    <th class="text-center" width="5%">STT</th>
                    <th width="45%">Sản phẩm</th>
                    <th class="text-center" width="10%">SL</th>
                    <th class="text-right" width="20%">Đơn giá</th>
                    <th class="text-right" width="20%">Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        <div class="font-bold">{{ $item->product->name }}</div>
                        <div class="text-sm">
                            {{ $item->product->size }} / {{ $item->product->color }}
                            @if($item->note) - Note: {{ $item->note }} @endif
                        </div>
                    </td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">{{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="text-right font-bold">{{ number_format($item->total_price, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <table style="margin-top: 15px;">
            <tr>
                <td width="60%"></td>
                <td width="40%">
                    <table class="total-section">
                        <tr>
                            <td>Tạm tính:</td>
                            <td class="font-bold">{{ number_format($order->subtotal, 0, ',', '.') }} đ</td>
                        </tr>
                        @if($order->shipping_fee > 0)
                        <tr>
                            <td>Phí vận chuyển:</td>
                            <td>{{ number_format($order->shipping_fee, 0, ',', '.') }} đ</td>
                        </tr>
                        @endif
                        @if($order->vat_amount > 0)
                        <tr>
                            <td>Thuế VAT:</td>
                            <td>{{ number_format($order->vat_amount, 0, ',', '.') }} đ</td>
                        </tr>
                        @endif
                        <tr>
                            <td colspan="2" class="text-right">
                                <div class="grand-total">
                                    TỔNG CỘNG: {{ number_format($order->total_amount, 0, ',', '.') }} đ
                                </div>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <table class="signature-section">
            <tr>
                <td class="signature-box">
                    <div class="font-bold">Người lập phiếu</div>
                    <div style="margin-top: 60px; font-size: 11px;">(Ký, họ tên)</div>
                </td>
                <td class="signature-box">
                    <div class="font-bold">Người nhận hàng</div>
                    <div style="margin-top: 60px; font-size: 11px;">(Ký, họ tên)</div>
                </td>
            </tr>
        </table>

        <div class="footer">
            Cảm ơn quý khách đã tin tưởng Đồng Tâm System! <br>
            Vui lòng kiểm tra kỹ hàng hóa trước khi rời khỏi cửa hàng.
        </div>

    </div>

    <script>
        window.onload = function() { window.print(); };
        window.onafterprint = function() { window.close(); };
        
        // Fallback cho trình duyệt cũ
        (function() {
            var afterPrint = function() { window.close(); };
            if (window.matchMedia) {
                var mediaQueryList = window.matchMedia('print');
                mediaQueryList.addListener(function(mql) {
                    if (!mql.matches) { afterPrint(); }
                });
            }
        }());
    </script>
</body>
</html>
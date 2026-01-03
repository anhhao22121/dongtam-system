<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hóa đơn #{{ $order->id }}</title>
    <style>
        :root { --primary: #004085; --border: #dee2e6; }
        body { font-family: 'Times New Roman', serif; font-size: 11pt; margin: 0; padding: 20px; background: #f0f0f0; }
        .container { max-width: 800px; margin: 0 auto; background: #fff; padding: 40px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; vertical-align: top; }
        .header { border-bottom: 2px solid var(--primary); margin-bottom: 20px; padding-bottom: 20px; }
        .title { font-size: 24pt; font-weight: bold; color: var(--primary); text-align: right; text-transform: uppercase; }
        .info-box { border: 1px solid var(--border); padding: 10px; background: #f8f9fa; margin-bottom: 20px; }
        .item-table th { background: var(--primary); color: #fff; text-align: left; text-transform: uppercase; font-size: 10pt; }
        .item-table td { border-bottom: 1px solid var(--border); }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        .grand-total { border-top: 2px solid var(--primary); font-size: 13pt; color: var(--primary); font-weight: bold; padding-top: 10px; }
        @media print { body { background: #fff; padding: 0; } .container { box-shadow: none; padding: 0; } }
    </style>
</head>
<body>
    <div class="container">
        <table class="header">
            <tr>
                <td width="60%">
                    <h1 style="margin:0; color:var(--primary); font-size:20pt;">ĐỒNG TÂM SYSTEM</h1>
                    <p style="margin:5px 0;">ĐC: Hóc Môn, TP.HCM | Hotline: 0908.520.112</p>
                </td>
                <td width="40%" class="text-right">
                    <div class="title">HÓA ĐƠN</div>
                    <div>Mã đơn: <strong>#{{ $order->id }}</strong></div>
                    <div>Ngày: {{ $order->created_at->format('d/m/Y H:i') }}</div>
                </td>
            </tr>
        </table>

        <div class="info-box">
            <p><strong>Khách hàng:</strong> {{ $order->customer->name ?? 'Khách lẻ' }} ({{ $order->customer->phone ?? '' }})</p>
            <p><strong>Địa chỉ:</strong> {{ $order->customer->address ?? '---' }}</p>
            <p><strong>Ghi chú:</strong> {{ $order->note ?? '' }}</p>
        </div>

        <table class="item-table">
            <thead>
                <tr>
                    <th class="text-center" width="5%">STT</th>
                    <th width="15%">Mã SP</th> <th width="40%">Tên Sản Phẩm</th>
                    <th class="text-center" width="10%">SL</th>
                    <th class="text-right" width="15%">Đơn Giá</th>
                    <th class="text-right" width="15%">Thành Tiền</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $i => $item)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $item->product->sku ?? '---' }}</td> <td>
                        <div class="font-bold">{{ $item->product->name }}</div>
                        <div style="font-size:9pt; color:#666;">{{ $item->product->color }} | {{ $item->product->size }}</div>
                    </td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">{{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="text-right font-bold">{{ number_format($item->total_price, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <table style="margin-top:20px;">
            <tr>
                <td width="60%"></td>
                <td width="40%">
                    <table>
                        <tr><td class="text-right">Cộng tiền hàng:</td><td class="text-right font-bold">{{ number_format($order->subtotal, 0, ',', '.') }} đ</td></tr>
                        @if($order->shipping_fee > 0) <tr><td class="text-right">Phí vận chuyển:</td><td class="text-right">{{ number_format($order->shipping_fee, 0, ',', '.') }} đ</td></tr> @endif
                        @if($order->vat_amount > 0) <tr><td class="text-right">Thuế VAT:</td><td class="text-right">{{ number_format($order->vat_amount, 0, ',', '.') }} đ</td></tr> @endif
                        <tr><td colspan="2" class="text-right grand-total">TỔNG: {{ number_format($order->total_amount, 0, ',', '.') }} đ</td></tr>
                    </table>
                </td>
            </tr>
        </table>

        <div style="margin-top:50px; display:flex; justify-content:space-between; text-align:center;">
            <div style="width:40%"><strong>Người Mua Hàng</strong><br><i>(Ký tên)</i></div>
            <div style="width:40%"><strong>Người Lập Phiếu</strong><br><i>(Ký tên)</i></div>
        </div>
        
        <div style="margin-top:40px; text-align:center; font-size:9pt; border-top:1px solid var(--border); padding-top:10px;">Cảm ơn quý khách đã ủng hộ!</div>
    </div>

    <script>
        window.onload = function() { window.print(); };
        window.onafterprint = function() { if(window.opener) window.close(); };
    </script>
</body>
</html>
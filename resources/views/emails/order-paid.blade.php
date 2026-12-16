<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác nhận thanh toán đơn hàng #{{ $order->order_code }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f4f5;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#18181b;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f4f4f5;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;width:100%;background-color:#ffffff;border:1px solid #e4e4e7;border-radius:8px;overflow:hidden;">
                    <!-- Dark Brand Header -->
                    <tr>
                        <td style="background-color:#181512;padding:28px 32px;border-bottom:3px solid #c89b3c;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td>
                                        <div style="font-size:18px;font-weight:800;letter-spacing:0.08em;color:#ffffff;text-transform:uppercase;">
                                            CROWN OF ASH
                                        </div>
                                        <div style="font-size:11px;font-weight:600;letter-spacing:0.16em;color:#c89b3c;text-transform:uppercase;margin-top:3px;">
                                            Official Merch Store
                                        </div>
                                    </td>
                                    <td align="right" valign="middle">
                                        <span style="display:inline-block;padding:6px 12px;background-color:#065f46;color:#ecfdf5;font-size:11px;font-weight:700;border-radius:999px;letter-spacing:0.04em;">
                                            ĐÃ THANH TOÁN
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Greeting & Order Meta -->
                    <tr>
                        <td style="padding:28px 32px 18px;">
                            <h1 style="margin:0 0 10px;font-size:20px;line-height:1.3;color:#111111;">
                                Cảm ơn {{ $order->customer_name }}, đơn hàng của bạn đã được xác nhận!
                            </h1>
                            <p style="margin:0;font-size:14px;line-height:1.6;color:#52525b;">
                                Chúng tôi đã nhận đủ thanh toán chuyển khoản cho đơn hàng
                                <strong style="color:#111111;">#{{ $order->order_code }}</strong>.
                                Đội ngũ kho tại Hà Nội đang tiến hành đóng gói và sẽ gửi hàng tới địa chỉ bạn đã đăng ký.
                            </p>
                        </td>
                    </tr>

                    <!-- Transaction Info Strip -->
                    <tr>
                        <td style="padding:0 32px 22px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#fafafa;border:1px solid #e4e4e7;border-radius:6px;">
                                <tr>
                                    <td style="padding:14px 16px;font-size:12.5px;color:#52525b;width:50%;border-right:1px solid #e4e4e7;">
                                        <div style="font-size:11px;text-transform:uppercase;letter-spacing:0.05em;color:#71717a;">Mã đơn hàng</div>
                                        <div style="font-weight:700;color:#111111;margin-top:3px;">{{ $order->order_code }}</div>
                                        <div style="font-size:11px;text-transform:uppercase;letter-spacing:0.05em;color:#71717a;margin-top:10px;">Thời gian xác nhận</div>
                                        <div style="font-weight:600;color:#111111;margin-top:3px;">{{ ($order->paid_at ?? now())->timezone('Asia/Ho_Chi_Minh')->format('H:i:s d/m/Y') }}</div>
                                    </td>
                                    <td style="padding:14px 16px;font-size:12.5px;color:#52525b;width:50%;">
                                        <div style="font-size:11px;text-transform:uppercase;letter-spacing:0.05em;color:#71717a;">Cổng thanh toán</div>
                                        <div style="font-weight:700;color:#111111;margin-top:3px;">SePay VietQR ({{ $order->sepay_gateway ?: config('sepay.bank', 'MBBank') }})</div>
                                        <div style="font-size:11px;text-transform:uppercase;letter-spacing:0.05em;color:#71717a;margin-top:10px;">Mã tham chiếu</div>
                                        <div style="font-weight:600;color:#047857;margin-top:3px;">{{ $order->sepay_reference_code ?: 'ADMIN-CONFIRMED' }}</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Line Items Table -->
                    <tr>
                        <td style="padding:0 32px 20px;">
                            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#71717a;margin-bottom:10px;">
                                Chi tiết sản phẩm
                            </div>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
                                <thead>
                                    <tr style="border-bottom:2px solid #18181b;">
                                        <th align="left" style="padding:8px 0;font-size:12px;color:#52525b;">Sản phẩm</th>
                                        <th align="center" style="padding:8px 8px;font-size:12px;color:#52525b;">SL</th>
                                        <th align="right" style="padding:8px 0;font-size:12px;color:#52525b;">Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach (($order->items ?? []) as $item)
                                        @php
                                            $lineSubtotal = (int) ($item['subtotal'] ?? ((int) ($item['unit_price'] ?? 0) * (int) ($item['qty'] ?? 1)));
                                        @endphp
                                        <tr style="border-bottom:1px solid #f4f4f5;">
                                            <td style="padding:12px 0;font-size:13.5px;color:#111111;">
                                                <div style="font-weight:600;">{{ $item['name'] ?? ($item['sku'] ?? 'Sản phẩm') }}</div>
                                                @if (!empty($item['variant']))
                                                    <div style="font-size:12px;color:#71717a;margin-top:2px;">{{ $item['variant'] }}</div>
                                                @endif
                                            </td>
                                            <td align="center" style="padding:12px 8px;font-size:13px;color:#3f3f46;font-weight:600;">
                                                ×{{ (int) ($item['qty'] ?? 1) }}
                                            </td>
                                            <td align="right" style="padding:12px 0;font-size:13.5px;color:#111111;font-weight:600;white-space:nowrap;">
                                                {{ number_format($lineSubtotal, 0, ',', '.') }}₫
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <!-- Totals -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-top:14px;">
                                <tr>
                                    <td style="padding:4px 0;font-size:13px;color:#52525b;">Tạm tính</td>
                                    <td align="right" style="padding:4px 0;font-size:13px;color:#111111;font-weight:600;">
                                        {{ number_format($subtotalVnd, 0, ',', '.') }}₫
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:4px 0;font-size:13px;color:#52525b;">Phí vận chuyển</td>
                                    <td align="right" style="padding:4px 0;font-size:13px;color:{{ $shippingFeeVnd === 0 ? '#047857' : '#111111' }};font-weight:600;">
                                        {{ $shippingFeeVnd === 0 ? 'Miễn phí' : number_format($shippingFeeVnd, 0, ',', '.') . '₫' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 0 0;border-top:1px solid #e4e4e7;font-size:15px;font-weight:700;color:#111111;">
                                        Tổng đã thanh toán
                                    </td>
                                    <td align="right" style="padding:12px 0 0;border-top:1px solid #e4e4e7;font-size:18px;font-weight:800;color:#111111;">
                                        {{ number_format($order->total_vnd, 0, ',', '.') }}₫
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Shipping Details -->
                    <tr>
                        <td style="padding:0 32px 28px;">
                            <div style="background-color:#fafafa;border:1px solid #e4e4e7;border-radius:6px;padding:16px;">
                                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#71717a;margin-bottom:6px;">
                                    Thông tin giao hàng
                                </div>
                                <div style="font-size:13.5px;font-weight:600;color:#111111;">{{ $order->customer_name }}</div>
                                <div style="font-size:13px;color:#52525b;margin-top:3px;">SĐT: {{ $order->phone }}</div>
                                <div style="font-size:13px;color:#52525b;margin-top:2px;">Địa chỉ: {{ $order->address }}</div>
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

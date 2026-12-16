<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Phản hồi khách hàng</title>
</head>
<body style="margin:0;padding:24px;background-color:#f4f4f5;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;color:#18181b;">
    <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;width:100%;margin:0 auto;background:#ffffff;border:1px solid #e4e4e7;border-radius:8px;overflow:hidden;">
        <tr>
            <td style="background:#111111;color:#ffffff;padding:20px 28px;border-bottom:3px solid #c89b3c;">
                <div style="font-size:16px;font-weight:800;letter-spacing:0.08em;text-transform:uppercase;">CROWN OF ASH MERCH</div>
                <div style="font-size:12px;color:#d4d4d8;margin-top:4px;">Phản hồi mới từ khách hàng</div>
            </td>
        </tr>
        <tr>
            <td style="padding:24px 28px;font-size:14px;line-height:1.6;">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-bottom:18px;background:#fafafa;border:1px solid #e4e4e7;border-radius:6px;">
                    <tr>
                        <td style="padding:12px 16px;font-size:13px;">
                            <div><strong>Khách hàng:</strong> {{ $feedback['name'] ?: 'Không ghi tên' }}</div>
                            <div><strong>Email:</strong> {{ $feedback['email'] }}</div>
                            @if (!empty($feedback['order_code']))
                                <div><strong>Mã đơn hàng:</strong> {{ $feedback['order_code'] }}</div>
                            @endif
                            @if (!empty($feedback['product']))
                                <div><strong>Sản phẩm:</strong> {{ $feedback['product'] }}</div>
                            @endif
                        </td>
                    </tr>
                </table>

                <div style="font-size:12px;text-transform:uppercase;letter-spacing:0.05em;color:#71717a;font-weight:700;">Tiêu đề</div>
                <div style="font-size:15px;font-weight:700;color:#111111;margin:4px 0 14px;">{{ $feedback['subject'] }}</div>

                <div style="font-size:12px;text-transform:uppercase;letter-spacing:0.05em;color:#71717a;font-weight:700;">Nội dung phản hồi</div>
                <div style="margin-top:6px;white-space:pre-line;color:#27272a;background:#fafafa;border:1px solid #ececec;padding:14px;border-radius:6px;">{{ $feedback['message'] }}</div>
            </td>
        </tr>
    </table>
</body>
</html>

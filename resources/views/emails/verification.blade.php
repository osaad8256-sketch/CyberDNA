<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>كود التحقق - CyberDNA</title>
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background: #f5f7fa;
            padding: 40px 0;
        }
        .container {
            max-width: 500px;
            margin: 0 auto;
            background: #fff;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 8px 40px rgba(0,0,0,0.06);
            text-align: center;
        }
        .logo {
            font-size: 28px;
            font-weight: 900;
            color: #c0392b;
        }
        .code {
            font-size: 42px;
            font-weight: 900;
            color: #c0392b;
            background: #f8f6f4;
            padding: 15px 30px;
            border-radius: 16px;
            display: inline-block;
            letter-spacing: 8px;
            margin: 20px 0;
        }
        .footer {
            color: #aaa;
            font-size: 12px;
            margin-top: 30px;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">🛡️ CyberDNA</div>
        <h2 style="color: #2d2d2d; margin-top: 10px;">🔐 كود التحقق</h2>
        <p style="color: #666;">مرحباً {{ $user->name }},</p>
        <p style="color: #888;">استخدم الكود التالي لتأكيد حسابك:</p>

        <div class="code">{{ $code }}</div>

        <p style="color: #888; font-size: 14px;">
            هذا الكود صالح لمدة <strong>10 دقائق</strong>.
        </p>
        <p style="color: #aaa; font-size: 13px;">
            إذا لم تطلب هذا الكود، يرجى تجاهل هذا البريد.
        </p>
        <div class="footer">
            © 2024 CyberDNA. جميع الحقوق محفوظة
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7ff;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #e1e7ff;
        }
        .header {
            background-color: #4f46e5;
            color: #ffffff;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            letter-spacing: 1px;
        }
        .content {
            padding: 30px;
            line-height: 1.8;
            color: #374151;
            text-align: right;
        }
        .content h2 {
            color: #111827;
            font-size: 20px;
        }
        .service-badge {
            display: inline-block;
            background-color: #eef2ff;
            color: #4f46e5;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            margin: 10px 0;
        }
        .footer {
            background-color: #f9fafb;
            padding: 20px;
            text-align: center;
            font-size: 14px;
            color: #6b7280;
            border-top: 1px solid #edf2f7;
        }
        .signature {
            margin-top: 20px;
            font-weight: bold;
            color: #4f46e5;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>ARCHPRO</h1>
            <p>للاستشارات الهندسية والتصميم</p>
        </div>

        <div class="content">
            <h2>أهلاً بك، {{ $data['name'] }} ✨</h2>
            <p>يسعدنا إبلاغك بأننا استلمنا طلبك بنجاح. نحن في <strong>ArchPro</strong> نقدر ثقتك في اختيارنا لتنفيذ رؤيتك الهندسية.</p>

            <p>تفاصيل الطلب المستلم:</p>
            <div class="service-badge">
                الخدمة: {{ $data['service'] }}
            </div>

            <p>يقوم فريقنا حالياً بمراجعة البيانات التي زودتنا بها، وسنقوم بالتواصل معك عبر رقم الجوال المرفق ({{ $data['phone'] }}) خلال أقرب وقت ممكن لمناقشة الخطوات القادمة.</p>
        </div>

        <div class="footer">
            <p>تم إرسال هذا الإيميل تلقائياً لتأكيد حجزك.</p>
            <div class="signature">
                المهندسة فرح بدر <br>
                مؤسس منصة ArchPro
            </div>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ceaser QR Code</title>
    <style>
        @page {
            size: 49mm 23mm landscape;
            margin: 0mm;
        }

        body {
            width: 49mm;
            height: 23mm;
            margin: 0;
            padding: 0;
            font-family: 'DejaVu Sans', 'Cairo', Arial, sans-serif;
            background-color: #fff;
            color: #2d3748;
            direction: rtl;
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .qr-code-wrapper {
            width: 100%;
            height: 100%;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .product-name {
            font-size: 4mm;
            font-weight: bold;
            margin-bottom: 1mm;
            white-space: nowrap;
        }

        .qr-code {
            width: 42mm;
            height: 10mm;
        }

        .qr-code img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .code-text {
            font-size: 4mm;
            margin-top: 1mm;
            font-family: monospace;
            background-color: #f7fafc;
            padding: 1mm 2mm;
            border-radius: 1mm;
            display: inline-block;
        }

        .footer {
            font-size: 3mm;
            color: #666;
            margin-top: 0.5mm;
        }
    </style>
</head>

<body>
    <div class="qr-code-wrapper">
        <div class="product-name">
            @if(isset($QrCode->product))
                {{ $QrCode->product->name }}
            @elseif(isset($QrCode->category))
                التصنيف: {{ $QrCode->category->name }}
            @else
                لا يوجد اسم مرتبط
            @endif
        </div>

        <div style="margin: auto" class="qr-code text-center">
            <img style="margin: auto" src="{{ $qrCodeUrl }}" alt="Bar Code">
        </div>

        <div class="code-text">
            {{ $QrCode->code }}
        </div>

        <div class="footer">
            Points: {{ $QrCode->points }} | {{ $QrCode->created_at->format('Y-m-d') }}
        </div>
    </div>
</body>

</html>

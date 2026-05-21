<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Bar Codes - {{ $productName }}</title>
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
            font-family: 'DejaVu Sans', 'Cairo', sans-serif;
            direction: rtl;
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .qr-container {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 0;
            margin: 0;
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
            background: #f5f5f5;
            padding: 1mm 2mm;
            border-radius: 1mm;
        }

        .points-text {
            font-size: 3mm;
            color: #666;
            margin-top: 0.5mm;
        }
    </style>
</head>

<body>
    @foreach ($qrcodes as $data)
        <div class="qr-container">
            <div style="margin: auto" class="qr-code text-center">
                <img style="margin: auto" src="{{ $data['qrCodeBase64'] }}" alt="QR Code">
            </div>
            <div class="code-text">
                {{ $data['QrCode']->code }}
            </div>
            <div class="points-text">
                Points: {{ $data['QrCode']->points }}
            </div>
        </div>

        @if (!$loop->last)
            <div style="page-break-after: always;"></div>
        @endif
    @endforeach
</body>

</html>

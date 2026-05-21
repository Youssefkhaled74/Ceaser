<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $category->getTranslation('name', app()->getLocale()) }} - Bar Codes</title>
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
            font-family: 'Cairo', Arial, sans-serif;
            direction: {{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }};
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
            margin-top: 1mm;
            font-size: 4mm;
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

        .header {
            display: none; /* Hide header in this label format */
        }
    </style>
</head>

<body>
    @foreach ($qrcodes as $data)
        <div class="qr-container">
            <div class="product-name">
                {{ $data['QrCode']->product->getTranslation('name', app()->getLocale()) }}
            </div>
            <div style="margin: auto" class="qr-code text-center">
                <img  style="margin: auto" src="{{ $data['qrCodeBase64'] }}" alt="QR Code">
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

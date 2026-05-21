<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>QR Codes - {{ $category->name ?? 'Labels' }}</title>
    <style>
        @page {
            size: 49mm 23mm landscape;
            margin: 0;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        .label {
            width: 49mm;
            height: 23mm;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            page-break-after: always;
            box-sizing: border-box;
            text-align: center;
        }

        .qr-code {
            max-width: 40mm;
            max-height: 15mm;
            margin: 0 auto 2mm;
        }

        .qr-code img {
            width: 100%;
            height: auto;
        }

        .code-text {
            font-size: 10pt;
            line-height: 1;
            white-space: nowrap;
        }

        .points-text {
            font-size: 8pt;
            color: #555;
        }
    </style>
</head>
<body>

@foreach($qrcodes as $data)
    <div class="label">
        <div style="margin: auto" class="qr-code text-center">
            <img style="margin: auto" src="{{ $data['qrCodeBase64'] }}" alt="QR Code">
        </div>
        <div class="code-text">{{ $data['QrCode']->code }}</div>
        <div class="points-text">Points: {{ $data['QrCode']->points }}</div>
    </div>
@endforeach

</body>
</html>

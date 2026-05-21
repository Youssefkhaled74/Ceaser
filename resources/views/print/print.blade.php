<!DOCTYPE html>
<html>
<head>
    <title>QR Codes - {{ $category->name }}</title>
    <style>
        @page {
            size: 49mm 23mm landscape;
            margin: 0;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: sans-serif;
        }

        .qr-label {
            width: 49mm;
            height: 23mm;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            page-break-after: always;
        }

        .qr-label img {
            width: 40mm;
            height: auto;
        }

        .qr-label p {
            font-size: 7pt;
            margin: 1mm 0 0;
            text-align: center;
            word-break: break-word;
        }
    </style>
</head>
<body>
    @foreach($qrcodes as $item)
        <div style="margin: auto" class="qr-label text-center">
            <img style="margin: auto" src="{{ $item['qrCodeBase64'] }}" alt="QR Code">
            <p>{{ $item['QrCode']->code }}</p>
        </div>
    @endforeach
</body>
</html>

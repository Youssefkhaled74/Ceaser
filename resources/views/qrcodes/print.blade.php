<!DOCTYPE html>
<html>
<head>
    <title>طباعة QR Codes</title>
    <style>
        @media print {
            @page { size: 49mm 23mm landscape; margin: 0; }
            body { margin: 0; padding: 0; }
            .qr-item { 
                width: 49mm; height: 23mm; 
                display: flex; flex-direction: column;
                align-items: center; justify-content: center;
                page-break-inside: avoid;
            }
            .qr-code { height: 15mm; }
        }
        button { padding: 10px 20px; margin: 20px; }
    </style>
</head>
<body>
    <button onclick="window.print()">اطبع QR Codes</button>
    
    @foreach($qrcodes as $item)
    <div class="qr-item">
        <img src="{{ $item['qrCodeBase64'] }}" class="qr-code">
        <div>{{ $item['QrCode']->code }}</div>
    </div>
    @endforeach

    <script>window.onload = function() { window.print(); }</script>
</body>
</html>
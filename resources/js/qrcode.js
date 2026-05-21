import QRCode from 'qrcode';

window.generateQRCode = function (text, elementId) {
    const element = document.getElementById(elementId);
    if (element) {
        QRCode.toCanvas(element, text, function (error) {
            if (error) console.error(error);
        });
    }
};

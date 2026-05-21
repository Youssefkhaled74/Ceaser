<?php

namespace App\Http\Controllers;

use App\Models\QRCode;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Picqer\Barcode\BarcodeGeneratorSVG;   // SVG generator (no Imagick)
use App\Models\Category;
use App\Models\QRCodeBatch;
use Illuminate\Support\Str;

class PrintController extends Controller
{

    public function printBarcodeIdold($id)
    {
        $QrCode = QRCode::findOrFail($id);

        $svg       = (new BarcodeGeneratorSVG())->getBarcode($QrCode->code, BarcodeGeneratorSVG::TYPE_CODE_128);
        $barcodeBase64 = 'data:image/svg+xml;base64,' . base64_encode($svg);

        $pdf = PDF::loadView('print.barcodeForOne', [
            'QrCode'        => $QrCode,
            'barcodeBase64' => $barcodeBase64,
        ]);

        return $pdf->stream('barcode.pdf');
    }

    public function printBarcodeId($id)
    {
        $QrCode = QRCode::with('product')->findOrFail($id);

        $svg         = (new \Picqer\Barcode\BarcodeGeneratorSVG())
            ->getBarcode($QrCode->code, \Picqer\Barcode\BarcodeGeneratorSVG::TYPE_CODE_128);
        $qrCodeUrl   = 'data:image/svg+xml;base64,' . base64_encode($svg);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('print.barcodeForOne', [
            'QrCode'    => $QrCode,
            'qrCodeUrl' => $qrCodeUrl,
        ])
            ->setPaper([0, 0, 49 * 2.83465, 23 * 2.83465], 'landscape')
            ->setOptions([
                'defaultFont'             => 'Cairo',
                'isHtml5ParserEnabled'    => true,
                'isPhpEnabled'            => true,
                'isRemoteEnabled'         => true,
                'isFontSubsettingEnabled' => true,
                'charset'                 => 'UTF-8',
                'isUnicodeEnabled'        => true,
            ]);

        return $pdf->stream('qrcode.pdf');
    }



    public function printBarcode($points)
    {
        $QrCodes = QRCode::where('points', $points)->where('status', 0)->get();

        if ($QrCodes->isEmpty()) {
            return response()->json(['message' => 'No QR Codes found for the provided points.'], 404);
        }

        $generator = new BarcodeGeneratorSVG();
        $qrcodes   = [];

        foreach ($QrCodes as $QrCode) {
            $svg            = $generator->getBarcode($QrCode->code, $generator::TYPE_CODE_128);
            $qrCodeBase64   = 'data:image/svg+xml;base64,' . base64_encode($svg);
            $qrcodes[] = [
                'QrCode'        => $QrCode,
                'qrCodeBase64'  => $qrCodeBase64,
            ];
        }

        $pdf = PDF::loadView('print.barcode', ['qrcodes' => $qrcodes])
            ->setPaper([0, 0, 49 * 2.83465, 23 * 2.83465], 'landscape');

        return $pdf->stream('qrcodes.pdf');
    }

    /* ------------------------------------------------------------------ */
    public function showBarcodeCategories()
    {
        $categories = \App\Models\Product::whereIn(
            'id',
            QRCode::distinct()->pluck('product_id')
        )->get();

        return view('print.select', compact('categories'));
    }


    public function printQrCodesByPointsold($points)
    {
        $QrCodes = QRCode::where('points', $points)
            ->where('status', 0)
            ->with('product')
            ->get();

        if ($QrCodes->isEmpty()) {
            return response()->json(['message' => 'No QR Codes found for the provided points.'], 404);
        }

        $generator = new BarcodeGeneratorSVG();
        $qrcodes   = [];

        foreach ($QrCodes as $QrCode) {
            $svg           = $generator->getBarcode($QrCode->code, $generator::TYPE_CODE_128);
            $qrCodeBase64  = 'data:image/svg+xml;base64,' . base64_encode($svg);
            $qrcodes[] = [
                'QrCode'       => $QrCode,
                'qrCodeBase64' => $qrCodeBase64,
            ];
        }

        $pdf = PDF::loadView('print.multiple-qrcodes', [
            'qrcodes' => $qrcodes,
            'points'  => $points,
        ])
            ->setPaper([0, 0, 49 * 2.83465, 23 * 2.83465], 'landscape')
            ->setOptions([
                'defaultFont'             => 'Cairo',
                'isHtml5ParserEnabled'    => true,
                'isPhpEnabled'            => true,
                'isRemoteEnabled'         => true,
                'isFontSubsettingEnabled' => true,
                'charset'                 => 'UTF-8',
                'isUnicodeEnabled'        => true,
            ]);

        return $pdf->stream('qrcodes-' . $points . '-points.pdf');
    }


    public function printQrCodesByPoints($productId)
    {
        ini_set('memory_limit', '1024M');
		ini_set('max_execution_time', 300);

        $QrCodes = QRCode::where('product_id', $productId)
            ->where('status', 0)
            ->with('product')
            ->get();

        if ($QrCodes->isEmpty()) {
            return response()->json(['message' => 'No QR Codes found for the provided product.'], 404);
        }

        $generator = new BarcodeGeneratorSVG();
        $qrcodes   = [];

        foreach ($QrCodes as $QrCode) {
            $svg           = $generator->getBarcode($QrCode->code, $generator::TYPE_CODE_128);
            $qrCodeBase64  = 'data:image/svg+xml;base64,' . base64_encode($svg);
            $qrcodes[] = [
                'QrCode'       => $QrCode,
                'qrCodeBase64' => $qrCodeBase64,
            ];
        }

        $productName = optional($QrCodes->first()->product)->name ?? 'unknown';
        $productName = mb_convert_encoding($productName, 'UTF-8', 'auto');

        $pdf = PDF::loadView('print.multiple-qrcodes', [
            'qrcodes'     => $qrcodes,
            'productName' => $productName,
        ])
            ->setPaper([0, 0, 49 * 2.83465, 23 * 2.83465], 'landscape')
            ->setOptions([
                'defaultFont'             => 'cairo',
                'isHtml5ParserEnabled'    => true,
                'isPhpEnabled'            => true,
                'isRemoteEnabled'         => true,
                'isFontSubsettingEnabled' => true,
                'charset'                 => 'UTF-8',
                'isUnicodeEnabled'        => true,
            ]);

        return $pdf->stream('qrcodes-' . Str::slug($productName) . '.pdf');
    }

    public function printQrCodesByBatchOld($batchId)
    {
        ini_set('memory_limit', '1024M');
		ini_set('max_execution_time', 300);

        $batch = QRCodeBatch::with('qrcodes.product')->findOrFail($batchId);

        if ($batch->qrcodes->isEmpty()) {
            return response()->json(['message' => 'No QR Codes found for this batch.'], 404);
        }

        $generator = new BarcodeGeneratorSVG();
        $qrcodes = [];

        foreach ($batch->qrcodes as $QrCode) {
            $svg = $generator->getBarcode($QrCode->code, $generator::TYPE_CODE_128);
            $qrCodeBase64 = 'data:image/svg+xml;base64,' . base64_encode($svg);
            $qrcodes[] = [
                'QrCode'       => $QrCode,
                'qrCodeBase64' => $qrCodeBase64,
            ];
        }

        $batchName = $batch->name ?? 'batch-' . $batchId;

        $pdf = PDF::loadView('print.multiple-qrcodes', [
            'qrcodes'     => $qrcodes,
            'productName' => $batchName,
        ])
            ->setPaper([0, 0, 49 * 2.83465, 23 * 2.83465], 'landscape')
            ->setOptions([
                'defaultFont'             => 'cairo',
                'isHtml5ParserEnabled'    => true,
                'isPhpEnabled'            => true,
                'isRemoteEnabled'         => true,
                'isFontSubsettingEnabled' => true,
                'charset'                 => 'UTF-8',
                'isUnicodeEnabled'        => true,
            ]);

        return $pdf->stream('qrcodes-' . Str::slug($batchName) . '.pdf');
    }
	
	
	public function printQrCodesByBatch($batchId)
	{
		ini_set('memory_limit', '1024M');
		ini_set('max_execution_time', 0); 

		$batch = QRCodeBatch::with('qrcodes.product')->findOrFail($batchId);

		if ($batch->qrcodes->isEmpty()) {
			return response()->json(['message' => 'No QR Codes found for this batch.'], 404);
		}

		$chunks = $batch->qrcodes->chunk(100);
		$allQrcodes = [];

		$generator = new BarcodeGeneratorSVG();

		foreach ($chunks as $chunk) {
			foreach ($chunk as $QrCode) {
				$svg = $generator->getBarcode($QrCode->code, $generator::TYPE_CODE_128);
				$qrCodeBase64 = 'data:image/svg+xml;base64,' . base64_encode($svg);
				$allQrcodes[] = [
					'QrCode' => $QrCode,
					'qrCodeBase64' => $qrCodeBase64,
				];
			}
			// إعطاء الفرصة للسيرفر لمعالجة الطلب
			sleep(1);
		}

		$batchName = $batch->name ?? 'batch-' . $batchId;

		$pdf = PDF::loadView('print.multiple-qrcodes', [
			'qrcodes' => $allQrcodes,
			'productName' => $batchName,
		])->setPaper([0, 0, 49 * 2.83465, 23 * 2.83465], 'landscape')
		  ->setOptions([
			  'defaultFont' => 'cairo',
			  'isHtml5ParserEnabled' => true,
			  'isPhpEnabled' => true,
			  'isRemoteEnabled' => true,
			  'isFontSubsettingEnabled' => true,
			  'charset' => 'UTF-8',
			  'isUnicodeEnabled' => true,
		  ]);

		return $pdf->stream('qrcodes-' . Str::slug($batchName) . '.pdf');
	}



    public function printCategoryQRCodes($categoryId)
    {
        $category = Category::findOrFail($categoryId);

        $QrCodes = QRCode::whereHas('product', function ($q) use ($categoryId) {
            $q->where('category_id', $categoryId);
        })->where('status', 0)->get();

        $generator    = new BarcodeGeneratorSVG();
        $qrcodesData  = [];

        foreach ($QrCodes as $QrCode) {
            $svg          = $generator->getBarcode($QrCode->code, $generator::TYPE_CODE_128);
            $qrCodeBase64 = 'data:image/svg+xml;base64,' . base64_encode($svg);
            $qrcodesData[] = [
                'QrCode'       => $QrCode,
                'qrCodeBase64' => $qrCodeBase64,
            ];
        }

        $pdf = PDF::loadView('print.category-qrcodes', [
            'qrcodes'  => $qrcodesData,
            'category' => $category,
        ])
            ->setPaper([0, 0, 49 * 2.83465, 23 * 2.83465], 'landscape');

        return $pdf->stream('category-' . $category->id . '-qrcodes.pdf');
    }

    public function print($categoryId)
    {
        $count = request('count', 1); // fallback to 1 if not provided

        $category = Category::with('products')->findOrFail($categoryId);

        // Your logic to prepare QR codes for printing
        return view('print.print', [
            'category' => $category,
            'count'    => $count,
        ]);
    }
}

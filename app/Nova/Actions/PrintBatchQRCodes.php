<?php

namespace App\Nova\Actions;

use App\Models\QRCode;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Collection;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;
use Illuminate\Support\Facades\Storage;
use Picqer\Barcode\BarcodeGeneratorSVG;

class PrintBatchQRCodes extends Action
{
    use Queueable;

    public $name = 'Print All QR Codes';

    public function handle(ActionFields $fields, Collection $models)
    {
        $generator = new BarcodeGeneratorSVG();
        $html = '';

        foreach ($models as $batch) {
            $qrcodes = QRCode::where('batch_id', $batch->id)->get();

            foreach ($qrcodes as $qr) {
                $barcode = $generator->getBarcode($qr->code, $generator::TYPE_CODE_128);
                $html .= "
                    <div style='display:inline-block; margin:10px; text-align:center;'>
                        <div>{$qr->code}</div>
                        <div>{$barcode}</div>
                    </div>
                ";
            }
        }

        // Save HTML to storage
        $filename = 'print_qrcodes_' . time() . '.html';
        Storage::disk('public')->put($filename, "<html><body>{$html}</body></html>");

        return Action::openInNewTab(Storage::url($filename));
    }


    
}

<?php

namespace App\Nova\Actions;

use Illuminate\Bus\Queueable;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Actions\Action;
use LaravelQRCode\Facades\QRCode;
use Endroid\QrCode\Writer\PngWriter;
use Laravel\Nova\Fields\ActionFields;
use Illuminate\Support\Facades\Storage;

class GenerateQRCode extends Action
{
    use Queueable;

    public function handle(ActionFields $fields, \Illuminate\Support\Collection $models)
    {
        foreach ($models as $model) {
            $customPoint = $fields->get('point');
            $qrCode = QrCode::format('png')->size(200)->generate($customPoint);

            $path = 'qr_codes/' . uniqid() . '.png';
            Storage::disk('public')->put($path, $qrCode);

            $model->qr_code = $path;
            $model->status = 1;
            $model->custom_point = $customPoint;
            $model->save();
        }

        return Action::message('QR Code generated successfully!');
    }

    public function fields(\Laravel\Nova\Http\Requests\NovaRequest $request)
    {
        return [
            Text::make('Point')
            ->rules('required', 'max:255')
        ];
    }
}

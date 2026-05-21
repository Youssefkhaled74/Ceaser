<?php

namespace App\Nova\Actions;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Collection;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;
use Laravel\Nova\Http\Requests\NovaRequest;

class RedirectToQrCodePagePrint extends Action
{
    use InteractsWithQueue, Queueable;

    
    public $name = 'Print Bar Code';

    public function handle(ActionFields $fields, Collection $models)
    {
        return Action::redirect(route('select.print'));
    }

    public function fields(NovaRequest $request)
    {
        return [];
    }
}

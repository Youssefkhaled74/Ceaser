<?php

namespace App\Nova\Actions\Category;

use Illuminate\Bus\Queueable;
use Laravel\Nova\Fields\File;
use Laravel\Nova\Actions\Action;
use Maatwebsite\Excel\Facades\Excel;
use Laravel\Nova\Fields\ActionFields;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use App\Imports\CarImport;
use Laravel\Nova\Http\Requests\NovaRequest;
use Datomatic\Nova\Tools\DetachedActions\DetachedAction;

class CarActionImport extends Action
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public $onlyOnIndex = true;
    public function handle(ActionFields $fields)
    {
        Excel::import(new CarImport, $fields->file);

        return DetachedAction::message(__('words.Car imported successfully'));
    }

    public function fields(NovaRequest $request)
    {
        return [
            File::make('File')
                ->rules('required', 'mimes:xlsx')
        ];
    }

    // name
    public function name()
    {
        return __('words.Import Cars');
    }
}

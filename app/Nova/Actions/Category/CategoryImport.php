<?php

namespace App\Nova\Actions\Category;

use Illuminate\Bus\Queueable;
use Laravel\Nova\Fields\File;
use Laravel\Nova\Actions\Action;
use Maatwebsite\Excel\Facades\Excel;
use Laravel\Nova\Fields\ActionFields;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use App\Imports\CategoryImport as Import;
use Laravel\Nova\Http\Requests\NovaRequest;
use Datomatic\Nova\Tools\DetachedActions\DetachedAction;

class CategoryImport extends Action
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public $onlyOnIndex = true;
    public function handle(ActionFields $fields)
    {
        Excel::import(new Import, $fields->file);

        return DetachedAction::message(__('words.Category imported successfully'));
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
        return __('words.Import Categories');
    }
}

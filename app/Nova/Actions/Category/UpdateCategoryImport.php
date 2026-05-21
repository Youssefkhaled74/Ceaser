<?php

namespace App\Nova\Actions\Category;

use Illuminate\Bus\Queueable;
use Laravel\Nova\Actions\Action;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use Laravel\Nova\Fields\ActionFields;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Laravel\Nova\Http\Requests\NovaRequest;
use Datomatic\Nova\Tools\DetachedActions\DetachedAction;
use App\Imports\CategoryUpdateImport as Import;
use Laravel\Nova\Fields\File;

class UpdateCategoryImport extends Action
{
    use InteractsWithQueue, Queueable;

    public $onlyOnIndex = true;
    public function handle(ActionFields $fields)
    {
        Excel::import(new Import, $fields->file);

        return DetachedAction::message(__('Category updated successfully'));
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
        return __('Import Update Categories');
    }
}

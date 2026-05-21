<?php

namespace App\Nova\Actions;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;
use App\Models\Category;
use App\Models\Product;

class ExportProductToExcel extends Action
{
    use InteractsWithQueue, Queueable;
    public function handle(ActionFields $fields, Collection $models)
    {
        $fileName = 'productes-' . now()->format('Y-m-d_H-i-s') . '.xlsx';
        $downloadsFolder = getenv('USERPROFILE') . '\Downloads';
        $filePath = $downloadsFolder . '\\' . $fileName;
        try {
            Excel::store(new class implements FromCollection, WithHeadings {
                public function collection()
                {
                    return Product::all()->map(function ($product) {
                        return [
                            'en' => $product->getTranslation('name', 'en'),
                            'ar' => $product->getTranslation('name', 'ar'),
                            "price" => $product->price,
                            "category" => $product->category->name,
                            "car" => $product->car->name,
                        ];
                    });
                }

                public function headings(): array
                {
                    return ['Name En', 'Name Ar',"Price","Category","Car"];
                }
            }, $fileName, 'local');

            $storagePath = storage_path("app/$fileName");
            if (file_exists($storagePath)) {
                if (rename($storagePath, $filePath)) {
                    return Action::message(__("words.Exported Successfully"));
                } else {
                    return Action::danger('Failed to move the file to the Downloads folder.');
                }
            } else {
                return Action::danger('Failed to generate the Excel file.');
            }
        } catch (\Exception $e) {
            return Action::danger('An error occurred: ' . $e->getMessage());
        }
    }

    /**
     * Get the fields available on the action.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @return array
     */
    public function fields(\Laravel\Nova\Http\Requests\NovaRequest $request)
    {
        return [];
    }

            public function name()
    {
        return __('words.Export Product To Excel');
    }
}

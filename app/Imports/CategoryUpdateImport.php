<?php

namespace App\Imports;

use App\Models\Category;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class CategoryUpdateImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        $rows->skip(1)->each(function ($row) {
            $category = Category::where('name->en', $row[0])->first();
            if ($category) {
                $category->update([
                    'name' => [
                        'Name En' => $row[0],
                        'Name Ar' => $row[1],
                    ],
                ]);
            } else {
                Category::create([
                    'name' => [
                        'en' => $row[0],
                        'ae' => $row[1],
                    ],
                ]);
            }
        });
    }

    public function startRow(): int
    {
        return 2;
    }
}

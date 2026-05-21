<?php

namespace App\Imports;

use App\Models\Car;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;

class ProductImport implements ToCollection, WithStartRow
{

    public function collection(Collection $rows)
    {
        ini_set('max_execution_time', 300); // 5 minutes
        ini_set('memory_limit', '512M'); // Increase memory limit if needed
        foreach ($rows as $row) {
            $category = Category::where('name->en', 'like', '%' . $row[6] . '%')
            ->orWhere('name->ar', 'like', '%' . $row[6] . '%')
            ->first();

            $car = Car::where('name->en', $row[8])
                ->orWhere('name->ar', $row[8])
                ->first();

            $existingProduct = Product::where('name->en', $row[2])
                ->orWhere('name->ar', $row[3])
                ->first();

            if ($existingProduct) {
                $existingProduct->update([
                    'price' => $row[4],
                    'category_id' => $category->id ?? null,
                    'car_id' => $car->id ?? null,
                    'amount' => $row[9],

                ]);
            } else {
                Product::create([
                    'name' => [
                        'en' => $row[2],
                        'ar' => $row[3],
                    ],
                    'price' => $row[4],
                    'category_id' => $category->id ?? null,
                    'car_id' => $car->id ?? null,
                    'amount' => $row[9],
                ]);
            }
        }
    }

    public function startRow(): int
    {
        return 2;
    }
}

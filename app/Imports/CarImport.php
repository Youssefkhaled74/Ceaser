<?php

namespace App\Imports;

use App\Models\Car;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithStartRow;

class CarImport implements ToCollection, WithStartRow
{
    public function collection(Collection $rows)
    {
        $data = $rows->skip(0)->map(function ($row) {
            Car::create([
                'name' => [
                    'en' => $row[0],
                    'ar' => $row[1],
                ],
            ]);
        });
        return $data;
    }
    public function startRow(): int
    {
        return 2;
    }
}

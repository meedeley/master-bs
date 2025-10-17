<?php

namespace App\Imports;

use App\Models\Questions;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class PertanyaanImport implements ToCollection, WithStartRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function collection(Collection $rows)
    {

        foreach ($rows as $row) {

            if(empty($row[0])) {
                continue;
            }
            
            Questions::create([
                "question_text" => $row[0],
                "cluster" => $row[1]
            ]);
        }
    }

    public function startRow(): int
    {
        return 2;
    }
}

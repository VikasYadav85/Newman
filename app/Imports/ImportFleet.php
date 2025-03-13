<?php

namespace App\Imports;
use App\Models\Category;

use App\Models\City;
use Maatwebsite\Excel\Concerns\ToModel;

class ImportFleet implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        dd($row);
        return new Category([
            'name' => $row[0],
            'has_sub_category' => $row[0]
        ]);
    }
}

?>

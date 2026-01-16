<?php

namespace App\Imports;
use App\Models\ServiceInclusion;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ServiceInclusionsImportToModel implements ToModel,WithHeadingRow
{
    /**
    * 
    */
    public function model(array $row)
    {
        //echo "<pre>";print_r($row);die;
       $data =  New ServiceInclusion([
            'name' => $row['name'],
            'icon' => $row['icon'] ?? 'default.png',
            'isActive' =>$row['isactive'],
            'isDeleted' => (string) $row['isdeleted']
        ]);
        return $data;
    }
}

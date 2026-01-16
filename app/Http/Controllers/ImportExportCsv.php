<?php

namespace App\Http\Controllers;
use App\Imports\ServiceInclusionsImportToModel;
use Maatwebsite\Excel\Facades\Excel;

class ImportExportCsv extends Controller{

public function importServiceInclusionToModel(){
    $filePath = storage_path('app/imports/service_inclusion.csv');
    Excel::import(new ServiceInclusionsImportToModel, $filePath);
    return "Ok";
} 
}

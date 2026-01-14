<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Ajax extends Controller
{
    public function search(Request $request)
    {
        $keyword = $request->input('keyword');
        if(strlen($keyword) < 3) {
             return response()->json([]);
        }
         $airports = DB::table('trv_airport')
            ->where('Name', 'LIKE', "%{$keyword}%")
            ->orWhere('IATA_FAA', 'LIKE', "%{$keyword}%")
            ->limit(5)
            ->get();

        return response()->json($airports);
    }
}

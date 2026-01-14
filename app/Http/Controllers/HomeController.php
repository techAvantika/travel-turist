<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Airport;

class HomeController extends Controller
{
    public function meetandgreet(Request $request)
    {

        if ($request->isMethod('post')) {
            // return $request->airport;
            $request->validate([
                'airport' => 'required|string',
                'service_type' => 'required',
                'serviceDate' => 'required|date',
            ], [
                'airport.required' => 'Please select an airport',
                'service_type.required' => 'Please select service type',
                'serviceDate.required' => 'Please select service date',
            ]);

            $airport = str_replace(' ', '-', $request->airport_name);
            $service_type = $request->service_type;
            $serviceDate = $request->serviceDate;
            if (!empty($airport)) {
                return redirect()->route('search-result', [
                    'airport' => strtolower($airport),
                    'service_type' => $service_type,
                    'serviceDate' => $serviceDate,
                ]);

            }


        }
        return view('home');
    }

    public function mng_result(Request $request)
    {
        $data = array();
        $get = $request->all();
        $data = $get;
        $airport = $airport = str_replace('-', ' ', $get['airport']);
        $airports = DB::table('trv_airport')
            ->where('Name', 'LIKE', "%{$airport}%")
            ->get();
        $airports = $airports->first();
        $data['airportDet'] = $airports;
        $subserviceId = $get['service_type'];
        $airportData = Airport::where('Name', 'LIKE',$airport)->first();
        if (!$airportData) {
            return response()->json(['message' => 'Airport not found'], 404);
        }

        // 2. get products by airport + subserviceid
        $products = $airportData->products()
            ->where('subserviceid', $subserviceId)
            ->where('isDeleted', '0')
            ->where('isActive', 'Y')
            ->get();

        $data['products'] =  $products->toArray();
        //echo"<pre>";print_r($data);die;
        return view('mng-search-result',$data);
    }
}
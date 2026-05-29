<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class FlightController extends Controller
{
 public function index()
 {
 return view('customer.flights');
 }
 public function search(Request $request)
 {
 $origin = $request->input('origin');
 $dest = $request->input('destination');
 $date = $request->input('date');
 $query = DB::table('flights')
 ->leftJoin('airplanes', 'flights.airplane_id', '=', 'airplanes.id')
 ->leftJoin('airports as o', 'flights.origin_airport_id', '=', 'o.id')
 ->leftJoin('airports as d', 'flights.dest_airport_id', '=', 'd.id')
 ->where('flights.status', 'scheduled')
 ->where('flights.available_seats', '>', 0)
 ->where('flights.departure_at', '>', now())
 ->select(
 'flights.*',
 'airplanes.model as airplane_model',
 'airplanes.registration_number as airplane_reg',
 'o.iata_code as origin_code',
 'o.name as origin_name',
 'o.city as origin_city',
 'd.iata_code as dest_code',
 'd.name as dest_name',
 'd.city as dest_city'
 );
 if ($origin) {
 $query->where('flights.origin_airport_id', $origin);
 }
 if ($dest) {
 $query->where('flights.dest_airport_id', $dest);
 }
 if ($date) {
 $query->whereDate('flights.departure_at', $date);
 }
 $flights = $query->orderBy('flights.departure_at', 'asc')->get();
 return response()->json(['flights' => $flights]);
 }
 public function airports()
 {
 $airports = DB::table('airports')->orderBy('iata_code', 'asc')->get();
 return response()->json(['airports' => $airports]);
 }
}
<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
class AirportController extends Controller
{
 public function index()
 {
 return view('admin.airports');
 }
 public function data()
 {
 $airports = DB::table('airports')->orderBy('id', 'asc')->get();
 return response()->json(['airports' => $airports]);
 }
 public function store(Request $request)
 {
 $iataCode = $request->input('iata_code');
 $name = $request->input('name');
 $city = $request->input('city');
 $country = $request->input('country');
 $timezone = $request->input('timezone');
 if (is_null($iataCode) || trim($iataCode) === '' || is_null($name) || trim($name) === '') {
 return response()->json(['message' => 'IATA code and name are required.'], 400);
 }
 $exists = DB::table('airports')->where('iata_code', strtoupper(trim($iataCode)))->first();
 if ($exists) {
 return response()->json(['message' => 'IATA code already exists.'], 400);
 }
 DB::table('airports')->insert([
 'iata_code' => strtoupper(trim($iataCode)),
 'name' => trim($name),
 'city' => $city ? trim($city) : null,
 'country' => $country ? trim($country) : null,
 'timezone' => $timezone ? trim($timezone) : null,
 'created_at' => now(),
 ]);
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'CREATE',
 'model_type' => 'airport',
 'model_id' => DB::getPdo()->lastInsertId(),
 'new_values' => json_encode($request->all()),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'Airport added successfully.']);
 }
 public function update(Request $request, $id)
 {
 $iataCode = $request->input('iata_code');
 $name = $request->input('name');
 $city = $request->input('city');
 $country = $request->input('country');
 $timezone = $request->input('timezone');
 if (is_null($iataCode) || trim($iataCode) === '' || is_null($name) || trim($name) === '') {
 return response()->json(['message' => 'IATA code and name are required.'], 400);
 }
 $exists = DB::table('airports')->where('iata_code', strtoupper(trim($iataCode)))->where('id', '!=', $id)->first();
 if ($exists) {
 return response()->json(['message' => 'IATA code already exists.'], 400);
 }
 $old = DB::table('airports')->where('id', $id)->first();
 DB::table('airports')->where('id', $id)->update([
 'iata_code' => strtoupper(trim($iataCode)),
 'name' => trim($name),
 'city' => $city ? trim($city) : null,
 'country' => $country ? trim($country) : null,
 'timezone' => $timezone ? trim($timezone) : null,
 ]);
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'UPDATE',
 'model_type' => 'airport',
 'model_id' => $id,
 'old_values' => json_encode($old),
 'new_values' => json_encode($request->all()),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'Airport updated successfully.']);
 }
 public function delete(Request $request, $id)
 {
 $airport = DB::table('airports')->where('id', $id)->first();
 if (!$airport) {
 return response()->json(['message' => 'Airport not found.'], 404);
 }
 $hasFlightsOrigin = DB::table('flights')->where('origin_airport_id', $id)->exists();
 $hasFlightsDest = DB::table('flights')->where('dest_airport_id', $id)->exists();
 if ($hasFlightsOrigin || $hasFlightsDest) {
 return response()->json(['message' => 'Cannot delete. This airport has flights assigned.'], 400);
 }
 DB::table('airports')->where('id', $id)->delete();
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'DELETE',
 'model_type' => 'airport',
 'model_id' => $id,
 'old_values' => json_encode($airport),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'Airport deleted successfully.']);
 }
}
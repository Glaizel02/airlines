<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
class FlightController extends Controller
{
 public function index()
 {
 return view('admin.flights');
 }
  public function data()
 {
 $flights = DB::table('flights')
 ->leftJoin('airplanes', 'flights.airplane_id', '=', 'airplanes.id')
 ->leftJoin('airports as origin', 'flights.origin_airport_id', '=', 'origin.id')
 ->leftJoin('airports as dest', 'flights.dest_airport_id', '=', 'dest.id')
 ->select(
 'flights.*',
 'airplanes.registration_number as airplane_reg',
 'origin.iata_code as origin_code',
 'dest.iata_code as dest_code'
 )
 ->orderBy('flights.id', 'asc')
 ->get();
 return response()->json(['flights' => $flights]);
 }
 public function store(Request $request)
 {
 $flightNumber = $request->input('flight_number');
 $airplaneId = $request->input('airplane_id');
 $originId = $request->input('origin_airport_id');
 $destId = $request->input('dest_airport_id');
 $departureAt = $request->input('departure_at');
 $arrivalAt = $request->input('arrival_at');
 $basePrice = $request->input('base_price');
 $availableSeats = $request->input('available_seats');
 $status = $request->input('status', 'scheduled');
 if (is_null($flightNumber) || $flightNumber === '' ||
 is_null($airplaneId) || $airplaneId === '' ||
 is_null($originId) || $originId === '' ||
 is_null($destId) || $destId === '' ||
 is_null($departureAt) || $departureAt === '' ||
 is_null($arrivalAt) || $arrivalAt === '' ||
 is_null($basePrice) || $basePrice === '' ||
 is_null($availableSeats) || $availableSeats === '') {
 return response()->json(['message' => 'All fields are required.'], 400);
 }
 if ($originId == $destId) {
 return response()->json(['message' => 'Origin and destination cannot be the same.'], 400);
 }
 if (strtotime($arrivalAt) <= strtotime($departureAt)) {
 return response()->json(['message' => 'Arrival must be after departure.'], 400);
 }
 DB::table('flights')->insert([
 'flight_number' => $flightNumber,
 'airplane_id' => $airplaneId,
 'origin_airport_id' => $originId,
 'dest_airport_id' => $destId,
 'departure_at' => $departureAt,
 'arrival_at' => $arrivalAt,
 'base_price' => $basePrice,
 'available_seats' => $availableSeats,
 'status' => $status,
 'created_at' => now(),
 ]);
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'CREATE',
 'model_type' => 'flight',
 'model_id' => DB::getPdo()->lastInsertId(),
 'new_values' => json_encode($request->all()),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'Flight added successfully.']);
 }
 public function update(Request $request, $id)
 {
 $flightNumber = $request->input('flight_number');
 $airplaneId = $request->input('airplane_id');
 $originId = $request->input('origin_airport_id');
 $destId = $request->input('dest_airport_id');
 $departureAt = $request->input('departure_at');
 $arrivalAt = $request->input('arrival_at');
 $basePrice = $request->input('base_price');
 $availableSeats = $request->input('available_seats');
 $status = $request->input('status', 'scheduled');
 if (is_null($flightNumber) || $flightNumber === '' ||
 is_null($airplaneId) || $airplaneId === '' ||
 is_null($originId) || $originId === '' ||
 is_null($destId) || $destId === '' ||
 is_null($departureAt) || $departureAt === '' ||
 is_null($arrivalAt) || $arrivalAt === '' ||
 is_null($basePrice) || $basePrice === '' ||
 is_null($availableSeats) || $availableSeats === '') {
 return response()->json(['message' => 'All fields are required.'], 400);
 }
 if ($originId == $destId) {
 return response()->json(['message' => 'Origin and destination cannot be the same.'], 400);
 }
 if (strtotime($arrivalAt) <= strtotime($departureAt)) {
 return response()->json(['message' => 'Arrival must be after departure.'], 400);
 }
 $old = DB::table('flights')->where('id', $id)->first();
 DB::table('flights')->where('id', $id)->update([
 'flight_number' => $flightNumber,
 'airplane_id' => $airplaneId,
 'origin_airport_id' => $originId,
 'dest_airport_id' => $destId,
 'departure_at' => $departureAt,
 'arrival_at' => $arrivalAt,
 'base_price' => $basePrice,
 'available_seats' => $availableSeats,
 'status' => $status,
 ]);
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'UPDATE',
 'model_type' => 'flight',
 'model_id' => $id,
 'old_values' => json_encode($old),
 'new_values' => json_encode($request->all()),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'Flight updated successfully.']);
 }
 public function delete(Request $request, $id)
 {
 $flight = DB::table('flights')->where('id', $id)->first();
 if (!$flight) {
 return response()->json(['message' => 'Flight not found.'], 404);
 }
 $hasBookings = DB::table('bookings')->where('flight_id', $id)->exists();
 if ($hasBookings) {
 return response()->json(['message' => 'Cannot delete. This flight has bookings.'], 400);
 }
 DB::table('flights')->where('id', $id)->delete();
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'DELETE',
 'model_type' => 'flight',
 'model_id' => $id,
 'old_values' => json_encode($flight),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'Flight deleted successfully.']);
 }
}
<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
class AirplaneController extends Controller
{
 public function index()
 {
 return view('admin.airplanes');
 }
 public function data()
 {
 $airplanes = DB::table('airplanes')->orderBy('id', 'asc')->get();
 return response()->json(['airplanes' => $airplanes]);
 }
 public function store(Request $request)
 {
 $regNum = $request->input('registration_number');
 $model = $request->input('model');
 $manufacturer = $request->input('manufacturer');
 $totalSeats = $request->input('total_seats');
 $status = $request->input('status', 'active');
 if (!$regNum || !$totalSeats) {
 return response()->json(['message' => 'Registration number and total seats are required.'], 400);
 }
 $exists = DB::table('airplanes')->where('registration_number', $regNum)->first();
 if ($exists) {
 return response()->json(['message' => 'Registration number already exists.'], 400);
 }
 DB::table('airplanes')->insert([
 'registration_number' => $regNum,
 'model' => $model,
 'manufacturer' => $manufacturer,
 'total_seats' => $totalSeats,
 'status' => $status,
 'created_at' => now(),
 ]);
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'CREATE',
 'model_type' => 'airplane',
 'model_id' => DB::getPdo()->lastInsertId(),
 'new_values' => json_encode($request->all()),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'Airplane added successfully.']);
 }
 public function update(Request $request, $id)
 {
 $regNum = $request->input('registration_number');
 $model = $request->input('model');
 $manufacturer = $request->input('manufacturer');
 $totalSeats = $request->input('total_seats');
 $status = $request->input('status', 'active');
 if (!$regNum || !$totalSeats) {
 return response()->json(['message' => 'Registration number and total seats are required.'], 400);
 }
 $exists = DB::table('airplanes')->where('registration_number', $regNum)->where('id', '!=', $id)->first();
 if ($exists) {
 return response()->json(['message' => 'Registration number already exists.'], 400);
 }
 $old = DB::table('airplanes')->where('id', $id)->first();
 DB::table('airplanes')->where('id', $id)->update([
 'registration_number' => $regNum,
 'model' => $model,
 'manufacturer' => $manufacturer,
 'total_seats' => $totalSeats,
 'status' => $status,
 ]);
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'UPDATE',
 'model_type' => 'airplane',
 'model_id' => $id,
 'old_values' => json_encode($old),
 'new_values' => json_encode($request->all()),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'Airplane updated successfully.']);
 }
 public function delete(Request $request, $id)
 {
 $airplane = DB::table('airplanes')->where('id', $id)->first();
 if (!$airplane) {
 return response()->json(['message' => 'Airplane not found.'], 404);
 }
 // Check if flights have bookings
 $flightsWithBookings = DB::table('flights')
 ->where('airplane_id', $id)
 ->whereExists(function ($query) {
 $query->select(DB::raw(1))
 ->from('bookings')
 ->whereColumn('bookings.flight_id', 'flights.id');
 })
 ->exists();
 if ($flightsWithBookings) {
 return response()->json(['message' => 'Cannot delete. This airplane has flights with active bookings.'], 400);
 }
 // Delete flights with no bookings that use this airplane
 DB::table('flights')->where('airplane_id', $id)->delete();
 // Now delete airplane
 DB::table('airplanes')->where('id', $id)->delete();
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'DELETE',
 'model_type' => 'airplane',
 'model_id' => $id,
 'old_values' => json_encode($airplane),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'Airplane and its flights deleted successfully.']);
 }
}
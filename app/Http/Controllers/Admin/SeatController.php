<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
class SeatController extends Controller
{
 public function index()
 {
 return view('admin.seats');
 }
 public function data()
 {
 $seats = DB::table('seats')
 ->leftJoin('airplanes', 'seats.airplane_id', '=', 'airplanes.id')
 ->select('seats.*', 'airplanes.registration_number as airplane_reg')
 ->orderBy('seats.id', 'asc')
 ->get();
 return response()->json(['seats' => $seats]);
 }
 public function store(Request $request)
 {
 $airplaneId = $request->input('airplane_id');
 $seatNumber = strtoupper($request->input('seat_number'));
 $class = $request->input('class');
 $position = $request->input('position');
 if (!$airplaneId || !$seatNumber || !$class || !$position) {
 return response()->json(['message' => 'All fields are required.'], 400);
 }
 $exists = DB::table('seats')
 ->where('airplane_id', $airplaneId)
 ->where('seat_number', $seatNumber)
 ->first();
 if ($exists) {
 return response()->json(['message' => 'Seat number already exists for this airplane.'], 400);
 }
 DB::table('seats')->insert([
 'airplane_id' => $airplaneId,
 'seat_number' => $seatNumber,
 'class' => $class,
 'position' => $position,
 'created_at' => now(),
 ]);
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'CREATE',
 'model_type' => 'seat',
 'model_id' => DB::getPdo()->lastInsertId(),
 'new_values' => json_encode($request->all()),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'Seat added successfully.']);
 }
 public function update(Request $request, $id)
 {
 $airplaneId = $request->input('airplane_id');
 $seatNumber = strtoupper($request->input('seat_number'));
 $class = $request->input('class');
 $position = $request->input('position');
 if (!$airplaneId || !$seatNumber || !$class || !$position) {
 return response()->json(['message' => 'All fields are required.'], 400);
 }
 $exists = DB::table('seats')
 ->where('airplane_id', $airplaneId)
 ->where('seat_number', $seatNumber)
 ->where('id', '!=', $id)
 ->first();
 if ($exists) {
 return response()->json(['message' => 'Seat number already exists for this airplane.'], 400);
 }
 $old = DB::table('seats')->where('id', $id)->first();
 DB::table('seats')->where('id', $id)->update([
 'airplane_id' => $airplaneId,
 'seat_number' => $seatNumber,
 'class' => $class,
 'position' => $position,
 ]);
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'UPDATE',
 'model_type' => 'seat',
 'model_id' => $id,
 'old_values' => json_encode($old),
 'new_values' => json_encode($request->all()),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'Seat updated successfully.']);
 }
 public function delete(Request $request, $id)
 {
 $seat = DB::table('seats')->where('id', $id)->first();
 if (!$seat) {
 return response()->json(['message' => 'Seat not found.'], 404);
 }
 $hasBookings = DB::table('bookings')->where('seat_id', $id)->exists();
 if ($hasBookings) {
 return response()->json(['message' => 'Cannot delete. This seat has bookings.'], 400);
 }
 DB::table('seats')->where('id', $id)->delete();
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'DELETE',
 'model_type' => 'seat',
 'model_id' => $id,
 'old_values' => json_encode($seat),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'Seat deleted successfully.']);
 }
}
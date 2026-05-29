<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
class BoardingPassController extends Controller
{
 public function index()
 {
 return view('admin.boarding-passes');
 }
 public function data()
 {
 $passes = DB::table('boarding_passes')
 ->leftJoin('bookings', 'boarding_passes.booking_id', '=', 'bookings.id')
 ->leftJoin('flights', 'bookings.flight_id', '=', 'flights.id')
 ->leftJoin('seats', 'bookings.seat_id', '=', 'seats.id')
 ->leftJoin('airports as origin', 'flights.origin_airport_id', '=', 'origin.id')
 ->leftJoin('airports as dest', 'flights.dest_airport_id', '=', 'dest.id')
 ->select(
 'boarding_passes.*',
 'bookings.passenger_name',
 'bookings.booking_reference',
 'flights.flight_number',
 'seats.seat_number',
 'origin.iata_code as origin_code',
 'dest.iata_code as dest_code'
 )
 ->orderBy('boarding_passes.id', 'asc')
 ->get();
 return response()->json(['passes' => $passes]);
 }
 public function bookings()
 {
 // Get confirmed bookings that don't have boarding passes yet
 $bookings = DB::table('bookings')
 ->leftJoin('boarding_passes', 'bookings.id', '=', 'boarding_passes.booking_id')
 ->whereNull('boarding_passes.id')
 ->where('bookings.status', 'confirmed')
 ->select('bookings.id', 'bookings.booking_reference', 'bookings.passenger_name')
 ->orderBy('bookings.id', 'desc')
 ->get();
 return response()->json(['bookings' => $bookings]);
 }
 public function store(Request $request)
 {
 $bookingId = $request->input('booking_id');
 $gate = $request->input('gate');
 $boardingTime = $request->input('boarding_time');
 if (!$bookingId) {
 return response()->json(['message' => 'Please select a booking.'], 400);
 }
 $booking = DB::table('bookings')->where('id', $bookingId)->first();
 if (!$booking) {
 return response()->json(['message' => 'Booking not found.'], 404);
 }
 $exists = DB::table('boarding_passes')->where('booking_id', $bookingId)->first();
 if ($exists) {
 return response()->json(['message' => 'Boarding pass already issued for this booking.'], 400);
 }
 // Generate unique barcode
 $barcode = strtoupper('BP' . Str::random(8));
 while (DB::table('boarding_passes')->where('barcode', $barcode)->exists()) {
 $barcode = strtoupper('BP' . Str::random(8));
 }
 DB::table('boarding_passes')->insert([
 'booking_id' => $bookingId,
 'barcode' => $barcode,
 'gate' => $gate ?: null,
 'boarding_time' => $boardingTime ?: null,
 'issued_at' => now(),
 ]);
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'CREATE',
 'model_type' => 'boarding_pass',
 'model_id' => DB::getPdo()->lastInsertId(),
 'new_values' => json_encode(['booking_id' => $bookingId, 'barcode' => $barcode, 'gate' => $gate]),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'Boarding pass issued successfully.']);
 }
 public function update(Request $request, $id)
 {
 $pass = DB::table('boarding_passes')->where('id', $id)->first();
 if (!$pass) {
 return response()->json(['message' => 'Boarding pass not found.'], 404);
 }
 $gate = $request->input('gate');
 $boardingTime = $request->input('boarding_time');
 $old = clone $pass;
 DB::table('boarding_passes')->where('id', $id)->update([
 'gate' => $gate ?: null,
 'boarding_time' => $boardingTime ?: null,
 ]);
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'UPDATE',
 'model_type' => 'boarding_pass',
 'model_id' => $id,
 'old_values' => json_encode($old),
 'new_values' => json_encode(['gate' => $gate, 'boarding_time' => $boardingTime]),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'Boarding pass updated successfully.']);
 }
 public function delete(Request $request, $id)
 {
 $pass = DB::table('boarding_passes')->where('id', $id)->first();
 if (!$pass) {
 return response()->json(['message' => 'Boarding pass not found.'], 404);
 }
 DB::table('boarding_passes')->where('id', $id)->delete();
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'DELETE',
 'model_type' => 'boarding_pass',
 'model_id' => $id,
 'old_values' => json_encode($pass),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'Boarding pass deleted successfully.']);
 }
}
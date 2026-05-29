<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
class BookingController extends Controller
{
 public function index()
 {
 return view('admin.bookings');
 }
 public function data()
 {
 $bookings = DB::table('bookings')
 ->leftJoin('users', 'bookings.user_id', '=', 'users.id')
 ->leftJoin('flights', 'bookings.flight_id', '=', 'flights.id')
 ->leftJoin('seats', 'bookings.seat_id', '=', 'seats.id')
 ->leftJoin('airports as origin', 'flights.origin_airport_id', '=', 'origin.id')
 ->leftJoin('airports as dest', 'flights.dest_airport_id', '=', 'dest.id')
 ->select(
 'bookings.*',
 'users.first_name as user_first',
 'users.last_name as user_last',
 DB::raw("CONCAT(users.first_name, ' ', users.last_name) as user_name"),
 'flights.flight_number',
 'seats.seat_number',
 'origin.iata_code as origin_code',
 'dest.iata_code as dest_code'
 )
 ->orderBy('bookings.id', 'asc')
 ->get();
 return response()->json(['bookings' => $bookings]);
 }
 public function updateStatus(Request $request, $id)
 {
 $newStatus = $request->input('status');
 $validStatuses = ['pending', 'confirmed', 'cancelled', 'completed'];
 if (!in_array($newStatus, $validStatuses)) {
 return response()->json(['message' => 'Invalid status.'], 400);
 }
 $booking = DB::table('bookings')->where('id', $id)->first();
 if (!$booking) {
 return response()->json(['message' => 'Booking not found.'], 404);
 }
 $oldStatus = $booking->status;
 DB::table('bookings')->where('id', $id)->update([
 'status' => $newStatus,
 'updated_at' => now(),
 ]);
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'UPDATE',
 'model_type' => 'booking',
 'model_id' => $id,
 'old_values' => json_encode(['status' => $oldStatus]),
 'new_values' => json_encode(['status' => $newStatus]),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'Booking status updated to ' . $newStatus . '.']);
 }
 public function delete(Request $request, $id)
 {
 $booking = DB::table('bookings')->where('id', $id)->first();
 if (!$booking) {
 return response()->json(['message' => 'Booking not found.'], 404);
 }
 // Delete related records
 DB::table('booking_addons')->where('booking_id', $id)->delete();
 DB::table('boarding_passes')->where('booking_id', $id)->delete();
 DB::table('payments')->where('booking_id', $id)->delete();
 DB::table('bookings')->where('id', $id)->delete();
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'DELETE',
 'model_type' => 'booking',
 'model_id' => $id,
 'old_values' => json_encode($booking),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'Booking deleted successfully.']);
 }
}
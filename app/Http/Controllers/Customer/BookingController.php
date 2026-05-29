<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
class BookingController extends Controller
{
 public function index()
 {
 return view('customer.bookings');
 }
 public function data()
 {
 $userId = Session::get('user_id');
 $bookings = DB::table('bookings')
 ->where('bookings.user_id', $userId)
 ->leftJoin('flights', 'bookings.flight_id', '=', 'flights.id')
 ->leftJoin('airports as o', 'flights.origin_airport_id', '=', 'o.id')
 ->leftJoin('airports as d', 'flights.dest_airport_id', '=', 'd.id')
 ->select('bookings.*', 'flights.flight_number', 'flights.departure_at', 'flights.arrival_at', 'o.iata_code as origin_code', 'o.city as origin_city', 'd.iata_code as dest_code', 'd.city as dest_city')
 ->orderBy('bookings.id', 'desc')
 ->get();
 return response()->json(['bookings' => $bookings]);
 }
 public function show($id)
 {
 $userId = Session::get('user_id');
 $booking = DB::table('bookings')
 ->where('bookings.id', $id)
 ->where('bookings.user_id', $userId)
 ->leftJoin('flights', 'bookings.flight_id', '=', 'flights.id')
 ->leftJoin('seats', 'bookings.seat_id', '=', 'seats.id')
 ->leftJoin('airports as o', 'flights.origin_airport_id', '=', 'o.id')
 ->leftJoin('airports as d', 'flights.dest_airport_id', '=', 'd.id')
 ->select('bookings.*', 'flights.flight_number', 'flights.departure_at', 'flights.arrival_at', 'o.iata_code as origin_code', 'o.city as origin_city', 'd.iata_code as dest_code', 'd.city as dest_city', 'seats.seat_number')
 ->first();
 return response()->json(['booking' => $booking]);
 }
 public function store(Request $request)
 {
 $userId = Session::get('user_id');
 $flightId = $request->input('flight_id');
 $passengerName = $request->input('passenger_name');
 $class = $request->input('class', 'economy');
 if (!$flightId || !$passengerName) {
 return response()->json(['message' => 'Flight and passenger name are required.'], 400);
 }
 $flight = DB::table('flights')->where('id', $flightId)->first();
 if (!$flight) {
 return response()->json(['message' => 'Flight not found.'], 404);
 }
 if ($flight->available_seats <= 0) {
 return response()->json(['message' => 'No seats available on this flight.'], 400);
 }
 $fare = $flight->base_price;
 if ($class === 'business') $fare = $fare * 2.5;
 if ($class === 'first') $fare = $fare * 4;
 $reference = 'SN-' . strtoupper(Str::random(6));
 DB::table('bookings')->insert([
 'user_id' => $userId,
 'flight_id' => $flightId,
 'booking_reference' => $reference,
 'passenger_name' => $passengerName,
 'class' => $class,
 'total_fare' => $fare,
 'status' => 'pending',
 'created_at' => now(),
 ]);
 $bookingId = DB::getPdo()->lastInsertId();
 // Create payment record
 DB::table('payments')->insert([
 'booking_id' => $bookingId,
 'amount' => $fare,
 'discount' => 0,
 'final_amount' => $fare,
 'payment_method' => 'cash',
 'status' => 'pending',
 'created_at' => now(),
 ]);
 // Decrease available seats
 DB::table('flights')->where('id', $flightId)->decrement('available_seats');
 DB::table('activity_logs')->insert([
 'user_id' => $userId,
 'action' => 'CREATE',
 'model_type' => 'booking',
 'model_id' => $bookingId,
 'new_values' => json_encode(['reference' => $reference, 'flight_id' => $flightId]),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'Booking created! Reference: ' . $reference, 'booking_reference' => $reference, 'booking_id' => $bookingId]);
 }
 public function cancel(Request $request, $id)
 {
 $userId = Session::get('user_id');
 $booking = DB::table('bookings')->where('id', $id)->where('user_id', $userId)->first();
 if (!$booking) {
 return response()->json(['message' => 'Booking not found.'], 404);
 }
 if ($booking->status === 'cancelled') {
 return response()->json(['message' => 'Already cancelled.'], 400);
 }
 DB::table('bookings')->where('id', $id)->update(['status' => 'cancelled']);
 DB::table('flights')->where('id', $booking->flight_id)->increment('available_seats');
 DB::table('activity_logs')->insert([
 'user_id' => $userId,
 'action' => 'UPDATE',
 'model_type' => 'booking',
 'model_id' => $id,
 'new_values' => json_encode(['status' => 'cancelled']),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'Booking cancelled.']);
 }
}
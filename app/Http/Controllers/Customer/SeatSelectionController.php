<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
class SeatSelectionController extends Controller
{
 public function index()
 {
 $userId = Session::get('user_id');
 $bookings = DB::table('bookings')
 ->join('flights', 'bookings.flight_id', '=', 'flights.id')
 ->join('airports as o', 'flights.origin_airport_id', '=', 'o.id')
 ->join('airports as d', 'flights.dest_airport_id', '=', 'd.id')
 ->join('airplanes', 'flights.airplane_id', '=', 'airplanes.id')
 ->leftJoin('seats', 'bookings.seat_id', '=', 'seats.id')
 ->where('bookings.user_id', $userId)
 ->where('bookings.status', '!=', 'cancelled')
 ->select(
 'bookings.id',
 'bookings.booking_reference',
 'bookings.passenger_name',
 'bookings.class',
 'bookings.seat_id',
 'bookings.total_fare',
 'bookings.status',
 'flights.id as flight_id',
 'flights.flight_number',
 'flights.airplane_id',
 'flights.departure_at',
 'flights.arrival_at',
 'airplanes.model as airplane_model',
 'seats.seat_number as current_seat',
 'seats.position as current_position',
 'o.iata_code as origin_code',
 'o.city as origin_city',
 'd.iata_code as dest_code',
 'd.city as dest_city'
 )
 ->orderBy('bookings.created_at', 'desc')
 ->get();
 return view('customer.seat-selection', ['bookings' => $bookings]);
 }
 public function bookings()
 {
 return $this->index();
 }
 public function map(Request $request)
 {
 $airplaneId = $request->query('airplane_id');
 $flightId = $request->query('flight_id');
 if (!$airplaneId || !$flightId) {
 return response()->json(['message' => 'Missing parameters'], 400);
 }
 $seats = DB::table('seats')
 ->where('airplane_id', $airplaneId)
 ->orderBy('seat_number')
 ->get();
 $takenSeatIds = DB::table('bookings')
 ->where('flight_id', $flightId)
 ->whereNotNull('seat_id')
 ->where('status', '!=', 'cancelled')
 ->pluck('seat_id')
 ->toArray();
 foreach ($seats as $seat) {
 $seat->is_taken = in_array($seat->id, $takenSeatIds);
 }
 $airplane = DB::table('airplanes')->where('id', $airplaneId)->first();
 return response()->json(['seats' => $seats, 'airplane' => $airplane]);
 }
 public function store(Request $request)
 {
 $userId = Session::get('user_id');
 $bookingId = $request->input('booking_id');
 $seatId = $request->input('seat_id');
 if (!$bookingId || !$seatId) {
 return response()->json(['message' => 'Booking and seat are required.'], 400);
 }
 $booking = DB::table('bookings')->where('id', $bookingId)->where('user_id', $userId)->first();
 if (!$booking) {
 return response()->json(['message' => 'Booking not found.'], 404);
 }
 $seat = DB::table('seats')->where('id', $seatId)->first();
 if (!$seat) {
 return response()->json(['message' => 'Seat not found.'], 404);
 }
 if ($seat->class !== $booking->class) {
 return response()->json(['message' => 'This is a ' . ucfirst($seat->class) . ' class seat. Your booking is ' . ucfirst($booking->class) . ' class.'], 400);
 }
 $taken = DB::table('bookings')
 ->where('flight_id', $booking->flight_id)
 ->where('seat_id', $seatId)
 ->where('status', '!=', 'cancelled')
 ->where('id', '!=', $bookingId)
 ->exists();
 if ($taken) {
 return response()->json(['message' => 'This seat is already taken.'], 400);
 }
 DB::table('bookings')->where('id', $bookingId)->update(['seat_id' => $seatId, 'updated_at' => now()]);
 // Get flight info for response
 $flight = DB::table('flights')
 ->join('airports as o', 'flights.origin_airport_id', '=', 'o.id')
 ->join('airports as d', 'flights.dest_airport_id', '=', 'd.id')
 ->where('flights.id', $booking->flight_id)
 ->select('flights.flight_number', 'flights.departure_at', 'o.iata_code as origin', 'd.iata_code as dest')
 ->first();
 DB::table('activity_logs')->insert([
 'user_id' => $userId,
 'action' => 'SEAT_ASSIGNED',
 'model_type' => 'booking',
 'model_id' => $bookingId,
 'new_values' => json_encode(['seat_id' => $seatId, 'seat_number' => $seat->seat_number]),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json([
 'success' => true,
 'message' => 'Seat assigned successfully!',
 'data' => [
 'seat_number' => $seat->seat_number,
 'seat_class' => ucfirst($seat->class),
 'seat_position' => ucfirst($seat->position),
 'booking_reference' => $booking->booking_reference,
 'passenger_name' => $booking->passenger_name,
 'flight_number' => $flight->flight_number,
 'route' => $flight->origin . ' → ' . $flight->dest,
 'departure' => $flight->departure_at,
 ]
 ]);
 }
}
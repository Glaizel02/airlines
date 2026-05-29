<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
class BoardingPassController extends Controller
{
 public function index()
 {
 $userId = Session::get('user_id');
 $passes = DB::table('boarding_passes')
 ->leftJoin('bookings', 'boarding_passes.booking_id', '=', 'bookings.id')
 ->leftJoin('flights', 'bookings.flight_id', '=', 'flights.id')
 ->leftJoin('seats', 'bookings.seat_id', '=', 'seats.id')
 ->leftJoin('airports as o', 'flights.origin_airport_id', '=', 'o.id')
 ->leftJoin('airports as d', 'flights.dest_airport_id', '=', 'd.id')
 ->where('bookings.user_id', $userId)
 ->select(
 'boarding_passes.*',
 'bookings.booking_reference',
 'bookings.passenger_name',
 'bookings.class',
 'flights.flight_number',
 'flights.departure_at',
 'flights.arrival_at',
 'seats.seat_number',
 'o.iata_code as origin_code',
 'o.city as origin_city',
 'd.iata_code as dest_code',
 'd.city as dest_city'
 )
 ->orderBy('boarding_passes.id', 'desc')
 ->get();
 return view('customer.boarding-passes', ['passes' => $passes]);
 }
 public function data()
 {
 $userId = Session::get('user_id');
 $passes = DB::table('boarding_passes')
 ->leftJoin('bookings', 'boarding_passes.booking_id', '=', 'bookings.id')
 ->leftJoin('flights', 'bookings.flight_id', '=', 'flights.id')
 ->leftJoin('seats', 'bookings.seat_id', '=', 'seats.id')
 ->leftJoin('airports as o', 'flights.origin_airport_id', '=', 'o.id')
 ->leftJoin('airports as d', 'flights.dest_airport_id', '=', 'd.id')
 ->where('bookings.user_id', $userId)
 ->select(
 'boarding_passes.*',
 'bookings.booking_reference',
 'bookings.passenger_name',
 'bookings.class',
 'flights.flight_number',
 'flights.departure_at',
 'flights.arrival_at',
 'seats.seat_number',
 'o.iata_code as origin_code',
 'o.city as origin_city',
 'd.iata_code as dest_code',
 'd.city as dest_city'
 )
 ->orderBy('boarding_passes.id', 'desc')
 ->get();
 return response()->json(['passes' => $passes]);
 }
 public function show($id)
 {
 $userId = Session::get('user_id');
 $pass = DB::table('boarding_passes')
 ->leftJoin('bookings', 'boarding_passes.booking_id', '=', 'bookings.id')
 ->leftJoin('flights', 'bookings.flight_id', '=', 'flights.id')
 ->leftJoin('seats', 'bookings.seat_id', '=', 'seats.id')
 ->leftJoin('airports as o', 'flights.origin_airport_id', '=', 'o.id')
 ->leftJoin('airports as d', 'flights.dest_airport_id', '=', 'd.id')
 ->where('boarding_passes.id', $id)
 ->where('bookings.user_id', $userId)
 ->select(
 'boarding_passes.*',
 'bookings.booking_reference',
 'bookings.passenger_name',
 'bookings.class',
 'flights.flight_number',
 'flights.departure_at',
 'flights.arrival_at',
 'seats.seat_number',
 'o.iata_code as origin_code',
 'o.city as origin_city',
 'd.iata_code as dest_code',
 'd.city as dest_city'
 )
 ->first();
 if (!$pass) {
 return response()->json(['message' => 'Not found.'], 404);
 }
 return response()->json(['pass' => $pass]);
 }
}
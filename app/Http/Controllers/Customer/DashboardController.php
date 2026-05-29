<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
class DashboardController extends Controller
{
 public function index()
 {
 $airports = DB::table('airports')->orderBy('city')->get();
 return view('customer.dashboard', ['airports' => $airports]);
 }
 public function stats()
 {
 $userId = Session::get('user_id');
 $totalBookings = DB::table('bookings')
 ->where('user_id', $userId)
 ->count();
 $upcomingFlights = DB::table('bookings')
 ->join('flights', 'bookings.flight_id', '=', 'flights.id')
 ->where('bookings.user_id', $userId)
 ->where('bookings.status', '!=', 'cancelled')
 ->where('flights.departure_at', '>', now())
 ->count();
 $totalSpent = DB::table('payments')
 ->join('bookings', 'payments.booking_id', '=', 'bookings.id')
 ->where('bookings.user_id', $userId)
 ->where('payments.status', 'paid')
 ->sum('payments.final_amount');
 $boardingPasses = DB::table('boarding_passes')
 ->join('bookings', 'boarding_passes.booking_id', '=', 'bookings.id')
 ->where('bookings.user_id', $userId)
 ->count();
 $recentBookings = DB::table('bookings')
 ->join('flights', 'bookings.flight_id', '=', 'flights.id')
 ->join('airports as o', 'flights.origin_airport_id', '=', 'o.id')
 ->join('airports as d', 'flights.dest_airport_id', '=', 'd.id')
 ->where('bookings.user_id', $userId)
 ->select(
 'bookings.id',
 'bookings.booking_reference',
 'bookings.class',
 'bookings.status',
 'flights.flight_number',
 'flights.departure_at',
 'o.iata_code as origin_code',
 'o.city as origin_city',
 'd.iata_code as dest_code',
 'd.city as dest_city'
 )
 ->orderBy('bookings.created_at', 'desc')
 ->limit(5)
 ->get()
 ->map(function ($b) {
 return [
 'id' => $b->id,
 'reference' => $b->booking_reference,
 'route' => $b->origin_code . ' → ' . $b->dest_code,
 'route_full' => $b->origin_city . ' → ' . $b->dest_city,
 'flight' => $b->flight_number,
 'date' => Carbon::parse($b->departure_at)->format('M d, Y'),
 'class' => ucfirst($b->class),
 'status' => ucfirst($b->status),
 ];
 });
 return response()->json([
 'total_bookings' => $totalBookings,
 'upcoming_flights' => $upcomingFlights,
 'total_spent' => $totalSpent,
 'boarding_passes' => $boardingPasses,
 'recent_bookings' => $recentBookings,
 ]);
 }
}
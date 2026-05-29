<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class DashboardController extends Controller
{
 public function index()
 {
 return view('admin.dashboard');
 }
 public function stats()
 {
 $now = Carbon::now();
 // Counts
 $totalUsers = DB::table('users')->where('role', 'customer')->count();
 $totalBookings = DB::table('bookings')->count();
 $totalFlights = DB::table('flights')->count();
 $totalAirplanes = DB::table('airplanes')->count();
 // Revenue
 $totalRevenue = DB::table('payments')->where('status', 'paid')->sum('final_amount');
 $pendingPayments = DB::table('payments')->where('status', 'pending')->sum('final_amount');
 // This month
 $monthStart = $now->copy()->startOfMonth();
 $monthRevenue = DB::table('payments')
 ->where('status', 'paid')
 ->where('paid_at', '>=', $monthStart)
 ->sum('final_amount');
 $monthBookings = DB::table('bookings')
 ->where('created_at', '>=', $monthStart)
 ->count();
 // Active flights (scheduled/boarding)
 $activeFlights = DB::table('flights')
 ->whereIn('status', ['scheduled', 'boarding'])
 ->where('departure_at', '>=', $now)
 ->count();
 // Pending addon requests
 $pendingAddons = DB::table('booking_addons')->where('status', 'pending')->count();
 // Recent bookings
 $recentBookings = DB::table('bookings')
 ->join('flights', 'bookings.flight_id', '=', 'flights.id')
 ->join('airports as o', 'flights.origin_airport_id', '=', 'o.id')
 ->join('airports as d', 'flights.dest_airport_id', '=', 'd.id')
 ->join('users', 'bookings.user_id', '=', 'users.id')
 ->select(
 'bookings.id',
 'bookings.booking_reference',
 'bookings.passenger_name',
 'bookings.class',
 'bookings.status',
 'bookings.total_fare',
 'bookings.created_at',
 'flights.flight_number',
 'flights.departure_at',
 'o.iata_code as origin_code',
 'd.iata_code as dest_code',
 'users.first_name',
 'users.last_name',
 'users.email'
 )
 ->orderBy('bookings.created_at', 'desc')
 ->limit(8)
 ->get()
 ->map(function ($b) {
 return [
 'id' => $b->id,
 'reference' => $b->booking_reference,
 'passenger' => $b->passenger_name,
 'customer' => $b->first_name . ' ' . $b->last_name,
 'email' => $b->email,
 'route' => $b->origin_code . ' → ' . $b->dest_code,
 'flight' => $b->flight_number,
 'class' => ucfirst($b->class),
 'fare' => $b->total_fare,
 'status' => ucfirst($b->status),
 'date' => Carbon::parse($b->created_at)->format('M d, Y'),
 'departure' => Carbon::parse($b->departure_at)->format('M d, Y H:i'),
 ];
 });
 // Recent activity
 $recentActivity = DB::table('activity_logs')
 ->join('users', 'activity_logs.user_id', '=', 'users.id')
 ->select(
 'activity_logs.*',
 'users.first_name',
 'users.last_name'
 )
 ->orderBy('activity_logs.created_at', 'desc')
 ->limit(10)
 ->get()
 ->map(function ($a) {
 return [
 'user' => $a->first_name . ' ' . $a->last_name,
 'action' => $a->action,
 'model' => $a->model_type,
 'time' => Carbon::parse($a->created_at)->diffForHumans(),
 ];
 });
 // Monthly revenue for chart (last 6 months)
 $monthlyRevenue = [];
 for ($i = 5; $i >= 0; $i--) {
 $month = $now->copy()->subMonths($i);
 $revenue = DB::table('payments')
 ->where('status', 'paid')
 ->whereYear('paid_at', $month->year)
 ->whereMonth('paid_at', $month->month)
 ->sum('final_amount');
 $monthlyRevenue[] = [
 'month' => $month->format('M'),
 'revenue' => (float) $revenue,
 ];
 }
 // Booking status breakdown
 $statusBreakdown = DB::table('bookings')
 ->select('status', DB::raw('count(*) as count'))
 ->groupBy('status')
 ->pluck('count', 'status');
 return response()->json([
 'total_users' => $totalUsers,
 'total_bookings' => $totalBookings,
 'total_flights' => $totalFlights,
 'total_airplanes' => $totalAirplanes,
 'total_revenue' => $totalRevenue,
 'pending_payments' => $pendingPayments,
 'month_revenue' => $monthRevenue,
 'month_bookings' => $monthBookings,
 'active_flights' => $activeFlights,
 'pending_addons' => $pendingAddons,
 'recent_bookings' => $recentBookings,
 'recent_activity' => $recentActivity,
 'monthly_revenue' => $monthlyRevenue,
 'status_breakdown' => $statusBreakdown,
 ]);
 }
}
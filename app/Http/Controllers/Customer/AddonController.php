<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
class AddonController extends Controller
{
 public function index()
 {
 $userId = Session::get('user_id');
 $bookings = DB::table('bookings')
 ->join('flights', 'bookings.flight_id', '=', 'flights.id')
 ->join('airports as o', 'flights.origin_airport_id', '=', 'o.id')
 ->join('airports as d', 'flights.dest_airport_id', '=', 'd.id')
 ->where('bookings.user_id', $userId)
 ->where('bookings.status', '!=', 'cancelled')
 ->select(
 'bookings.id',
 'bookings.booking_reference',
 'bookings.passenger_name',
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
 ->get();
 $addons = DB::table('addons')->where('is_active', 1)->orderBy('type')->orderBy('name')->get();
 return view('customer.addons', ['bookings' => $bookings, 'addons' => $addons]);
 }
 public function bookings()
 {
 $userId = Session::get('user_id');
 $bookings = DB::table('bookings')
 ->join('flights', 'bookings.flight_id', '=', 'flights.id')
 ->join('airports as o', 'flights.origin_airport_id', '=', 'o.id')
 ->join('airports as d', 'flights.dest_airport_id', '=', 'd.id')
 ->where('bookings.user_id', $userId)
 ->where('bookings.status', '!=', 'cancelled')
 ->select('bookings.id','bookings.booking_reference','bookings.passenger_name','bookings.class','flights.flight_number','flights.departure_at','o.iata_code as origin_code','d.iata_code as dest_code')
 ->orderBy('bookings.created_at', 'desc')
 ->get();
 return response()->json(['bookings' => $bookings]);
 }
 public function list()
 {
 $addons = DB::table('addons')->where('is_active', 1)->orderBy('type')->orderBy('name')->get();
 return response()->json(['addons' => $addons]);
 }
 public function myAddons(Request $request)
 {
 $userId = Session::get('user_id');
 $bookingId = $request->query('booking_id');
 $query = DB::table('booking_addons')
 ->join('addons', 'booking_addons.addon_id', '=', 'addons.id')
 ->join('bookings', 'booking_addons.booking_id', '=', 'bookings.id')
 ->where('bookings.user_id', $userId);
 if ($bookingId) {
 $query->where('booking_addons.booking_id', $bookingId);
 }
 $myAddons = $query->select(
 'booking_addons.id',
 'booking_addons.booking_id',
 'booking_addons.quantity',
 'booking_addons.price_at_booking',
 'booking_addons.status',
 'addons.name',
 'addons.price',
 'addons.type',
 'bookings.booking_reference'
 )->orderBy('booking_addons.id', 'desc')->get();
 return response()->json(['my_addons' => $myAddons]);
 }
 public function store(Request $request)
 {
 $userId = Session::get('user_id');
 $bookingId = $request->input('booking_id');
 $addonId = $request->input('addon_id');
 $quantity = $request->input('quantity', 1);
 if (!$bookingId || !$addonId) {
 return response()->json(['message' => 'Booking and addon are required.'], 400);
 }
 $booking = DB::table('bookings')->where('id', $bookingId)->where('user_id', $userId)->first();
 if (!$booking) {
 return response()->json(['message' => 'Booking not found.'], 404);
 }
 $addon = DB::table('addons')->where('id', $addonId)->where('is_active', 1)->first();
 if (!$addon) {
 return response()->json(['message' => 'Add-on not found or inactive.'], 404);
 }
 $exists = DB::table('booking_addons')
 ->where('booking_id', $bookingId)
 ->where('addon_id', $addonId)
 ->first();
 if ($exists) {
 DB::table('booking_addons')->where('id', $exists->id)->update([
 'quantity' => $exists->quantity + $quantity,
 'status' => 'pending'
 ]);
 } else {
 DB::table('booking_addons')->insert([
 'booking_id' => $bookingId,
 'addon_id' => $addonId,
 'price_at_booking' => $addon->price,
 'quantity' => $quantity,
 'status' => 'pending',
 'created_at' => now()
 ]);
 }
 DB::table('activity_logs')->insert([
 'user_id' => $userId,
 'action' => 'ADDON_REQUESTED',
 'model_type' => 'booking_addon',
 'model_id' => $bookingId,
 'new_values' => json_encode(['addon' => $addon->name, 'qty' => $quantity, 'price' => $addon->price]),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json([
 'success' => true,
 'message' => $addon->name . ' requested! Waiting for admin confirmation.'
 ]);
 }
 public function remove($id, Request $request)
 {
 $userId = Session::get('user_id');
 $record = DB::table('booking_addons')
 ->join('bookings', 'booking_addons.booking_id', '=', 'bookings.id')
 ->where('booking_addons.id', $id)
 ->where('bookings.user_id', $userId)
 ->select('booking_addons.*')
 ->first();
 if (!$record) {
 return response()->json(['message' => 'Not found.'], 404);
 }
 if ($record->status === 'confirmed') {
 return response()->json(['message' => 'Cannot remove confirmed add-ons. Contact support.'], 400);
 }
 DB::table('booking_addons')->where('id', $id)->delete();
 return response()->json(['success' => true, 'message' => 'Add-on request cancelled.']);
 }
}
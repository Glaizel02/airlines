<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
class PaymentController extends Controller
{
 public function index()
 {
 return view('customer.payments');
 }
 public function data()
 {
 $userId = Session::get('user_id');
 $payments = DB::table('payments')
 ->join('bookings', 'payments.booking_id', '=', 'bookings.id')
 ->join('flights', 'bookings.flight_id', '=', 'flights.id')
 ->join('airports as o', 'flights.origin_airport_id', '=', 'o.id')
 ->join('airports as d', 'flights.dest_airport_id', '=', 'd.id')
 ->where('bookings.user_id', $userId)
 ->select(
 'payments.*',
 'bookings.booking_reference',
 'bookings.passenger_name',
 'bookings.class',
 'flights.flight_number',
 'flights.departure_at',
 'o.iata_code as origin_code',
 'd.iata_code as dest_code'
 )
 ->orderBy('payments.id', 'desc')
 ->get();
 $totalPaid = $payments->where('status', 'paid')->sum('final_amount');
 $totalPending = $payments->where('status', 'pending')->sum('final_amount');
 $totalRefunded = $payments->where('status', 'refunded')->sum('final_amount');
 $formatted = $payments->map(function ($p) {
 return [
 'id' => $p->id,
 'booking_reference' => $p->booking_reference,
 'passenger_name' => $p->passenger_name,
 'amount' => $p->amount,
 'final_amount' => $p->final_amount,
 'discount' => $p->discount,
 'payment_method' => $p->payment_method,
 'status' => ucfirst($p->status),
 'transaction_id' => $p->transaction_id,
 'paid_at' => $p->paid_at ? Carbon::parse($p->paid_at)->format('M d, Y') : null,
 'date' => $p->created_at ? Carbon::parse($p->created_at)->format('M d, Y') : '—',
 'flight_number' => $p->flight_number,
 'route' => $p->origin_code . ' → ' . $p->dest_code,
 'flight_date' => $p->departure_at ? Carbon::parse($p->departure_at)->format('M d, Y h:i A') : '—',
 'created_at' => $p->created_at ? Carbon::parse($p->created_at)->format('M d, Y h:i A') : '—',
 ];
 });
 // Add-on receipts
 $addonPayments = DB::table('booking_addons')
 ->join('addons', 'booking_addons.addon_id', '=', 'addons.id')
 ->join('bookings', 'booking_addons.booking_id', '=', 'bookings.id')
 ->join('flights', 'bookings.flight_id', '=', 'flights.id')
 ->join('airports as o', 'flights.origin_airport_id', '=', 'o.id')
 ->join('airports as d', 'flights.dest_airport_id', '=', 'd.id')
 ->where('bookings.user_id', $userId)
 ->select(
 'booking_addons.id',
 'booking_addons.quantity',
 'booking_addons.price_at_booking',
 'booking_addons.status',
 'booking_addons.created_at',
 'addons.name as addon_name',
 'addons.type as addon_type',
 'bookings.booking_reference',
 'bookings.passenger_name',
 'flights.flight_number',
 'o.iata_code as origin_code',
 'd.iata_code as dest_code'
 )
 ->orderBy('booking_addons.id', 'desc')
 ->get();
 return response()->json([
 'payments' => $formatted,
 'addon_payments' => $addonPayments,
 'stats' => [
 'total' => $payments->count(),
 'paid_amount' => $totalPaid,
 'pending_amount' => $totalPending,
 'refunded_amount' => $totalRefunded,
 ]
 ]);
 }
 public function show($id)
 {
 $userId = Session::get('user_id');
 $payment = DB::table('payments')
 ->join('bookings', 'payments.booking_id', '=', 'bookings.id')
 ->join('flights', 'bookings.flight_id', '=', 'flights.id')
 ->join('airports as o', 'flights.origin_airport_id', '=', 'o.id')
 ->join('airports as d', 'flights.dest_airport_id', '=', 'd.id')
 ->where('payments.id', $id)
 ->where('bookings.user_id', $userId)
 ->select(
 'payments.*',
 'bookings.booking_reference',
 'bookings.passenger_name',
 'flights.flight_number',
 'flights.departure_at',
 'o.iata_code as origin_code',
 'd.iata_code as dest_code'
 )
 ->first();
 if (!$payment) {
 return response()->json(['message' => 'Not found.'], 404);
 }
 return response()->json([
 'id' => $payment->id,
 'booking_reference' => $payment->booking_reference,
 'passenger_name' => $payment->passenger_name,
 'amount' => $payment->amount,
 'final_amount' => $payment->final_amount,
 'discount' => $payment->discount,
 'payment_method' => $payment->payment_method,
 'status' => ucfirst($payment->status),
 'transaction_id' => $payment->transaction_id,
 'paid_at' => $payment->paid_at ? Carbon::parse($payment->paid_at)->format('M d, Y h:i A') : null,
 'created_at' => $payment->created_at ? Carbon::parse($payment->created_at)->format('M d, Y h:i A') : '—',
 'flight_number' => $payment->flight_number,
 'route' => $payment->origin_code . ' → ' . $payment->dest_code,
 'flight_date' => $payment->departure_at ? Carbon::parse($payment->departure_at)->format('M d, Y h:i A') : '—',
 ]);
 }
  public function pay(Request $request, $id)
 {
 $userId = Session::get('user_id');
 $payment = DB::table('payments')
 ->join('bookings', 'payments.booking_id', '=', 'bookings.id')
 ->where('payments.id', $id)
 ->where('bookings.user_id', $userId)
 ->select('payments.*')
 ->first();
 if (!$payment) {
 return response()->json(['message' => 'Payment not found.'], 404);
 }
 if ($payment->status === 'paid') {
 return response()->json(['message' => 'Already paid.'], 400);
 }
 $method = $request->input('payment_method', 'cash');
 DB::table('payments')->where('id', $id)->update([
 'status' => 'paid',
 'payment_method' => $method,
 'paid_at' => now(),
 'transaction_id' => 'TXN-' . strtoupper(uniqid()),
 ]);
 DB::table('activity_logs')->insert([
 'user_id' => $userId,
 'action' => 'PAYMENT',
 'model_type' => 'payment',
 'model_id' => $id,
 'new_values' => json_encode(['status' => 'paid', 'method' => $method]),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['success' => true, 'message' => 'Payment successful!']);
 }
}
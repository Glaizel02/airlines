<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
class PaymentController extends Controller
{
 public function index()
 {
 return view('admin.payments');
 }
 public function data()
 {
 $payments = DB::table('payments')
 ->leftJoin('bookings', 'payments.booking_id', '=', 'bookings.id')
 ->select(
 'payments.*',
 'bookings.booking_reference',
 'bookings.passenger_name'
 )
 ->orderBy('payments.id', 'asc')
 ->get();
 return response()->json(['payments' => $payments]);
 }
 public function updateStatus(Request $request, $id)
 {
 $newStatus = $request->input('status');
 $transactionId = $request->input('transaction_id');
 $validStatuses = ['pending', 'paid', 'failed', 'refunded'];
 if (!in_array($newStatus, $validStatuses)) {
 return response()->json(['message' => 'Invalid status.'], 400);
 }
 $payment = DB::table('payments')->where('id', $id)->first();
 if (!$payment) {
 return response()->json(['message' => 'Payment not found.'], 404);
 }
 $oldStatus = $payment->status;
 $updateData = [
 'status' => $newStatus,
 ];
 if ($transactionId) {
 $updateData['transaction_id'] = $transactionId;
 }
 if ($newStatus === 'paid' && !$payment->paid_at) {
 $updateData['paid_at'] = now();
 }
 DB::table('payments')->where('id', $id)->update($updateData);
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'UPDATE',
 'model_type' => 'payment',
 'model_id' => $id,
 'old_values' => json_encode(['status' => $oldStatus]),
 'new_values' => json_encode(['status' => $newStatus, 'transaction_id' => $transactionId]),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'Payment status updated to ' . $newStatus . '.']);
 }
 // =====================================================
 // ADD-ON REQUESTS
 // =====================================================
 public function addonRequests()
 {
 $requests = DB::table('booking_addons')
 ->join('addons', 'booking_addons.addon_id', '=', 'addons.id')
 ->join('bookings', 'booking_addons.booking_id', '=', 'bookings.id')
 ->join('users', 'bookings.user_id', '=', 'users.id')
 ->join('flights', 'bookings.flight_id', '=', 'flights.id')
 ->leftJoin('airports as o', 'flights.origin_airport_id', '=', 'o.id')
 ->leftJoin('airports as d', 'flights.dest_airport_id', '=', 'd.id')
 ->select(
 'booking_addons.id',
 'booking_addons.booking_id',
 'booking_addons.quantity',
 'booking_addons.price_at_booking',
 'booking_addons.status',
 'booking_addons.created_at',
 'addons.name as addon_name',
 'addons.type as addon_type',
 'addons.price as addon_current_price',
 'bookings.booking_reference',
 'bookings.passenger_name',
 'bookings.class',
 'flights.flight_number',
 'o.iata_code as origin_code',
 'd.iata_code as dest_code',
 DB::raw("CONCAT(users.first_name, ' ', users.last_name) as customer_name"),
 'users.email as customer_email'
 )
 ->orderByRaw("FIELD(booking_addons.status, 'pending', 'confirmed', 'rejected')")
 ->orderBy('booking_addons.created_at', 'desc')
 ->get();
 return response()->json(['addon_requests' => $requests]);
 }
 public function confirmAddon(Request $request, $id)
 {
 $record = DB::table('booking_addons')->where('id', $id)->first();
 if (!$record) {
 return response()->json(['message' => 'Add-on request not found.'], 404);
 }
 if ($record->status === 'confirmed') {
 return response()->json(['message' => 'Already confirmed.'], 400);
 }
 // Update status to confirmed
 DB::table('booking_addons')->where('id', $id)->update(['status' => 'confirmed']);
 // Calculate total add-on cost for this booking
 $addonTotal = DB::table('booking_addons')
 ->where('booking_id', $record->booking_id)
 ->where('status', 'confirmed')
 ->sum(DB::raw('price_at_booking * quantity'));
 // Get booking base fare
 $booking = DB::table('bookings')->where('id', $record->booking_id)->first();
 // Check if payment exists for this booking
 $payment = DB::table('payments')->where('booking_id', $record->booking_id)->first();
 $newAmount = $booking->total_fare + $addonTotal;
 if ($payment) {
 // Update existing payment
 $newFinal = $newAmount - ($payment->discount ?? 0);
 DB::table('payments')->where('id', $payment->id)->update([
 'amount' => $newAmount,
 'final_amount' => $newFinal,
 ]);
 } else {
 // Create new payment for this booking
 DB::table('payments')->insert([
 'booking_id' => $record->booking_id,
 'amount' => $newAmount,
 'discount' => 0,
 'final_amount' => $newAmount,
 'payment_method' => 'cash',
 'status' => 'pending',
 'created_at' => now(),
 ]);
 }
 // Update booking total_fare
 DB::table('bookings')->where('id', $record->booking_id)->update([
 'total_fare' => $newAmount,
 'updated_at' => now()
 ]);
 // Get addon name for log
 $addon = DB::table('addons')->where('id', $record->addon_id)->first();
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'ADDON_CONFIRMED',
 'model_type' => 'booking_addon',
 'model_id' => $id,
 'new_values' => json_encode([
 'addon' => $addon->name ?? '',
 'quantity' => $record->quantity,
 'price' => $record->price_at_booking,
 'booking_ref' => $booking->booking_reference,
 'new_total' => $newAmount
 ]),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json([
 'success' => true,
 'message' => 'Add-on confirmed. Payment updated to ₱' . number_format($newAmount, 2) . '.'
 ]);
 }
 public function rejectAddon(Request $request, $id)
 {
 $record = DB::table('booking_addons')->where('id', $id)->first();
 if (!$record) {
 return response()->json(['message' => 'Add-on request not found.'], 404);
 }
 if ($record->status === 'rejected') {
 return response()->json(['message' => 'Already rejected.'], 400);
 }
 $wasConfirmed = $record->status === 'confirmed';
 DB::table('booking_addons')->where('id', $id)->update(['status' => 'rejected']);
 // If it was confirmed, recalculate payment
 if ($wasConfirmed) {
 $addonTotal = DB::table('booking_addons')
 ->where('booking_id', $record->booking_id)
 ->where('status', 'confirmed')
 ->sum(DB::raw('price_at_booking * quantity'));
 $booking = DB::table('bookings')->where('id', $record->booking_id)->first();
 $baseFare = $booking->total_fare - ($record->price_at_booking * $record->quantity);
 $newAmount = $baseFare + $addonTotal;
 DB::table('bookings')->where('id', $record->booking_id)->update([
 'total_fare' => $newAmount,
 'updated_at' => now()
 ]);
 $payment = DB::table('payments')->where('booking_id', $record->booking_id)->first();
 if ($payment) {
 DB::table('payments')->where('id', $payment->id)->update([
 'amount' => $newAmount,
 'final_amount' => $newAmount - ($payment->discount ?? 0),
 ]);
 }
 }
 $addon = DB::table('addons')->where('id', $record->addon_id)->first();
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'ADDON_REJECTED',
 'model_type' => 'booking_addon',
 'model_id' => $id,
 'new_values' => json_encode(['addon' => $addon->name ?? '', 'booking_id' => $record->booking_id]),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json([
 'success' => true,
 'message' => 'Add-on rejected.'
 ]);
 }
}
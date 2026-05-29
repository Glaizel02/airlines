<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
class NotificationController extends Controller
{
 public function index()
 {
 $userId = Session::get('user_id');
 $logs = DB::table('activity_logs')
 ->where('user_id', $userId)
 ->orderBy('created_at', 'desc')
 ->limit(10)
 ->get();
 $notifications = $logs->map(function ($log) {
 $type = 'general';
 if (str_contains($log->action, 'BOOK')) {
 $type = 'booking';
 } elseif (str_contains($log->action, 'FLIGHT')) {
 $type = 'flight';
 } elseif (str_contains($log->action, 'PAY')) {
 $type = 'payment';
 }
 return [
 'id' => $log->id,
 'type' => $type,
 'message' => $log->action,
 'time' => \Carbon\Carbon::parse($log->created_at)->diffForHumans(),
 ];
 });
 return response()->json([
 'notifications' => $notifications,
 ]);
 }
 public function clear()
 {
 $userId = Session::get('user_id');
 DB::table('activity_logs')
 ->where('user_id', $userId)
 ->delete();
 return response()->json(['message' => 'Cleared']);
 }
}
<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ActivityLogController extends Controller
{
 public function index()
 {
 return view('admin.activity-logs');
 }
 public function data()
 {
 $logs = DB::table('activity_logs')
 ->leftJoin('users', 'activity_logs.user_id', '=', 'users.id')
 ->select(
 'activity_logs.*',
 DB::raw("CONCAT(users.first_name, ' ', users.last_name) as user_name")
 )
 ->orderBy('activity_logs.id', 'asc')
 ->get();
 return response()->json(['logs' => $logs]);
 }
 public function clear()
 {
 DB::table('activity_logs')->truncate();
 return response()->json(['message' => 'All activity logs cleared.']);
 }
}
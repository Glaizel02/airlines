<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
class LogoutController extends Controller
{
 public function logout(Request $request)
 {
 $userId = Session::get('user_id');
 if ($userId) {
 $userExists = DB::table('users')->where('id', $userId)->exists();
 if ($userExists) {
 DB::table('activity_logs')->insert([
 'user_id' => $userId,
 'action' => 'LOGOUT',
 'model_type' => 'user',
 'model_id' => $userId,
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 }
 }
 Session::flush();
 return redirect('/login');
 }
}
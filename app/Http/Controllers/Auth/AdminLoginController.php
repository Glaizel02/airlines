<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
class AdminLoginController extends Controller
{
 public function show()
 {
 return view('auth.admin-login');
 }
 public function login(Request $request)
 {
 $request->validate([
 'email' => 'required|email',
 'password' => 'required|string',
 ]);
 $user = DB::table('users')->where('email', $request->email)->first();
 if (!$user || !Hash::check($request->password, $user->password)) {
 return response()->json(['message' => 'Invalid email or password.'], 401);
 }
 if (!in_array($user->role, ['admin', 'owner'])) {
 return response()->json(['message' => 'Access denied. Admin credentials required.'], 401);
 }
 Session::put('user_id', $user->id);
 Session::put('admin_name', $user->first_name . ' ' . $user->last_name);
 Session::put('user_email', $user->email);
 Session::put('user_role', $user->role);
 Session::put('logged_in', true);
 DB::table('activity_logs')->insert([
 'user_id' => $user->id,
 'action' => 'LOGIN',
 'model_type' => 'user',
 'model_id' => $user->id,
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json([
 'message' => 'Welcome back, Admin!',
 'redirect' => '/admin/dashboard'
 ], 200);
 }
}
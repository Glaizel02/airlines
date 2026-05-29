<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
class LoginController extends Controller
{
 public function show()
 {
 return view('auth.login');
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
 if (!$user->is_active) {
 return response()->json(['message' => 'Your account has been deactivated.'], 401);
 }
 Session::put('user_id', $user->id);
 Session::put('user_name', $user->first_name . ' ' . $user->last_name);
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
 'message' => 'Login successful!',
 'redirect' => '/dashboard'
 ], 200);
 }
}
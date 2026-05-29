<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ForgotPasswordController extends Controller
{
 public function show()
 {
 return view('auth.forgotpassword');
 }
 public function sendReset(Request $request)
 {
 $request->validate([
 'email' => 'required|email',
 ]);
 $user = DB::table('users')->where('email', $request->email)->first();
 if (!$user) {
 return response()->json(['message' => 'No account found with that email.'], 404);
 }
 DB::table('activity_logs')->insert([
 'user_id' => $user->id,
 'action' => 'PASSWORD_RESET_REQUEST',
 'description' => 'Password reset requested',
 'created_at' => now(),
 ]);
 return response()->json([
 'message' => 'Password reset link has been sent to your email.'
 ], 200);
 }
}
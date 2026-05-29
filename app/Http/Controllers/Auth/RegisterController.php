<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
class RegisterController extends Controller
{
 public function show()
 {
 return view('auth.register');
 }
 public function register(Request $request)
 {
 $request->validate([
 'first_name' => 'required|string|max:100',
 'last_name' => 'required|string|max:100',
 'email' => 'required|email|max:150',
 'phone_number' => 'required|string|max:20',
 'nationality' => 'required|string|max:100',
 'password' => 'required|string|min:8',
 'password_confirmation' => 'required|string|min:8',
 ]);
 if ($request->password !== $request->password_confirmation) {
 return response()->json([
 'message' => 'Passwords do not match.'
 ], 422);
 }
 $exists = DB::table('users')->where('email', $request->email)->exists();
 if ($exists) {
 return response()->json([
 'message' => 'Email already registered.'
 ], 422);
 }
 try {
 DB::table('users')->insert([
 'first_name' => $request->first_name,
 'last_name' => $request->last_name,
 'email' => $request->email,
 'phone' => $request->phone_number,
 'nationality' => $request->nationality,
 'password' => Hash::make($request->password),
 'role' => 'customer',
 'created_at' => now(),
 'updated_at' => now(),
 ]);
 } catch (\Exception $e) {
 return response()->json([
 'message' => $e->getMessage()
 ], 500);
 }
 return response()->json([
 'message' => 'Account created successfully!',
 'redirect' => '/login'
 ], 201);
 }
}
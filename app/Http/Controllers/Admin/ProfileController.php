<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
class ProfileController extends Controller
{
 public function index()
 {
 return view('admin.profile');
 }
 public function data()
 {
 $userId = Session::get('user_id');
 $user = DB::table('users')
 ->select('id', 'first_name', 'last_name', 'email', 'role', 'phone', 'nationality', 'is_active', 'created_at')
 ->where('id', $userId)
 ->first();
 return response()->json(['user' => $user]);
 }
 public function update(Request $request)
 {
 $userId = Session::get('user_id');
 $firstName = $request->input('first_name');
 $lastName = $request->input('last_name');
 $email = $request->input('email');
 $phone = $request->input('phone');
 $nationality = $request->input('nationality');
 if (!$firstName || !$lastName || !$email) {
 return response()->json(['message' => 'First name, last name, and email are required.'], 400);
 }
 $exists = DB::table('users')->where('email', $email)->where('id', '!=', $userId)->first();
 if ($exists) {
 return response()->json(['message' => 'Email already in use by another account.'], 400);
 }
 DB::table('users')->where('id', $userId)->update([
 'first_name' => $firstName,
 'last_name' => $lastName,
 'email' => $email,
 'phone' => $phone ?: null,
 'nationality' => $nationality ?: null,
 'updated_at' => now(),
 ]);
 // Update session name
 Session::put('admin_name', $firstName . ' ' . $lastName);
 Session::put('user_email', $email);
 DB::table('activity_logs')->insert([
 'user_id' => $userId,
 'action' => 'UPDATE',
 'model_type' => 'user',
 'model_id' => $userId,
 'new_values' => json_encode(['email' => $email, 'phone' => $phone, 'nationality' => $nationality]),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'Profile updated successfully.']);
 }
 public function password(Request $request)
 {
 $userId = Session::get('user_id');
 $currentPassword = $request->input('current_password');
 $newPassword = $request->input('new_password');
 $confirmation = $request->input('new_password_confirmation');
 if (!$currentPassword || !$newPassword) {
 return response()->json(['message' => 'All password fields are required.'], 400);
 }
 if (strlen($newPassword) < 6) {
 return response()->json(['message' => 'New password must be at least 6 characters.'], 400);
 }
 if ($newPassword !== $confirmation) {
 return response()->json(['message' => 'New passwords do not match.'], 400);
 }
 $user = DB::table('users')->where('id', $userId)->first();
 if (!$user || !Hash::check($currentPassword, $user->password)) {
 return response()->json(['message' => 'Current password is incorrect.'], 400);
 }
 DB::table('users')->where('id', $userId)->update([
 'password' => Hash::make($newPassword),
 'updated_at' => now(),
 ]);
 DB::table('activity_logs')->insert([
 'user_id' => $userId,
 'action' => 'UPDATE',
 'model_type' => 'user',
 'model_id' => $userId,
 'new_values' => json_encode(['password' => 'changed']),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'Password updated successfully.']);
 }
}
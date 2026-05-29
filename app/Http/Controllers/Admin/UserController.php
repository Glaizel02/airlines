<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
class UserController extends Controller
{
 public function index()
 {
 return view('admin.users');
 }
 public function data()
 {
 $users = DB::table('users')
 ->select('id', 'first_name', 'last_name', 'email', 'role', 'phone', 'nationality', 'is_active', 'created_at')
 ->orderBy('id', 'asc')
 ->get();
 return response()->json(['users' => $users]);
 }
 public function store(Request $request)
 {
 $firstName = $request->input('first_name');
 $lastName = $request->input('last_name');
 $email = $request->input('email');
 $password = $request->input('password');
 $role = $request->input('role', 'customer');
 $phone = $request->input('phone');
 $nationality = $request->input('nationality');
 $isActive = $request->input('is_active', 1);
 if (!$firstName || !$lastName || !$email || !$password) {
 return response()->json(['message' => 'First name, last name, email, and password are required.'], 400);
 }
 if (strlen($password) < 6) {
 return response()->json(['message' => 'Password must be at least 6 characters.'], 400);
 }
 $exists = DB::table('users')->where('email', $email)->first();
 if ($exists) {
 return response()->json(['message' => 'Email already exists.'], 400);
 }
 $validRoles = ['admin', 'staff', 'customer'];
 if (!in_array($role, $validRoles)) {
 return response()->json(['message' => 'Invalid role.'], 400);
 }
 DB::table('users')->insert([
 'first_name' => $firstName,
 'last_name' => $lastName,
 'email' => $email,
 'password' => Hash::make($password),
 'role' => $role,
 'phone' => $phone ?: null,
 'nationality' => $nationality ?: null,
 'is_active' => $isActive,
 'created_at' => now(),
 'updated_at' => now(),
 ]);
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'CREATE',
 'model_type' => 'user',
 'model_id' => DB::getPdo()->lastInsertId(),
 'new_values' => json_encode(['email' => $email, 'role' => $role]),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'User created successfully.']);
 }
 public function update(Request $request, $id)
 {
 $firstName = $request->input('first_name');
 $lastName = $request->input('last_name');
 $email = $request->input('email');
 $password = $request->input('password');
 $role = $request->input('role', 'customer');
 $phone = $request->input('phone');
 $nationality = $request->input('nationality');
 $isActive = $request->input('is_active', 1);
 if (!$firstName || !$lastName || !$email) {
 return response()->json(['message' => 'First name, last name, and email are required.'], 400);
 }
 $exists = DB::table('users')->where('email', $email)->where('id', '!=', $id)->first();
 if ($exists) {
 return response()->json(['message' => 'Email already exists.'], 400);
 }
 $validRoles = ['admin', 'staff', 'customer'];
 if (!in_array($role, $validRoles)) {
 return response()->json(['message' => 'Invalid role.'], 400);
 }
 $old = DB::table('users')->where('id', $id)->first();
 if (!$old) {
 return response()->json(['message' => 'User not found.'], 404);
 }
 $updateData = [
 'first_name' => $firstName,
 'last_name' => $lastName,
 'email' => $email,
 'role' => $role,
 'phone' => $phone ?: null,
 'nationality' => $nationality ?: null,
 'is_active' => $isActive,
 'updated_at' => now(),
 ];
 if ($password) {
 if (strlen($password) < 6) {
 return response()->json(['message' => 'Password must be at least 6 characters.'], 400);
 }
 $updateData['password'] = Hash::make($password);
 }
 DB::table('users')->where('id', $id)->update($updateData);
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'UPDATE',
 'model_type' => 'user',
 'model_id' => $id,
 'old_values' => json_encode(['email' => $old->email, 'role' => $old->role, 'is_active' => $old->is_active]),
 'new_values' => json_encode(['email' => $email, 'role' => $role, 'is_active' => $isActive]),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'User updated successfully.']);
 }
 public function delete(Request $request, $id)
 {
 $user = DB::table('users')->where('id', $id)->first();
 if (!$user) {
 return response()->json(['message' => 'User not found.'], 404);
 }
 // Prevent self-delete
 if ($id == Session::get('user_id')) {
 return response()->json(['message' => 'Cannot delete your own account.'], 400);
 }
 // Check if user has bookings
 $hasBookings = DB::table('bookings')->where('user_id', $id)->exists();
 if ($hasBookings) {
 return response()->json(['message' => 'Cannot delete. This user has bookings. Deactivate instead.'], 400);
 }
 DB::table('users')->where('id', $id)->delete();
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'DELETE',
 'model_type' => 'user',
 'model_id' => $id,
 'old_values' => json_encode(['email' => $user->email, 'role' => $user->role]),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'User deleted successfully.']);
 }
}
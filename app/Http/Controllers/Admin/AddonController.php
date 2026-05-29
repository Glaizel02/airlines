<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
class AddonController extends Controller
{
 public function index()
 {
 return view('admin.addons');
 }
 public function data()
 {
 $addons = DB::table('addons')->orderBy('id', 'asc')->get();
 return response()->json(['addons' => $addons]);
 }
 public function store(Request $request)
 {
 $name = $request->input('name');
 $description = $request->input('description');
 $type = $request->input('type');
 $price = $request->input('price');
 $isActive = $request->input('is_active', 1);
 if (!$name || !$type || !$price) {
 return response()->json(['message' => 'Name, type, and price are required.'], 400);
 }
 $validTypes = ['meal', 'baggage', 'wifi', 'insurance', 'priority_boarding'];
 if (!in_array($type, $validTypes)) {
 return response()->json(['message' => 'Invalid type.'], 400);
 }
 DB::table('addons')->insert([
 'name' => $name,
 'description' => $description ?: null,
 'type' => $type,
 'price' => $price,
 'is_active' => $isActive,
 'created_at' => now(),
 ]);
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'CREATE',
 'model_type' => 'addon',
 'model_id' => DB::getPdo()->lastInsertId(),
 'new_values' => json_encode($request->all()),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'Add-on created successfully.']);
 }
 public function update(Request $request, $id)
 {
 $name = $request->input('name');
 $description = $request->input('description');
 $type = $request->input('type');
 $price = $request->input('price');
 $isActive = $request->input('is_active', 1);
 if (!$name || !$type || !$price) {
 return response()->json(['message' => 'Name, type, and price are required.'], 400);
 }
 $validTypes = ['meal', 'baggage', 'wifi', 'insurance', 'priority_boarding'];
 if (!in_array($type, $validTypes)) {
 return response()->json(['message' => 'Invalid type.'], 400);
 }
 $old = DB::table('addons')->where('id', $id)->first();
 if (!$old) {
 return response()->json(['message' => 'Add-on not found.'], 404);
 }
 DB::table('addons')->where('id', $id)->update([
 'name' => $name,
 'description' => $description ?: null,
 'type' => $type,
 'price' => $price,
 'is_active' => $isActive,
 ]);
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'UPDATE',
 'model_type' => 'addon',
 'model_id' => $id,
 'old_values' => json_encode($old),
 'new_values' => json_encode($request->all()),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'Add-on updated successfully.']);
 }
 public function delete(Request $request, $id)
 {
 $addon = DB::table('addons')->where('id', $id)->first();
 if (!$addon) {
 return response()->json(['message' => 'Add-on not found.'], 404);
 }
 $hasBookings = DB::table('booking_addons')->where('addon_id', $id)->exists();
 if ($hasBookings) {
 return response()->json(['message' => 'Cannot delete. This add-on is linked to bookings.'], 400);
 }
 DB::table('addons')->where('id', $id)->delete();
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'DELETE',
 'model_type' => 'addon',
 'model_id' => $id,
 'old_values' => json_encode($addon),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['message' => 'Add-on deleted successfully.']);
 }
}
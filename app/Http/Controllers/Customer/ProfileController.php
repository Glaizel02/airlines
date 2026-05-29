<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class ProfileController extends Controller
{
    public function index()
    {
        return view('customer.profile');
    }

    public function data()
    {
        $userId = Session::get('user_id');
        if (!$userId) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $user = DB::table('users')->where('id', $userId)->first();
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $totalFlights = DB::table('bookings')
            ->where('user_id', $userId)
            ->whereIn('status', ['confirmed', 'completed'])
            ->count();

        return response()->json([
            'user' => [
                'first_name' => $user->first_name ?? '',
                'last_name' => $user->last_name ?? '',
                'email' => $user->email ?? '',
                'phone' => $user->phone ?? '',
                'address' => $user->address ?? '',
                'city' => $user->city ?? '',
                'country' => $user->country ?? '',
                'gender' => $user->gender ?? '',
                'avatar' => $user->avatar ?? null,
                'status' => ucfirst($user->status ?? 'active'),
                'member_since' => date('M d, Y', strtotime($user->created_at)),
                'total_flights' => $totalFlights,
            ]
        ]);
    }

    // Handles BOTH Text data and Avatar File Upload in one request
    public function update(Request $request)
    {
        $userId = Session::get('user_id');
        if (!$userId) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $firstName = $request->input('first_name');
        $lastName = $request->input('last_name');

        if (empty($firstName) || empty($lastName)) {
            return response()->json(['message' => 'First name and last name are required'], 400);
        }

        // Prepare data for Query Builder
        $updateData = [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'phone' => $request->input('phone'),
            'address' => $request->input('address'),
            'city' => $request->input('city'),
            'country' => $request->input('country'),
            'gender' => $request->input('gender') ?: null,
            'updated_at' => now(),
        ];

        $avatarPath = null;
        
        // If an image was attached in the FormData, process it
        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            if ($file->getSize() > 2 * 1024 * 1024) {
                return response()->json(['message' => 'File too large'], 400);
            }
            
            $filename = 'avatar_' . $userId . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/images/avatar'), $filename);
            
            $avatarPath = '/assets/images/avatar/' . $filename;
            $updateData['avatar'] = $avatarPath; // Add to database update array
        }

        // Update database using raw Query Builder (Rubric Requirement)
        DB::table('users')->where('id', $userId)->update($updateData);

        return response()->json([
            'message' => 'Profile updated successfully',
            'avatar_path' => $avatarPath // Send path back so JS can update the Navbar instantly
        ]);
    }

    public function password(Request $request)
    {
        $userId = Session::get('user_id');
        if (!$userId) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $current = $request->input('current_password');
        $new = $request->input('new_password');
        $confirm = $request->input('confirm_password');

        if (!$current || !$new || !$confirm) {
            return response()->json(['message' => 'All fields are required'], 400);
        }
        if (strlen($new) < 8) {
            return response()->json(['message' => 'Password must be at least 8 characters'], 400);
        }
        if ($new !== $confirm) {
            return response()->json(['message' => 'Passwords do not match'], 400);
        }

        $user = DB::table('users')->where('id', $userId)->first();
        if (!Hash::check($current, $user->password)) {
            return response()->json(['message' => 'Current password is incorrect'], 400);
        }

        DB::table('users')->where('id', $userId)->update([
            'password' => Hash::make($new),
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Password updated successfully']);
    }
}
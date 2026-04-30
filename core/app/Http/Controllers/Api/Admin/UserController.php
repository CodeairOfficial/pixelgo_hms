<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Display a listing of users
     */
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 15);
        $search = $request->input('search');
        
        $users = User::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('username', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('mobile', 'like', "%{$search}%");
                });
            })
            ->orderBy('id', 'desc')
            ->paginate($perPage);
        
        return responseSuccess('success', 'Users fetched successfully', [
            'users' => $users,
            'pagination' => [
                'total' => $users->total(),
                'per_page' => $users->perPage(),
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage()
            ]
        ]);
    }

    /**
     * Display specific user
     */
    public function show($id)
    {
        $user = User::with(['bookings', 'transactions'])->findOrFail($id);
        
        return responseSuccess('success', 'User details fetched successfully', [
            'user' => $user
        ]);
    }

    /**
     * Store a newly created user
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|unique:users|min:3|max:40',
            'email' => 'required|email|unique:users',
            'mobile' => 'required|unique:users',
            'password' => 'required|min:6|confirmed',
            'firstname' => 'required|string|max:40',
            'lastname' => 'required|string|max:40',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->first());
        }

        $user = new User();
        $user->username = $request->username;
        $user->email = $request->email;
        $user->mobile = $request->mobile;
        $user->password = bcrypt($request->password);
        $user->firstname = $request->firstname;
        $user->lastname = $request->lastname;
        $user->status = $request->status ?? 1;
        $user->save();

        return responseSuccess('success', 'User created successfully', [
            'user' => $user
        ]);
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'username' => 'required|min:3|max:40|unique:users,username,' . $user->id,
            'email' => 'required|email|unique:users,email,' . $user->id,
            'mobile' => 'required|unique:users,mobile,' . $user->id,
            'firstname' => 'required|string|max:40',
            'lastname' => 'required|string|max:40',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->first());
        }

        $user->username = $request->username;
        $user->email = $request->email;
        $user->mobile = $request->mobile;
        $user->firstname = $request->firstname;
        $user->lastname = $request->lastname;
        
        if ($request->has('password') && $request->password) {
            $user->password = bcrypt($request->password);
        }
        
        $user->save();

        return responseSuccess('success', 'User updated successfully', [
            'user' => $user
        ]);
    }

    /**
     * Remove the specified user
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Check if user has any bookings or transactions
        if ($user->bookings()->count() > 0 || $user->transactions()->count() > 0) {
            return responseError('cannot_delete', 'Cannot delete user with existing bookings or transactions');
        }
        
        $user->delete();

        return responseSuccess('success', 'User deleted successfully');
    }

    /**
     * Update user status
     */
    public function updateStatus(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:0,1'
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->first());
        }

        $user->status = $request->status;
        $user->save();

        return responseSuccess('success', 'User status updated successfully', [
            'user' => $user
        ]);
    }

    /**
     * KYC verification
     */
    public function kycVerification(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'kyc_status' => 'required|in:0,1,2',
            'kyc_remark' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->first());
        }

        $user->kyc_status = $request->kyc_status;
        $user->kyc_verified_at = $request->kyc_status == 1 ? now() : null;
        $user->kyc_remark = $request->kyc_remark;
        $user->save();

        return responseSuccess('success', 'KYC status updated successfully', [
            'user' => $user
        ]);
    }
}
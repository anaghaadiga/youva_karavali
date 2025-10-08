<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\PermissionRegistrar;
class CompleteProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function show()
    {
        $user = auth()->user();
        
        // If user already has a role, redirect to appropriate dashboard
        if ($user->roles()->count() > 0) {
            return $this->redirectToDashboard($user);
        }
        
        return view('auth.complete-profile');
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'role' => ['required', 'in:below_puc,above_puc,subscriber'],
            'class' => ['nullable', 'required_if:role,below_puc,above_puc', 'string', 'max:100'],
            'course' => ['nullable', 'required_if:role,above_puc', 'string', 'max:100'],
            'id_card' => ['nullable', 'required_if:role,below_puc,above_puc', 'file', 'mimes:jpeg,png,jpg,pdf', 'max:2048'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = auth()->user();
        // dd($user);
        // Check if role exists, create if not
        $roleName = strtolower($request->role);
         // dd($roleName);
        $role = \Spatie\Permission\Models\Role::firstOrCreate(['name' => $roleName]);
        // dd($role);
        // Assign role
        if (!$user->hasRole($roleName)) {
            
            $user->assignRole($roleName);
        }
        // dd($user->roles);
        
        // Refresh user to get updated roles
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $user->refresh();
        
        // Debug: Log role assignment
        Log::info('Role assigned to user', [
            'user_id' => $user->id,
            'role' => $request->role,
            'role_exists' => $role->exists,
            'user_roles' => $user->roles->pluck('name')->toArray()
        ]);

        // Create user details if not subscriber
        if ($request->role !== 'subscriber') {
            $userDetails = new UserDetails();
            $userDetails->user_id = $user->id;
            $userDetails->student_class = $request->class;
            
            if (in_array($request->role, ['above_puc'])) {
                $userDetails->student_course = $request->course;
            }

            // Handle ID card upload
            if ($request->hasFile('id_card')) {
                $file = $request->file('id_card');
                $fileName = time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('student-id-cards', $fileName, 'public');
                $userDetails->id_card = $path;
            }

            $userDetails->save();
            
            // Debug: Check if user details were saved
            \Log::info('User details saved for user ID: ' . $user->id, [
                'user_details_id' => $userDetails->id,
                'student_class' => $userDetails->student_class,
                'student_course' => $userDetails->student_course,
                'id_card' => $userDetails->id_card
            ]);
        }

        return $this->redirectToDashboard($user)->with('success', 'Profile completed successfully!');
    }

    private function redirectToDashboard($user)
    {
        // Debug: Log user roles and redirect decision
        Log::info('Redirecting user to dashboard', [
            'user_id' => $user->id,
            'user_roles' => $user->roles->pluck('name')->toArray(),
            'is_admin' => $user->hasRole('admin'),
            'redirect_to' => $user->hasRole('admin') ? '/admin' : '/dashboard'
        ]);

        if ($user->hasRole('admin')) {
            return redirect('/admin');
        }
        
        // All other users go to the unified dashboard
        return redirect('/dashboard');
    }
}

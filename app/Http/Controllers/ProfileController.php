<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Display the user's profile page
     */
    public function index()
    {
        $user = Auth::user();
        $userDetails = $user->userDetails;
        $userRole = $user->getRoleNames()->first(); // Get user's role
        return view('profile.index', compact('user', 'userDetails', 'userRole'));
    }

    /**
     * Update user's basic information (name and email)
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $userRole = $user->getRoleNames()->first();

        // Base validation rules
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ];

        // Add student details validation only for non-subscriber roles
        if ($userRole !== 'subscriber') {
            $rules['student_class'] = ['nullable', 'string', 'max:255'];
            $rules['id_card'] = ['nullable', 'file', 'mimes:jpeg,png,jpg,pdf', 'max:2048'];
            
            // Add course validation only for puc and above_puc roles
            if (in_array($userRole, ['above_puc'])) {
                $rules['student_course'] = ['nullable', 'string', 'max:255'];
            }
        }

        $request->validate($rules);

        try {
            // Update user basic info
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            // Update student details only for non-subscriber roles
            if ($userRole !== 'subscriber') {
                $userDetails = $user->userDetails;
                if (!$userDetails) {
                    $userDetails = $user->userDetails()->create([
                        'user_id' => $user->id,
                    ]);
                }

                $updateData = [
                    'student_class' => $request->student_class,
                ];

                // Add course only for puc and above_puc roles
                if (in_array($userRole, ['above_puc'])) {
                    $updateData['student_course'] = $request->student_course;
                }

                // Handle ID card upload
                if ($request->hasFile('id_card')) {
                    // Delete old ID card if exists
                    if ($userDetails->id_card && \Storage::exists('public/' . $userDetails->id_card)) {
                        \Storage::delete('public/' . $userDetails->id_card);
                    }

                    $file = $request->file('id_card');
                    $filename = 'id_card_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
                    $path = $file->storeAs('student-id-cards', $filename, 'public');
                    $updateData['id_card'] = $path;
                }

                $userDetails->update($updateData);
            }

            return redirect()->route('profile.index')
                ->with('success', 'Profile updated successfully!');

        } catch (\Exception $e) {
            return redirect()->route('profile.index')
                ->with('error', 'Failed to update profile. Please try again.');
        }
    }

    /**
     * Update user's password
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        try {
            $user->update([
                'password' => Hash::make($request->password),
            ]);

            return redirect()->route('profile.index')
                ->with('success', 'Password updated successfully!');

        } catch (\Exception $e) {
            return redirect()->route('profile.index')
                ->with('error', 'Failed to update password. Please try again.');
        }
    }
}

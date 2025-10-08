<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Support\Facades\Log;
use App\Models\UserDetails;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/complete-profile';

    /**
     * The user has been registered.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function registered(\Illuminate\Http\Request $request, $user)
    {
        // Auto-login the user after registration
        auth()->login($user);

        // If a subscription type is provided, go directly to subscription form for that type
        $type = null;
        if ($request->filled('type') && in_array($request->type, ['online','offline'])) {
            $type = $request->type;
        } elseif (session()->has('desired_subscription_type')) {
            $type = session('desired_subscription_type');
        }

        if ($type) {
            return redirect()->route('subscription.form', ['type' => $type]);
        }

        // return redirect('/complete-profile');
        return redirect()->route('dashboard')
        ->with('registration_success', true);
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Show the application registration form.
     *
     * @return \Illuminate\View\View
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['required', 'digits:10', 'numeric','unique:users'],
            'role' => ['required', 'in:below_puc,above_puc,subscriber'],
            'class' => ['nullable', 'required_if:role,below_puc,above_puc', 'string', 'max:100'],
            'course' => ['nullable', 'required_if:role,above_puc', 'string', 'max:100'],
            'id_card' => ['nullable', 'required_if:role,below_puc,above_puc', 'file', 'mimes:jpeg,png,jpg,pdf', 'max:2048'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    // protected function create(array $data)
    // {
    //     $referral = User::generateReferralCode($data['name'], $data['phone']);
        
    //     // Create the user
    //     $user = User::create([
    //         'name' => $data['name'],
    //         'email' => $data['email'] ?? null,
    //         'phone' => $data['phone'],
    //         'password' => Hash::make($data['password']),
    //         'status' => 'active',
    //         'referral_code' => $referral,
    //     ]);

    //     return $user;

    //     $user = auth()->user();
    //     // dd($user);
    //     // Check if role exists, create if not
    //     $roleName = strtolower($request->role);
    //      // dd($roleName);
    //     $role = \Spatie\Permission\Models\Role::firstOrCreate(['name' => $roleName]);
    //     // dd($role);
    //     // Assign role
    //     if (!$user->hasRole($roleName)) {
            
    //         $user->assignRole($roleName);
    //     }
    //     // dd($user->roles);
        
    //     // Refresh user to get updated roles
    //     app()[PermissionRegistrar::class]->forgetCachedPermissions();

    //     $user->refresh();
        
    //     // Debug: Log role assignment
    //     Log::info('Role assigned to user', [
    //         'user_id' => $user->id,
    //         'role' => $request->role,
    //         'role_exists' => $role->exists,
    //         'user_roles' => $user->roles->pluck('name')->toArray()
    //     ]);

    //     // Create user details if not subscriber
    //     if ($request->role !== 'subscriber') {
    //         $userDetails = new UserDetails();
    //         $userDetails->user_id = $user->id;
    //         $userDetails->student_class = $request->class;
            
    //         if (in_array($request->role, ['above_puc'])) {
    //             $userDetails->student_course = $request->course;
    //         }

    //         // Handle ID card upload
    //         if ($request->hasFile('id_card')) {
    //             $file = $request->file('id_card');
    //             $fileName = time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
    //             $path = $file->storeAs('student-id-cards', $fileName, 'public');
    //             $userDetails->id_card = $path;
    //         }

    //         $userDetails->save();
            
    //     }

    //     return $this->redirectToDashboard($user)->with('success', 'Profile completed successfully!');
    // }

    // private function redirectToDashboard($user)
    // {
    //     if ($user->hasRole('admin')) {
    //         return redirect('/admin');
    //     }
        
    //     // All other users go to the unified dashboard
    //     return redirect('/dashboard');
    // }
    
    protected function create(array $data)
    {
        // Step 1: Generate referral code
        $referral = User::generateReferralCode($data['name'], $data['phone']);

        // Step 2: Create the user
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'status' => 'active',
            'referral_code' => $referral,
        ]);

        // Step 3: Assign role
        if (isset($data['role'])) {
            $roleName = strtolower($data['role']);

            $role = \Spatie\Permission\Models\Role::firstOrCreate(['name' => $roleName]);

            if (!$user->hasRole($roleName)) {
                $user->assignRole($roleName);
            }

            // Clear cached permissions
            app()[PermissionRegistrar::class]->forgetCachedPermissions();

            $user->refresh();

            Log::info('Role assigned to user', [
                'user_id' => $user->id,
                'role' => $roleName,
                'user_roles' => $user->roles->pluck('name')->toArray()
            ]);
        }

        // Step 4: Create user details (if not subscriber)
        if (isset($data['role']) && $data['role'] !== 'subscriber') {
            $userDetails = new UserDetails();
            $userDetails->user_id = $user->id;
            $userDetails->student_class = $data['class'] ?? null;

            if (isset($data['role']) && in_array($data['role'], ['above_puc'])) {
                $userDetails->student_course = $data['course'] ?? null;
            }

            // Handle ID card upload (if file exists in request)
            if (request()->hasFile('id_card')) {
                $file = request()->file('id_card');
                $fileName = time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('student-id-cards', $fileName, 'public');
                $userDetails->id_card = $path;
            }

            $userDetails->save();
        }

        return $user;
        

    }

}

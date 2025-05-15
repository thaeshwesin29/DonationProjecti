<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Services\users;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use App\Mail\VerificationCodeMail;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redis;
use Illuminate\Auth\Events\Registered;

class RegisteredUserController
{
    /**
     * Display the registration view.
     */
    // protected $userService;
    // public function __construct(users $userService)
    // {
    //     parent::__construct($userService);
    //     $this->userService = $userService;
    // }


    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Generate a numeric 6-digit verification code
        $verificationCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store the user data + verification code in Redis for 1 minutes
        $dataToStore = [
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => bcrypt($validated['password']),
            'code'     => $verificationCode,
        ];

        Redis::setex("register:{$validated['email']}", 60, json_encode($dataToStore));

        // Send verification code via email
        Mail::to($validated['email'])->send(new VerificationCodeMail($verificationCode));

        // Redirect to verification page
        return redirect()->route('verify.email.form', ['email' => $validated['email']]);
    }


    public function showVerificationForm(Request $request)
    {
        // The user’s email can be passed as a query parameter.
        $email = $request->email;

        return view('auth.verify-email', compact('email'));
    }

    /**
     * Handle the verification code submission.
     */
    public function verifyCode(Request $request)
    {
        $request->validate([
            'email'             => 'required|email',
            'verification_code' => 'required|string|size:6',
        ]);

        // Retrieve from Redis
        $stored = Redis::get("register:{$request->email}");

        if (!$stored) {
            return back()->withErrors(['email' => 'Verification session expired. Please register again.']);
        }

        $data = json_decode($stored, true);

        if ($data['code'] !== $request->verification_code) {
            return back()->withErrors(['verification_code' => 'Invalid verification code.']);
        }

        // Create the user in database
        $user = User::create([
            'name'              => $data['name'],
            'email'             => $data['email'],
            'password'          => $data['password'],
            'email_verified_at' => now(),
            'is_verified'       => true, 
        ]);

        // Cleanup Redis
        Redis::del("register:{$request->email}");

        // Log the user in
        Auth::login($user);

        // Fire registration event
        event(new Registered($user));

        return redirect()->route('dashboard');
    }

}

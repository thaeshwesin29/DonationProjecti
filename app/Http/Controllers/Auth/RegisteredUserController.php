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
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Create the user (no verification code or flag in DB)
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Generate a numeric 6-digit verification code
        $verificationCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store the code in Redis for 1 minutes
        Redis::setex("verify:{$user->email}", 600, $verificationCode);

        // Send email with the verification code
        Mail::to($user->email)->send(new VerificationCodeMail($verificationCode));

        event(new Registered($user));

        // Redirect to verification form (pass email in query)
        return redirect()->route('verify.email.form', ['email' => $user->email]);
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

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'User not found.']);
        }

        // Retrieve the verification code from Redis
        $storedCode = Redis::get("verify:{$user->email}");

        if (!$storedCode || $storedCode !== $request->verification_code) {
            return back()->withErrors(['verification_code' => 'Invalid or expired verification code.']);
        }

        // Clear the Redis key
        Redis::del("verify:{$user->email}");

        // Mark the user as verified (if applicable)
        $user->update([
            'is_verified' => true,
            'email_verified_at' => now(),
        ]);

        // Log in the user
        Auth::login($user);


        return redirect()->route('dashboard');

        return redirect(route('home', absolute: false));
    }
}

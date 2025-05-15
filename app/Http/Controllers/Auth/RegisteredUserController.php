<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Services\users;
use App\Traits\HasMessage;
use App\Traits\HasCustomVariables;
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

    use HasCustomVariables;
    use HasMessage;

    public function __construct()
    {
        $this->initCustomVariables();
        $this->initCustomMessages();
    }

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
             return redirect()->back()->withErrors([
            'email' => $this->getMessage($this->SESSION_EXPIRED)
        ]);
        }

        $data = json_decode($stored, true);

        if ($data['code'] !== $request->verification_code) {
            return back()->withErrors(['verification_code' => $this->getMessage($this->INVALID_CODE)]);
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

    public function resendCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        //  Rate-limit check
        $key = "resend_limit:{$request->email}";
        if (Redis::exists($key)) {
            return redirect()->back()->withErrors([
            'email' => $this->getMessage($this->RATE_LIMITED)
        ]);
        }
        Redis::setex($key, 45, true); // 45 second cooldown

        // 🔍 Check if registration data still exists
        $stored = Redis::get("register:{$request->email}");

        if (!$stored) {
             return redirect()->back()->withErrors([
            'email' => $this->getMessage($this->SESSION_EXPIRED)
        ]);
        }

        $data = json_decode($stored, true);

        // 🔄 Generate new verification code
        $newCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $data['code'] = $newCode;

        // 💾 Save updated data back to Redis (with reset 1-minute expiration)
        Redis::setex("register:{$request->email}", 60, json_encode($data));

        // ✉️ Send email
        Mail::to($request->email)->send(new VerificationCodeMail($newCode));

        return redirect()->back()->with('success', $this->getMessage($this->CODE_RESENT));
    }


}

<!-- resources/views/auth/verify-email.blade.php -->
<!DOCTYPE html>
<html>
<head>php artisan route:clear
    <title>Email Verification</title>
</head>
<body>
    <h1>Verify Your Email</h1>

    <form method="POST" action="{{ route('verify.email.submit') }}">
        @csrf

        <!-- Pass the email along as a hidden field -->
        <input type="hidden" name="email" value="{{ $email }}">

        <div>
            <label>Verification Code:</label>
            <input type="text" name="verification_code" required maxlength="6">
            @error('verification_code')<span>{{ $message }}</span>@enderror
        </div>

        <button type="submit">Verify</button>
    </form>

    @if ($errors->any())
        <div>
            <strong>{{ $errors->first() }}</strong>
        </div>
    @endif
</body>
</html>

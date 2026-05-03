<x-guest-layout>
    <div class="text-center mb-4">
        <h4 style="font-family: 'DM Serif Display', serif; color: var(--primary);">Reset Password</h4>
        <p class="text-muted small">We'll email you a recovery link</p>
    </div>

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-4">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-auth mb-3">Send Recovery Link</button>

        <div class="text-center">
            <a href="{{ route('login') }}" class="small text-decoration-none" style="color: var(--muted);">Back to Login</a>
        </div>
    </form>
</x-guest-layout>
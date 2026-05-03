<x-guest-layout>
    <div class="text-center mb-4">
        <h4 style="font-family: 'DM Serif Display', serif; color: var(--primary);">Welcome Back</h4>
        <p class="text-muted small">Please enter your details to sign in</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success small mb-4">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between">
                <label class="form-label">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="small text-decoration-none" style="color: var(--accent);">Forgot?</a>
                @endif
            </div>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4 form-check">
            <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
            <label class="form-check-label small text-muted" for="remember_me">Keep me signed in</label>
        </div>

        <button type="submit" class="btn btn-auth mb-3">Sign In</button>

        <div class="text-center">
            <span class="small text-muted">New student?</span>
            <a href="{{ route('register') }}" class="small text-decoration-none fw-bold" style="color: var(--primary);"> Create account</a>
        </div>
    </form>
</x-guest-layout>
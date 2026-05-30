<section>
    <header class="mb-4">
        <h2 class="h4 fw-bold text-dark mb-1">
            <i class="bi bi-person-lines-fill me-2 text-primary"></i>{{ __('Profile Information') }}
        </h2>
        <p class="text-muted small">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <div class="form-floating mb-4">
            <input id="name" name="name" type="text" class="form-control shadow-sm @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" placeholder="Name" required autofocus autocomplete="name">
            <label for="name"><i class="bi bi-person me-2 text-primary"></i>{{ __('Name') }}</label>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-floating mb-4">
            <input id="email" name="email" type="email" class="form-control shadow-sm @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" placeholder="Email" required autocomplete="username">
            <label for="email"><i class="bi bi-envelope me-2 text-primary"></i>{{ __('Email Address') }}</label>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 alert alert-warning small py-2">
                    <p class="mb-1">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ __('Your email address is unverified.') }}
                    </p>
                    <button form="send-verification" class="btn btn-link p-0 text-decoration-none fw-bold small">
                        {{ __('Click here to re-send the verification email.') }}
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 mb-0 text-success fw-bold">
                            <i class="bi bi-check-circle-fill me-2"></i>{{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3 pt-2">
            <button class="btn btn-primary rounded-pill px-5 shadow-sm"><i class="bi bi-check2 me-2"></i>{{ __('Save Changes') }}</button>

            @if (session('status') === 'profile-updated')
                <span class="text-success small fw-bold" x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)">
                    <i class="bi bi-check-circle-fill me-1"></i>{{ __('Saved Successfully.') }}
                </span>
            @endif
        </div>
    </form>
</section>

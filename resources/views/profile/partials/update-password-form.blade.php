<section>
    <header class="mb-4">
        <h2 class="h4 fw-bold text-dark mb-1">
            <i class="bi bi-shield-lock-fill me-2 text-primary"></i>{{ __('Update Password') }}
        </h2>
        <p class="text-muted small">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="form-floating mb-4">
            <input id="update_password_current_password" name="current_password" type="password" class="form-control shadow-sm @if($errors->updatePassword->has('current_password')) is-invalid @endif" placeholder="Current Password" autocomplete="current-password">
            <label for="update_password_current_password"><i class="bi bi-key me-2 text-primary"></i>{{ __('Current Password') }}</label>
            @if($errors->updatePassword->has('current_password'))
                <div class="invalid-feedback">{{ $errors->updatePassword->first('current_password') }}</div>
            @endif
        </div>

        <div class="form-floating mb-4">
            <input id="update_password_password" name="password" type="password" class="form-control shadow-sm @if($errors->updatePassword->has('password')) is-invalid @endif" placeholder="New Password" autocomplete="new-password">
            <label for="update_password_password"><i class="bi bi-key-fill me-2 text-primary"></i>{{ __('New Password') }}</label>
            @if($errors->updatePassword->has('password'))
                <div class="invalid-feedback">{{ $errors->updatePassword->first('password') }}</div>
            @endif
        </div>

        <div class="form-floating mb-4">
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control shadow-sm @if($errors->updatePassword->has('password_confirmation')) is-invalid @endif" placeholder="Confirm Password" autocomplete="new-password">
            <label for="update_password_password_confirmation"><i class="bi bi-check2-circle me-2 text-primary"></i>{{ __('Confirm Password') }}</label>
            @if($errors->updatePassword->has('password_confirmation'))
                <div class="invalid-feedback">{{ $errors->updatePassword->first('password_confirmation') }}</div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3 pt-2">
            <button class="btn btn-primary rounded-pill px-5 shadow-sm"><i class="bi bi-check2 me-2"></i>{{ __('Save Password') }}</button>

            @if (session('status') === 'password-updated')
                <span class="text-success small fw-bold" x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)">
                    <i class="bi bi-check-circle-fill me-1"></i>{{ __('Saved Successfully.') }}
                </span>
            @endif
        </div>
    </form>
</section>

@extends('auth.layouts.guest', ['title' => __('common.Reset Password')])

@push('css')
    @include('auth.partials.kan_auth_styles')
@endpush

@section('fullscreen')
<div class="kan-login-shell">
    @include('auth.partials.kan_auth_hero')

    <!-- RIGHT COMPACT NEW PASSWORD PANEL -->
    <section class="kan-login-auth">
        <div class="kan-auth-topbar">
            <button type="button" class="kan-lang-pill" onclick="if(window.showCompactToast) showCompactToast('Language', 'English (Global) is currently active.', 'info');">
                <i class="bi bi-globe2" style="color: #64748B;"></i>
                <span>English</span>
                <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
            </button>
        </div>

        <div class="kan-auth-center">
            <div class="kan-auth-brand">
                <img src="{{ asset('public/images/kan-logo-normal.png') }}" alt="KAN Infocom ERP">
                <h1>Create New Password</h1>
                <p>Set a strong password for your enterprise account</p>
            </div>

            <div class="kan-auth-card">
                @if ($errors->any())
                    <div style="background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; border-radius: 8px; padding: 8px 11px; font-size: 11.5px; margin-bottom: 12px; display: flex; align-items: center; gap: 7px;">
                        <i class="bi bi-exclamation-circle-fill" style="color: #DC2626;"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}" id="content_form">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="kan-auth-field">
                        <div class="kan-auth-label-row">
                            <label class="kan-auth-label" for="email">Email Address</label>
                        </div>
                        <div class="kan-auth-input-wrap">
                            <i class="bi bi-envelope kan-auth-input-icon"></i>
                            <input required name="email" id="email" type="email" class="kan-auth-input" value="{{ $email ?? old('email') }}" placeholder="name@kaninfos.com" autocomplete="email">
                        </div>
                    </div>

                    <div class="kan-auth-field">
                        <div class="kan-auth-label-row">
                            <label class="kan-auth-label" for="password">New Password</label>
                        </div>
                        <div class="kan-auth-input-wrap">
                            <i class="bi bi-lock kan-auth-input-icon"></i>
                            <input required name="password" id="password" type="password" class="kan-auth-input" placeholder="Enter new password" autofocus autocomplete="new-password">
                            <button type="button" class="kan-auth-eye-btn" onclick="toggleResetPassword('password', this)" title="Show / Hide Password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="kan-auth-field" style="margin-bottom: 16px;">
                        <div class="kan-auth-label-row">
                            <label class="kan-auth-label" for="password_confirmation">Confirm Password</label>
                        </div>
                        <div class="kan-auth-input-wrap">
                            <i class="bi bi-shield-lock kan-auth-input-icon"></i>
                            <input required name="password_confirmation" id="password_confirmation" type="password" class="kan-auth-input" placeholder="Confirm new password" autocomplete="new-password">
                            <button type="button" class="kan-auth-eye-btn" onclick="toggleResetPassword('password_confirmation', this)" title="Show / Hide Password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="kan-auth-submit-btn submit">
                        <span>Update Password</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>
                    <button type="button" class="kan-auth-submit-btn submitting" style="display: none; opacity: 0.85; cursor: not-allowed;" disabled>
                        <span style="width: 14px; height: 14px; border: 2px solid #fff; border-right-color: transparent; border-radius: 50%; display: inline-block; animation: kanSpin 0.7s linear infinite;"></span>
                        <span>Resetting Password...</span>
                    </button>
                </form>

                <div class="kan-auth-card-links">
                    <div class="req-row">
                        Remember your password?
                        <a href="{{ route('login') }}">Back to Sign In</a>
                    </div>
                </div>
            </div>

            <div class="kan-auth-security-box">
                <div class="kan-auth-security-icon">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div class="kan-auth-security-text">
                    Your data is secure with enterprise-grade security, compliance and privacy standards.
                </div>
                <i class="bi bi-chevron-right" style="color: #94A3B8; font-size: 11px;"></i>
            </div>
        </div>

        <div class="kan-auth-footer">
            <span>&copy; {{ date('Y') }} KAN Infocom. All rights reserved.</span>
            <div class="kan-auth-footer-links">
                <a href="javascript:void(0)">Privacy</a>
                <span>|</span>
                <a href="javascript:void(0)">Terms</a>
                <span>|</span>
                <a href="javascript:void(0)">Support</a>
            </div>
        </div>
    </section>
</div>
<script>
function toggleResetPassword(id, btn) {
    var inp = document.getElementById(id);
    if (!inp) return;
    var icon = btn ? btn.querySelector('i') : null;
    if (inp.type === 'password') {
        inp.type = 'text';
        if (icon) icon.className = 'bi bi-eye-slash';
    } else {
        inp.type = 'password';
        if (icon) icon.className = 'bi bi-eye';
    }
}
</script>
@endsection

@extends('auth.layouts.guest', ['title' => __('common.Forgot your password?')])

@push('css')
    @include('auth.partials.kan_auth_styles')
@endpush

@section('fullscreen')
<div class="kan-login-shell">
    @include('auth.partials.kan_auth_hero')

    <!-- RIGHT COMPACT PASSWORD RESET PANEL -->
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
                <h1>Reset Your Password</h1>
                <p>Enter your work email and we&rsquo;ll send recovery instructions</p>
            </div>

            <div class="kan-auth-card">
                <div id="kanResetSuccessBanner" style="display: {{ session('status') ? 'flex' : 'none' }}; background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; border-radius: 8px; padding: 9px 12px; font-size: 11.5px; font-weight: 500; margin-bottom: 12px; align-items: center; gap: 8px;">
                    <i class="bi bi-check-circle-fill" style="color: #059669; font-size: 14px; flex-shrink: 0;"></i>
                    <span id="kanResetSuccessText">{{ session('status') }}</span>
                </div>

                @if ($errors->any())
                    <div style="background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; border-radius: 8px; padding: 8px 11px; font-size: 11.5px; margin-bottom: 12px; display: flex; align-items: center; gap: 7px;">
                        <i class="bi bi-exclamation-circle-fill" style="color: #DC2626;"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" id="content_form">
                    @csrf

                    <div class="kan-auth-field" style="margin-bottom: 16px;">
                        <div class="kan-auth-label-row">
                            <label class="kan-auth-label" for="email">Email Address</label>
                        </div>
                        <div class="kan-auth-input-wrap">
                            <i class="bi bi-envelope kan-auth-input-icon"></i>
                            <input required name="email" id="email" type="email" class="kan-auth-input" value="{{ old('email') }}" placeholder="name@kaninfos.com" autofocus autocomplete="email">
                        </div>
                    </div>

                    <button type="submit" class="kan-auth-submit-btn submit">
                        <span>Send Reset Instructions</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>
                    <button type="button" class="kan-auth-submit-btn submitting" style="display: none; opacity: 0.85; cursor: not-allowed;" disabled>
                        <span style="width: 14px; height: 14px; border: 2px solid #fff; border-right-color: transparent; border-radius: 50%; display: inline-block; animation: kanSpin 0.7s linear infinite;"></span>
                        <span>Sending Instructions...</span>
                    </button>
                </form>

                <div class="kan-auth-card-links">
                    <div class="req-row">
                        Remember your password?
                        <a href="{{ route('login') }}">Back to Sign In</a>
                    </div>
                    <a href="javascript:void(0)" class="kan-auth-support-link" onclick="if(window.showCompactToast) showCompactToast('Enterprise Support', 'Reach IT Support at support@kaninfos.com for workspace assistance.', 'info');">
                        <i class="bi bi-question-circle"></i>
                        <span>Contact Support</span>
                    </a>
                </div>
            </div>

            <div class="kan-auth-security-box">
                <div class="kan-auth-security-icon">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div class="kan-auth-security-text">
                    Password reset links expire automatically and are protected with enterprise encryption.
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
@endsection

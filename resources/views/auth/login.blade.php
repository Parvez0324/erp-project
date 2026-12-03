@extends('auth.layouts.guest', ['title' => __('common.Login')])

@push('css')
<style>
    html, body.kan-fullscreen-auth-body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        height: 100vh !important;
        overflow: hidden !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
        background: #FFFFFF !important;
        -webkit-font-smoothing: antialiased;
    }

    .kan-login-shell {
        display: flex;
        width: 100vw;
        height: 100vh;
        overflow: hidden;
    }

    /* =====================================================================
       LEFT HERO PANEL (Dark Navy Enterprise ERP Showcase)
       ===================================================================== */
    .kan-login-hero {
        flex: 1 1 60%;
        position: relative;
        background: linear-gradient(135deg, #060D1F 0%, #091530 58%, #0E204A 100%);
        color: #FFFFFF;
        padding: 26px 40px 22px 44px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        overflow: hidden;
        box-sizing: border-box;
    }

    /* Subtle ambient radial glow & blended translucent ERP background image */
    .kan-login-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(90deg, rgba(6, 13, 31, 0.96) 0%, rgba(6, 13, 31, 0.88) 46%, rgba(8, 18, 42, 0.45) 100%),
            linear-gradient(180deg, rgba(6, 13, 31, 0.72) 0%, rgba(6, 13, 31, 0.25) 45%, rgba(6, 13, 31, 0.82) 100%),
            url("{{ asset('public/images/erp-login-bg.jpg') }}");
        background-size: cover;
        background-position: right center;
        background-repeat: no-repeat;
        opacity: 0.92;
        pointer-events: none;
        z-index: 0;
    }

    .kan-login-hero::after {
        content: '';
        position: absolute;
        top: -100px;
        right: -60px;
        width: 420px;
        height: 420px;
        background: radial-gradient(circle, rgba(37, 99, 235, 0.18) 0%, rgba(37, 99, 235, 0) 70%);
        pointer-events: none;
        z-index: 1;
    }

    .kan-hero-top {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    .kan-hero-logo img {
        height: 30px;
        width: auto;
        object-fit: contain;
    }

    .kan-hero-nav-strip {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 11px;
        color: #94A3B8;
        font-weight: 500;
    }

    .kan-hero-nav-strip span.sep {
        color: rgba(148, 163, 184, 0.35);
    }

    .kan-hero-center {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        margin: 34px 0 auto;
    }

    .kan-hero-main {
        max-width: 580px;
    }

    .kan-hero-eyebrow {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.8px;
        text-transform: uppercase;
        color: #94A3B8;
        margin-bottom: 12px;
    }

    .kan-hero-title {
        font-size: 36px;
        font-weight: 800;
        line-height: 1.14;
        letter-spacing: -0.02em;
        margin: 0 0 16px 0;
        color: #FFFFFF;
    }

    .kan-hero-title span.accent {
        display: block;
        background: linear-gradient(90deg, #38BDF8 0%, #60A5FA 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .kan-hero-subtitle {
        font-size: 13px;
        line-height: 1.6;
        color: #94A3B8;
        margin: 0 0 28px 0;
        max-width: 490px;
    }

    /* 2x3 ERP Feature Grid */
    .kan-hero-features {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px 22px;
        margin-bottom: 30px;
    }

    .kan-hero-feat {
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .kan-hero-feat-icon {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: rgba(37, 99, 235, 0.16);
        border: 1px solid rgba(59, 130, 246, 0.28);
        color: #60A5FA;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .kan-hero-feat-title {
        font-size: 12px;
        font-weight: 700;
        color: #F8FAFC;
        line-height: 1.25;
        margin-bottom: 2px;
    }

    .kan-hero-feat-desc {
        font-size: 10.5px;
        color: #94A3B8;
        line-height: 1.3;
    }

    /* 4-Stat Enterprise Row */
    .kan-hero-stats {
        display: flex;
        align-items: center;
        gap: 36px;
        padding-top: 22px;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
    }

    .kan-hero-trust-strip {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px 16px;
        margin-top: 22px;
        padding-top: 16px;
        border-top: 1px solid rgba(255, 255, 255, 0.06);
        font-size: 11px;
        color: #94A3B8;
    }

    .kan-hero-trust-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        background: rgba(15, 23, 42, 0.55);
        border: 1px solid rgba(148, 163, 184, 0.16);
        color: #CBD5E1;
        font-size: 10.5px;
        font-weight: 500;
    }

    .kan-hero-trust-pill i {
        color: #38BDF8;
        font-size: 11px;
    }

    .kan-hero-stat-val {
        font-size: 20px;
        font-weight: 800;
        color: #FFFFFF;
        line-height: 1.15;
    }

    .kan-hero-stat-lbl {
        font-size: 10px;
        color: #94A3B8;
        margin-top: 2px;
    }

    /* Subtle Vertical Pillar Tagline on Right Side of Hero */
    .kan-hero-pillars {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        padding-left: 18px;
        border-left: 1px solid rgba(255, 255, 255, 0.12);
        flex-shrink: 0;
    }

    .kan-hero-pillars .pillar-line {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.6px;
        color: #CBD5E1;
        text-transform: uppercase;
    }

    .kan-hero-pillars .pillar-sub {
        margin-top: 6px;
        font-size: 9.5px;
        letter-spacing: 1.2px;
        color: #60A5FA;
        font-weight: 600;
        text-transform: uppercase;
    }

    .kan-hero-bottom {
        position: relative;
        z-index: 2;
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .kan-hero-globe-lbl {
        font-size: 9px;
        letter-spacing: 1.4px;
        color: #64748B;
        font-weight: 700;
        text-transform: uppercase;
    }

    .kan-hero-regions {
        font-size: 10.5px;
        color: #94A3B8;
        font-weight: 600;
        letter-spacing: 0.8px;
    }

    /* =====================================================================
       RIGHT AUTH PANEL (Crisp White, Compact Card - Never Overly Wide)
       ===================================================================== */
    .kan-login-auth {
        flex: 0 0 40%;
        max-width: 490px;
        min-width: 400px;
        background: #FFFFFF;
        padding: 18px 34px 16px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        align-items: center;
        box-sizing: border-box;
        border-left: 1px solid #E2E8F0;
    }

    .kan-auth-topbar {
        width: 100%;
        display: flex;
        justify-content: flex-end;
        align-items: center;
    }

    .kan-lang-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border: 1px solid #E2E8F0;
        border-radius: 999px;
        background: #FFFFFF;
        font-size: 11.5px;
        font-weight: 500;
        color: #334155;
        cursor: pointer;
        transition: border-color 0.15s ease, background 0.15s ease;
    }

    .kan-lang-pill:hover {
        background: #F8FAFC;
        border-color: #CBD5E1;
    }

    .kan-auth-center {
        width: 100%;
        max-width: 360px;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .kan-auth-brand {
        text-align: center;
        margin-bottom: 14px;
    }

    .kan-auth-brand img {
        height: 36px;
        width: auto;
        object-fit: contain;
        margin-bottom: 8px;
    }

    .kan-auth-brand h1 {
        font-size: 18px;
        font-weight: 700;
        color: #0F172A;
        margin: 0 0 3px 0;
        letter-spacing: -0.01em;
    }

    .kan-auth-brand p {
        font-size: 11.5px;
        color: #64748B;
        margin: 0;
    }

    /* Compact Login Card */
    .kan-auth-card {
        width: 100%;
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 18px 20px;
        box-shadow: 0 6px 24px -6px rgba(15, 23, 42, 0.07);
        box-sizing: border-box;
    }

    .kan-auth-field {
        margin-bottom: 12px;
    }

    .kan-auth-label-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 5px;
    }

    .kan-auth-label {
        font-size: 11.5px;
        font-weight: 600;
        color: #1E293B;
        margin: 0;
    }

    .kan-auth-forgot {
        font-size: 11px;
        font-weight: 500;
        color: #2563EB;
        text-decoration: none;
    }

    .kan-auth-forgot:hover {
        text-decoration: underline;
        color: #1D4ED8;
    }

    .kan-auth-input-wrap {
        display: flex;
        align-items: center;
        height: 38px;
        background: #FFFFFF;
        border: 1px solid #CBD5E1;
        border-radius: 8px;
        padding: 0 11px;
        gap: 8px;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
    }

    .kan-auth-input-wrap:focus-within {
        background: #FFFFFF;
        border-color: #2563EB;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .kan-auth-input-icon {
        color: #64748B;
        font-size: 13.5px;
        flex-shrink: 0;
    }

    .kan-auth-input {
        flex: 1;
        min-width: 0;
        border: none !important;
        outline: none !important;
        background: transparent !important;
        font-size: 12.5px !important;
        font-weight: 400 !important;
        color: #0F172A !important;
        padding: 0 !important;
        margin: 0 !important;
        height: 100% !important;
        box-shadow: none !important;
    }

    .kan-auth-input:-webkit-autofill,
    .kan-auth-input:-webkit-autofill:hover,
    .kan-auth-input:-webkit-autofill:focus,
    .kan-auth-input:-webkit-autofill:active {
        -webkit-box-shadow: 0 0 0 1000px #FFFFFF inset !important;
        box-shadow: 0 0 0 1000px #FFFFFF inset !important;
        -webkit-text-fill-color: #0F172A !important;
        caret-color: #0F172A !important;
        transition: background-color 5000s ease-in-out 0s !important;
    }

    .kan-auth-input::placeholder {
        color: #94A3B8;
        font-weight: 400;
    }

    .kan-auth-eye-btn {
        border: none;
        background: transparent;
        color: #64748B;
        cursor: pointer;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }

    .kan-auth-eye-btn:hover {
        color: #0F172A;
    }

    .kan-auth-remember {
        display: flex;
        align-items: center;
        gap: 7px;
        margin: 2px 0 14px 0;
        cursor: pointer;
        user-select: none;
    }

    .kan-auth-remember input[type="checkbox"] {
        width: 14px;
        height: 14px;
        accent-color: #2563EB;
        cursor: pointer;
        margin: 0;
    }

    .kan-auth-remember span {
        font-size: 11.5px;
        color: #334155;
        font-weight: 500;
    }

    .kan-auth-submit-btn {
        width: 100%;
        height: 40px;
        border: none;
        border-radius: 8px;
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        color: #FFFFFF;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        transition: transform 0.12s ease, box-shadow 0.15s ease, filter 0.15s ease;
    }

    .kan-auth-submit-btn:hover {
        filter: brightness(1.04);
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.32);
    }

    .kan-auth-submit-btn:active {
        transform: translateY(1px);
    }

    .kan-auth-card-links {
        margin-top: 13px;
        text-align: center;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .kan-auth-card-links .req-row {
        font-size: 11px;
        color: #64748B;
    }

    .kan-auth-card-links a {
        color: #2563EB;
        font-weight: 600;
        text-decoration: none;
    }

    .kan-auth-card-links a:hover {
        text-decoration: underline;
    }

    .kan-auth-support-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        font-size: 11px;
        color: #64748B !important;
        font-weight: 500 !important;
    }

    .kan-auth-support-link:hover {
        color: #0F172A !important;
    }

    /* Security Assurance Card */
    .kan-auth-security-box {
        width: 100%;
        margin-top: 12px;
        padding: 9px 12px;
        border: 1px solid #E2E8F0;
        border-radius: 10px;
        background: #F8FAFC;
        display: flex;
        align-items: center;
        gap: 10px;
        box-sizing: border-box;
    }

    .kan-auth-security-icon {
        width: 26px;
        height: 26px;
        border-radius: 7px;
        background: #EFF6FF;
        color: #2563EB;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
    }

    .kan-auth-security-text {
        flex: 1;
        font-size: 10.5px;
        line-height: 1.35;
        color: #475569;
    }

    .kan-auth-footer {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 10px;
        color: #94A3B8;
        gap: 8px;
    }

    .kan-auth-footer-links {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .kan-auth-footer-links a {
        color: #64748B;
        text-decoration: none;
    }

    .kan-auth-footer-links a:hover {
        color: #0F172A;
    }

    @keyframes kanSpin {
        to { transform: rotate(360deg); }
    }

    .kan-auth-field .parsley-errors-list {
        list-style: none;
        margin: 4px 0 0 0;
        padding: 0;
        font-size: 11px;
        font-weight: 500;
        color: #DC2626;
    }

    /* Compact height guard for 768px laptop viewports (zero scroll) */
    @media (max-height: 780px) and (min-width: 992px) {
        .kan-login-hero { padding: 18px 34px 16px 38px; }
        .kan-hero-title { font-size: 30px; margin-bottom: 8px; }
        .kan-hero-subtitle { font-size: 12px; margin-bottom: 14px; }
        .kan-hero-features { gap: 10px 14px; margin-bottom: 14px; }
        .kan-hero-stats { padding-top: 12px; gap: 24px; }
        .kan-login-auth { padding: 14px 28px 12px; }
        .kan-auth-brand { margin-bottom: 10px; }
        .kan-auth-card { padding: 14px 18px; }
        .kan-auth-security-box { margin-top: 8px; padding: 7px 10px; }
    }

    @media (max-width: 991px) {
        html, body.kan-fullscreen-auth-body {
            overflow-y: auto !important;
            height: auto !important;
        }
        .kan-login-shell {
            flex-direction: column-reverse;
            height: auto;
            overflow: visible;
        }
        .kan-login-auth {
            flex: none;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            padding: 24px 20px;
            border-left: none;
        }
        .kan-login-hero {
            flex: none;
            width: 100%;
            padding: 28px 20px;
        }
        .kan-hero-features {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .kan-hero-pillars {
            display: none;
        }
    }
</style>
@endpush

@section('fullscreen')
<div class="kan-login-shell">
    <!-- LEFT HERO PANEL -->
    <section class="kan-login-hero">
        <div class="kan-hero-top">
            <div class="kan-hero-logo">
                <img src="{{ asset('public/images/kan-logo-white.png') }}" alt="KAN ERP">
            </div>
            <div class="kan-hero-nav-strip">
                <span>Finance</span><span class="sep">|</span>
                <span>Inventory</span><span class="sep">|</span>
                <span>Sales</span><span class="sep">|</span>
                <span>Purchase</span><span class="sep">|</span>
                <span>Operations</span>
            </div>
        </div>

        <div class="kan-hero-center">
            <div class="kan-hero-main">
                <div class="kan-hero-eyebrow">ENTERPRISE RESOURCE PLANNING</div>
                <h2 class="kan-hero-title">
                    Streamline Operations.
                    <span class="accent">Accelerate Growth.</span>
                </h2>
                <p class="kan-hero-subtitle">
                    KAN Infocom ERP unifies finance, inventory, procurement, sales, and workforce management &mdash; all in one intelligent enterprise platform.
                </p>

                <div class="kan-hero-features">
                    <div class="kan-hero-feat">
                        <div class="kan-hero-feat-icon"><i class="bi bi-bank"></i></div>
                        <div>
                            <div class="kan-hero-feat-title">Finance &amp; Accounting</div>
                            <div class="kan-hero-feat-desc">Ledgers. GST. Compliance.</div>
                        </div>
                    </div>
                    <div class="kan-hero-feat">
                        <div class="kan-hero-feat-icon"><i class="bi bi-box-seam"></i></div>
                        <div>
                            <div class="kan-hero-feat-title">Inventory &amp; Stock</div>
                            <div class="kan-hero-feat-desc">Track. Reorder. Fulfill.</div>
                        </div>
                    </div>
                    <div class="kan-hero-feat">
                        <div class="kan-hero-feat-icon"><i class="bi bi-receipt"></i></div>
                        <div>
                            <div class="kan-hero-feat-title">Sales &amp; Invoicing</div>
                            <div class="kan-hero-feat-desc">Quotes. Orders. Billing.</div>
                        </div>
                    </div>
                    <div class="kan-hero-feat">
                        <div class="kan-hero-feat-icon"><i class="bi bi-bag-check"></i></div>
                        <div>
                            <div class="kan-hero-feat-title">Purchase &amp; Vendors</div>
                            <div class="kan-hero-feat-desc">POs. Bills. Payables.</div>
                        </div>
                    </div>
                    <div class="kan-hero-feat">
                        <div class="kan-hero-feat-icon"><i class="bi bi-people"></i></div>
                        <div>
                            <div class="kan-hero-feat-title">HR &amp; Access Control</div>
                            <div class="kan-hero-feat-desc">Teams. Roles. Security.</div>
                        </div>
                    </div>
                    <div class="kan-hero-feat">
                        <div class="kan-hero-feat-icon"><i class="bi bi-bar-chart-line"></i></div>
                        <div>
                            <div class="kan-hero-feat-title">Reports &amp; Analytics</div>
                            <div class="kan-hero-feat-desc">Real-time ERP insights.</div>
                        </div>
                    </div>
                </div>

                <div class="kan-hero-stats">
                    <div>
                        <div class="kan-hero-stat-val">50K+</div>
                        <div class="kan-hero-stat-lbl">Transactions / Mo</div>
                    </div>
                    <div>
                        <div class="kan-hero-stat-val">1K+</div>
                        <div class="kan-hero-stat-lbl">Active SKUs</div>
                    </div>
                    <div>
                        <div class="kan-hero-stat-val">250+</div>
                        <div class="kan-hero-stat-lbl">Vendors &amp; Clients</div>
                    </div>
                    <div>
                        <div class="kan-hero-stat-val">99.9%</div>
                        <div class="kan-hero-stat-lbl">Platform Uptime</div>
                    </div>
                </div>

                <div class="kan-hero-trust-strip">
                    <span class="kan-hero-trust-pill"><i class="bi bi-shield-check"></i> Role-Based Access Control</span>
                    <span class="kan-hero-trust-pill"><i class="bi bi-file-earmark-check"></i> GST &amp; Audit Ready</span>
                    <span class="kan-hero-trust-pill"><i class="bi bi-cloud-check"></i> Real-Time Multi-Branch Sync</span>
                </div>
            </div>

            <div class="kan-hero-pillars" aria-hidden="true">
                <span class="pillar-line">People</span>
                <span class="pillar-line">Process</span>
                <span class="pillar-line">Technology</span>
                <span class="pillar-sub">A Stronger<br>Tomorrow</span>
            </div>
        </div>

        <div class="kan-hero-bottom">
            <div class="kan-hero-globe-lbl">Enabling Businesses Across The Globe</div>
            <div class="kan-hero-regions">INDIA &nbsp;|&nbsp; UAE &nbsp;|&nbsp; USA</div>
        </div>
    </section>

    <!-- RIGHT COMPACT SIGN-IN PANEL -->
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
                <h1>Welcome to KAN Infocom ERP</h1>
                <p>Sign in to access your enterprise workspace</p>
            </div>

            <div class="kan-auth-card">
                <form method="POST" action="{{ route('login') }}" id="content_form6">
                    @csrf

                    <div class="kan-auth-field">
                        <div class="kan-auth-label-row">
                            <label class="kan-auth-label" for="email">Email Address</label>
                        </div>
                        <div class="kan-auth-input-wrap">
                            <i class="bi bi-envelope kan-auth-input-icon"></i>
                            <input required name="email" id="email" type="text" class="kan-auth-input" placeholder="name@kaninfos.com" autofocus autocomplete="username">
                        </div>
                    </div>

                    <div class="kan-auth-field">
                        <div class="kan-auth-label-row">
                            <label class="kan-auth-label" for="password">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="kan-auth-forgot">Forgot password?</a>
                            @endif
                        </div>
                        <div class="kan-auth-input-wrap">
                            <i class="bi bi-lock kan-auth-input-icon"></i>
                            <input required name="password" id="password" type="password" class="kan-auth-input" placeholder="Enter your password" autocomplete="current-password">
                            <button type="button" class="kan-auth-eye-btn" onclick="toggleLoginPassword(this)" title="Show / Hide Password" aria-label="Toggle password visibility">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <label class="kan-auth-remember" for="checkbox">
                        <input type="checkbox" id="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Keep me signed in</span>
                    </label>

                    <button type="submit" class="kan-auth-submit-btn submit">
                        <span>Sign In</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>
                    <button type="button" class="kan-auth-submit-btn submitting" style="display: none; opacity: 0.85; cursor: not-allowed;" disabled>
                        <span style="width: 14px; height: 14px; border: 2px solid #fff; border-right-color: transparent; border-radius: 50%; display: inline-block; animation: kanSpin 0.7s linear infinite;"></span>
                        <span>Signing in...</span>
                    </button>
                </form>

                <div class="kan-auth-card-links">
                    <div class="req-row">
                        New to KAN Infocom ERP?
                        @if(app('business_settings')->where('type', 'system_registration')->first()->status and app('general_setting')->first()->contact_login)
                            <a href="{{ route('register') }}">Request Access</a>
                        @else
                            <a href="javascript:void(0)" onclick="if(window.showCompactToast) showCompactToast('Access Request', 'Please contact your system administrator to provision an ERP account.', 'info');">Request Access</a>
                        @endif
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
                    Your data is secure with enterprise-grade security, compliance and privacy standards.
                </div>
                <i class="bi bi-chevron-right" style="color: #94A3B8; font-size: 11px;"></i>
            </div>
        </div>

        <div class="kan-auth-footer">
            <span>&copy; {{ date('Y') }} KAN Infocom. All rights reserved.</span>
            <div class="kan-auth-footer-links">
                <a href="javascript:void(0)" onclick="if(window.showCompactToast) showCompactToast('Privacy Policy', 'Enterprise data privacy & RBAC compliance active.', 'info');">Privacy</a>
                <span>|</span>
                <a href="javascript:void(0)" onclick="if(window.showCompactToast) showCompactToast('Terms of Use', 'Authorized enterprise workspace usage policy.', 'info');">Terms</a>
                <span>|</span>
                <a href="javascript:void(0)" onclick="if(window.showCompactToast) showCompactToast('Support', 'Contact support@kaninfos.com for help.', 'info');">Support</a>
            </div>
        </div>
    </section>
</div>
@endsection

@push('js')
<script>
    function toggleLoginPassword(btn) {
        var input = document.getElementById('password');
        if (!input) return;
        var icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            if (icon) icon.className = 'bi bi-eye-slash';
        } else {
            input.type = 'password';
            if (icon) icon.className = 'bi bi-eye';
        }
    }

    $(document).ready(function () {
        try {
            var savedAuth = JSON.parse(localStorage.getItem('kan_erp_remember') || 'null');
            if (savedAuth && savedAuth.remember) {
                var emailEl = document.getElementById('email');
                var cbEl = document.getElementById('checkbox');
                if (emailEl && !emailEl.value && savedAuth.email) emailEl.value = savedAuth.email;
                if (cbEl) cbEl.checked = true;
            }
        } catch (err) {}

        $(document).on('submit', '#content_form6', function(e) {
            e.preventDefault();
            var form = $(this);
            try {
                var cbEl = document.getElementById('checkbox');
                var emailEl = document.getElementById('email');
                if (cbEl && cbEl.checked && emailEl && emailEl.value.trim()) {
                    localStorage.setItem('kan_erp_remember', JSON.stringify({
                        email: emailEl.value.trim(),
                        remember: true
                    }));
                } else {
                    localStorage.removeItem('kan_erp_remember');
                }
            } catch (err) {}
            var submitBtn = form.find('.submit');
            var submittingBtn = form.find('.submitting');
            submitBtn.hide();
            submittingBtn.css('display', 'inline-flex');

            var prog = document.getElementById('kanLoginTopBar');
            if (!prog) {
                prog = document.createElement('div');
                prog.id = 'kanLoginTopBar';
                prog.style.cssText = 'position:fixed;top:0;left:0;height:3px;background:linear-gradient(90deg,#2563EB,#3B82F6,#60A5FA);width:0%;z-index:999999;transition:width 0.25s ease;box-shadow:0 0 10px #2563EB;';
                document.body.appendChild(prog);
            }
            prog.style.width = '65%';

            $.ajax({
                url: form.attr('action'),
                type: form.attr('method') || 'POST',
                data: new FormData(form[0]),
                contentType: false,
                cache: false,
                processData: false,
                dataType: 'JSON',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                success: function(res) {
                    prog.style.width = '100%';
                    if (typeof window.showCompactToast === 'function') {
                        window.showCompactToast('Login Successful', res.message || 'Authenticating session...', 'success');
                    }
                    var target = res.goto || '{{ route("home") }}';
                    setTimeout(function() {
                        window.location.replace(target);
                    }, 220);
                },
                error: function(xhr) {
                    prog.style.width = '0%';
                    submitBtn.css('display', 'inline-flex');
                    submittingBtn.hide();
                    var msg = 'Invalid credentials or login failed.';
                    if (xhr.responseJSON) {
                        if (xhr.responseJSON.errors) {
                            var keys = Object.keys(xhr.responseJSON.errors);
                            if (keys.length > 0) msg = xhr.responseJSON.errors[keys[0]][0];
                        } else if (xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }
                    }
                    if (typeof window.showCompactToast === 'function') {
                        window.showCompactToast('Login Failed', msg, 'error');
                    } else if (typeof toastr !== 'undefined') {
                        toastr.error(msg, 'Error');
                    }
                }
            });
        });
    });
</script>
@endpush

@extends('backEnd.master')

@section('mainContent')
<div class="kan-page-container">
    <!-- Top Header -->
    <div class="kan-cust-header">
        <div class="kan-cust-header-left">
            <a href="{{ route('home') }}" class="kan-cust-back-btn" title="Back to Dashboard">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1 class="kan-cust-title">{{ $title ?? 'Work in Progress' }}</h1>
                <p class="kan-cust-subtitle">{{ $subtitle ?? 'This module is currently under development' }}</p>
            </div>
        </div>
    </div>

    <!-- Work in Progress Card -->
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 64px 24px; text-align: center; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04); margin-top: 8px;">
        <div style="width: 72px; height: 72px; border-radius: 18px; background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); color: #2563eb; display: inline-flex; align-items: center; justify-content: center; font-size: 32px; margin-bottom: 20px; border: 1px solid #bfdbfe;">
            <i class="bi {{ $icon ?? 'bi-cone-striped' }}"></i>
        </div>
        <div style="display: inline-block; padding: 4px 12px; border-radius: 999px; background: #fef3c7; color: #b45309; font-size: 12px; font-weight: 600; letter-spacing: 0.03em; text-transform: uppercase; margin-bottom: 14px;">
            Work in Progress
        </div>
        <h2 style="font-size: 22px; font-weight: 700; color: #0f172a; margin: 0 0 10px;">
            {{ $title ?? 'This Page' }} is Work in Progress
        </h2>
        <p style="font-size: 14px; color: #64748b; max-width: 460px; margin: 0 auto 24px; line-height: 1.6;">
            {{ $message ?? 'We are actively building this feature to match the new ERP experience. Please check back soon.' }}
        </p>
        <a href="{{ route('home') }}" class="kan-btn-primary-action" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none;">
            <i class="bi bi-grid-1x2-fill"></i> Back to Dashboard
        </a>
    </div>
</div>
@endsection

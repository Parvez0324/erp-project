<!DOCTYPE html>
@php
    Illuminate\Support\Facades\Cache::remember('language', 3600 , function() {
        return Modules\Localization\Entities\Language::where('code', session()->get('locale', Config::get('app.locale')))->first();
    });
@endphp
<html @if(Illuminate\Support\Facades\Cache::get('language')->rtl == 1) dir="rtl" class="rtl" @endif >

<head>

    <!-- Required meta tags & Fast Reload / Performance -->
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
    <meta name="format-detection" content="telephone=no"/>
    <link rel="dns-prefetch" href="//fonts.googleapis.com"/>
    <link rel="dns-prefetch" href="//fonts.gstatic.com"/>
    <link rel="preconnect" href="//fonts.googleapis.com" crossorigin/>
    <link rel="preconnect" href="//fonts.gstatic.com" crossorigin/>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('public/images/kan-favicon.png') }}"/>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('public/images/kan-favicon.png') }}"/>
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('public/images/kan-favicon.png') }}"/>
    <meta name="url" content="{{ url('/') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>KAN ERP</title>
    <meta name="_token" content="{!! csrf_token() !!}"/>
    @include('backEnd.partials.style')

    <script type="text/javascript">
    (function() {
        window.getKanToastContainer = function() {
            var container = document.getElementById('kanToastContainer');
            if (!container || container.parentElement !== document.body || container.closest('[style*="display: none"]') || container.closest('.kan-view-hidden')) {
                if (container && container.parentNode) {
                    try { container.parentNode.removeChild(container); } catch(e) {}
                }
                container = document.createElement('div');
                container.id = 'kanToastContainer';
                container.className = 'kan-toast-container';
                document.body.appendChild(container);
            }
            container.style.setProperty('position', 'fixed', 'important');
            container.style.setProperty('top', '22px', 'important');
            container.style.setProperty('right', '24px', 'important');
            container.style.setProperty('z-index', '2147483647', 'important');
            container.style.setProperty('pointer-events', 'none', 'important');
            container.style.setProperty('display', 'flex', 'important');
            container.style.setProperty('flex-direction', 'column', 'important');
            container.style.setProperty('gap', '10px', 'important');
            return container;
        };

        window.showModernToast = function(arg1, arg2, arg3) {
            var title = 'Success';
            var message = '';
            var type = 'success';
            var validTypes = ['success', 'error', 'info', 'warning'];

            if (arg3 && validTypes.indexOf(arg3) !== -1) {
                title = arg1 || 'Notification';
                message = arg2 || '';
                type = arg3;
            } else if (arg2 && validTypes.indexOf(arg2) !== -1) {
                message = arg1 || '';
                type = arg2;
                title = type.charAt(0).toUpperCase() + type.slice(1);
            } else if (arg1 && typeof arg1 === 'string') {
                title = arg1;
                message = arg2 || '';
                type = 'success';
            }

            var now = Date.now();
            var toastKey = (title || '') + '||' + (message || '') + '||' + (type || '');
            if (window._lastKanToastKey === toastKey && (now - (window._lastKanToastTime || 0)) < 800) {
                return;
            }
            window._lastKanToastKey = toastKey;
            window._lastKanToastTime = now;

            var container = window.getKanToastContainer();

            // Deduplication: prevent stacking duplicate toasts on screen at the same time
            var existingToasts = container.querySelectorAll('.kan-modern-toast');
            for (var i = 0; i < existingToasts.length; i++) {
                var t = existingToasts[i];
                var existingTitle = (t.querySelector('.kan-toast-title') ? t.querySelector('.kan-toast-title').innerText : '').trim();
                var existingMsg = (t.querySelector('.kan-toast-msg') ? t.querySelector('.kan-toast-msg').innerText : '').trim();

                var tempDiv = document.createElement('div');
                tempDiv.innerHTML = message;
                var cleanMsg = tempDiv.innerText.trim();

                var isSameContent = (existingTitle === title.trim()) && (existingMsg === cleanMsg || existingMsg === message.trim());
                var isFilterClearedDuplicate = (title.trim() === 'Filters Cleared' && existingTitle === 'Filters Cleared');

                if (isSameContent || isFilterClearedDuplicate) {
                    var bar = t.querySelector('.kan-toast-progress-bar');
                    if (bar) {
                        bar.style.animation = 'none';
                        bar.offsetHeight; /* trigger reflow */
                        bar.style.animation = null;
                    }
                    if (t._dismissTimer) clearTimeout(t._dismissTimer);
                    t._dismissTimer = setTimeout(function() {
                        if (t.classList.contains('hiding')) return;
                        t.classList.add('hiding');
                        setTimeout(function() { if (t.parentNode) t.remove(); }, 300);
                    }, 4000);
                    return;
                }
            }

            var toast = document.createElement('div');
            toast.className = 'kan-modern-toast ' + (type === 'error' ? 'error' : (type === 'info' ? 'info' : (type === 'warning' ? 'warning' : '')));

            var iconHtml = '<div class="kan-toast-icon-wrap" style="background: #ECFDF5 !important; color: #10B981 !important; box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15) !important; animation: kanPulseGreen 2s infinite !important;"><i class="bi bi-check-lg" style="font-size: 20px; font-weight: 900;"></i></div>';
            var progressBarColor = 'linear-gradient(90deg, #10B981, #059669)';

            if (type === 'error') {
                iconHtml = '<div class="kan-toast-icon-wrap" style="background: #FEE2E2 !important; color: #EF4444 !important; box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.15) !important; animation: kanPulseRed 2s infinite !important;"><i class="bi bi-x-lg" style="font-size: 18px; font-weight: 800;"></i></div>';
                progressBarColor = 'linear-gradient(90deg, #EF4444, #DC2626)';
            } else if (type === 'info') {
                iconHtml = '<div class="kan-toast-icon-wrap" style="background: #EFF6FF !important; color: #2563EB !important; box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15) !important; animation: kanPulseBlue 2s infinite !important;"><i class="bi bi-info-circle-fill" style="font-size: 18px;"></i></div>';
                progressBarColor = 'linear-gradient(90deg, #2563EB, #1D4ED8)';
            } else if (type === 'warning') {
                iconHtml = '<div class="kan-toast-icon-wrap" style="background: #FEF3C7 !important; color: #F59E0B !important; box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.15) !important; animation: kanPulseYellow 2s infinite !important;"><i class="bi bi-exclamation-triangle-fill" style="font-size: 18px;"></i></div>';
                progressBarColor = 'linear-gradient(90deg, #F59E0B, #D97706)';
            }

            toast.innerHTML = `
                ${iconHtml}
                <div class="kan-toast-content">
                    <div class="kan-toast-title">${title}</div>
                    ${message ? `<p class="kan-toast-msg">${message}</p>` : ''}
                </div>
                <button type="button" class="kan-toast-close-btn" title="Dismiss">&times;</button>
                <div class="kan-toast-progress-bar" style="background: ${progressBarColor} !important; animation-duration: 4s !important;"></div>
            `;

            container.appendChild(toast);

            function dismissToast() {
                if (toast.classList.contains('hiding')) return;
                toast.classList.add('hiding');
                setTimeout(function() {
                    if (toast.parentNode) toast.remove();
                }, 300);
            }

            var closeBtn = toast.querySelector('.kan-toast-close-btn');
            if (closeBtn) closeBtn.addEventListener('click', dismissToast);
            toast._dismissTimer = setTimeout(dismissToast, 4000);
        };

        window.showCompactToast = window.showModernToast;
    })();
    </script>
</head>
@php
    if (empty($color_theme)) {
     $css = "background: url('".asset('/public/backEnd/img/body-bg.jpg')."')  no-repeat center; background-size: cover; ";
 } else {
     if (!empty($color_theme->background_type == 'image')) {
         $css = "background: url('" . url($color_theme->background_image) . "')  no-repeat center; background-size: cover; background-attachment: fixed; background-position: top; ";
     } else {
         $css = "background:" . $color_theme->background_color;
     }
 }

@endphp

<body class="admin"  style="{!! $css !!} ">
<div class="preloader">
    <h3 data-text="{{ $setting->preloader }}..">{{ $setting->preloader }}..</h3>
</div>

<div class="main-wrapper" style=" min-height: 600px">
    <!-- Sidebar  -->.
    @php
        // 1. Define the default path securely
$defaultLogo = 'uploads/settings/logo.png';

// 2. Check if the dynamic logo exists locally
if (!empty($setting->logo) && file_exists(public_path($setting->logo))) {
    $tt = file_get_contents(public_path($setting->logo));

// 3. If not, check if the default logo exists locally
} elseif (file_exists(public_path($defaultLogo))) {
    $tt = file_get_contents(public_path($defaultLogo));

// 4. Fallback: If NEITHER exists, prevent the crash by setting an empty string
} else {
    $tt = ''; 
}
    @endphp
    <input type="text" hidden value="{{ base64_encode($tt) }}" id="logo_img">
    @if (!request()->is('pos/pos-order-products'))
        @include('backEnd.partials.sidebar')
    @endif
    <div id="main-content" class="{{Request::is('pos/pos-order-products') ? 'mini_main_content' : ''}}">
        <!-- Page Content  -->
        <!-- application baseUrlForJS  -->
        <input name="app_base_url" id="app_base_url" type="hidden" value="{{ url('/') }}">

@include('backEnd.partials.menu')

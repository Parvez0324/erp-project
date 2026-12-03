@php
    $bg_image = 'public/backEnd/img/login-bg.png';
   if (app()->bound('general_setting')){
       $setting = app('general_setting');
       $bg_image = $setting->login_bg;
   }
@endphp
<!doctype html>
@php
    Illuminate\Support\Facades\Cache::remember('language', 3600 , function() {
        return Modules\Localization\Entities\Language::where('code', session()->get('locale', Config::get('app.locale')))->first();
    });
@endphp
<html @if(Illuminate\Support\Facades\Cache::get('language')->rtl == 1) dir="rtl" class="rtl" @endif >
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="A fully featured admin theme which can be used to build CRM, CMS, etc.">
    <link rel="icon" href="{{ asset('public/uploads/settings/favicon.png')}}" type="image/png"/>
    <title>{{ isset($title) ? $title .' | '. $setting->site_title : $setting->site_title }}</title>
    @if (Illuminate\Support\Facades\Cache::get('language')->rtl == 1)
    <link rel="stylesheet" href="{{asset('public/backEnd/css/rtl/bootstrap.min.css')}}"/>
    @else
        <link rel="stylesheet" href="{{asset('public/backEnd/vendors/css/bootstrap.min.css')}}"/>
    @endif
    <style>
        :root {
            @foreach($color_theme->colors as $color)
            --{{ $color->name}}: {{ $color->pivot->value }};
            @endforeach
    </style>
    <!-- <link rel="stylesheet" href="{{asset('public/backEnd/vendors/css/bootstrap.min.css')}}"/> -->
    @if(!View::hasSection('fullscreen'))
        <link rel="stylesheet" href="{{asset('public/login-asset/css/style.css')}}"/>
        <link rel="stylesheet" href="{{ asset('public/login-asset/css/login.css') }}">
    @endif
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{asset('public/backEnd/vendors/css/toastr.min.css')}}"/>
    <link rel="stylesheet" href="{{ asset('public/css/erp-redesign.css') }}?v=2.6" />
    <link rel="stylesheet" href="{{asset('public/css/parsley.css')}}">
    @if(!View::hasSection('fullscreen'))
    <style>

        .login-registration-area .main-login-area.login-res-v2::before {
            background-image: url({{ asset($bg_image) }})
        }
        .login-registration-area .main-login-area .main-content .media-link {
            float: left;
        }


    </style>
    @endif

    @stack('css')

</head>


<body class="@hasSection('fullscreen') kan-fullscreen-auth-body @else login-registration-area @endif">
@hasSection('fullscreen')
    @yield('fullscreen')
@else
<!-- main-login-area-start -->
<div class="main-login-area login-res-v2">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 col-xl-7 offset-xl-5">
                <div class="main-content">
                    <div class="logo_img">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset( $setting->logo ) }}" alt="Logo Image" class="img img-responsive">
                        </a>
                    </div>

                @yield('content')

                </div>

            </div>
        </div>
    </div>
</div>
@endif
<script src="{{asset('public/backEnd/vendors/js/jquery-3.6.0.min.js')}}"></script>
<script src="{{ asset('public/js/parsley.min.js') }}"></script>
<script src="{{ asset('public/backEnd/vendors/js/toastr.min.js')}}"></script>
<script type="text/javascript">
(function() {
    window.getKanToastContainer = function() {
        var container = document.getElementById('kanToastContainer');
        if (!container || container.parentElement !== document.body) {
            if (container && container.parentNode) try { container.parentNode.removeChild(container); } catch(e) {}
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
    window.showCompactToast = function(arg1, arg2, arg3) {
        var title = 'Success', message = '', type = 'success';
        var validTypes = ['success', 'error', 'info', 'warning'];
        if (arg3 && validTypes.indexOf(arg3) !== -1) {
            title = arg1 || 'Notification'; message = arg2 || ''; type = arg3;
        } else if (arg2 && validTypes.indexOf(arg2) !== -1) {
            message = arg1 || ''; type = arg2; title = type.charAt(0).toUpperCase() + type.slice(1);
        } else if (arg1 && typeof arg1 === 'string') {
            title = arg1; message = arg2 || ''; type = 'success';
        }
        var container = window.getKanToastContainer();
        var toast = document.createElement('div');
        toast.className = 'kan-modern-toast compact ' + (type === 'error' ? 'error' : (type === 'info' ? 'info' : (type === 'warning' ? 'warning' : '')));
        var iconClass = type === 'error' ? 'bi-x-circle-fill' : (type === 'info' ? 'bi-info-circle-fill' : (type === 'warning' ? 'bi-exclamation-triangle-fill' : 'bi-check-circle-fill'));
        var iconColor = type === 'error' ? '#EF4444' : (type === 'info' ? '#2563EB' : (type === 'warning' ? '#F59E0B' : '#10B981'));
        var iconBg = type === 'error' ? '#FEE2E2' : (type === 'info' ? '#EFF6FF' : (type === 'warning' ? '#FEF3C7' : '#ECFDF5'));
        var barColor = iconColor;
        toast.innerHTML = `
            <div class="kan-toast-icon-wrap" style="background: ${iconBg} !important; color: ${iconColor} !important;">
                <i class="bi ${iconClass}"></i>
            </div>
            <div class="kan-toast-content">
                <div class="kan-toast-title">${title}</div>
                ${message ? `<div class="kan-toast-msg">${message}</div>` : ''}
            </div>
            <button type="button" class="kan-toast-close-btn" title="Close">&times;</button>
            <div class="kan-toast-progress-bar" style="background: ${barColor} !important; animation-duration: 3.5s !important;"></div>
        `;
        container.appendChild(toast);
        function dismissToast() {
            if (toast.classList.contains('hiding')) return;
            toast.classList.add('hiding');
            setTimeout(function() { if (toast.parentNode) toast.remove(); }, 280);
        }
        var closeBtn = toast.querySelector('.kan-toast-close-btn');
        if (closeBtn) closeBtn.addEventListener('click', dismissToast);
        setTimeout(dismissToast, 3500);
    };
    if (typeof toastr !== 'undefined') {
        toastr.success = function(message, title) { window.showCompactToast(title || 'Success', message || '', 'success'); };
        toastr.error = function(message, title) { window.showCompactToast(title || 'Error', message || '', 'error'); };
        toastr.info = function(message, title) { window.showCompactToast(title || 'Information', message || '', 'info'); };
        toastr.warning = function(message, title) { window.showCompactToast(title || 'Warning', message || '', 'warning'); };
    }
})();
</script>

<script>
    // submit btn protect


        function ajax_error(data) {
            "use strict";
            if (data.status === 404) {
                toastr.error("What you are looking is not found", 'Opps!');
                return;
            } else if (data.status === 500) {
                toastr.error('Something went wrong. Please try again or contact KAN Infocom support.', 'Error');
                return;
            } else if (data.status === 200) {
                toastr.error('Something is not right', 'Error');
                return;
            }
            let jsonValue = $.parseJSON(data.responseText);
            let errors = jsonValue.errors;
            if (errors) {
                let i = 0;
                $.each(errors, function(key, value) {
                    let first_item = Object.keys(errors)[i];
                    let error_el_id = $('#' + first_item);
                    if (error_el_id.length > 0) {
                        error_el_id.parsley().addError('ajax', {
                            message: value,
                            updateClass: true
                        });
                    }

                    toastr.error(value, 'Validation Error');
                    i++;
                });
            } else {
                toastr.error(jsonValue.message, 'Opps!');
            }
        }
        function _formValidation(form_id = 'content_form', modal = false, modal_id = 'content_modal', ajax_table = null) {

            const form = $('#' + form_id);

            if (!form.length) {
                return;
            }

            form.parsley({
                errorsContainer: function(ParsleyField) {
                    var wrap = ParsleyField.$element.closest('.kan-auth-input-wrap');
                    if (wrap.length) {
                        return wrap.closest('.kan-auth-field');
                    }
                    return undefined;
                }
            }).on('field:validated', function() {
                $('.parsley-ajax').remove();
                const ok = $('.parsley-error').length === 0;
                $('.bs-callout-info').toggleClass('hidden', !ok);
                $('.bs-callout-warning').toggleClass('hidden', ok);
            });
            form.on('submit', function(e) {
                e.preventDefault();
                $('.parsley-ajax').remove();
                form.find('.submit').hide();
                form.find('.submitting').show();
                const submit_url = form.attr('action');
                const method = form.attr('method');
                //Start Ajax
                const formData = new FormData(form[0]);
                $.ajax({
                    url: submit_url,
                    type: method,
                    data: formData,
                    contentType: false, // The content type used when sending data to the server.
                    cache: false, // To unable request pages to be cached
                    processData: false,
                    dataType: 'JSON',
                    success: function(data) {
                        form.trigger("reset");
                        form.find("input:text:visible:first").focus();
                        var successMsg = (data && data.message) ? data.message : 'Success';
                        toastr.success(successMsg, 'Success');
                        var banner = document.getElementById('kanResetSuccessBanner');
                        var bannerTxt = document.getElementById('kanResetSuccessText');
                        if (banner && bannerTxt) {
                            bannerTxt.innerText = successMsg;
                            banner.style.display = 'flex';
                        }
                        if (modal) {
                            $("." + modal_id).modal('hide');
                        }
                        if (ajax_table) {
                            ajax_table.ajax.reload();
                        }

                        if (data.goto) {
                            setTimeout(function() {
                                window.location.href = data.goto;
                            }, 450);
                        } else {
                            form.find('.submit').show();
                            form.find('.submitting').hide();
                        }
                    },
                    error: function(data) {
                        ajax_error(data);
                        form.find('.submit').show();
                        form.find('.submitting').hide();
                    }
                });
            });
        }
    $(document).ready(function () {
        _formValidation();
    });

</script>

@stack('js')
</body>
</html>

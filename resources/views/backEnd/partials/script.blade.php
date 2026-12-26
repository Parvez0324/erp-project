<script src="{{asset('public/backEnd/vendors/js/jquery-3.6.0.min.js')}}"></script>
<script src="{{asset('public/backEnd/vendors/js/popper.js')}}"></script>
<script src="{{asset('public/backEnd/vendors/js/bootstrap.min.js')}}"></script>
<script src="{{asset('public/backEnd/vendors/js/jquery-ui.js')}}"></script>
<script src="{{asset('public/backEnd/vendors/js/jquery.data-tables.js')}}"></script>
<script src="{{asset('public/backEnd/vendors/js/pdfmake.min.js')}}" defer></script>
<script src="{{asset('public/backEnd/vendors/js/vfs_fonts.js')}}" defer></script>
<script src="{{asset('public/backEnd/vendors/js/jszip.min.js')}}"></script>
<script src="{{asset('public/backEnd/vendors/js/dataTables.buttons.min.js')}}"></script>
<script src="{{asset('public/backEnd/vendors/js/dataTables.responsive.min.js')}}"></script>
<script src="{{asset('public/backEnd/vendors/js/buttons.flash.min.js')}}"></script>
<script src="{{asset('public/backEnd/vendors/js/buttons.html5.min.js')}}"></script>
<script src="{{asset('public/backEnd/vendors/js/buttons.print.min.js')}}"></script>
<script src="{{asset('public/backEnd/vendors/js/dataTables.rowReorder.min.js')}}"></script>
<script src="{{asset('public/backEnd/vendors/js/buttons.colVis.min.js')}}"></script>

<script src="{{asset('public/backEnd/vendors/js/nice-select.min.js')}}"></script>
<script src="{{asset('public/backEnd/vendors/js/jquery.magnific-popup.min.js')}}"></script>
<script src="{{asset('public/backEnd/vendors/js/fastselect.standalone.min.js')}}"></script>
<script src="{{asset('public/backEnd/vendors/js/raphael-min.js')}}"></script>
<script src="{{asset('public/backEnd/vendors/js/morris.min.js')}}"></script>
<script src="{{asset('public/backEnd/vendors/js/moment.min.js')}}"></script>
<script src="{{asset('public/backEnd/vendors/js/bootstrap_datetimepicker.min.js')}}"></script>
<script src="{{asset('public/backEnd/vendors/js/bootstrap-datepicker.min.js')}}"></script>
<script src="{{asset('public/backEnd/vendors/js/daterangepicker.min.js')}}"></script>

<!-- tagsinput  -->
<script src="{{asset('public/frontend/vendors/tagsinput/tagsinput.js')}}"></script>
<!-- summernote  -->
<script src="{{asset('public/frontend/vendors/text_editor/summernote-bs4.js')}}"></script>

<!-- nestable  -->
<script src="{{asset('public/frontend/vendors/nestable/jquery.nestable.js')}}"></script>

<!-- chage  -->
<script src="{{asset('public/backEnd/vendors/js/fullcalendar.min.js')}}"></script>

<!-- metisMenu js  -->
<script src="{{asset('public/frontend/js/metisMenu.js')}}"></script>

<!-- progressbar  -->
<script src="{{asset('public/frontend/vendors/progressbar/circle-progress.min.js')}}"></script>
<!-- color picker  -->
<script src="{{asset('public/frontend/vendors/color_picker/colorpicker.min.js')}}"></script>
<script src="{{asset('public/frontend/vendors/color_picker/examples_colorpicker.js')}}"></script>

<script src="{{asset('public/backEnd/js/jquery.validate.min.js')}}"></script>
<script src="{{asset('public/backEnd/vendors/js/select2/select2.min.js')}}"></script>
<script src="{{ asset('public/js/parsley.min.js') }}"></script>

<script src="{{asset('public/backEnd/js/main.js')}}"></script>
<script src="{{asset('public/backEnd/js/custom.js')}}"></script>
<script src="{{asset('public/backEnd/js/developer.js')}}"></script>
<script src="{{asset('public/backEnd/js/search.js')}}"></script>
<script src="{{asset('public/backEnd/vendors/js/toastr.min.js')}}"></script>
<script type="text/javascript">
(function() {
    // ==========================================================================
    // GLOBAL ENTERPRISE TOAST NOTIFICATION SYSTEM (Ultra-Modern SaaS Alert)
    // Applies globally across all pages (existing, core ERP modules, & upcoming)
    // ==========================================================================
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

    // Universal Global Delegated Listener for Clear Filter buttons across ALL pages and upcoming pages
    document.addEventListener('click', function(e) {
        var clearBtn = e.target.closest('.kan-cust-clear-btn, #clearFiltersBtn, #clearBillFiltersBtn, .kan-clear-filter-btn, [data-action="clear-filters"]');
        if (clearBtn) {
            setTimeout(function() {
                window.showModernToast('Filters Cleared', 'All table filters have been reset.', 'info');
            }, 60);
        }
    });

    // Universal Global Bridge for Toastr (used by all Laravel Controllers & JavaScript AJAX)
    function setupToastrProxy() {
        if (typeof toastr === 'undefined') return;
        toastr.success = function(message, title) {
            window.showCompactToast(title || 'Success', message || '', 'success');
        };
        toastr.error = function(message, title) {
            window.showCompactToast(title || 'Error', message || '', 'error');
        };
        toastr.info = function(message, title) {
            window.showCompactToast(title || 'Information', message || '', 'info');
        };
        toastr.warning = function(message, title) {
            window.showCompactToast(title || 'Warning', message || '', 'warning');
        };
    }
    setupToastrProxy();
    document.addEventListener('DOMContentLoaded', setupToastrProxy);
})();
</script>
{!! Toastr::message() !!}
<script type="text/javascript">
(function() {
    @if(session()->has('message-success'))
        window.showCompactToast('Success', "{!! addslashes(session('message-success')) !!}", 'success');
    @endif
    @if(session()->has('success'))
        window.showCompactToast('Success', "{!! addslashes(session('success')) !!}", 'success');
    @endif
    @if(session()->has('message-danger'))
        window.showCompactToast('Error', "{!! addslashes(session('message-danger')) !!}", 'error');
    @endif
    @if(session()->has('error'))
        window.showCompactToast('Error', "{!! addslashes(session('error')) !!}", 'error');
    @endif
    @if(session()->has('message-warning'))
        window.showCompactToast('Warning', "{!! addslashes(session('message-warning')) !!}", 'warning');
    @endif
    @if(session()->has('warning'))
        window.showCompactToast('Warning', "{!! addslashes(session('warning')) !!}", 'warning');
    @endif
    @if(session()->has('info'))
        window.showCompactToast('Information', "{!! addslashes(session('info')) !!}", 'info');
    @endif
    @if(session()->has('status'))
        window.showCompactToast('Status', "{!! addslashes(session('status')) !!}", 'info');
    @endif
    @if(isset($errors) && $errors->any())
        @foreach($errors->all() as $err)
            window.showCompactToast('Validation Error', "{!! addslashes($err) !!}", 'error');
        @endforeach
    @endif
})();
</script>

<script type="text/javascript">

    setTimeout(function() {
        $('.preloader').fadeOut('slow', function() {
            $(this).remove();
        });
    }, 0);

    $("#selectStaffss").select2();

    $("#checkbox").click(function () {
        if ($("#checkbox").is(':checked')) {
            $("#selectStaffss > option").prop("selected", "selected");
            $("#selectStaffss").trigger("change");
        } else {
            $("#selectStaffss > option").removeAttr("selected");
            $("#selectStaffss").trigger("change");
        }
    });

    // for select2 multiple dropdown in send email/Sms in Class tab
    $("#selectSectionss").select2();
    $("#checkbox_section").click(function () {
        if ($("#checkbox_section").is(':checked')) {
            $("#selectSectionss > option").prop("selected", "selected");
            $("#selectSectionss").trigger("change");
        } else {
            $("#selectSectionss > option").removeAttr("selected");
            $("#selectSectionss").trigger("change");
        }
    });
    $('.close_modal').on('click', function() {
        $('.custom_notification').removeClass('open_notification');
    });
    $('.notification_icon').on('click', function() {
        $('.custom_notification').addClass('open_notification');
    });
    $(document).click(function(event) {
        if (!$(event.target).closest(".custom_notification").length) {
            $("body").find(".custom_notification").removeClass("open_notification");
        }
    });

    $(document).ready(function () {
        $('#languageChange').on('change', function () {
        var str = $('#languageChange').val();
        var url = $('#url').val();
        var formData = {
            id: $(this).val()
        };
        // get section for student
        $.ajax({
            type: "POST",
            data: formData,
            dataType: 'json',
            url: url + '/' + 'language-change',
            success: function (data) {
                url= url + '/' + 'locale'+ '/' + data[0].language_universal;
                window.location.href = url;
            },
            error: function (data) {
                console.log('Error:', data);
            }
        });
    });
});

// Redesign Global Protection: Completely eradicate niceSelect on kan-clean-select and kan-page-container
(function($) {
    if (typeof $ !== 'undefined') {
        function killNiceSelects() {
            $('.kan-page-container select, select.kan-clean-select, select.inv-qty-unit-select').each(function() {
                if (typeof $.fn.niceSelect !== 'undefined') {
                    try { $(this).niceSelect('destroy'); } catch(e) {}
                }
            });
            $('.kan-page-container .nice-select, select.kan-clean-select + .nice-select, .inv-qty-unit-select + .nice-select').remove();
        }
        $(document).ready(function() {
            killNiceSelects();
            if (typeof window.initKanCustomSelects === 'function') window.initKanCustomSelects();
            setTimeout(killNiceSelects, 60);
            setTimeout(killNiceSelects, 300);
        });
        $(window).on('load', function() {
            killNiceSelects();
            if (typeof window.initKanCustomSelects === 'function') window.initKanCustomSelects();
            setTimeout(killNiceSelects, 150);
        });
    }

    window.initKanCustomSelects = function(scope) {
        var root = scope || document;
        root.querySelectorAll('select.kan-custom-select-source').forEach(function(sel) {
            if (sel.parentNode && sel.parentNode.querySelector('.kan-select-wrap')) {
                return;
            }
            if (sel.nextElementSibling && sel.nextElementSibling.classList.contains('kan-select-wrap')) {
                return;
            }
            sel.style.setProperty('display', 'none', 'important');

            var parentWrap = sel.closest('.kan-clean-select-wrap');
            if (parentWrap) {
                parentWrap.classList.add('has-custom-select');
                parentWrap.style.setProperty('overflow', 'visible', 'important');
                parentWrap.style.setProperty('height', 'auto', 'important');
                parentWrap.style.setProperty('max-height', 'none', 'important');
            }

            var isPagination = sel.classList.contains('kan-pagination-select-source');
            var wrap = document.createElement('div');
            wrap.className = 'kan-select-wrap' + (isPagination ? ' kan-pagination-select-wrap' : '');

            var selectedOpt = sel.options[sel.selectedIndex] || sel.options[0];
            var selectedText = selectedOpt ? selectedOpt.text : 'Select...';

            var btn = document.createElement('div');
            btn.className = 'kan-select-btn';
            btn.innerHTML = '<span class="kan-select-btn-text" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">' + selectedText + '</span><i class="bi bi-chevron-down kan-select-arrow" style="font-size: 8px; color: #64748B; margin-left: 4px;"></i>';

            var menu = document.createElement('div');
            menu.className = 'kan-select-menu';
            menu._kanWrap = wrap;
            wrap._kanMenu = menu;

            function closeThisMenu() {
                menu.classList.remove('open');
                menu.classList.remove('dropup');
                menu.classList.remove('kan-select-menu-portal');
                menu.style.removeProperty('position');
                menu.style.removeProperty('top');
                menu.style.removeProperty('left');
                menu.style.removeProperty('bottom');
                menu.style.removeProperty('right');
                menu.style.removeProperty('min-width');
                if (menu.parentNode !== wrap) {
                    wrap.appendChild(menu);
                }
                btn.classList.remove('is-open');
                wrap.classList.remove('is-elevated');
                wrap.classList.remove('dropup');
                wrap.style.removeProperty('z-index');
                if (wrap.parentElement) wrap.parentElement.style.removeProperty('z-index');
                var rH = wrap.closest('.kan-form-row-h') || wrap.closest('.kan-control-wrap') || wrap.closest('.kan-clean-select-wrap') || wrap.closest('.kan-field-group');
                if (rH) rH.style.removeProperty('z-index');
                var cP = wrap.closest('.kan-reg-card') || wrap.closest('.kan-card');
                if (cP) cP.style.removeProperty('z-index');
            }
            menu._kanClose = closeThisMenu;

            Array.from(sel.options).forEach(function(opt) {
                var isSelected = (opt.value == sel.value);
                var optDiv = document.createElement('div');
                optDiv.className = 'kan-select-option' + (isSelected ? ' selected' : '');
                optDiv.setAttribute('data-val', opt.value);
                optDiv.innerHTML = '<span>' + opt.text + '</span><i class="bi bi-check2 kan-opt-check"></i>';

                optDiv.addEventListener('click', function(e) {
                    e.stopPropagation();
                    sel.value = opt.value;
                    sel.dispatchEvent(new Event('change', { bubbles: true }));

                    var btnText = btn.querySelector('.kan-select-btn-text');
                    if (btnText) btnText.innerText = opt.text;
                    btn.classList.remove('is-invalid');
                    var ctrlWrap = wrap.closest('.kan-control-wrap');
                    if (ctrlWrap) {
                        var errEl = ctrlWrap.querySelector('.kan-field-error');
                        if (errEl) errEl.classList.remove('active');
                    }
                    menu.querySelectorAll('.kan-select-option').forEach(function(o) { o.classList.remove('selected'); });
                    optDiv.classList.add('selected');

                    closeThisMenu();
                });

                menu.appendChild(optDiv);
            });

            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                e.preventDefault();
                var wasOpen = menu.classList.contains('open');

                // Close all other open custom select menus first
                document.querySelectorAll('.kan-select-menu.open').forEach(function(m) {
                    if (m !== menu) {
                        if (typeof m._kanClose === 'function') m._kanClose();
                        else {
                            m.classList.remove('open');
                            m.classList.remove('dropup');
                            m.classList.remove('kan-select-menu-portal');
                        }
                    }
                });

                if (wasOpen) {
                    closeThisMenu();
                } else {
                    var rect = btn.getBoundingClientRect();
                    var minW = Math.max(rect.width, 82);

                    // Portal to document.body with fixed positioning so no card/table overflow can ever clip it
                    document.body.appendChild(menu);
                    menu.classList.add('kan-select-menu-portal');
                    menu.style.setProperty('position', 'fixed', 'important');
                    menu.style.setProperty('min-width', minW + 'px', 'important');
                    menu.style.setProperty('right', 'auto', 'important');
                    menu.style.setProperty('bottom', 'auto', 'important');
                    menu.style.setProperty('left', rect.left + 'px', 'important');
                    menu.style.setProperty('top', (rect.bottom + 2) + 'px', 'important');

                    wrap.classList.add('is-elevated');
                    menu.classList.add('open');
                    btn.classList.add('is-open');

                    var menuRect = menu.getBoundingClientRect();
                    var spaceBelow = window.innerHeight - rect.bottom;
                    var spaceAbove = rect.top;
                    if (spaceBelow < (menuRect.height + 8) && spaceAbove > spaceBelow) {
                        menu.classList.add('dropup');
                        wrap.classList.add('dropup');
                        menu.style.setProperty('top', Math.max(8, rect.top - menuRect.height - 2) + 'px', 'important');
                    } else {
                        menu.classList.remove('dropup');
                        wrap.classList.remove('dropup');
                        menu.style.setProperty('top', (rect.bottom + 2) + 'px', 'important');
                    }

                    // Screen-edge collision check
                    if (rect.left + menuRect.width > (window.innerWidth - 10)) {
                        menu.style.setProperty('left', Math.max(10, rect.right - menuRect.width) + 'px', 'important');
                    }
                }
            });

            wrap.appendChild(btn);
            wrap.appendChild(menu);
            sel.parentNode.insertBefore(wrap, sel.nextSibling);
        });
    };

    // Universal auto-close for filter dropdowns & custom select menus on outside click or page scroll
    function closeAllKanDropdownsOnOutside(target) {
        if (!target || !target.closest || (!target.closest('.kan-select-wrap') && !target.closest('.kan-select-menu'))) {
            document.querySelectorAll('.kan-select-menu.open').forEach(function(m) {
                if (typeof m._kanClose === 'function') m._kanClose();
                else {
                    m.classList.remove('open');
                    m.classList.remove('dropup');
                    m.classList.remove('kan-select-menu-portal');
                }
            });
            document.querySelectorAll('.kan-select-btn.is-open').forEach(function(b) {
                b.classList.remove('is-open');
            });
            document.querySelectorAll('.kan-select-wrap.is-elevated').forEach(function(w) {
                w.classList.remove('is-elevated');
                w.style.removeProperty('z-index');
                if (w.parentElement) w.parentElement.style.removeProperty('z-index');
                var r = w.closest('.kan-form-row-h') || w.closest('.kan-control-wrap') || w.closest('.kan-clean-select-wrap') || w.closest('.kan-field-group');
                if (r) r.style.removeProperty('z-index');
                var card = w.closest('.kan-reg-card') || w.closest('.kan-card');
                if (card) card.style.removeProperty('z-index');
            });
        }

        if (!target || !target.closest || !target.closest('.kan-filter-dropdown-wrap')) {
            document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(function(w) {
                w.classList.remove('open');
            });
        }
    }

    document.addEventListener('click', function(e) {
        closeAllKanDropdownsOnOutside(e.target);
    }, true);

    window.addEventListener('scroll', function(e) {
        var t = e.target;
        if (t && t.closest && (t.closest('.kan-select-menu') || t.closest('.kan-filter-dropdown-menu'))) {
            return;
        }
        closeAllKanDropdownsOnOutside(null);
    }, true);

    // Global Date Picker Helper & Delegated Click Handler
    window.openNativeDatePicker = function(id) {
        var input = typeof id === 'string' ? document.getElementById(id) : id;
        if (input) {
            if (typeof input.showPicker === 'function') {
                try {
                    input.showPicker();
                } catch(e) {
                    input.focus();
                }
            } else {
                input.focus();
            }
        }
    };

    document.addEventListener('click', function(e) {
        var dateWrap = e.target.closest('.kan-date-picker-wrap, .kan-date-filter-box');
        if (dateWrap) {
            var dateInput = dateWrap.querySelector('input[type="date"]');
            if (dateInput && typeof dateInput.showPicker === 'function') {
                try { dateInput.showPicker(); } catch(err) { dateInput.focus(); }
            }
        }
    });

    // Close only filter dropdowns on page scroll (do not close custom selects which scroll naturally with form)
    window.addEventListener('scroll', function(e) {
        if (e.target && e.target.closest && (
            e.target.closest('.kan-filter-dropdown-menu') || 
            e.target.closest('.kan-select-menu') || 
            e.target.closest('.kan-dropdown-menu')
        )) {
            return;
        }
        document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(function(w) {
            w.classList.remove('open');
        });
    }, true);

    })(jQuery);
</script>

<!-- =========================================================================
     KAN NEXT-GEN INSTANT SPA NAVIGATION ENGINE (Zero Page Reload Across ERP)
     ========================================================================= -->
<script type="text/javascript">
(function() {
    if (window.KanInstantRouter) return;

    var prefetchCache = new Map();
    var CACHE_TTL_MS = 300000;
    var activeController = null;
    var navToken = 0;

    // Top progress indicator
    var progressBar = document.createElement('div');
    progressBar.id = 'kan-spa-progress-bar';
    document.body.appendChild(progressBar);

    function startProgress() {
        progressBar.classList.add('active');
        progressBar.style.width = '25%';
    }

    function advanceProgress(pct) {
        progressBar.style.width = pct + '%';
    }

    function completeProgress() {
        progressBar.style.width = '100%';
        setTimeout(function() {
            progressBar.classList.remove('active');
            setTimeout(function() { progressBar.style.width = '0%'; }, 250);
        }, 150);
    }

    function isEligibleLink(anchor) {

        // KAN-REPORTS-WORKSPACE-V1: full navigation loads report assets.
        if (anchor && (anchor.hasAttribute('data-kan-full-page') ||
            (anchor.pathname || '').toLowerCase().indexOf('/reports/workspace') !== -1 ||
            window.location.pathname.toLowerCase().indexOf('/reports/workspace') !== -1)) {
            return false;
        }

        // KAN-PURCHASE-V1: full navigation loads the scoped CSS and Purchase script.
        if (anchor && (anchor.hasAttribute('data-kan-full-page') ||
            (anchor.pathname || '').toLowerCase().indexOf('/purchase/workspace') !== -1 ||
            window.location.pathname.toLowerCase().indexOf('/purchase/workspace') !== -1)) {
            return false;
        }

        // KAN-INVENTORY-V1: full navigation loads the scoped CSS and canvas script.
        if (anchor && (anchor.hasAttribute('data-kan-full-page') ||
            (anchor.pathname || '').toLowerCase().indexOf('/inventory/workspace') !== -1 ||
            window.location.pathname.toLowerCase().indexOf('/inventory/workspace') !== -1)) {
            return false;
        }

        // KAN-BF-INTEGRATION-V2: fully load module assets rather than AJAX-swapping the content.
        if (anchor && (anchor.hasAttribute('data-kan-full-page') ||
            (anchor.pathname || '').toLowerCase().indexOf('/finance/budget-forecast') !== -1 ||
            window.location.pathname.toLowerCase().indexOf('/finance/budget-forecast') !== -1)) {
            return false;
        }

        // KAN-FINANCE-V1: Finance modules inline scoped CSS/JS and JSON data islands; require full page load.
        if (anchor) {
            var kanFinTarget = (anchor.pathname || '').toLowerCase();
            var kanFinCurrent = window.location.pathname.toLowerCase();
            if (kanFinTarget.indexOf('/kan/finance') !== -1 || kanFinTarget.indexOf('/kan/reports/finance') !== -1 || kanFinTarget.indexOf('/kan/reports/analysis') !== -1 ||
                kanFinCurrent.indexOf('/kan/finance') !== -1 || kanFinCurrent.indexOf('/kan/reports/finance') !== -1 || kanFinCurrent.indexOf('/kan/reports/analysis') !== -1) {
                return false;
            }
        }

        if (!anchor || !anchor.href) return false;
        if (anchor.target && anchor.target !== '_self') return false;
        if (anchor.hasAttribute('download')) return false;
        var href = anchor.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('javascript:')) return false;

        var url;
        try {
            url = new URL(anchor.href, window.location.origin);
        } catch(e) {
            return false;
        }

        // Same origin only
        if (url.origin !== window.location.origin) return false;

        // Skip non-HTML / auth / destructive / export endpoints
        var path = url.pathname.toLowerCase();
        if (path.includes('logout') || path.includes('/export') || path.includes('/pdf') || path.includes('/print') || path.includes('/pos/')) {
            return false;
        }

        // Don't re-navigate to the exact same page
        if (url.pathname === window.location.pathname && url.search === window.location.search) {
            return false;
        }

        return true;
    }

    function getCachedPage(urlStr) {
        var entry = prefetchCache.get(urlStr);
        if (!entry) return null;
        if (Date.now() - entry.ts > CACHE_TTL_MS) {
            prefetchCache.delete(urlStr);
            return null;
        }
        return entry;
    }

    function parseAndCachePage(urlStr, html) {
        var parser = new DOMParser();
        var doc = parser.parseFromString(html, 'text/html');
        var newMain = doc.getElementById('main-content');
        if (!newMain) return null;
        var newScripts = doc.getElementById('kan-page-scripts');
        var parsed = {
            title: doc.title || '',
            mainHtml: newMain.innerHTML,
            scriptsHtml: newScripts ? newScripts.innerHTML : '',
            ts: Date.now()
        };
        if (prefetchCache.size > 20) {
            var firstKey = prefetchCache.keys().next().value;
            prefetchCache.delete(firstKey);
        }
        prefetchCache.set(urlStr, parsed);
        return parsed;
    }

    // Execute scripts inside swapped container only
    function executeScripts(container) {
        if (!container) return;
        var scripts = container.querySelectorAll('script');
        scripts.forEach(function(oldScript) {
            // Avoid reloading external libraries already loaded in page
            if (oldScript.src && document.querySelector('script[src="' + oldScript.getAttribute('src') + '"]')) {
                return;
            }
            var newScript = document.createElement('script');
            Array.from(oldScript.attributes).forEach(function(attr) {
                newScript.setAttribute(attr.name, attr.value);
            });
            // Wrap inline scripts in IIFE if not already, or catch redeclaration errors safely
            newScript.textContent = oldScript.textContent;
            try {
                oldScript.parentNode.replaceChild(newScript, oldScript);
            } catch (err) {
                console.error('SPA script execution error:', err);
            }
        });
    }

    function updateSidebarActive(targetUrlStr) {
        try {
            var targetUrl = new URL(targetUrlStr, window.location.origin);
            var targetPath = targetUrl.pathname;

            // Clear all active states first
            document.querySelectorAll('#sidebar .kan-nav-item, .kan-sidebar .kan-nav-item').forEach(function(item) {
                item.classList.remove('active');
            });
            document.querySelectorAll('#sidebar .kan-subnav-link, .kan-sidebar .kan-subnav-link').forEach(function(link) {
                link.classList.remove('active');
            });
            document.querySelectorAll('#sidebar .kan-subnav-bullet, .kan-sidebar .kan-subnav-bullet').forEach(function(dot) {
                dot.classList.remove('active-dot');
            });

            // Apply active blue highlight to matching link, bullet, and parent .kan-nav-item
            document.querySelectorAll('#sidebar a, .kan-sidebar a').forEach(function(link) {
                try {
                    var href = link.getAttribute('href');
                    if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;
                    var lUrl = new URL(link.href, window.location.origin);
                    if (lUrl.pathname === targetPath || (lUrl.pathname !== '/' && targetPath.startsWith(lUrl.pathname + '/'))) {
                        if (link.classList.contains('kan-subnav-link')) {
                            link.classList.add('active');
                            var bullet = link.querySelector('.kan-subnav-bullet');
                            if (bullet) bullet.classList.add('active-dot');
                        }
                        var topItem = link.closest('.kan-nav-item');
                        if (topItem) {
                            topItem.classList.add('active');
                            if (topItem.classList.contains('has-submenu')) {
                                topItem.classList.add('open');
                            }
                        }
                    }
                } catch(e) {}
            });
        } catch(e) {}
    }

    var activeNavUrl = null;
    var prewarmPaused = false;
    var inflightPrefetches = new Map();

    function startPrefetch(urlStr) {
        if (!urlStr || getCachedPage(urlStr) || inflightPrefetches.has(urlStr)) {
            return inflightPrefetches.get(urlStr) || null;
        }
        var p = fetch(urlStr, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
            .then(function(res) {
                if (res.redirected && res.url && res.url.toLowerCase().includes('/login')) {
                    return { redirectLogin: res.url };
                }
                if (!res.ok) throw new Error('HTTP ' + res.status);
                var ct = res.headers.get('content-type') || '';
                if (!ct.includes('text/html')) return null;
                return res.text();
            })
            .then(function(payload) {
                if (payload && payload.redirectLogin) return payload;
                if (typeof payload === 'string') {
                    return parseAndCachePage(urlStr, payload);
                }
                return null;
            })
            .finally(function() {
                inflightPrefetches.delete(urlStr);
            });
        inflightPrefetches.set(urlStr, p);
        return p;
    }

    function renderParsedPage(parsed, url, pushState) {
        var currentMain = document.getElementById('main-content');
        if (!currentMain || !parsed) {
            window.location.href = url;
            return;
        }

        if (parsed.title) {
            document.title = parsed.title;
        }

        advanceProgress(85);

        // Clean up any floating body-portaled dropdown menus from the previous page
        document.querySelectorAll('body > .kan-dropdown-menu, body > .ke-dd-portal').forEach(function(m) {
            m.remove();
        });

        // Instant swap (React-like 0ms DOM replacement)
        currentMain.innerHTML = parsed.mainHtml;
        currentMain.style.opacity = '1';

        var currentScripts = document.getElementById('kan-page-scripts');
        if (currentScripts) {
            currentScripts.innerHTML = parsed.scriptsHtml || '';
        }

        if (pushState) {
            window.history.pushState({ url: url }, parsed.title || '', url);
        }

        updateSidebarActive(url);
        window.scrollTo({ top: 0, behavior: 'instant' });

        // Execute dynamic page scripts inside main-content AND #kan-page-scripts
        executeScripts(currentMain);
        if (currentScripts && parsed.scriptsHtml) {
            executeScripts(currentScripts);
        }

        // Re-initialize custom selects on newly swapped content
        if (typeof window.initKanCustomSelects === 'function') {
            window.initKanCustomSelects(currentMain);
        }

        // Notify page-level listeners
        document.dispatchEvent(new CustomEvent('kan:navigated', { detail: { url: url } }));

        completeProgress();
        prewarmPaused = false;
    }

    function navigateTo(url, pushState) {
        if (activeController && activeNavUrl === url) {
            return;
        }

        var myToken = ++navToken;
        prewarmPaused = true;

        // Abort any previous in-flight navigation to a different URL
        if (activeController) {
            try { activeController.abort(); } catch(e) {}
            activeController = null;
        }

        startProgress();
        updateSidebarActive(url);

        var currentMain = document.getElementById('main-content');
        var cachedPage = getCachedPage(url);
        if (cachedPage) {
            advanceProgress(70);
            renderParsedPage(cachedPage, url, pushState);
            return;
        }

        // Reuse in-flight pointerdown/hover prefetch instead of firing a duplicate request
        var inflight = inflightPrefetches.get(url);
        if (inflight) {
            activeNavUrl = url;
            advanceProgress(50);
            inflight.then(function(result) {
                if (myToken !== navToken) return;
                activeNavUrl = null;
                if (result && result.redirectLogin) {
                    window.location.href = result.redirectLogin;
                    return;
                }
                if (result) {
                    renderParsedPage(result, url, pushState);
                } else {
                    window.location.href = url;
                }
            }).catch(function() {
                if (myToken !== navToken) return;
                activeNavUrl = null;
                completeProgress();
                window.location.href = url;
            });
            return;
        }

        activeNavUrl = url;
        activeController = new AbortController();
        advanceProgress(40);
        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
            signal: activeController.signal
        })
        .then(function(res) {
            if (res.redirected && res.url && res.url.toLowerCase().includes('/login')) {
                window.location.href = res.url;
                return null;
            }
            if (!res.ok) throw new Error('HTTP ' + res.status);
            advanceProgress(70);
            return res.text();
        })
        .then(function(html) {
            if (!html || myToken !== navToken) return;
            activeController = null;
            activeNavUrl = null;
            var parsed = parseAndCachePage(url, html);
            renderParsedPage(parsed, url, pushState);
        })
        .catch(function(err) {
            if (err && err.name === 'AbortError') return;
            if (myToken !== navToken) return;
            activeController = null;
            activeNavUrl = null;
            if (currentMain) currentMain.style.opacity = '1';
            completeProgress();
            window.location.href = url;
        });
    }

    // Invalidate cache on any form submit so mutations always show fresh server state
    document.addEventListener('submit', function() {
        prefetchCache.clear();
    }, true);

    // Prefetch sidebar links on hover (debounced 60ms) + any eligible link on pointerdown
    var hoverPrefetchTimer = null;
    document.addEventListener('mouseover', function(e) {
        var a = e.target.closest('#sidebar a, .kan-sidebar a, .kan-btn-primary-action, .kan-cust-table a, .kan-dropdown-menu a, [data-kan-einvoice-nav="v4"] a, .ke a.ke-pg-btn');
        if (!a || !isEligibleLink(a)) return;
        if (a.hasAttribute('data-toggle') || a.hasAttribute('data-bs-toggle') || a.getAttribute('role') === 'button') return;
        if (getCachedPage(a.href) || inflightPrefetches.has(a.href)) return;
        clearTimeout(hoverPrefetchTimer);
        hoverPrefetchTimer = setTimeout(function() {
            if (!activeController) {
                startPrefetch(a.href);
            }
        }, 60);
    }, { passive: true });

    document.addEventListener('pointerdown', function(e) {
        if (e.button !== 0 || activeController) return;
        var a = e.target.closest('a');
        if (!a || !isEligibleLink(a)) return;
        if (a.hasAttribute('data-toggle') || a.hasAttribute('data-bs-toggle') || a.getAttribute('role') === 'button') return;
        prewarmPaused = true;
        startPrefetch(a.href);
    }, { passive: true });

    // Intercept clicks on links
    document.addEventListener('click', function(e) {
        if (e.defaultPrevented) return;
        if (e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

        var a = e.target.closest('a');
        if (!a || !isEligibleLink(a)) return;

        if (a.hasAttribute('data-toggle') || a.hasAttribute('data-bs-toggle') || a.getAttribute('role') === 'button') return;

        e.preventDefault();
        navigateTo(a.href, true);
    });

    // Handle back / forward browser navigation
    window.addEventListener('popstate', function(e) {
        if (window.location.pathname) {
            navigateTo(window.location.href, false);
        }
    });

    // Cache current page immediately in memory (without background server flooding)
    function startSequentialPrewarm() {
        var curMain = document.getElementById('main-content');
        var curScripts = document.getElementById('kan-page-scripts');
        if (curMain && !getCachedPage(window.location.href)) {
            prefetchCache.set(window.location.href, {
                title: document.title || '',
                mainHtml: curMain.innerHTML,
                scriptsHtml: curScripts ? curScripts.innerHTML : '',
                ts: Date.now()
            });
        }
    }

    if (document.readyState === 'complete') {
        startSequentialPrewarm();
    } else {
        window.addEventListener('load', startSequentialPrewarm, { once: true });
    }

    window.KanInstantRouter = {
        clearCache: function() { prefetchCache.clear(); },
        invalidate: function(url) { prefetchCache.delete(url); },
        navigate: function(url) { navigateTo(url, true); },
        prefetch: function(url) { startPrefetch(url); }
    };
})();

window.kanToggleEmptyTableRow = function(tbodyId, visibleCount, message, clearFnName) {
    var tbody = document.getElementById(tbodyId);
    if (!tbody) return;
    var emptyRowId = tbodyId + '_emptyStateRow';
    var existing = document.getElementById(emptyRowId);
    var tbl = tbody.closest('table');
    var wrap = tbody.closest('.kan-cust-table-wrap, .table-responsive');
    var card = tbody.closest('.kan-cust-table-card');
    var footer = card ? card.querySelector('.kan-cust-table-footer') : null;
    var stickyTh = tbl ? tbl.querySelector('thead th.col-actions') : null;
    if (visibleCount === 0) {
        var colCount = 12;
        if (tbl) {
            tbl.style.setProperty('min-width', '100%', 'important');
            tbl.style.setProperty('width', '100%', 'important');
            var ths = tbl.querySelectorAll('thead th');
            if (ths && ths.length > 0) colCount = ths.length;
        }
        if (stickyTh) {
            stickyTh.style.setProperty('position', 'static', 'important');
        }
        if (wrap) {
            wrap.style.setProperty('overflow-x', 'hidden', 'important');
        }
        if (footer) {
            footer.style.setProperty('display', 'none', 'important');
        }
        if (!existing) {
            existing = document.createElement('tr');
            existing.id = emptyRowId;
            existing.className = 'kan-empty-state-row';
            tbody.appendChild(existing);
        }
        var clearBtnHtml = clearFnName
            ? '<button type="button" onclick="if(typeof window.' + clearFnName + '===\'function\') window.' + clearFnName + '();" style="margin-top:8px;display:inline-flex;align-items:center;gap:5px;padding:5px 12px;border-radius:7px;border:1px solid #DBEAFE;background:#EFF6FF;color:#2563EB;font-size:11.5px;font-weight:600;cursor:pointer;"><i class="bi bi-arrow-counterclockwise"></i> Clear Filters</button>'
            : '';
        existing.innerHTML = '<td colspan="' + colCount + '" style="text-align:center;padding:36px 16px;background:#FFFFFF;border-bottom:none;">' +
            '<div style="display:inline-flex;flex-direction:column;align-items:center;gap:4px;max-width:340px;">' +
                '<span style="width:40px;height:40px;border-radius:50%;background:#F1F5F9;color:#64748B;display:inline-flex;align-items:center;justify-content:center;font-size:17px;margin-bottom:4px;"><i class="bi bi-search"></i></span>' +
                '<div style="font-size:13px;font-weight:600;color:#0F172A;">No records found</div>' +
                '<div style="font-size:11.5px;color:#64748B;">' + (message || 'No matching records found for your current search or filters.') + '</div>' +
                clearBtnHtml +
            '</div>' +
        '</td>';
        existing.style.display = '';
    } else {
        if (tbl) {
            tbl.style.removeProperty('min-width');
            tbl.style.removeProperty('width');
        }
        if (stickyTh) {
            stickyTh.style.removeProperty('position');
        }
        if (wrap) {
            wrap.style.removeProperty('overflow-x');
        }
        if (footer) {
            footer.style.removeProperty('display');
        }
        if (existing) {
            existing.style.display = 'none';
        }
    }
};
</script>
<div id="kan-page-scripts">
@stack('scripts')
</div>
<div class="modal fade animated team_modal infix_biz_modal" id="remote_modal" tabindex="-1" role="dialog" aria-labelledby="remote_modal_label" aria-hidden="true" data-backdrop="static">
</div>

<div class="modal fade animated project_modal infix_biz_modal" id="remote_modal" tabindex="-1" role="dialog" aria-labelledby="remote_modal_label" aria-hidden="true" data-backdrop="static">
</div>

<div class="modal fade animated invite_modal infix_biz_modal" id="remote_modal" tabindex="-1" role="dialog" aria-labelledby="remote_modal_label" aria-hidden="true" data-backdrop="static">
</div>
</body>
</html>
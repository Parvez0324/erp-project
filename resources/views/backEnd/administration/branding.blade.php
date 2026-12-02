@extends('backEnd.master')

@section('mainContent')
<!-- Modern Floating Toast Notification Container -->
<div class="kan-toast-container" id="kanToastContainer"></div>

<div class="kan-customer-container" id="adminBrandingView" style="padding: 16px 20px 40px 20px; max-width: 1200px; margin: 0 auto;">

    <!-- 1. PAGE HEADER -->
    <div class="kan-cust-header" style="margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between;">
        <div class="kan-cust-header-left" style="display: flex; align-items: center; gap: 12px;">
            <a href="{{ route('admin.users.index') }}" class="kan-cust-back-btn" title="Back to Users" style="display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 8px; background: #FFFFFF; border: 1px solid #E2E8F0; color: #475569; text-decoration: none;">
                <i class="bi bi-arrow-left" style="font-size: 16px;"></i>
            </a>
            <div>
                <h1 class="kan-cust-title" style="font-size: 18px; font-weight: 700; color: #0F172A; margin: 0; line-height: 1.2;">Company Branding &amp; Digital Signatures</h1>
                <p class="kan-cust-subtitle" style="font-size: 12px; color: #64748B; margin: 2px 0 0 0;">Upload corporate logos, authorized digital signatures, and official seals used dynamically on Invoices and Bills.</p>
            </div>
        </div>
        <div class="kan-cust-header-actions" style="display: flex; align-items: center; gap: 8px;">
            <a href="{{ route('admin.users.index') }}" class="kan-btn-outline-action" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; border-radius: 6px; border: 1px solid #CBD5E1; background: #FFFFFF; color: #334155; font-size: 12px; font-weight: 500; text-decoration: none;">
                <i class="bi bi-people" style="color: #2563EB;"></i> Users
            </a>
            <a href="{{ route('admin.roles.index') }}" class="kan-btn-outline-action" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; border-radius: 6px; border: 1px solid #CBD5E1; background: #FFFFFF; color: #334155; font-size: 12px; font-weight: 500; text-decoration: none;">
                <i class="bi bi-shield-lock" style="color: #7C3AED;"></i> Roles &amp; Permissions
            </a>
        </div>
    </div>

    <!-- MAIN FORM -->
    <form method="POST" action="{{ route('admin.branding.update') }}" enctype="multipart/form-data" id="brandingForm">
        @csrf

        <!-- SECTION A: LOGOS & DIGITAL SIGNATURES -->
        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 8px; overflow: hidden; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div style="padding: 12px 18px; border-bottom: 1px solid #E2E8F0; background: #F8FAFC; display: flex; align-items: center; justify-content: space-between;">
                <span style="font-size: 12px; font-weight: 700; color: #1E293B; text-transform: uppercase; letter-spacing: 0.5px;">
                    <i class="bi bi-images" style="color: #2563EB; margin-right: 4px;"></i> 1. Visual Brand Assets (Sidebar, Invoices &amp; Bills)
                </span>
                <span style="font-size: 11px; color: #64748B;">Supported: PNG, SVG, JPG, WebP (Max 2MB)</span>
            </div>

            <div style="padding: 20px; display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">

                <!-- 1. SIDEBAR LOGO (DARK THEME) -->
                <div style="border: 1px solid #E2E8F0; border-radius: 8px; padding: 16px; background: #FAFAFA; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                            <label style="font-size: 12px; font-weight: 700; color: #0F172A; margin: 0;">
                                Sidebar Brand Logo
                            </label>
                            <span style="font-size: 10px; font-weight: 600; padding: 2px 6px; border-radius: 4px; background: #0F172A; color: #F8FAFC;">
                                Dark Theme
                            </span>
                        </div>
                        <p style="font-size: 11px; color: #64748B; margin: 0 0 12px 0;">
                            White / light colored emblem shown on the dark navy sidebar header.
                        </p>

                        <!-- Preview Box -->
                        <div style="height: 72px; border-radius: 6px; background: #0F172A; display: flex; align-items: center; justify-content: center; padding: 8px; margin-bottom: 12px; border: 1px solid #1E293B;">
                            @php
                                $sidebarLogoPath = !empty($settings->logo) && file_exists(base_path($settings->logo))
                                    ? asset($settings->logo)
                                    : asset('public/images/kan-logo-white.png');
                            @endphp
                            <img id="sidebarLogoPreview" src="{{ $sidebarLogoPath }}?v={{ time() }}" alt="Sidebar Logo" style="max-height: 40px; max-width: 140px; object-fit: contain;">
                        </div>
                    </div>

                    <div>
                        <input type="file" name="sidebar_logo" id="sidebarLogoInput" accept="image/*" style="font-size: 11px; color: #475569; width: 100%;" onchange="previewImg(this, 'sidebarLogoPreview')">
                    </div>
                </div>

                <!-- 2. INVOICE & BILL LOGO (LIGHT THEME) -->
                <div style="border: 1px solid #E2E8F0; border-radius: 8px; padding: 16px; background: #FAFAFA; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                            <label style="font-size: 12px; font-weight: 700; color: #0F172A; margin: 0;">
                                Invoice &amp; Bill Logo
                            </label>
                            <span style="font-size: 10px; font-weight: 600; padding: 2px 6px; border-radius: 4px; background: #EFF6FF; color: #2563EB; border: 1px solid #BFDBFE;">
                                White / Print Theme
                            </span>
                        </div>
                        <p style="font-size: 11px; color: #64748B; margin: 0 0 12px 0;">
                            Official color/dark logo displayed at the top of Invoices, Quotations, and Bills.
                        </p>

                        <!-- Preview Box -->
                        <div style="height: 72px; border-radius: 6px; background: #FFFFFF; display: flex; align-items: center; justify-content: center; padding: 8px; margin-bottom: 12px; border: 1px solid #CBD5E1;">
                            @php
                                $invoiceLogoPath = !empty($settings->invoice_logo) && file_exists(base_path($settings->invoice_logo))
                                    ? asset($settings->invoice_logo)
                                    : asset('public/images/kan-logo-normal.png');
                            @endphp
                            <img id="invoiceLogoPreview" src="{{ $invoiceLogoPath }}?v={{ time() }}" alt="Invoice Logo" style="max-height: 48px; max-width: 160px; object-fit: contain;">
                        </div>
                    </div>

                    <div>
                        <input type="file" name="invoice_logo" id="invoiceLogoInput" accept="image/*" style="font-size: 11px; color: #475569; width: 100%;" onchange="previewImg(this, 'invoiceLogoPreview')">
                    </div>
                </div>

                <!-- 3. AUTHORIZED SIGNATURE -->
                <div style="border: 1px solid #E2E8F0; border-radius: 8px; padding: 16px; background: #FAFAFA; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                            <label style="font-size: 12px; font-weight: 700; color: #0F172A; margin: 0;">
                                Authorized Digital Signature
                            </label>
                            <span style="font-size: 10px; font-weight: 600; padding: 2px 6px; border-radius: 4px; background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0;">
                                Invoices &amp; Bills
                            </span>
                        </div>
                        <p style="font-size: 11px; color: #64748B; margin: 0 0 12px 0;">
                            Authorized signatory signature appended to all official company tax invoices.
                        </p>

                        <!-- Preview Box -->
                        <div style="height: 72px; border-radius: 6px; background: #FFFFFF; display: flex; align-items: center; justify-content: center; padding: 8px; margin-bottom: 12px; border: 1px dashed #CBD5E1;">
                            @php
                                $sigPath = !empty($settings->signature_image) && file_exists(base_path($settings->signature_image))
                                    ? asset($settings->signature_image)
                                    : null;
                            @endphp
                            @if($sigPath)
                                <img id="signaturePreview" src="{{ $sigPath }}" alt="Signature" style="max-height: 52px; max-width: 140px; object-fit: contain;">
                            @else
                                <span id="signaturePlaceholder" style="font-size: 11px; color: #94A3B8; font-style: italic;">
                                    <i class="bi bi-pen" style="margin-right: 4px;"></i> No signature uploaded yet
                                </span>
                                <img id="signaturePreview" src="" alt="Signature" style="max-height: 52px; max-width: 140px; object-fit: contain; display: none;">
                            @endif
                        </div>
                    </div>

                    <div>
                        <input type="file" name="signature_image" id="signatureInput" accept="image/*" style="font-size: 11px; color: #475569; width: 100%;" onchange="previewImg(this, 'signaturePreview', 'signaturePlaceholder')">
                    </div>
                </div>

                <!-- 4. OFFICIAL SEAL / STAMP -->
                <div style="border: 1px solid #E2E8F0; border-radius: 8px; padding: 16px; background: #FAFAFA; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                            <label style="font-size: 12px; font-weight: 700; color: #0F172A; margin: 0;">
                                Official Corporate Stamp / Seal
                            </label>
                            <span style="font-size: 10px; font-weight: 600; padding: 2px 6px; border-radius: 4px; background: #F3E8FF; color: #7C3AED; border: 1px solid #DDD6FE;">
                                Authenticity
                            </span>
                        </div>
                        <p style="font-size: 11px; color: #64748B; margin: 0 0 12px 0;">
                            Circular official company stamp stamped alongside the authorized signature.
                        </p>

                        <!-- Preview Box -->
                        <div style="height: 72px; border-radius: 6px; background: #FFFFFF; display: flex; align-items: center; justify-content: center; padding: 8px; margin-bottom: 12px; border: 1px dashed #CBD5E1;">
                            @php
                                $stampPath = !empty($settings->stamp_image) && file_exists(base_path($settings->stamp_image))
                                    ? asset($settings->stamp_image)
                                    : null;
                            @endphp
                            @if($stampPath)
                                <img id="stampPreview" src="{{ $stampPath }}" alt="Seal" style="max-height: 56px; max-width: 70px; object-fit: contain;">
                            @else
                                <span id="stampPlaceholder" style="font-size: 11px; color: #94A3B8; font-style: italic;">
                                    <i class="bi bi-patch-check" style="margin-right: 4px;"></i> No stamp uploaded yet
                                </span>
                                <img id="stampPreview" src="" alt="Seal" style="max-height: 56px; max-width: 70px; object-fit: contain; display: none;">
                            @endif
                        </div>
                    </div>

                    <div>
                        <input type="file" name="stamp_image" id="stampInput" accept="image/*" style="font-size: 11px; color: #475569; width: 100%;" onchange="previewImg(this, 'stampPreview', 'stampPlaceholder')">
                    </div>
                </div>

            </div>
        </div>

        <!-- SECTION B: COMPANY DETAILS & BILLING IDENTITY -->
        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 8px; overflow: hidden; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div style="padding: 12px 18px; border-bottom: 1px solid #E2E8F0; background: #F8FAFC;">
                <span style="font-size: 12px; font-weight: 700; color: #1E293B; text-transform: uppercase; letter-spacing: 0.5px;">
                    <i class="bi bi-building" style="color: #2563EB; margin-right: 4px;"></i> 2. Company Billing Identity (Tax Invoices &amp; Purchase Orders)
                </span>
            </div>

            <div style="padding: 20px;">
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <!-- Company Legal Name -->
                    <div>
                        <label style="display: block; font-size: 11.5px; font-weight: 600; color: #334155; margin-bottom: 4px;">Company Registered Legal Name <span style="color: #EF4444;">*</span></label>
                        <input type="text" name="company_name" value="{{ $settings->company_name ?? 'KAN Industries Pvt. Ltd.' }}" required style="width: 100%; height: 32px; border: 1px solid #CBD5E1; border-radius: 6px; padding: 0 10px; font-size: 12px; color: #0F172A; outline: none; box-sizing: border-box;">
                    </div>

                    <!-- GSTIN / VAT -->
                    <div>
                        <label style="display: block; font-size: 11.5px; font-weight: 600; color: #334155; margin-bottom: 4px;">GSTIN / Tax Identification No.</label>
                        <input type="text" name="gstin" value="{{ $settings->gstin ?? $settings->vat_number ?? '27ABCDE1234F1Z5' }}" placeholder="e.g. 27ABCDE1234F1Z5" style="width: 100%; height: 32px; border: 1px solid #CBD5E1; border-radius: 6px; padding: 0 10px; font-size: 12px; color: #0F172A; outline: none; box-sizing: border-box;">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <!-- Email -->
                    <div>
                        <label style="display: block; font-size: 11.5px; font-weight: 600; color: #334155; margin-bottom: 4px;">Billing Email</label>
                        <input type="email" name="email" value="{{ $settings->email ?? 'billing@kanindustries.com' }}" style="width: 100%; height: 32px; border: 1px solid #CBD5E1; border-radius: 6px; padding: 0 10px; font-size: 12px; color: #0F172A; outline: none; box-sizing: border-box;">
                    </div>

                    <!-- Phone -->
                    <div>
                        <label style="display: block; font-size: 11.5px; font-weight: 600; color: #334155; margin-bottom: 4px;">Contact Telephone</label>
                        <input type="text" name="phone" value="{{ $settings->phone ?? '+91 22 2847 5000' }}" style="width: 100%; height: 32px; border: 1px solid #CBD5E1; border-radius: 6px; padding: 0 10px; font-size: 12px; color: #0F172A; outline: none; box-sizing: border-box;">
                    </div>
                </div>

                <!-- Address -->
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 11.5px; font-weight: 600; color: #334155; margin-bottom: 4px;">Registered Business Address (printed on Bill / Invoice header)</label>
                    <textarea name="address" rows="2" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 6px; padding: 8px 10px; font-size: 12px; color: #0F172A; outline: none; box-sizing: border-box; resize: vertical;">{{ $settings->address ?? '123 Business Park, Andheri (E), Mumbai - 400001, Maharashtra, India' }}</textarea>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <!-- Currency Symbol -->
                    <div>
                        <label style="display: block; font-size: 11.5px; font-weight: 600; color: #334155; margin-bottom: 4px;">Currency Symbol</label>
                        <input type="text" name="currency_symbol" value="{{ $settings->currency_symbol ?? '₹' }}" style="width: 100%; height: 32px; border: 1px solid #CBD5E1; border-radius: 6px; padding: 0 10px; font-size: 12px; color: #0F172A; outline: none; box-sizing: border-box;">
                    </div>

                    <!-- Currency Code -->
                    <div>
                        <label style="display: block; font-size: 11.5px; font-weight: 600; color: #334155; margin-bottom: 4px;">Currency Code</label>
                        <input type="text" name="currency_code" value="{{ $settings->currency_code ?? 'INR' }}" style="width: 100%; height: 32px; border: 1px solid #CBD5E1; border-radius: 6px; padding: 0 10px; font-size: 12px; color: #0F172A; outline: none; box-sizing: border-box;">
                    </div>
                </div>
            </div>
        </div>

        <!-- FORM ACTION BAR -->
        <div style="display: flex; align-items: center; justify-content: flex-end; gap: 12px;">
            <a href="{{ route('admin.users.index') }}" style="padding: 8px 18px; border-radius: 6px; border: 1px solid #CBD5E1; background: #FFFFFF; color: #475569; font-size: 12px; font-weight: 500; text-decoration: none;">
                Cancel
            </a>
            <button type="submit" style="padding: 8px 24px; border-radius: 6px; border: none; background: #2563EB; color: #FFFFFF; font-size: 12px; font-weight: 600; cursor: pointer; box-shadow: 0 1px 3px rgba(37,99,235,0.25);">
                <i class="bi bi-cloud-check-fill" style="margin-right: 4px;"></i> Save Branding &amp; Signatures
            </button>
        </div>
    </form>
</div>

<script>
function previewImg(input, imgId, placeholderId) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var img = document.getElementById(imgId);
            img.src = e.target.result;
            img.style.display = 'block';
            if (placeholderId) {
                var p = document.getElementById(placeholderId);
                if (p) p.style.display = 'none';
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection

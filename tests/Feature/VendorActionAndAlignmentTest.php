<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\User;

class VendorActionAndAlignmentTest extends TestCase
{
    /** @test */
    public function vendor_page_has_three_dot_action_and_matching_pagination()
    {
        $user = User::first();
        if (!$user) {
            $user = factory(User::class)->create();
        }

        $response = $this->actingAs($user)->get(route('purchase.vendors'));
        $response->assertStatus(200);

        // 1. Verify Actions column has 3-dots action button and no multi-button group
        $response->assertSee('kan-action-btn');
        $response->assertSee('bi-three-dots-vertical');
        $response->assertDontSee('kan-action-btns-group');

        // 2. Verify auto-close on scroll logic is present in script
        $response->assertSee('onActionMenuScroll');
        $response->assertSee('closeAllActionMenus');
        $response->assertSee("window.addEventListener('scroll', onActionMenuScroll, true)", false);

        // 3. Verify pagination uniformity (8, 15, 25 matching other pages)
        $response->assertSee('vendorPaginationPages');
        $response->assertSee('8 / page');
        $response->assertSee('15 / page');
        $response->assertSee('25 / page');

        // 4. Verify table fixed layout & alignment without card stretch
        $response->assertSee('table-layout: fixed !important;');
        $response->assertSee('overflow-x: hidden !important;');
        $response->assertSee('align-items: flex-start;');
        $response->assertSee('height: auto !important;');
        $response->assertSee('width: 280px;');

        // 5. Verify vendor table sorting is enabled and wired
        $response->assertSee('onclick="sortTable(1)"', false);
        $response->assertSee('onclick="sortTable(2)"', false);
        $response->assertSee('function sortTable(colIdx)');
        $response->assertSee('height: 38px !important;');
        $response->assertSee('height: 39px !important;');
    }

    /** @test */
    public function invoice_pdf_direct_download_is_wired()
    {
        $user = User::first();
        if (!$user) {
            $user = factory(User::class)->create();
        }

        $response = $this->actingAs($user)->get('/sale/invoices');
        $response->assertStatus(200);

        // Verify pdfmake script and direct download logic
        $response->assertSee('pdfmake.min.js');
        $response->assertSee('vfs_fonts.js');
        $response->assertSee('pdfMake.createPdf');
        $response->assertSee('.download(');
    }

    /** @test */
    public function sidebar_routes_and_redirects_match_proper_urls()
    {
        $user = User::first();
        if (!$user) {
            $user = factory(User::class)->create();
        }

        // Test proper URLs
        $this->actingAs($user)->get('/purchase/vendors')->assertStatus(200);
        $this->actingAs($user)->get('/sale/customers')->assertStatus(200);

        // Test redirects from old URLs
        $this->actingAs($user)->get('/contact/supplier')->assertRedirect('/purchase/vendors');
        $this->actingAs($user)->get('/contact/customer')->assertRedirect('/sale/customers');
    }
}

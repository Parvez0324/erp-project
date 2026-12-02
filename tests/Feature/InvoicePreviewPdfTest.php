<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\User;
use Modules\Sale\Entities\Sale;

class InvoicePreviewPdfTest extends TestCase
{
    protected function getAuthenticatedUser()
    {
        $user = User::first();
        if (!$user) {
            $user = User::create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => bcrypt('12345678'),
                'role_id' => 1
            ]);
        }
        return $user;
    }

    /** @test */
    public function it_verifies_invoice_index_has_working_preview_and_pdf_features()
    {
        $user = $this->getAuthenticatedUser();
        $response = $this->actingAs($user)->get(url('sale/invoices'));
        $response->assertStatus(200);

        // Preview & PDF triggers
        $response->assertSee('switchRightTab', false);
        $response->assertSee('openInvoicePreviewModal', false);
        $response->assertSee('exportInvoicePdf', false);
        $response->assertSee('downloadInvoicePdfAction', false);

        // Header action buttons matching reference mockup: Save Draft, Preview, Create Invoice (NO PDF button in header)
        $response->assertSee('Save Draft', false);
        $response->assertSee('Preview', false);
        $response->assertSee('Create Invoice', false);

        // Preview & PDF Dual-Sheet elements and dynamic brand logo
        $response->assertSee('id="tabPreviewBtn"', false);
        $response->assertSee('id="tabPdfBtn"', false);
        $response->assertSee('id="invoiceDocSheet"', false);
        $response->assertSee('id="docBrandLogo"', false);
        $response->assertSee('id="invoicePdfSheet"', false);
        $response->assertSee('id="kanInvoicePreviewModal"', false);
    }

    /** @test */
    public function it_verifies_invoice_create_has_working_preview_and_pdf_features()
    {
        $user = $this->getAuthenticatedUser();
        $response = $this->actingAs($user)->get(url('sale/invoice/create'));
        $response->assertStatus(200);

        // Preview & PDF triggers
        $response->assertSee('switchRightTab', false);
        $response->assertSee('openInvoicePreviewModal', false);
        $response->assertSee('exportInvoicePdf', false);
        $response->assertSee('downloadInvoicePdfAction', false);

        // Header action buttons matching reference mockup: Save Draft, Preview, Create Invoice (NO PDF button in header)
        $response->assertSee('Save Draft', false);
        $response->assertSee('Preview', false);
        $response->assertSee('Create Invoice', false);

        // Preview & PDF Dual-Sheet elements and dynamic brand logo
        $response->assertSee('id="tabPreviewBtn"', false);
        $response->assertSee('id="tabPdfBtn"', false);
        $response->assertSee('id="invoiceDocSheet"', false);
        $response->assertSee('id="docBrandLogo"', false);
        $response->assertSee('id="invoicePdfSheet"', false);
        $response->assertSee('id="kanInvoicePreviewModal"', false);
    }

    /** @test */
    public function it_verifies_invoice_edit_has_working_preview_and_pdf_features()
    {
        $user = $this->getAuthenticatedUser();
        $sale = Sale::first();
        if ($sale) {
            $response = $this->actingAs($user)->get(route('sale.edit', $sale->id));
            $response->assertStatus(200);

            $response->assertSee('switchRightTab', false);
            $response->assertSee('openInvoicePreviewModal', false);
            $response->assertSee('exportInvoicePdf', false);
            $response->assertSee('id="tabPreviewBtn"', false);
            $response->assertSee('id="tabPdfBtn"', false);
            $response->assertSee('id="invoiceDocSheet"', false);
            $response->assertSee('id="docBrandLogo"', false);
            $response->assertSee('id="invoicePdfSheet"', false);
            $response->assertSee('id="kanInvoicePreviewModal"', false);
        }
    }
}

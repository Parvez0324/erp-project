<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class InvoiceDropdownAndContextualToastTest extends TestCase
{
    use DatabaseTransactions;

    protected function getAdmin()
    {
        return User::where('role_id', 1)->first() ?? User::factory()->create(['role_id' => 1]);
    }

    public function test_invoice_page_has_distinct_form_customer_dropdown_and_contextual_toasts()
    {
        $admin = $this->getAdmin();
        $response = $this->actingAs($admin)->get(route('invoices.index'));
        $response->assertStatus(200);

        // Verify distinct ID for invoice form customer dropdown label
        $response->assertSee('id="invFormCustomerLabel"', false);
        $response->assertSee('id="ddLabelCustomer"', false);

        // Verify contextual toast messages
        $response->assertSee('Invoice Updated', false);
        $response->assertSee('Invoice Created', false);
        $response->assertSee('updated successfully for', false);
        $response->assertSee('created successfully for', false);
    }

    public function test_bills_page_has_contextual_toasts()
    {
        $admin = $this->getAdmin();
        $response = $this->actingAs($admin)->get(route('bills.index'));
        $response->assertStatus(200);

        $response->assertSee('Bill Updated', false);
        $response->assertSee('Bill Created', false);
        $response->assertSee('updated successfully for', false);
        $response->assertSee('created successfully for', false);
    }

    public function test_customer_page_has_contextual_toasts()
    {
        $admin = $this->getAdmin();
        $response = $this->actingAs($admin)->get(route('customer'));
        $response->assertStatus(200);

        $response->assertSee('Customer Updated', false);
        $response->assertSee('Customer Created', false);
        $response->assertSee('updated successfully', false);
        $response->assertSee('created successfully', false);
    }

    public function test_vendor_customer_master_has_contextual_toasts()
    {
        $admin = $this->getAdmin();
        $response = $this->actingAs($admin)->get(route('contact.vendor_customer'));
        $response->assertStatus(200);

        $response->assertSee('Updated', false);
        $response->assertSee('Created', false);
        $response->assertSee('updated successfully', false);
        $response->assertSee('registered successfully', false);
    }
}

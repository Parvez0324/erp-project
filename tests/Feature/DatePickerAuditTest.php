<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\User;
use Modules\Purchase\Entities\PurchaseOrder;

class DatePickerAuditTest extends TestCase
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
    public function it_verifies_bill_create_has_interactive_date_pickers()
    {
        $user = $this->getAuthenticatedUser();
        $response = $this->actingAs($user)->get(url('purchase/bills/create'));
        $response->assertStatus(200);

        // Bill Date, Due Date, and Invoice Date should all use native date picker inputs
        $response->assertSee('name="date"', false);
        $response->assertSee('id="billDate"', false);
        $response->assertSee('name="due_date"', false);
        $response->assertSee('id="billDueDate"', false);
        $response->assertSee('name="invoice_date"', false);
        $response->assertSee('id="billInvoiceDate"', false);
        $response->assertSee('type="date"', false);
        $response->assertSee('openNativeDatePicker', false);
    }

    /** @test */
    public function it_verifies_invoice_create_has_interactive_date_pickers()
    {
        $user = $this->getAuthenticatedUser();
        $response = $this->actingAs($user)->get(url('sale/invoice/create'));
        $response->assertStatus(200);

        $response->assertSee('id="invDateInput"', false);
        $response->assertSee('id="invDueDateInput"', false);
        $response->assertSee('type="date"', false);
        $response->assertSee('openNativeDatePicker', false);
    }

    /** @test */
    public function it_verifies_vendor_registration_has_interactive_date_picker()
    {
        $user = $this->getAuthenticatedUser();
        $response = $this->actingAs($user)->get(route('master_data.vendor_customer'));
        $response->assertStatus(200);

        $response->assertSee('inpRegDate', false);
        $response->assertSee('registration_date', false);
        $response->assertSee('openNativeDatePicker', false);
    }
}

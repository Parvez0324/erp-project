<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\User;
use Illuminate\Support\Facades\DB;

class VendorCustomerTest extends TestCase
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
    public function it_can_render_vendor_customer_master_page()
    {
        $user = $this->getAuthenticatedUser();

        $response = $this->actingAs($user)->get(route('master_data.vendor_customer'));
        $response->assertStatus(200);
        $response->assertSee('Vendor &amp; Customer Master', false);
        $response->assertSee('vendorMasterTable');
        $response->assertSee('kan-pagination');
        $response->assertSee('kan-cust-table-footer');
        $response->assertSee('bi-three-dots-vertical');
        $response->assertSee('toggleActionMenu');
    }

    /** @test */
    public function it_fails_validation_when_required_fields_are_missing()
    {
        $user = $this->getAuthenticatedUser();

        $response = $this->actingAs($user)->postJson(route('master_data.vendor_customer.store'), []);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name']);
    }

    /** @test */
    public function it_can_successfully_store_a_new_vendor_record()
    {
        $user = $this->getAuthenticatedUser();

        $payload = [
            'registration_type' => 'Vendor',
            'contact_code' => 'VND-TEST-' . rand(1000, 9999),
            'legal_name' => 'Apex Industrial Testing Corp',
            'display_name' => 'Apex Industrial',
            'tax_number' => '27AAACP1234F1Z9',
            'pan' => 'AAACP1234F',
            'entity_type' => 'Private Limited Company',
            'category' => 'Raw Materials Supplier',
            'status' => 'Active',
            'registration_date' => '2026-11-28',
            'contact_person' => 'Sunil Verma',
            'email' => 'sunil@apexindustrial.in',
            'mobile' => '+91 98220 99887',
            'phone' => '+91 22 2847 1122',
            'website' => 'www.apexindustrial.in',
            'department' => 'Operations',
            'designation' => 'Plant Head',
            'billing_address' => 'Plot 88, MIDC Tarapur Industrial Area',
            'shipping_address' => 'Plot 88, MIDC Tarapur Industrial Area',
            'city' => 'Palghar',
            'state' => 'Maharashtra',
            'country' => 'India',
            'pincode' => '401506',
            'payment_terms' => 'Net 30 Days',
            'credit_limit' => '35,00,000.00',
            'currency' => 'INR (₹)',
            'price_list' => 'Standard – RM',
            'bank_name' => 'ICICI Bank',
            'account_number' => '001105012345',
            'ifsc' => 'ICIC0000011',
            'payment_mode' => 'NEFT / RTGS',
            'tds' => 'TDS @ 2% (Sec 194C)',
            'gst_type' => 'Regular',
            'msme_type' => 'MSME – Small',
            'kyc_status' => 'Verified',
            'pan_verification' => 'Verified',
            'territory' => 'West – Maharashtra',
            'account_manager' => 'Sandeep Patil',
            'linked_project' => 'Plant Expansion – Phase 2',
            'remarks' => 'Verified tier-1 supplier for engineering raw materials.',
            'internal_comments' => 'Approved with initial credit line of 35 Lakhs.'
        ];

        $response = $this->actingAs($user)->postJson(route('master_data.vendor_customer.store'), $payload);
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true
        ]);

        $this->assertDatabaseHas('contacts', [
            'name' => 'Apex Industrial Testing Corp',
            'email' => 'sunil@apexindustrial.in',
            'tax_number' => '27AAACP1234F1Z9'
        ]);
    }
}

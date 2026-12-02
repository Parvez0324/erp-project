<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\User;
use Modules\Contact\Entities\ContactModel;

class PurchaseVendorsPageTest extends TestCase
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
    public function it_can_render_dedicated_purchase_vendors_page()
    {
        $user = $this->getAuthenticatedUser();

        $response = $this->actingAs($user)->get('/purchase/vendors');
        $response->assertStatus(200);
        $response->assertSee('Vendors');
        $response->assertSee('Manage your purchase vendors');
        $response->assertSee('Total Vendors');
        $response->assertSee('Total Purchase Value');
        $response->assertSee('Active Vendors');
        $response->assertSee('Pending Payments');
        $response->assertSee('Vendor Category Distribution');
        $response->assertSee('Top Vendors by Purchase Value');
        $response->assertSee('Recent Activity');
        $response->assertSee('Vendor Code');
        $response->assertSee('Vendor Name');
        $response->assertSee('vendorFormView');
        $response->assertSee('Vendor Registration');
        $response->assertSee('openVendorForm');
    }

    /** @test */
    public function it_can_render_via_purchase_vendors_route_alias()
    {
        $user = $this->getAuthenticatedUser();

        $response = $this->actingAs($user)->get(route('purchase.vendors'));
        $response->assertStatus(200);
        $response->assertSee('Vendors');
        $response->assertSee('Manage your purchase vendors');
    }

    /** @test */
    public function it_only_displays_vendors_and_persists_across_pages()
    {
        $user = $this->getAuthenticatedUser();

        $code = 'VND-UNIT-' . rand(1000, 9999);
        $payload = [
            'registration_type' => 'Vendor',
            'contact_code' => $code,
            'legal_name' => 'Unit Test Vendor Logistics',
            'display_name' => 'Test Vendor',
            'tax_number' => '27TESTV1234F1Z1',
            'contact_person' => 'Vendor Rep',
            'email' => 'rep@testvendor.com',
            'mobile' => '+91 99999 11111',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'credit_limit' => '10,00,000.00',
            'billing_address' => 'Test Address, Mumbai',
            'pincode' => '400001'
        ];

        $postResponse = $this->actingAs($user)->postJson(route('master_data.vendor_customer.store'), $payload);
        $postResponse->assertStatus(200);

        // Verify in DB that contact_type is Supplier
        $created = ContactModel::where('contact_id', $code)->first();
        $this->assertNotNull($created);
        $this->assertEquals('Supplier', $created->contact_type);

        // Verify that /purchase/vendors loads and sees the newly created vendor
        $vendorsPageResponse = $this->actingAs($user)->get('/purchase/vendors');
        $vendorsPageResponse->assertStatus(200);
        $vendorsPageResponse->assertSee($code);
        $vendorsPageResponse->assertSee('Unit Test Vendor Logistics');
    }
}

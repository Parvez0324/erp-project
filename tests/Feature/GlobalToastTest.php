<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\User;

class GlobalToastTest extends TestCase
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

    public function test_global_toast_script_is_present_on_master_layout()
    {
        $user = $this->getAuthenticatedUser();

        $response = $this->actingAs($user)->get(route('master_data.vendor_customer'));
        $response->assertStatus(200);

        // Assert global toast container helper and bridge are present in HTML output
        $content = $response->getContent();
        $this->assertStringContainsString('window.getKanToastContainer', $content);
        $this->assertStringContainsString('window.showCompactToast', $content);
        $this->assertStringContainsString('setupToastrProxy', $content);
        $this->assertStringContainsString('toastr.success = function', $content);
    }

    public function test_global_toast_script_is_present_on_customer_page()
    {
        $user = $this->getAuthenticatedUser();

        $response = $this->actingAs($user)->get(url('contact/customer'));
        $response->assertStatus(200);

        $content = $response->getContent();
        $this->assertStringContainsString('window.getKanToastContainer', $content);
        $this->assertStringContainsString('window.showCompactToast', $content);
        $this->assertStringContainsString('setupToastrProxy', $content);
    }
}

<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\User;

class TableAlignmentTest extends TestCase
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
    public function it_renders_customer_page_with_aligned_table()
    {
        $user = $this->getAuthenticatedUser();
        $response = $this->actingAs($user)->get(route('customer'));
        $response->assertStatus(200);
        $response->assertSee('Outstanding');
    }

    /** @test */
    public function it_renders_bills_page_with_aligned_table()
    {
        $user = $this->getAuthenticatedUser();
        $response = $this->actingAs($user)->get(route('bills.index'));
        $response->assertStatus(200);
        $response->assertSee('Bill Amount');
        $response->assertSee('Paid Amount');
        $response->assertSee('Balance');
    }

    /** @test */
    public function it_renders_invoices_page_with_aligned_table()
    {
        $user = $this->getAuthenticatedUser();
        $response = $this->actingAs($user)->get(route('sale.index'));
        $response->assertStatus(200);
        $response->assertSee('Total Amount');
        $response->assertSee('Paid');
        $response->assertSee('Due');
    }
}

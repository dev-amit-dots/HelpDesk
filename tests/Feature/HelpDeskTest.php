<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use App\Models\Ticket;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HelpDeskTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $agent;
    protected User $customer;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed roles and permissions
        $this->seed(RolesAndPermissionsSeeder::class);

        // Fetch seeded users
        $this->admin = User::where('email', 'admin@helpdesk.com')->first();
        $this->agent = User::where('email', 'agent@helpdesk.com')->first();
        $this->customer = User::where('email', 'customer@helpdesk.com')->first();

        // Create a test category
        $this->category = Category::create([
            'name' => 'Technical Support',
            'description' => 'Issues related to server or networks'
        ]);
    }

    public function test_admin_can_manage_categories()
    {
        $response = $this->actingAs($this->admin)->post(route('categories.store'), [
            'name' => 'Billing & Invoices',
            'description' => 'Payment problems',
            'is_active' => 1
        ]);

        $response->assertRedirect(route('categories.index'));
        $this->assertDatabaseHas('categories', ['name' => 'Billing & Invoices']);
    }

    public function test_customer_cannot_manage_categories()
    {
        $response = $this->actingAs($this->customer)->post(route('categories.store'), [
            'name' => 'Billing & Invoices',
            'description' => 'Payment problems',
            'is_active' => 1
        ]);

        $response->assertStatus(403);
    }

    public function test_customer_can_create_ticket()
    {
        $response = $this->actingAs($this->customer)->post(route('tickets.store'), [
            'subject' => 'Cannot log in to portal',
            'description' => 'Keep getting 500 error when clicking submit',
            'category_id' => $this->category->id,
            'priority' => 'High'
        ]);

        $ticket = Ticket::first();
        $response->assertRedirect(route('tickets.show', $ticket->id));
        $this->assertDatabaseHas('tickets', [
            'subject' => 'Cannot log in to portal',
            'customer_id' => $this->customer->id
        ]);
    }

    public function test_agent_can_update_status_and_assign_ticket()
    {
        $ticket = Ticket::create([
            'ticket_number' => 'HD-20260703-0001',
            'subject' => 'System Downtime',
            'description' => 'Server is unreachable',
            'category_id' => $this->category->id,
            'priority' => 'Critical',
            'status' => 'New',
            'customer_id' => $this->customer->id
        ]);

        $response = $this->actingAs($this->agent)->put(route('tickets.update', $ticket->id), [
            'status' => 'In Progress',
            'priority' => 'Critical',
            'assigned_agent_id' => $this->agent->id
        ]);

        $response->assertRedirect(route('tickets.show', $ticket->id));
        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => 'In Progress',
            'assigned_agent_id' => $this->agent->id
        ]);
    }
}

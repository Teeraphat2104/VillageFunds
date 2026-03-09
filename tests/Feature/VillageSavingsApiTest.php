<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Member;

class VillageSavingsApiTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_a_member()
    {
        $response = $this->postJson('/api/members', [
            'member_code' => 'MEM001',
            'name' => 'John Doe',
            'phone' => '0812345678',
            'join_date' => now()->toDateString(),
            'status' => 'active'
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('name', 'John Doe');
        
        $this->assertDatabaseHas('members', ['member_code' => 'MEM001']);
    }

    /** @test */
    public function it_can_deposit_savings()
    {
        $member = Member::create([
            'member_code' => 'MEM002',
            'name' => 'Jane Smith',
            'join_date' => now()->toDateString()
        ]);

        $response = $this->postJson('/api/savings', [
            'member_id' => $member->id,
            'amount' => 500.00,
            'type' => 'deposit',
            'transaction_date' => now()->toDateString(),
            'note' => 'Initial deposit'
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('savings', ['amount' => 500.00, 'member_id' => $member->id]);
    }

    /** @test */
    public function it_can_apply_for_a_loan()
    {
        $member = Member::create([
            'member_code' => 'MEM003',
            'name' => 'Bob Builder',
            'join_date' => now()->toDateString()
        ]);

        $response = $this->postJson('/api/loans', [
            'member_id' => $member->id,
            'loan_amount' => 1000.00,
            'interest_rate' => 6.0,
            'term_months' => 12,
            'start_date' => now()->toDateString(),
            'status' => 'pending'
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('loans', ['loan_amount' => 1000.00]);
    }
}

<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Member;
use App\Models\Saving;
use App\Models\Slip;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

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
    public function it_can_calculate_dividends()
    {
        // 1. Setup members with savings
        $m1 = Member::create(['member_code' => 'M1', 'name' => 'Alice', 'join_date' => '2026-01-01']);
        $m2 = Member::create(['member_code' => 'M2', 'name' => 'Bob', 'join_date' => '2026-01-01']);

        Saving::create(['member_id' => $m1->id, 'amount' => 1000, 'type' => 'deposit', 'transaction_date' => '2026-01-01']);
        Saving::create(['member_id' => $m2->id, 'amount' => 3000, 'type' => 'deposit', 'transaction_date' => '2026-01-01']);

        // Total savings = 4000. Alice (25%), Bob (75%).
        // Profit to distribute = 1000. Alice should get 250, Bob 750.

        $response = $this->postJson('/api/dividends/calculate', [
            'net_profit' => 1000,
            'period_start' => '2026-01-01',
            'period_end' => '2026-12-31'
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('dividends', ['member_id' => $m1->id, 'dividend_amount' => 250]);
        $this->assertDatabaseHas('dividends', ['member_id' => $m2->id, 'dividend_amount' => 750]);
    }

    /** @test */
    public function it_can_verify_uploaded_slip()
    {
        Storage::fake('public');
        $member = Member::create(['member_code' => 'M3', 'name' => 'Charlie', 'join_date' => '2026-01-01']);
        
        $file = UploadedFile::fake()->image('slip.jpg');

        $uploadResponse = $this->postJson('/api/slips', [
            'member_id' => $member->id,
            'file' => $file,
            'type' => 'saving',
            'amount' => 1200.00
        ]);

        $uploadResponse->assertStatus(201);
        $slipId = $uploadResponse->json('id');

        $verifyResponse = $this->postJson("/api/slips/{$slipId}/verify", [
            'status' => 'approved',
            'admin_note' => 'Looks good'
        ]);

        $verifyResponse->assertStatus(200);
        
        // Check if saving record was auto-created
        $this->assertDatabaseHas('savings', [
            'member_id' => $member->id,
            'amount' => 1200.00,
            'type' => 'deposit'
        ]);
    }
}

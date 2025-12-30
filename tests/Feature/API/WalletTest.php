<?php

namespace Tests\Feature\API;

use Tests\TestCase;
use App\Models\Client;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class WalletTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_wallet_main(): void
    {
        Sanctum::actingAs(
            Client::factory()->create()
        );

        $response = $this->getJson('/api/wallet');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'balance',
            ]
        ]);
    }

    public function test_wallet_deposite()
    {
        Sanctum::actingAs(
            Client::factory()->create()
        );

        $response = $this->postJson('/api/wallet/charge', [
            'amount'    => 8.20000
        ]);

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'uuid',
                'amount_cents',
                'confirmed',
                'created_at',
            ]
        ]);
    }

    public function test_wallet_transactions()
    {
        Sanctum::actingAs(
            $client = Client::factory()->create()
        );

        $client->wallet->depositFloat(5, confirmed: true);

        $response = $this->getJson('/api/wallet/transactions');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                [
                    'id',
                    'uuid',
                    'amount_cents',
                    'amount',
                    'confirmed',
                    'type',
                    'title',
                    'created_at',
                ]
            ]
        ]);
    }

    public function test_wallet_packages()
    {
        $this->seed([
            \Database\Seeders\WalletPackageSeeder::class
        ]);

        $response = $this->getJson('/api/wallet/packages');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                [
                    'id',
                    'name',
                    'cost',
                    'balance',
                    'image',
                    'thumbnail',
                    'created_at',
                ]
            ]
        ]);
    }
}

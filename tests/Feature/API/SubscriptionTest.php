<?php

namespace Tests\Feature\API;

use Tests\TestCase;
use App\Models\Subscription;
use Laravel\Sanctum\Sanctum;
use Illuminate\Http\UploadedFile;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SubscriptionTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_store_subscription_data()
    {
        Sanctum::actingAs(
            $client = \App\Models\Client::factory()->create()
        );

        $location = \App\Models\Location::factory()->create([
            'client_id'    => $client->id
        ]);

        $country = \App\Models\Country::factory()->create();

        $response = $this->postJson('/api/subscriptions/store-data', [
            'id_number'     => strval($this->faker->numberBetween(100000,  9999999)),
            'gender'        => $this->faker->numberBetween(1, 2),
            'email'         => $this->faker->safeEmail,
            'id_image'      => UploadedFile::fake()->image('id_image.jpg'),
            'signature'     => UploadedFile::fake()->image('signature.jpg'),
            'picture'       => UploadedFile::fake()->image('picture.jpg'),
            'location_id'   => $location->id,
            'country_id'    => $country->id
        ]);

        $response->assertSuccessful();
    }

    public function test_store_subscription_data_validation()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        $response = $this->postJson('/api/subscriptions/store-data', [
            'id_number'   => '',
            'gender'      => '',
            'email'       => '',
            'id_image'    => '',
            'signature'   => '',
            'picture'     => '',
            'location_id' => '',
            'country_id'  => ''
        ]);

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors([
            'id_number',
            'gender',
            'email',
            'id_image',
            'signature',
            'picture',
            'location_id',
        ]);
    }

    public function test_store_subscription_without_data()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        $membership = \App\Models\Membership::factory()->create([
            'has_form'  => false
        ]);

        $response = $this->postJson('/api/subscriptions', [
            'payed_by'          => 'apple_pay',
            'package_id'        => \App\Models\Package::factory()->create(['membership_id' => $membership->id])->id,
        ]);

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'amount',
                'package_id',
                'payed_by',
                'have_form'
            ]
        ]);
    }

    public function test_store_subscription_without_data_validation()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        $response = $this->postJson('/api/subscriptions', [
            'payed_by'      => '',
            'package_id'    => ''
        ]);

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors(['package_id', 'payed_by']);
    }

    public function test_store_subscription_with_data()
    {
        Sanctum::actingAs(
            $client = \App\Models\Client::factory()->create()
        );

        $location = \App\Models\Location::factory()->create([
            'client_id'    => $client->id
        ]);

        $country = \App\Models\Country::factory()->create();

        $response = $this->postJson('/api/subscriptions/store-data', [
            'id_number'     => strval($this->faker->numberBetween(100000,  9999999)),
            'gender'        => $this->faker->numberBetween(1, 2),
            'email'         => $this->faker->safeEmail,
            'id_image'      => UploadedFile::fake()->image('id_image.jpg'),
            'signature'     => UploadedFile::fake()->image('signature.jpg'),
            'picture'       => UploadedFile::fake()->image('picture.jpg'),
            'location_id'   => $location->id,
            'country_id'    => $country->id
        ]);

        $response->assertSuccessful();

        $data_id = json_decode($response->getContent(), true)['data']['id'];

        $membership = \App\Models\Membership::factory()->create([
            'has_form'  => true
        ]);

        $response = $this->postJson('/api/subscriptions', [
            'payed_by'      => 'apple_pay',
            'package_id'    => \App\Models\Package::factory()->create([
                'membership_id' => $membership->id
            ])->id,
            'data_id'       => $data_id
        ]);

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'amount',
                'package_id',
                'payed_by',
                'have_form'
            ]
        ]);
    }

    public function test_store_subscription_with_data_validation()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        $membership = \App\Models\Membership::factory()->create([
            'has_form'  => true
        ]);

        $response = $this->postJson('/api/subscriptions', [
            'payed_by' => 'apple_pay',
            'package_id'    => \App\Models\Package::factory()->create([
                'membership_id' => $membership->id
            ])->id,
        ]);

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors('data_id');
    }

    public function test_show_membership_from_subscription_auth()
    {

        $membership = \App\Models\Membership::factory()->create([
            'has_form'  => false
        ]);

        $package = \App\Models\Package::factory()->create([
            'membership_id' => $membership->id
        ]);

        \App\Models\Client::factory()->create();

        $subscription = \App\Models\Subscription::factory()->create([
            'package_id'    => $package->id
        ]);

        $response = $this->getJson("/api/memberships/{$subscription->id}/subscriptions");

        $response->assertUnauthorized();
    }

    public function test_show_membership_from_subscription()
    {
        Sanctum::actingAs(
            $client =  \App\Models\Client::factory()->create()
        );

        $membership = \App\Models\Membership::factory()->create([
            'has_form'  => false
        ]);

        \App\Models\Advantage::factory()->count(10)->create();

        $package = \App\Models\Package::factory()->create([
            'membership_id' => $membership->id
        ]);

        $subscription = \App\Models\Subscription::factory()->create([
            'package_id'  => $package->id,
            'client_id'   => $client->id
        ]);

        $response = $this->getJson("/api/memberships/{$subscription->id}/subscriptions");

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'name',
                'description',
                'image',
                'cover',
                'have_description',
                'has_form',
                'payment_methods',
                'advantages' => [
                    [
                        'id',
                        'content',
                    ]
                ],
                'packages' => [
                    [
                        'id',
                        'price',
                        'name',
                        'months',
                    ]
                ],
            ]
        ]);
    }

    public function test_show_membership_from_subscription_authorization()
    {
        Sanctum::actingAs(
            $client =  \App\Models\Client::factory()->create()
        );

        $membership = \App\Models\Membership::factory()->create([
            'has_form'  => false
        ]);

        \App\Models\Advantage::factory()->count(10)->create();

        $package = \App\Models\Package::factory()->create([
            'membership_id' => $membership->id
        ]);

        $subscription = \App\Models\Subscription::factory()->create([
            'package_id'  => $package->id,
            'client_id'   => (\App\Models\Client::factory()->create())->id
        ]);

        $response = $this->getJson("/api/memberships/{$subscription->id}/subscriptions");

        $response->assertForbidden();
    }

    public function test_pay_with_wallet_unauthorized()
    {
        $subscription = $this->getSubscription();

        $response = $this->getJson("/api/subscriptions/wallet/{$subscription->id}");

        $response->assertUnauthorized();
    }

    public function test_pay_with_wallet_insufficient_funds()
    {
        $subscription = $this->getSubscription();

        Sanctum::actingAs(
            \App\Models\Client::find($subscription->client_id)
        );

        $response = $this->getJson("/api/subscriptions/wallet/{$subscription->id}");

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors('wallet');
    }

    public function test_pay_with_wallet_success_purchase()
    {
        $subscription = $this->getSubscription();

        $price = (int) $subscription->package->price;

        Sanctum::actingAs(
            $client = \App\Models\Client::find($subscription->client_id)
        );

        $client->wallet->depositFloat($price);

        $response = $this->getJson("/api/subscriptions/wallet/{$subscription->id}");

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'bill_url',
                'membership_id'
            ]
        ]);

        $response = $this->getJson('/api/wallet');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'balance',
            ]
        ]);

        $response->assertJsonPath('data.balance', '0');
    }

    public function test_pay_with_wallet_success_purchase_with_divided_balance_in_recharge_and_gift_wallet()
    {
        // price equals 10
        $subscription = $this->getSubscription();

        $price = (int) $subscription->package->price;

        Sanctum::actingAs(
            $client = \App\Models\Client::find($subscription->client_id)
        );

        $client->wallet->depositFloat($price);

        $response = $this->getJson("/api/subscriptions/wallet/{$subscription->id}");

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'bill_url',
                'membership_id'
            ]
        ]);

        $response = $this->getJson('/api/wallet');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'balance',
            ]
        ]);

        $response->assertJsonPath('data.balance', '0');
    }

    public function test_pay_with_wallet_success_purchase_with_divided_balance_in_recharge_and_gift_wallet_with_lefted_balance()
    {
        // price equals 10
        $subscription = $this->getSubscription();

        $subscription->package->update([
            'price'             => 10,
        ]);

        $subscription->update([
            'price'             => 10,
            'tax_on_merchant'   => true,
            'tax'               => 0
        ]);

        Sanctum::actingAs(
            $client = \App\Models\Client::find($subscription->client_id)
        );

        $client->wallet->withDrawFloat($client->wallet->balanceFloat);

        $client->wallet->depositFloat(14);


        $response = $this->getJson("/api/subscriptions/wallet/{$subscription->id}");

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'bill_url',
                'membership_id'
            ]
        ]);

        $response = $this->getJson('/api/wallet');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'balance',
            ]
        ]);

        $response->assertJsonPath('data.balance', '4');

        $response = $this->getJson('/api/wallet/transactions');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                [
                    'id',
                    'uuid',
                    'amount_cents',
                    'confirmed',
                    'type',
                    'created_at',
                ]
            ]
        ]);
    }

    private function getSubscription(): Subscription
    {
        $membership = \App\Models\Membership::factory()->create([
            'has_form'  => false
        ]);

        \App\Models\Advantage::factory()->count(10)->create();

        $package = \App\Models\Package::factory()->create([
            'membership_id' => $membership->id
        ]);

        return \App\Models\Subscription::factory()->create([
            'package_id'  => $package->id,
            'client_id'   => (\App\Models\Client::factory()->create())->id,
        ]);
    }
}

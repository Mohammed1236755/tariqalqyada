<?php

namespace Modules\Onboarding\Tests\Feature\API;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Modules\Onboarding\Models\Onboarding;
use Tests\TestCase;

class OnboardingTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_onboardings_index(): void
    {
        $onboardings = Onboarding::factory()->count(5)->create();

        foreach ($onboardings as $item) {
            $item->addMedia(UploadedFile::fake()->image('test.jpg'))->toMediaCollection('main');
        }

        $response = $this->getJson('/api/onboardings');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                [
                    'id',
                    'description',
                    'image',
                    'thumbnail',
                ]
            ],
        ]);
    }
}

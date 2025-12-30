<?php

namespace Modules\Banner\Tests\Feature\API;

use Tests\TestCase;
use Illuminate\Http\UploadedFile;
use Modules\Banner\Models\Banner;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BannerTest extends TestCase
{
    use RefreshDatabase;

    public function test_banners_index(): void
    {
        $banners = Banner::factory()->count(5)->create();

        foreach ($banners as $item) {
            $item->addMedia(UploadedFile::fake()->image('test.jpg'))->toMediaCollection('main');
        }

        $response = $this->getJson('/api/banners');

        $response->assertOk();

        $response->assertJsonStructure([
            'data'  => [
                [
                    'id',
                    'url',
                    'image',
                    'thumbnail'
                ]
            ]
        ]);
    }
}

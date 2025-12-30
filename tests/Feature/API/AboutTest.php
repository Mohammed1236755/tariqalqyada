<?php

namespace Tests\Feature\API;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AboutTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_index_abouts()
    {
        $about =\App\Models\About::factory()->create();

        \App\Models\Association::factory()->count(10)->create([
            'about_id'  => $about->id
        ]);

        $response = $this->getJson('api/abouts');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                [
                    'id',
                    'name',
                    'image',
                    'thumbnail',
                    'associations' => [
                        [
                            'id',
                            'image',
                            'thumbnail',
                            'title',
                            'description',
                            'details',
                            'created_at',
                            'since',
                        ]
                    ]
                ]
            ]
        ]);
    }
}

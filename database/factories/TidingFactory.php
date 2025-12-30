<?php

namespace Database\Factories;

use KubAT\PhpSimple\HtmlDomParser;
use Illuminate\Support\Facades\Http;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tiding>
 */
class TidingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title'       => ['ar' => arabicFaker()->word, 'en' => englishFaker()->word],
            'description' => ['ar' => arabicFaker()->sentence(), 'en' => englishFaker()->sentence()],
            'details'     => ['ar' => $this->getDetails(lang: 'ar', id: random_int(1, 10)), 'en' => $this->getDetails(lang: 'ar', id: random_int(1, 10))],
        ];
    }

    public function getDetails($lang = 'ar', $id = 1)
    {
        try {
            return HtmlDomParser::str_get_html(
                Http::get("https://ittihad.app/webview/informs/{$id}/inform?lang={$lang}")->body()
            )->find('body', 0)->innertext;
        } catch (\Throwable $th) {
            return $this->faker->randomHtml;
        }
    }
}

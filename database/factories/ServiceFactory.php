<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use KubAT\PhpSimple\HtmlDomParser;
use Illuminate\Support\Facades\Http;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $paymentMethods = ['tabby','tamara', 'moyasar', 'bank_transfer', 'moyasar_apple', 'wallet'];
        return [
            'name'  => ['ar' => arabicFaker()->name, 'en' => englishFaker()->name],
            'short_description' => ['ar' => arabicFaker()->sentence(), 'en' => englishFaker()->sentence()],
            'description'      => ['ar' => $this->getDetails(lang: 'ar', id: random_int(1, 10)), 'en' => $this->getDetails(lang: 'ar', id: random_int(1, 10))],
            'price'             => $this->faker->numberBetween(80, 150),
            'visible'         => $this->faker->boolean,
            'has_time_options'         => rand(0,100) < 80,
            'payment_methods' => $this->faker->randomElements($paymentMethods , rand(2,5)),
            'schedule_type' => $this->faker->randomElement([\App\Models\Service::SPECIFIC_PERIOd,\App\Models\Service::OPEN,\App\Models\Service::OPEN,\App\Models\Service::OPEN, \App\Models\Service::OPEN]),
            'time_type' => $this->faker->randomElement([\App\Models\Service::HOUR, \App\Models\Service::DAYS]),
            'total_number_of_times_of_booking' => random_int(10, 1000),
            'number_of_can_booking' => random_int(1, 5),
            'period_time' => $this->faker->randomElement([30,60]),
            // 'period_time' => $this->faker->numberBetween(15, 90),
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
